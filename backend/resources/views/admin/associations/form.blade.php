@extends('admin.layout')
@section('title', $association->exists ? 'Edit association' : 'Add association')

@section('content')
<x-admin.form-page
    :action="$association->exists ? route('admin.associations.update', $association) : route('admin.associations.store')"
    :model="$association"
    :back="route('admin.associations.index')"
    :files="true"
>
    <x-admin.field name="name" label="Organization name" :value="$association->name" required col="col-md-6" />
    <x-admin.field
        name="abbreviation"
        label="Text fallback"
        :value="$association->abbreviation"
        col="col-md-3"
        help="Shown when no logo is uploaded."
    />
    <x-admin.field name="sort_order" label="Display order" type="number" min="0" :value="$association->sort_order ?? 0" col="col-md-3" />
    <x-admin.image name="image" label="Organization logo" :url="$association->image_url" col="col-md-6" />
    <div class="col-md-6 d-flex align-items-center">
        <div class="form-check form-switch mt-3">
            <input
                class="form-check-input"
                type="checkbox"
                name="is_active"
                id="is_active"
                value="1"
                @checked(old('is_active', $association->is_active ?? true))
            >
            <label class="form-check-label fw-semibold" for="is_active">Show on homepage</label>
        </div>
    </div>
</x-admin.form-page>
@endsection
