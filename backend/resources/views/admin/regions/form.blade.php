@extends('admin.layout')
@section('title', $region->exists ? 'Edit region' : 'Add region')

@section('content')
<x-admin.form-page :action="$region->exists ? route('admin.regions.update', $region) : route('admin.regions.store')" :model="$region" :back="route('admin.regions.index')" :files="true">
    <x-admin.field name="name" label="Region name" :value="$region->name" required col="col-md-6" placeholder="e.g. Everest" />
    <x-admin.field name="slug" label="URL slug" :value="$region->slug" col="col-md-4" help="Leave empty to generate from the region name." />
    <x-admin.field name="sort_order" label="Display order" type="number" min="0" :value="$region->sort_order ?? 0" col="col-md-2" />
    <x-admin.field name="description" label="Short description" type="textarea" rows="3" :value="$region->description" help="A concise summary for region cards and previews." />
    <x-admin.image name="image" label="Region guide background image" :url="$region->image_url" col="col-12" />
    <x-admin.field name="content" label="Region guide content" type="textarea" rows="18" :value="$region->content" data-rich-editor col="col-12" help="Write the full guide with headings, lists, tables and links. To add an image, choose Insert/edit image, then use the Upload tab—no image URL is needed." />
</x-admin.form-page>
@endsection
