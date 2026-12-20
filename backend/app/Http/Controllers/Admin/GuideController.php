<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesForms;
use App\Http\Controllers\Admin\Concerns\ProvidesSeoFields;
use App\Http\Controllers\Admin\Concerns\SanitizesRichText;
use App\Http\Controllers\Controller;
use App\Models\Guide;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GuideController extends Controller
{
    use HandlesForms, ProvidesSeoFields, SanitizesRichText;

    public function index(): View
    {
        return view('admin.guides.index', ['guides' => Guide::orderBy('sort_order')->get()]);
    }

    public function create(): View
    {
        return view('admin.guides.form', ['guide' => new Guide]);
    }

    public function store(Request $request): RedirectResponse
    {
        $guide = new Guide;
        $guide->fill($this->validated($request, $guide))->save();

        return redirect()->route('admin.guides.index')->with('success', 'Guide added.');
    }

    public function edit(Guide $guide): View
    {
        return view('admin.guides.form', compact('guide'));
    }

    public function update(Request $request, Guide $guide): RedirectResponse
    {
        $guide->update($this->validated($request, $guide));

        return redirect()->route('admin.guides.index')->with('success', 'Guide updated.');
    }

    public function destroy(Guide $guide): RedirectResponse
    {
        Guide::deleteUploadedImage($guide->photo);
        $guide->delete();

        return back()->with('success', 'Guide removed.');
    }

    private function validated(Request $request, Guide $guide): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'role' => ['required', 'string', 'max:255'],
            'years' => ['required', 'integer', 'min:0', 'max:60'],
            'langs' => ['nullable', 'string', 'max:255'],
            'focus' => ['nullable', 'string', 'max:255'],
            'bio' => ['nullable', 'string', 'max:100000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'photo' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,gif,bmp,tif,tiff,svg,ico,svgz,avif,heic,heif', 'max:4096'],
            ...$this->seoRules(),
        ]);
        $data['sort_order'] ??= 0;
        $data['photo'] = $this->storeImage($request, 'photo', 'guides', $guide->exists ? $guide : null);
        $data['bio'] = $this->sanitizeRichText($data['bio'] ?? null);

        return $data;
    }
}
