@extends('admin.layout')
@section('title', $destination->exists ? 'Edit destination' : 'Add destination')

@section('content')
<x-admin.form-page :action="$destination->exists ? route('admin.destinations.update', $destination) : route('admin.destinations.store')" :model="$destination" :back="route('admin.destinations.index')" files>
    <x-admin.field name="name" label="Name" :value="$destination->name" required col="col-md-5" />
    <x-admin.field name="slug" label="Slug" :value="$destination->slug" col="col-md-4" help="Used in links, e.g. nepal" />
    <x-admin.field name="sort_order" label="Order" type="number" min="0" :value="$destination->sort_order" col="col-md-3" />
    <x-admin.field name="tagline" label="Tagline" :value="$destination->tagline" />
    <x-admin.field name="text" label="Description" type="textarea" rows="10" :value="$destination->text" data-rich-editor />
    <x-admin.field name="highlights" label="Highlights" type="textarea" rows="4" :value="implode(PHP_EOL, $destination->highlights ?? [])" help="One per line." />
    <x-admin.image name="image" label="Image" :url="$destination->image_url" col="col-md-6" />
    <x-admin.seo-fields :model="$destination" />
</x-admin.form-page>
@endsection
