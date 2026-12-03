@extends('admin.layout')
@section('title', 'Trekking regions')

@section('content')
<div class="panel">
    <div class="panel-head">
        <span class="text-secondary small">Manage regions used by treks and the Trekking navigation.</span>
        <a href="{{ route('admin.regions.create') }}" class="btn btn-brand btn-sm"><i class="fa-solid fa-plus me-1"></i>Add region</a>
    </div>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Name</th><th>Slug</th><th>Description</th><th>Treks</th><th>Order</th><th></th></tr></thead>
            <tbody>
            @forelse ($regions as $region)
                <tr>
                    <td class="fw-semibold">{{ $region->name }}</td>
                    <td>{{ $region->slug }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($region->description, 90) }}</td>
                    <td>{{ $region->treks_count }}</td>
                    <td>{{ $region->sort_order }}</td>
                    <td><x-admin.actions :edit="route('admin.regions.edit', $region)" :delete="route('admin.regions.destroy', $region)" confirm="Delete this region? It must not be assigned to any treks." /></td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-secondary py-4">No regions yet. Add a region before creating or editing a trek.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
