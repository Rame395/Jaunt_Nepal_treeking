@extends('admin.layout')
@section('title', $category->exists ? 'Edit category' : 'Add category')

@section('content')
<x-admin.form-page
    :action="$category->exists ? route('admin.categories.update', $category) : route('admin.categories.store')"
    :model="$category"
    :back="route('admin.categories.index')"
    :files="true"
>
    <x-admin.field name="name" label="Category name" :value="$category->name" required col="col-md-5" />
    <x-admin.field name="slug" label="URL slug" :value="$category->slug" col="col-md-4" help="Used in /categories/{slug}, e.g. trekking" />
    <x-admin.field name="sort_order" label="Display order" type="number" min="0" :value="$category->sort_order ?? 0" col="col-md-3" />

    <x-admin.field name="badge" label="Card badge" :value="$category->badge" col="col-md-4" placeholder="e.g. 4+ Routes" />
    <x-admin.field name="duration_label" label="Duration / subtitle pill" :value="$category->duration_label" col="col-md-4" placeholder="e.g. 5–18 Days" />
    <x-admin.field name="cta_label" label="Button text" :value="$category->cta_label" col="col-md-4" placeholder="e.g. Explore Routes" />

    <x-admin.field name="summary_line" label="Card hover summary" :value="$category->summary_line" col="col-md-8" placeholder="e.g. Routes: 4+ Treks · Duration: 5–18 Days · Max Alt.: 5,545 m" />
    <x-admin.field name="eyebrow" label="Page hero eyebrow" :value="$category->eyebrow" col="col-md-4" placeholder="e.g. EXPLORE BY CATEGORY" />

    <x-admin.field name="description" label="Category intro (hero text)" type="textarea" rows="3" :value="$category->description" />
    <x-admin.field name="content" label="Category guide (optional rich text)" type="textarea" rows="10" :value="$category->content" data-rich-editor />

    <x-admin.image name="image" label="Category image" :url="$category->image_url" col="col-md-6" />
    <div class="col-md-6 d-flex align-items-center">
        <div class="form-check form-switch mt-3">
            <input
                class="form-check-input"
                type="checkbox"
                name="is_active"
                id="is_active"
                value="1"
                @checked(old('is_active', $category->is_active ?? true))
            >
            <label class="form-check-label fw-semibold" for="is_active">Show on website</label>
        </div>
    </div>

    <x-admin.seo-fields :model="$category" />
</x-admin.form-page>
@endsection
