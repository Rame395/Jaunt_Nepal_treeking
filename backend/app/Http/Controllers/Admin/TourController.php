<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesForms;
use App\Http\Controllers\Admin\Concerns\ProvidesSeoFields;
use App\Http\Controllers\Admin\Concerns\SanitizesRichText;
use App\Http\Controllers\Controller;
use App\Models\Tour;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TourController extends Controller
{
    use HandlesForms, ProvidesSeoFields, SanitizesRichText;

    public function index(): View
    {
        return view('admin.tours.index', ['tours' => Tour::orderBy('id')->paginate(15)]);
    }

    public function create(): View
    {
        return view('admin.tours.form', ['tour' => new Tour(['is_active' => true])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $tour = new Tour;
        $tour->fill($this->validated($request, $tour))->save();

        return redirect()->route('admin.tours.index')->with('success', 'Tour created.');
    }

    public function edit(Tour $tour): View
    {
        return view('admin.tours.form', compact('tour'));
    }

    public function update(Request $request, Tour $tour): RedirectResponse
    {
        $tour->update($this->validated($request, $tour));

        return redirect()->route('admin.tours.index')->with('success', 'Tour updated.');
    }

    public function destroy(Tour $tour): RedirectResponse
    {
        Tour::deleteUploadedImage($tour->image);
        $tour->delete();

        return back()->with('success', 'Tour deleted.');
    }

    private function validated(Request $request, Tour $tour): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'days' => ['required', 'integer', 'min:1', 'max:60'],
            'level' => ['required', 'string', 'max:50'],
            'place' => ['required', 'string', 'max:100'],
            'price' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string', 'max:100000'],
            'image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,gif,bmp,tif,tiff,svg,ico,svgz,avif,heic,heif', 'max:4096'],
            ...$this->seoRules(),
        ]);
        $data['slug'] = $this->uniqueSlug(Tour::class, $data['name'], $tour->id);
        $data['image'] = $this->storeImage($request, 'image', 'tours', $tour->exists ? $tour : null);
        $data['is_active'] = $request->boolean('is_active');
        $data['description'] = $this->sanitizeRichText($data['description'] ?? null);

        return $data;
    }
}
