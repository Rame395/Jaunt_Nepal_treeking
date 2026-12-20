<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesForms;
use App\Http\Controllers\Admin\Concerns\ProvidesSeoFields;
use App\Http\Controllers\Admin\Concerns\SanitizesRichText;
use App\Http\Controllers\Controller;
use App\Models\Destination;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DestinationController extends Controller
{
    use HandlesForms, ProvidesSeoFields, SanitizesRichText;

    public function index(): View
    {
        return view('admin.destinations.index', ['destinations' => Destination::orderBy('sort_order')->get()]);
    }

    public function create(): View
    {
        return view('admin.destinations.form', ['destination' => new Destination]);
    }

    public function store(Request $request): RedirectResponse
    {
        $destination = new Destination;
        $destination->fill($this->validated($request, $destination))->save();

        return redirect()->route('admin.destinations.index')->with('success', 'Destination created.');
    }

    public function edit(Destination $destination): View
    {
        return view('admin.destinations.form', compact('destination'));
    }

    public function update(Request $request, Destination $destination): RedirectResponse
    {
        $destination->update($this->validated($request, $destination));

        return redirect()->route('admin.destinations.index')->with('success', 'Destination updated.');
    }

    public function destroy(Destination $destination): RedirectResponse
    {
        Destination::deleteUploadedImage($destination->image);
        $destination->delete();

        return back()->with('success', 'Destination deleted.');
    }

    private function validated(Request $request, Destination $destination): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:100'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'text' => ['nullable', 'string', 'max:3000'],
            'highlights' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,gif,bmp,tif,tiff,svg,ico,svgz,avif,heic,heif', 'max:4096'],
            ...$this->seoRules(),
        ]);
        $data['slug'] = $this->uniqueSlug(Destination::class, $data['slug'] ?: $data['name'], $destination->id);
        $data['highlights'] = $this->lines($data['highlights'] ?? '');
        $data['sort_order'] ??= 0;
        $data['image'] = $this->storeImage($request, 'image', 'destinations', $destination->exists ? $destination : null);
        $data['text'] = $this->sanitizeRichText($data['text'] ?? null);

        return $data;
    }
}
