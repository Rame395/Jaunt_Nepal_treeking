<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Region;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SiteMenuController extends Controller
{
    private const STANDARD_KEYS = [
        'trekking', 'destinations', 'tours', 'activities', 'about', 'guides', 'blog', 'contact',
    ];

    private const DEFAULT_TREKKING_LINKS = [
        ['label' => 'Bhutan', 'url' => '/destinations#bhutan'],
        ['label' => 'Tibet', 'url' => '/destinations#tibet'],
        ['label' => 'All trips', 'url' => '/tours'],
    ];

    public function edit(): View
    {
        $settings = SiteSetting::current();
        $menuItems = old('menu_items', $settings->settings['header_menu']);
        $menuItems = array_map(static function (array $item): array {
            if (($item['key'] ?? null) === 'trekking' && !array_key_exists('children', $item)) {
                $item['children'] = self::DEFAULT_TREKKING_LINKS;
            }

            return $item;
        }, $menuItems);

        return view('admin.menus.edit', [
            'menuItems' => $menuItems,
            'standardKeys' => self::STANDARD_KEYS,
            'siteSettings' => $settings->publicSettings(),
            'trekRegions' => Region::query()
                ->whereHas('treks', fn ($query) => $query->where('is_active', true)->where('destination', 'nepal'))
                ->withCount(['treks' => fn ($query) => $query->where('is_active', true)->where('destination', 'nepal')])
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'menu_items' => ['required', 'array', 'min:1', 'max:40'],
            'menu_items.*' => ['required', 'array'],
            'menu_items.*.key' => ['required', 'string', 'regex:/^[a-z0-9-]+$/', 'max:80'],
            'menu_items.*.label' => ['required', 'string', 'max:80'],
            'menu_items.*.url' => ['required', 'string', 'max:2048'],
            'menu_items.*.children' => ['nullable', 'array', 'max:40'],
            'menu_items.*.children.*' => ['array'],
            'menu_items.*.children.*.label' => ['nullable', 'string', 'max:80'],
            'menu_items.*.children.*.url' => ['nullable', 'string', 'max:2048'],
        ]);

        $items = [];
        $usedKeys = [];
        foreach (array_values($validated['menu_items']) as $item) {
            $key = $item['key'];
            if (isset($usedKeys[$key])) {
                throw ValidationException::withMessages([
                    'menu_items' => 'Each navigation item must have a unique menu type.',
                ]);
            }
            $usedKeys[$key] = true;

            if (trim($item['label']) === '' || !$this->isSafeLink($item['url'])) {
                throw ValidationException::withMessages([
                    'menu_items' => 'Menu links must use a local website path or a secure HTTPS address.',
                ]);
            }

            $entry = [
                'key' => $key,
                'label' => trim($item['label']),
                'url' => trim($item['url']),
            ];
            $children = [];
            foreach ($item['children'] ?? [] as $child) {
                $label = trim($child['label'] ?? '');
                $url = trim($child['url'] ?? '');
                if ($label === '' && $url === '') {
                    continue;
                }
                if ($label === '' || !$this->isSafeLink($url)) {
                    throw ValidationException::withMessages([
                        'menu_items' => 'Complete each dropdown link with a label and a local path or secure HTTPS address.',
                    ]);
                }
                $children[] = ['label' => $label, 'url' => $url];
            }
            if ($children || $key === 'trekking') {
                $entry['children'] = $children;
            }
            $items[] = $entry;
        }

        $record = SiteSetting::current();
        $settings = $record->settings;
        $settings['header_menu'] = $items;
        $record->settings = $settings;
        $record->save();

        return redirect()->route('admin.menus.edit')->with('success', 'Navigation menu updated.');
    }

    private function isSafeLink(string $url): bool
    {
        return (str_starts_with($url, '/') && !str_starts_with($url, '//'))
            || (filter_var($url, FILTER_VALIDATE_URL) && str_starts_with(strtolower($url), 'https://'));
    }
}
