@extends('admin.layout')
@section('title', 'Associations')

@section('content')
<div class="panel">
    <div class="panel-head">
        <span class="text-secondary small">Manage the organizations and logos shown in the homepage association section.</span>
        <a href="{{ route('admin.associations.create') }}" class="btn btn-brand btn-sm"><i class="fa-solid fa-plus me-1"></i>Add organization</a>
    </div>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Logo</th><th>Organization</th><th>Short name</th><th>Order</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @forelse ($associations as $association)
                <tr>
                    <td>
                        @if ($association->image_url)
                            <img src="{{ $association->image_url }}" class="thumb" alt="{{ $association->name }}">
                        @else
                            <span class="badge text-bg-light">{{ $association->abbreviation ?: '—' }}</span>
                        @endif
                    </td>
                    <td class="fw-semibold">{{ $association->name }}</td>
                    <td>{{ $association->abbreviation ?: '—' }}</td>
                    <td>{{ $association->sort_order }}</td>
                    <td>
                        <span class="badge {{ $association->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">
                            {{ $association->is_active ? 'Active' : 'Hidden' }}
                        </span>
                    </td>
                    <td>
                        <x-admin.actions
                            :edit="route('admin.associations.edit', $association)"
                            :delete="route('admin.associations.destroy', $association)"
                            confirm="Delete this organization from the homepage?"
                        />
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-secondary py-4">No associations yet. Add an organization to show it on the homepage.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
