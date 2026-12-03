@extends('admin.layout')
@section('title', $tour->exists ? 'Edit tour' : 'Add tour')

@section('content')
<x-admin.form-page :action="$tour->exists ? route('admin.tours.update', $tour) : route('admin.tours.store')" :model="$tour" :back="route('admin.tours.index')" files>
    <x-admin.field name="name" label="Tour name" :value="$tour->name" required col="col-md-8" />
    <x-admin.field name="place" label="Place" :value="$tour->place" required col="col-md-4" placeholder="e.g. Pokhara" />
    <x-admin.field name="days" label="Days" type="number" min="1" :value="$tour->days" required col="col-md-4" />
    <x-admin.field name="level" label="Level" :value="$tour->level" required col="col-md-4" placeholder="Easy" />
    <x-admin.field name="price" label="Price per person (USD)" type="number" step="0.01" min="0" :value="$tour->price" required col="col-md-4" />
    <x-admin.field name="description" label="Description" type="textarea" rows="12" :value="$tour->description" data-rich-editor
        help="Add formatted text, tables, links, or images by URL. Use the HTML button to edit the source." />
    <x-admin.image name="image" label="Image" :url="$tour->image_url" col="col-md-6" />
    <div class="col-md-6"><x-admin.field name="is_active" label="Show on website" type="checkbox" :value="$tour->is_active" /></div>
    <x-admin.seo-fields :model="$tour" />
</x-admin.form-page>
@endsection
