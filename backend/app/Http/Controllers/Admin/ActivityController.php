<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesForms;
use App\Http\Controllers\Admin\Concerns\ProvidesSeoFields;
use App\Http\Controllers\Admin\Concerns\SanitizesRichText;
use App\Http\Controllers\Controller;
use App\Models\Activity;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityController extends Controller
{
    use HandlesForms, ProvidesSeoFields, SanitizesRichText;

    public function index(): View
    {
        return view('admin.activities.index', ['activities' => Activity::orderBy('sort_order')->get()]);
    }

    public function create(): View
    {
        return view('admin.activities.form', ['activity' => new Activity(['icon' => 'fa-person-hiking'])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $activity = new Activity;
        $activity->fill($this->validated($request, $activity))->save();

        return redirect()->route('admin.activities.index')->with('success', 'Activity created.');
    }

    public function edit(Activity $activity): View
    {
        return view('admin.activities.form', compact('activity'));
    }

    public function update(Request $request, Activity $activity): RedirectResponse
    {
        $activity->update($this->validated($request, $activity));

        return redirect()->route('admin.activities.index')->with('success', 'Activity updated.');
    }

    public function destroy(Activity $activity): RedirectResponse
    {
        $activity->delete();

        return back()->with('success', 'Activity deleted.');
    }

    private function validated(Request $request, Activity $activity): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'icon' => ['required', 'string', 'max:60'],
            'meta' => ['nullable', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'text' => ['nullable', 'string', 'max:100000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            ...$this->seoRules(),
        ]);
        $data['slug'] = $this->uniqueSlug(Activity::class, $data['name'], $activity->id);
        $data['sort_order'] ??= 0;
        $data['text'] = $this->sanitizeRichText($data['text'] ?? null);

        return $data;
    }
}
