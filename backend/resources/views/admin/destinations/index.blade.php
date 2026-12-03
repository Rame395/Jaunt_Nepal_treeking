@extends('admin.layout')
@section('title', 'Destinations')

@section('content')
<div class="panel">
    <div class="panel-head">
        <span class="text-secondary small">Countries shown on the Destinations page.</span>
        <a href="{{ route('admin.destinations.create') }}" class="btn btn-brand btn-sm"><i class="fa-solid fa-plus me-1"></i>Add destination</a>
    </div>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th></th><th>Name</th><th>Tagline</th><th>Highlights</th><th></th></tr></thead>
            <tbody>
            @forelse ($destinations as $d)
                <tr>
                    <td><img src="{{ $d->image_url }}" class="thumb" alt=""></td>
                    <td class="fw-semibold">{{ $d->name }}<div class="small text-secondary fw-normal">#{{ $d->slug }}</div></td>
                    <td>{{ $d->tagline }}</td>
                    <td>{{ count($d->highlights ?? []) }}</td>
                    <td><x-admin.actions :edit="route('admin.destinations.edit', $d)" :delete="route('admin.destinations.destroy', $d)" /></td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-secondary py-4">No destinations yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
