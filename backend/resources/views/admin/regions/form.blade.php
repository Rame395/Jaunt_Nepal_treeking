@extends('admin.layout')
@section('title', $region->exists ? 'Edit region' : 'Add region')

@section('content')
<x-admin.form-page :action="$region->exists ? route('admin.regions.update', $region) : route('admin.regions.store')" :model="$region" :back="route('admin.regions.index')">
    <x-admin.field name="name" label="Region name" :value="$region->name" required col="col-md-6" placeholder="e.g. Everest" />
    <x-admin.field name="slug" label="URL slug" :value="$region->slug" col="col-md-4" help="Leave empty to generate from the region name." />
    <x-admin.field name="sort_order" label="Display order" type="number" min="0" :value="$region->sort_order ?? 0" col="col-md-2" />
    <x-admin.field name="description" label="Description" type="textarea" rows="4" :value="$region->description" help="Optional description for admin reference." />
</x-admin.form-page>
@endsection
