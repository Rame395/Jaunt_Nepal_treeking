@extends('admin.layout')
@section('title', 'Treks')

@section('content')
<div class="panel">
    <div class="panel-head">
        <form class="d-flex gap-2" method="GET">
            <input name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Search name or region">
            <button class="btn btn-sm btn-light"><i class="fa-solid fa-magnifying-glass"></i></button>
        </form>
        <a href="{{ route('admin.treks.create') }}" class="btn btn-brand btn-sm"><i class="fa-solid fa-plus me-1"></i>Add trek</a>
    </div>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th></th><th>Name</th><th>Region</th><th>Days</th><th>Difficulty</th><th>Price</th><th>Bookings</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @forelse ($treks as $t)
                <tr>
                    <td><img src="{{ $t->image_url }}" class="thumb" alt=""></td>
                    <td class="fw-semibold">{{ $t->name }} @if ($t->is_featured)<i class="fa-solid fa-star text-warning ms-1" title="Featured on home page"></i>@endif
                        <div class="small text-secondary fw-normal">/trekking/{{ $t->slug }}</div></td>
                    <td>{{ $t->region }}<div class="small text-secondary text-capitalize">{{ $t->destination }}</div></td>
                    <td>{{ $t->days }}</td>
                    <td>{{ $t->difficulty }}</td>
                    <td>${{ number_format($t->price) }}</td>
                    <td>{{ $t->bookings_count }}</td>
                    <td>{!! $t->is_active ? '<span class="status status-completed">Live</span>' : '<span class="status status-closed">Hidden</span>' !!}</td>
                    <td><x-admin.actions :edit="route('admin.treks.edit', $t)" :delete="route('admin.treks.destroy', $t)" /></td>
                </tr>
            @empty
                <tr><td colspan="9" class="text-center text-secondary py-4">No treks found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if ($treks->hasPages())<div class="panel-body border-top">{{ $treks->links() }}</div>@endif
</div>
@endsection
