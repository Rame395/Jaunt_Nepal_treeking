@extends('admin.layout')
@section('title', $activity->exists ? 'Edit activity' : 'Add activity')
@section('content')
<x-admin.form-page :action="$activity->exists ? route('admin.activities.update', $activity) : route('admin.activities.store')" :model="$activity" :back="route('admin.activities.index')">
    <x-admin.field name="name" label="Name" :value="$activity->name" required col="col-md-6" />
    <x-admin.field name="icon" label="Font Awesome icon" :value="$activity->icon" required col="col-md-3" help="e.g. fa-water, fa-paw, fa-helicopter" />
    <x-admin.field name="sort_order" label="Order" type="number" min="0" :value="$activity->sort_order" col="col-md-3" />
    <x-admin.field name="meta" label="Short details" :value="$activity->meta" col="col-md-8" placeholder="1–3 days · Easy to moderate" />
    <x-admin.field name="price" label="From price (USD)" type="number" step="0.01" min="0" :value="$activity->price" required col="col-md-4" />
    <x-admin.field name="text" label="Description" type="textarea" rows="12" :value="$activity->text"
            data-rich-editor
            help="Add formatted text, tables, links, or images by URL. Use the HTML button to edit the source." />
    <x-admin.seo-fields :model="$activity" />
</x-admin.form-page>
@endsection