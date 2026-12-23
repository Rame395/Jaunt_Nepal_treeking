<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesForms;
use App\Http\Controllers\Admin\Concerns\ProvidesSeoFields;
use App\Http\Controllers\Admin\Concerns\SanitizesRichText;
use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PageController extends Controller
{
    use HandlesForms, ProvidesSeoFields, SanitizesRichText;

    public function index(): View
    {
        Page::seedDefaults();

        return view('admin.pages.index', [
            'pages' => Page::orderBy('sort_order')->orderBy('id')->get(),
            'templates' => Page::TEMPLATES,
        ]);
    }

    public function create(): View
    {
        return view('admin.pages.form', [
            'page' => new Page(['template' => 'standard', 'is_active' => true, 'sort_order' => Page::count() + 1]),
            'templates' => Page::TEMPLATES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $page = new Page;
        $page->fill($this->validated($request, $page))->save();

        return redirect()->route('admin.pages.index')->with('success', 'Page created.');
    }

    public function edit(Page $page): View
    {
        return view('admin.pages.form', [
            'page' => $page,
            'templates' => Page::TEMPLATES,
        ]);
    }

    public function update(Request $request, Page $page): RedirectResponse
    {
        $page->fill($this->validated($request, $page))->save();

        return redirect()->route('admin.pages.index')->with('success', 'Page updated.');
    }

    public function destroy(Page $page): RedirectResponse
    {
        Page::deleteUploadedImage($page->image);
        $this->deleteSectionFiles($page->sections ?? []);
        $page->delete();

        return back()->with('success', 'Page deleted.');
    }

    private function validated(Request $request, Page $page): array
    {
        $data = $request->validate(array_merge([
            'title' => ['required', 'string', 'max:180'],
            'slug' => ['nullable', 'string', 'max:120'],
            'template' => ['required', 'string', Rule::in(array_keys(Page::TEMPLATES))],
            'eyebrow' => ['nullable', 'string', 'max:120'],
            'lead' => ['nullable', 'string', 'max:1000'],
            'image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,gif,bmp,tif,tiff,svg,ico,svgz,avif,heic,heif', 'max:4096'],
            'content' => ['nullable', 'string', 'max:200000'],
            'menu_group' => ['required', 'string', Rule::in(array_keys(Page::MENU_GROUPS))],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ], $this->seoRules()));

        $slugBase = \Illuminate\Support\Str::slug($data['slug'] ?: $data['title']);
        if (in_array($slugBase, Page::RESERVED_SLUGS, true)) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'slug' => "The URL /{$slugBase} is already used by the website. Choose another slug.",
            ]);
        }

        $data['slug'] = $this->uniqueSlug(Page::class, $data['slug'] ?: $data['title'], $page->id);
        $data['image'] = $this->storeImage($request, 'image', 'pages', $page->exists ? $page : null);
        $data['content'] = $this->sanitizeRichText($data['content'] ?? null);
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] ??= 0;
        // The form only shows the structured fields of the saved template. When the template is
        // new or changed, start from that template's default content so the page is never blank.
        $data['sections'] = ($page->exists && $page->template === $data['template'])
            ? $this->extractSections($request, $data['template'], $page->sections ?? [])
            : Page::defaultSectionsFor($data['template']);

        return $data;
    }

    /** Extract clean structured sections for the selected page template. */
    private function extractSections(Request $request, string $template, array $existing): array
    {
        $s = $request->input('sec', []);
        if (! is_array($s)) {
            $s = [];
        }

        return match ($template) {
            'our-vision' => [
                'story_kicker' => trim((string) ($s['story_kicker'] ?? '')),
                'story_heading' => trim((string) ($s['story_heading'] ?? '')),
                'story_paragraphs' => $this->lines($s['story_paragraphs'] ?? ''),
                'quote' => trim((string) ($s['quote'] ?? '')),
                'badge_text' => trim((string) ($s['badge_text'] ?? '')),
                'story_image' => $this->storeSectionImage($request, 'story_image', $existing['story_image'] ?? null),
                'pillars_kicker' => trim((string) ($s['pillars_kicker'] ?? '')),
                'pillars_heading' => trim((string) ($s['pillars_heading'] ?? '')),
                'pillars_lead' => trim((string) ($s['pillars_lead'] ?? '')),
                'pillars' => $this->cleanCards($s['pillars'] ?? [], ['icon', 'title', 'text'], 'fa-compass'),
                'cta_kicker' => trim((string) ($s['cta_kicker'] ?? '')),
                'cta_heading' => trim((string) ($s['cta_heading'] ?? '')),
                'cta_text' => trim((string) ($s['cta_text'] ?? '')),
            ],

            'legal-documents' => [
                'highlights' => $this->cleanCards($s['highlights'] ?? [], ['icon', 'title', 'text'], 'fa-certificate'),
                'docs_kicker' => trim((string) ($s['docs_kicker'] ?? '')),
                'docs_heading' => trim((string) ($s['docs_heading'] ?? '')),
                'docs_lead' => trim((string) ($s['docs_lead'] ?? '')),
                'documents' => $this->extractDocuments($request, $s['documents'] ?? []),
                'cta_kicker' => trim((string) ($s['cta_kicker'] ?? '')),
                'cta_heading' => trim((string) ($s['cta_heading'] ?? '')),
                'cta_text' => trim((string) ($s['cta_text'] ?? '')),
            ],

            'why-jaunt-nepal' => [
                'promises' => $this->cleanCards($s['promises'] ?? [], ['icon', 'title', 'text'], 'fa-check'),
                'reasons_kicker' => trim((string) ($s['reasons_kicker'] ?? '')),
                'reasons_heading' => trim((string) ($s['reasons_heading'] ?? '')),
                'reasons_lead' => trim((string) ($s['reasons_lead'] ?? '')),
                'reasons' => $this->cleanCards($s['reasons'] ?? [], ['icon', 'title', 'text'], 'fa-star'),
                'compare_heading' => trim((string) ($s['compare_heading'] ?? '')),
                'our_way' => $this->lines($s['our_way'] ?? ''),
                'other_way' => $this->lines($s['other_way'] ?? ''),
                'cta_kicker' => trim((string) ($s['cta_kicker'] ?? '')),
                'cta_heading' => trim((string) ($s['cta_heading'] ?? '')),
                'cta_text' => trim((string) ($s['cta_text'] ?? '')),
            ],

            'responsible-travel' => [
                'pillars_kicker' => trim((string) ($s['pillars_kicker'] ?? '')),
                'pillars_heading' => trim((string) ($s['pillars_heading'] ?? '')),
                'pillars_lead' => trim((string) ($s['pillars_lead'] ?? '')),
                'pillars' => collect($s['pillars'] ?? [])
                    ->filter(fn ($row) => is_array($row) && trim((string) ($row['title'] ?? '')) !== '')
                    ->map(fn ($row) => [
                        'icon' => trim((string) ($row['icon'] ?? 'fa-leaf')) ?: 'fa-leaf',
                        'title' => trim((string) $row['title']),
                        'items' => $this->lines($row['items'] ?? ''),
                    ])
                    ->values()
                    ->all(),
                'etiquette_kicker' => trim((string) ($s['etiquette_kicker'] ?? '')),
                'etiquette_heading' => trim((string) ($s['etiquette_heading'] ?? '')),
                'etiquette_lead' => trim((string) ($s['etiquette_lead'] ?? '')),
                'etiquette' => $this->cleanCards($s['etiquette'] ?? [], ['icon', 'title', 'text'], 'fa-leaf'),
                'cta_kicker' => trim((string) ($s['cta_kicker'] ?? '')),
                'cta_heading' => trim((string) ($s['cta_heading'] ?? '')),
                'cta_text' => trim((string) ($s['cta_text'] ?? '')),
            ],

            'terms-and-conditions' => [
                'highlights' => $this->cleanCards($s['highlights'] ?? [], ['icon', 'title', 'text'], 'fa-file-signature'),
                'clauses' => collect($s['clauses'] ?? [])
                    ->filter(fn ($row) => is_array($row) && trim((string) ($row['title'] ?? '')) !== '')
                    ->map(fn ($row) => [
                        'title' => trim((string) $row['title']),
                        'body' => trim((string) ($row['body'] ?? '')),
                    ])
                    ->values()
                    ->all(),
                'cta_kicker' => trim((string) ($s['cta_kicker'] ?? '')),
                'cta_heading' => trim((string) ($s['cta_heading'] ?? '')),
                'cta_text' => trim((string) ($s['cta_text'] ?? '')),
            ],

            'payment-procedure' => [
                'steps_kicker' => trim((string) ($s['steps_kicker'] ?? '')),
                'steps_heading' => trim((string) ($s['steps_heading'] ?? '')),
                'steps_lead' => trim((string) ($s['steps_lead'] ?? '')),
                'steps' => collect($s['steps'] ?? [])
                    ->filter(fn ($row) => is_array($row) && trim((string) ($row['title'] ?? '')) !== '')
                    ->map(fn ($row) => [
                        'title' => trim((string) $row['title']),
                        'text' => trim((string) ($row['text'] ?? '')),
                    ])
                    ->values()
                    ->all(),
                'methods_kicker' => trim((string) ($s['methods_kicker'] ?? '')),
                'methods_heading' => trim((string) ($s['methods_heading'] ?? '')),
                'methods_lead' => trim((string) ($s['methods_lead'] ?? '')),
                'methods' => $this->cleanCards($s['methods'] ?? [], ['icon', 'badge', 'title', 'text'], 'fa-credit-card'),
                'good_to_know' => $this->lines($s['good_to_know'] ?? ''),
                'refunds_heading' => trim((string) ($s['refunds_heading'] ?? '')),
                'refunds_text' => trim((string) ($s['refunds_text'] ?? '')),
            ],

            'privacy-policy' => [
                'commitments' => $this->cleanCards($s['commitments'] ?? [], ['icon', 'title', 'text'], 'fa-user-lock'),
                'policy_sections' => collect($s['policy_sections'] ?? [])
                    ->filter(fn ($row) => is_array($row) && trim((string) ($row['title'] ?? '')) !== '')
                    ->map(fn ($row) => [
                        'title' => trim((string) $row['title']),
                        'body' => trim((string) ($row['body'] ?? '')),
                        'list' => $this->lines($row['list'] ?? ''),
                    ])
                    ->values()
                    ->all(),
                'cta_kicker' => trim((string) ($s['cta_kicker'] ?? '')),
                'cta_heading' => trim((string) ($s['cta_heading'] ?? '')),
                'cta_text' => trim((string) ($s['cta_text'] ?? '')),
            ],

            'reviews' => [
                'summary_kicker' => trim((string) ($s['summary_kicker'] ?? '')),
                'summary_heading' => trim((string) ($s['summary_heading'] ?? '')),
                'summary_text' => trim((string) ($s['summary_text'] ?? '')),
                'trust_points' => $this->cleanCards($s['trust_points'] ?? [], ['icon', 'title', 'text'], 'fa-user-check'),
                'list_heading' => trim((string) ($s['list_heading'] ?? '')),
                'form_kicker' => trim((string) ($s['form_kicker'] ?? '')),
                'form_heading' => trim((string) ($s['form_heading'] ?? '')),
                'form_text' => trim((string) ($s['form_text'] ?? '')),
                'thanks_heading' => trim((string) ($s['thanks_heading'] ?? '')),
                'thanks_text' => trim((string) ($s['thanks_text'] ?? '')),
                'cta_kicker' => trim((string) ($s['cta_kicker'] ?? '')),
                'cta_heading' => trim((string) ($s['cta_heading'] ?? '')),
                'cta_text' => trim((string) ($s['cta_text'] ?? '')),
            ],

            default => [],
        };
    }

    private function cleanCards(array $rows, array $keys, string $defaultIcon): array
    {
        return collect($rows)
            ->filter(fn ($row) => is_array($row) && trim((string) ($row['title'] ?? '')) !== '')
            ->map(function ($row) use ($keys, $defaultIcon) {
                $clean = [];
                foreach ($keys as $key) {
                    $val = trim((string) ($row[$key] ?? ''));
                    if ($key === 'icon' && $val === '') {
                        $val = $defaultIcon;
                    }
                    $clean[$key] = $val;
                }

                return $clean;
            })
            ->values()
            ->all();
    }

    private function extractDocuments(Request $request, array $rows): array
    {
        $uploadedFiles = $request->file('doc_files', []);
        $result = [];

        foreach ($rows as $index => $row) {
            if (! is_array($row) || trim((string) ($row['title'] ?? '')) === '') {
                continue;
            }

            $filePath = trim((string) ($row['existing_file'] ?? '')) ?: null;

            if (! empty($row['remove_file']) && $filePath) {
                Page::deleteUploadedImage($filePath);
                $filePath = null;
            }

            if (isset($uploadedFiles[$index]) && $uploadedFiles[$index]->isValid()) {
                $request->validate([
                    "doc_files.{$index}" => ['file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:8192'],
                ]);
                if ($filePath) {
                    Page::deleteUploadedImage($filePath);
                }
                $filePath = $uploadedFiles[$index]->store('pages/documents', 'public');
            }

            $result[] = [
                'tag' => trim((string) ($row['tag'] ?? '')),
                'icon' => trim((string) ($row['icon'] ?? 'fa-file-contract')) ?: 'fa-file-contract',
                'title' => trim((string) $row['title']),
                'note' => trim((string) ($row['note'] ?? '')),
                'file' => $filePath,
            ];
        }

        return $result;
    }

    private function storeSectionImage(Request $request, string $field, ?string $current): ?string
    {
        if ($request->boolean("remove_{$field}") && $current) {
            Page::deleteUploadedImage($current);
            $current = null;
        }

        if ($request->hasFile($field)) {
            $request->validate([
                $field => ['file', 'mimes:jpg,jpeg,png,webp,gif,avif', 'max:4096'],
            ]);
            if ($current) {
                Page::deleteUploadedImage($current);
            }

            return $request->file($field)->store('pages', 'public');
        }

        return $current;
    }

    private function deleteSectionFiles(array $sections): void
    {
        if (! empty($sections['story_image'])) {
            Page::deleteUploadedImage($sections['story_image']);
        }
        foreach ($sections['documents'] ?? [] as $doc) {
            if (! empty($doc['file'])) {
                Storage::disk('public')->delete($doc['file']);
            }
        }
    }
}
