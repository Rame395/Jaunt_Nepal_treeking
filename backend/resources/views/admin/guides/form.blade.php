@extends('admin.layout')
@section('title', $guide->exists ? 'Edit guide' : 'Add guide')

@section('content')
<x-admin.form-page :action="$guide->exists ? route('admin.guides.update', $guide) : route('admin.guides.store')" :model="$guide" :back="route('admin.guides.index')" files>
    <x-admin.field name="name" label="Full name" :value="$guide->name" required col="col-md-6" />
    <x-admin.field name="role" label="Role" :value="$guide->role" required col="col-md-6" placeholder="Senior Trekking Guide" />
    <x-admin.field name="years" label="Years guiding" type="number" min="0" :value="$guide->years" required col="col-md-3" />
    <x-admin.field name="langs" label="Languages" :value="$guide->langs" col="col-md-6" />
    <x-admin.field name="sort_order" label="Order" type="number" min="0" :value="$guide->sort_order" col="col-md-3" />
    <x-admin.field name="focus" label="Speciality / regions" :value="$guide->focus" />
    <x-admin.field name="bio" label="Guide biography" type="textarea" rows="10" :value="$guide->bio" data-rich-editor />
    <x-admin.image name="photo" label="Photo (optional)" :url="$guide->photo_url" col="col-md-6" />
    <x-admin.seo-fields :model="$guide" />
</x-admin.form-page>
@endsection
