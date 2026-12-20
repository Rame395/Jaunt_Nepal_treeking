<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\SanitizesRichText;
use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SiteSettingController extends Controller
{
    use SanitizesRichText;

    public function edit(): View
    {
        return view('admin.settings.edit', ['siteSettings' => SiteSetting::current()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'site_name' => ['required', 'string', 'max:120'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:60'],
            'whatsapp' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:255'],
            'header_notice' => ['nullable', 'string', 'max:255'],
            'footer_about' => ['nullable', 'string', 'max:5000'],
            'footer_copyright' => ['nullable', 'string', 'max:255'],
            'social_links' => ['nullable', 'array'],
            'social_links.*' => ['array'],
            'social_links.*.label' => ['nullable', 'string', 'max:80'],
            'social_links.*.url' => ['nullable', 'string', 'max:2048'],
            'footer_columns' => ['nullable', 'array'],
            'footer_columns.*' => ['array'],
            'footer_columns.*.title' => ['nullable', 'string', 'max:100'],
            'footer_columns.*.links' => ['nullable', 'array'],
            'footer_columns.*.links.*' => ['array'],
            'footer_columns.*.links.*.label' => ['nullable', 'string', 'max:100'],
            'footer_columns.*.links.*.url' => ['nullable', 'string', 'max:2048'],
            'seo_routes' => ['nullable', 'array'],
            'seo_routes.*' => ['array'],
            'seo_routes.*.path' => ['nullable', 'string', 'max:255'],
            'seo_routes.*.title' => ['nullable', 'string', 'max:255'],
            'seo_routes.*.description' => ['nullable', 'string', 'max:320'],
            'seo_title' => ['nullable', 'string', 'max:255'],
            'seo_description' => ['nullable', 'string', 'max:320'],
            'theme' => ['nullable', 'array'],
            'home_sections' => ['nullable', 'array'],
            'home_sections.*' => ['array'],
            'home_sections.*.key' => ['nullable', 'string', 'max:40'],
            'home_sections.*.enabled' => ['nullable', 'boolean'],
            'logo' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,gif,bmp,tif,tiff,svg,ico,svgz,avif,heic,heif', 'max:4096'],
            'favicon' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,gif,bmp,tif,tiff,svg,ico,svgz,avif,heic,heif', 'max:4096'],
            'remove_logo' => ['nullable', 'boolean'],
            'remove_favicon' => ['nullable', 'boolean'],
        ]);

        $settings = SiteSetting::current()->settings ?? SiteSetting::defaults();
        $settings = array_replace($settings, [
            'site_name' => $data['site_name'],
            'tagline' => $data['tagline'] ?? '',
            'email' => $data['email'] ?? '',
            'phone' => $data['phone'] ?? '',
            'whatsapp' => preg_replace('/\D+/', '', $data['whatsapp'] ?? ''),
            'address' => $data['address'] ?? '',
            'header_notice' => $data['header_notice'] ?? '',
            'footer_about' => $this->sanitizeRichText($data['footer_about'] ?? null) ?? '',
            'footer_copyright' => $data['footer_copyright'] ?? '',
        ]);

        $settings['social_links'] = $this->socialLinks($data['social_links'] ?? []);
        $settings['footer_columns'] = $this->footerColumns($data['footer_columns'] ?? []);
        $settings['seo']['routes'] = $this->seoRoutes($data['seo_routes'] ?? []);
        $settings['theme'] = $request->boolean('reset_theme')
            ? SiteSetting::themeDefaults()
            : array_replace(SiteSetting::mergeTheme($settings['theme'] ?? []), $this->themeValues($request->input('theme', [])));
        $settings['home_sections'] = $this->homeSections($data['home_sections'] ?? []);

        $settings['seo'] = [
            'title' => $data['seo_title'] ?? '',
            'description' => $data['seo_description'] ?? '',
            'routes' => $settings['seo']['routes'],
        ];

        $record = SiteSetting::current();
        foreach (['logo', 'favicon'] as $field) {
            if ($request->boolean("remove_{$field}")) {
                $oldPath = $settings[$field] ?? '';
                if ($oldPath && !str_starts_with($oldPath, 'http') && !str_starts_with($oldPath, '/')) {
                    Storage::disk('public')->delete($oldPath);
                }
                $settings[$field] = $field === 'logo' ? '/images/logo/jaunt-nepal-logo.png' : '';
            }
            if ($request->hasFile($field)) {
                $oldPath = $settings[$field] ?? '';
                $settings[$field] = $request->file($field)->store('site', 'public');
                if ($oldPath && !str_starts_with($oldPath, 'http') && !str_starts_with($oldPath, '/')) {
                    Storage::disk('public')->delete($oldPath);
                }
            }
        }

        $record->settings = $settings;
        $record->save();

        return redirect()->route('admin.settings.edit')->with('success', 'Site settings updated.');
    }

    /** Only known theme keys, each checked against its own type (colour or allowed option). */
    private function themeValues(array $input): array
    {
        $values = [];
        $errors = [];
        foreach (SiteSetting::themeFields() as $fields) {
            foreach ($fields as $key => $field) {
                if (!array_key_exists($key, $input)) {
                    continue;
                }
                $value = trim((string) $input[$key]);
                $valid = $field[1] === 'color'
                    ? (bool) preg_match('/^#[0-9a-fA-F]{6}$/', $value)
                    : array_key_exists($value, $field[4] ?? []);
                if (!$valid) {
                    $errors["theme.{$key}"] = "Choose a valid value for {$field[0]}.";
                    continue;
                }
                $values[$key] = $field[1] === 'color' ? strtolower($value) : $value;
            }
        }
        if ($errors) {
            throw ValidationException::withMessages($errors);
        }

        return $values;
    }

    private function homeSections(array $rows): array
    {
        $rows = array_map(fn ($row) => ['key' => $row['key'] ?? null, 'enabled' => (bool) ($row['enabled'] ?? false)], $rows);

        return SiteSetting::normalizeHomeSections($rows);
    }

    private function socialLinks(array $links): array
    {
        $result = [];
        foreach ($links as $link) {
            $label = trim($link['label'] ?? '');
            $url = trim($link['url'] ?? '');
            if ($label === '' && $url === '') {
                continue;
            }
            if ($label === '' || ($url !== '' && !$this->isHttpsUrl($url))) {
                throw ValidationException::withMessages(['social_links' => 'Enter a name and a valid HTTPS address for each social profile.']);
            }
            $result[] = ['label' => $label, 'url' => $url];
        }

        return $result;
    }

    private function footerColumns(array $columns): array
    {
        $result = [];
        foreach ($columns as $column) {
            $title = trim($column['title'] ?? '');
            $links = [];
            foreach ($column['links'] ?? [] as $link) {
                $label = trim($link['label'] ?? '');
                $url = trim($link['url'] ?? '');
                if ($label === '' && $url === '') {
                    continue;
                }
                if ($label === '' || !$this->isSafeLink($url)) {
                    throw ValidationException::withMessages(['footer_columns' => 'Complete each footer link with a label and a local path or HTTPS address.']);
                }
                $links[] = ['label' => $label, 'url' => $url];
            }
            if ($title === '' && !$links) {
                continue;
            }
            if ($title === '') {
                throw ValidationException::withMessages(['footer_columns' => 'Give each footer link group a heading.']);
            }
            $result[] = ['title' => $title, 'links' => $links];
        }

        return $result;
    }

    private function seoRoutes(array $routes): array
    {
        $result = [];
        foreach ($routes as $route) {
            $path = trim($route['path'] ?? '');
            $title = trim($route['title'] ?? '');
            $description = trim($route['description'] ?? '');
            if ($path === '' && $title === '' && $description === '') {
                continue;
            }
            if (!preg_match('#^/(?!/)#', $path) || ($title === '' && $description === '')) {
                throw ValidationException::withMessages(['seo_routes' => 'Each SEO override needs a local page path and a title or description.']);
            }
            $result[$path] = array_filter(
                ['title' => $title, 'description' => $description],
                fn ($value) => $value !== '',
            );
        }

        return $result;
    }

    private function isHttpsUrl(string $url): bool
    {
        return filter_var($url, FILTER_VALIDATE_URL) !== false && str_starts_with(strtolower($url), 'https://');
    }

    private function isSafeLink(string $url): bool
    {
        return (str_starts_with($url, '/') && !str_starts_with($url, '//'))
            || (filter_var($url, FILTER_VALIDATE_URL) && str_starts_with(strtolower($url), 'https://'));
    }
}
