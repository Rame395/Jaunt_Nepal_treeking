@extends('admin.layout')
@section('title', 'Categories')

@section('content')
<div class="panel">
    <div class="panel-head">
        <span class="text-secondary small">Manage homepage adventure categories and their dedicated category pages.</span>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-brand btn-sm"><i class="fa-solid fa-plus me-1"></i>Add category</a>
    </div>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Image</th><th>Category</th><th>Badge</th><th>Duration</th><th>Treks</th><th>Order</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @forelse ($categories as $category)
                <tr>
                    <td>
                        @if ($category->image_url)
                            <img src="{{ $category->image_url }}" class="thumb" alt="{{ $category->name }}">
                        @else
                            <span class="text-secondary small">—</span>
                        @endif
                    </td>
                    <td class="fw-semibold">
                        {{ $category->name }}
                        <div class="small text-secondary fw-normal">#{{ $category->slug }}</div>
                    </td>
                    <td>{{ $category->badge ?: '—' }}</td>
                    <td>{{ $category->duration_label ?: '—' }}</td>
                    <td>{{ $category->treks_count }}</td>
                    <td>{{ $category->sort_order }}</td>
                    <td>
                        <span class="badge {{ $category->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">
                            {{ $category->is_active ? 'Active' : 'Hidden' }}
                        </span>
                    </td>
                    <td>
                        <x-admin.actions
                            :edit="route('admin.categories.edit', $category)"
                            :delete="route('admin.categories.destroy', $category)"
                            confirm="Delete this category? Linked treks will remain but be uncategorized."
                        />
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center text-secondary py-4">No categories yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
