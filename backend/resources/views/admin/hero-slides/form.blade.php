@extends('admin.layout')
@section('title', $slide->exists ? 'Edit hero slide' : 'Add hero slide')

@section('content')
<x-admin.form-page :action="$slide->exists ? route('admin.hero-slides.update', $slide) : route('admin.hero-slides.store')" :model="$slide" :back="route('admin.hero-slides.index')" files>
    <x-admin.field name="title" label="Hero title" :value="$slide->title" required col="col-md-8" />
    <x-admin.field name="sort_order" label="Order" type="number" min="0" :value="$slide->sort_order" col="col-md-4" />
    <x-admin.field name="badge" label="Top badge text" :value="$slide->badge" help="e.g. Everest Base Camp · 5,364 m" />
    <x-admin.field name="subtitle" label="Subtitle / description" type="textarea" rows="3" :value="$slide->subtitle" />
    <x-admin.field name="button_text" label="Primary button text" :value="$slide->button_text" col="col-md-6" help="e.g. Explore this trek" />
    <x-admin.field name="button_url" label="Primary button link" :value="$slide->button_url" col="col-md-6" help="e.g. /trekking" />
    <x-admin.field name="secondary_button_text" label="Secondary button text" :value="$slide->secondary_button_text" col="col-md-6" help="e.g. Customize my trip" />
    <x-admin.field name="secondary_button_url" label="Secondary button link" :value="$slide->secondary_button_url" col="col-md-6" help="e.g. /customize-trip" />
    <x-admin.image name="image" label="Background image" :url="$slide->image_url" col="col-md-6" />
    <div class="col-md-6 d-flex align-items-center">
        <div class="form-check form-switch mt-3">
            <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" @checked(old('is_active', $slide->is_active ?? true))>
            <label class="form-check-label fw-semibold" for="is_active">Show on home page</label>
        </div>
    </div>
</x-admin.form-page>
@endsection
