<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesForms;
use App\Http\Controllers\Admin\Concerns\SanitizesRichText;
use App\Http\Controllers\Controller;
use App\Models\Region;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RegionController extends Controller
{
    use HandlesForms, SanitizesRichText;

    public function index(): View
    {
        return view('admin.regions.index', [
            'regions' => Region::withCount('treks')->orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.regions.form', ['region' => new Region]);
    }

    public function store(Request $request): RedirectResponse
    {
        $region = new Region;
        $region->fill($this->validated($request, $region))->save();

        return redirect()->route('admin.regions.index')->with('success', 'Region created.');
    }

    public function edit(Region $region): View
    {
        return view('admin.regions.form', compact('region'));
    }

    public function update(Request $request, Region $region): RedirectResponse
    {
        $data = $this->validated($request, $region);
        DB::transaction(function () use ($region, $data): void {
            $region->fill($data)->save();
            $region->treks()->update(['region' => $region->name]);
        });

        return redirect()->route('admin.regions.index')->with('success', 'Region updated.');
    }

    public function destroy(Region $region): RedirectResponse
    {
        if ($region->treks()->exists()) {
            return back()->with('error', 'This region is assigned to treks. Reassign those treks before deleting it.');
        }

        Region::deleteUploadedImage($region->image);
        $region->delete();

        return back()->with('success', 'Region deleted.');
    }

    private function validated(Request $request, Region $region): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('regions', 'name')->ignore($region->id)],
            'slug' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:2000'],
            'content' => ['nullable', 'string', 'max:200000'],
            'image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,gif,bmp,tif,tiff,svg,ico,svgz,avif,heic,heif', 'max:4096'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['slug'] = $this->uniqueSlug(Region::class, $data['slug'] ?: $data['name'], $region->id);
        $data['content'] = $this->sanitizeRichText($data['content'] ?? null);
        $data['image'] = $this->storeImage($request, 'image', 'regions', $region->exists ? $region : null);
        $data['sort_order'] ??= 0;

        return $data;
    }
}
