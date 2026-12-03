@extends('admin.layout')
@section('title', 'Tours')

@section('content')
<div class="panel">
    <div class="panel-head">
        <span class="text-secondary small">{{ $tours->total() }} tours</span>
        <a href="{{ route('admin.tours.create') }}" class="btn btn-brand btn-sm"><i class="fa-solid fa-plus me-1"></i>Add tour</a>
    </div>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th></th><th>Name</th><th>Place</th><th>Days</th><th>Level</th><th>Price</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @forelse ($tours as $t)
                <tr>
                    <td><img src="{{ $t->image_url }}" class="thumb" alt=""></td>
                    <td class="fw-semibold">{{ $t->name }}</td>
                    <td>{{ $t->place }}</td>
                    <td>{{ $t->days }}</td>
                    <td>{{ $t->level }}</td>
                    <td>${{ number_format($t->price) }}</td>
                    <td>{!! $t->is_active ? '<span class="status status-completed">Live</span>' : '<span class="status status-closed">Hidden</span>' !!}</td>
                    <td><x-admin.actions :edit="route('admin.tours.edit', $t)" :delete="route('admin.tours.destroy', $t)" /></td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center text-secondary py-4">No tours yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if ($tours->hasPages())<div class="panel-body border-top">{{ $tours->links() }}</div>@endif
</div>
@endsection
