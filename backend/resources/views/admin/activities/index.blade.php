@extends('admin.layout')
@section('title', 'Activities')

@section('content')
<div class="panel">
    <div class="panel-head">
        <span class="text-secondary small">Shown on the Activities page and home page, in this order.</span>
        <a href="{{ route('admin.activities.create') }}" class="btn btn-brand btn-sm"><i class="fa-solid fa-plus me-1"></i>Add activity</a>
    </div>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>#</th><th>Activity</th><th>Details</th><th>From</th><th></th></tr></thead>
            <tbody>
            @forelse ($activities as $a)
                <tr>
                    <td>{{ $a->sort_order }}</td>
                    <td class="fw-semibold"><i class="fa-solid {{ $a->icon }} text-primary me-2"></i>{{ $a->name }}</td>
                    <td class="text-secondary small">{{ $a->meta }}</td>
                    <td>${{ number_format($a->price) }}</td>
                    <td><x-admin.actions :edit="route('admin.activities.edit', $a)" :delete="route('admin.activities.destroy', $a)" /></td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-secondary py-4">No activities yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
