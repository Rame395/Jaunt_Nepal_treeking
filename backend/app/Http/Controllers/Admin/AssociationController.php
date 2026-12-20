<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesForms;
use App\Http\Controllers\Controller;
use App\Models\Association;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AssociationController extends Controller
{
    use HandlesForms;

    public function index(): View
    {
        return view('admin.associations.index', [
            'associations' => Association::orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.associations.form', [
            'association' => new Association(['is_active' => true, 'sort_order' => 0]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $association = new Association;
        $association->fill($this->validated($request, $association))->save();

        return redirect()->route('admin.associations.index')->with('success', 'Association created.');
    }

    public function edit(Association $association): View
    {
        return view('admin.associations.form', compact('association'));
    }

    public function update(Request $request, Association $association): RedirectResponse
    {
        $association->update($this->validated($request, $association));

        return redirect()->route('admin.associations.index')->with('success', 'Association updated.');
    }

    public function destroy(Association $association): RedirectResponse
    {
        Association::deleteUploadedImage($association->image);
        $association->delete();

        return back()->with('success', 'Association deleted.');
    }

    private function validated(Request $request, Association $association): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:180', Rule::unique('associations', 'name')->ignore($association->id)],
            'abbreviation' => ['nullable', 'string', 'max:30'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,gif,bmp,tif,tiff,svg,ico,svgz,avif,heic,heif', 'max:4096'],
        ]);

        $data['sort_order'] ??= 0;
        $data['is_active'] = $request->boolean('is_active');
        $data['image'] = $this->storeImage($request, 'image', 'associations', $association->exists ? $association : null);

        return $data;
    }
}
