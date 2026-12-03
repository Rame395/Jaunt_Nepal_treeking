@extends('admin.layout')
@section('title', 'Bookings')

@section('content')
<div class="panel">
    <div class="panel-head flex-wrap">
        <form class="d-flex flex-wrap gap-2" method="GET">
            <input name="q" value="{{ request('q') }}" class="form-control form-control-sm" style="width:230px" placeholder="Reference, trek, traveler">
            <select name="status" class="form-select form-select-sm" style="width:150px" onchange="this.form.submit()">
                <option value="">All statuses</option>
                @foreach (\App\Models\Booking::STATUSES as $s)
                    <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
            <button class="btn btn-sm btn-light"><i class="fa-solid fa-magnifying-glass"></i></button>
            @if (request()->hasAny(['q', 'status']))<a href="{{ route('admin.bookings.index') }}" class="btn btn-sm btn-link">Clear</a>@endif
        </form>
        <span class="text-secondary small">{{ $bookings->total() }} bookings</span>
    </div>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Reference</th><th>Traveler</th><th>Trek</th><th>Travel date</th><th>People</th><th>Total</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @forelse ($bookings as $b)
                <tr>
                    <td class="fw-semibold">{{ $b->reference }}<div class="small text-secondary fw-normal">{{ $b->created_at->format('d M Y') }}</div></td>
                    <td>{{ $b->contact_name ?: $b->user?->name ?: '—' }}<div class="small text-secondary">{{ $b->contact_email ?: $b->user?->email }}</div></td>
                    <td>{{ $b->trek_name }}</td>
                    <td>{{ $b->travel_date->format('d M Y') }}</td>
                    <td>{{ $b->travelers }}</td>
                    <td>${{ number_format($b->total_price) }}</td>
                    <td><span class="status status-{{ $b->status }}">{{ $b->status }}</span></td>
                    <td><x-admin.actions :show="route('admin.bookings.show', $b)" /></td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center text-secondary py-4">No bookings found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if ($bookings->hasPages())<div class="panel-body border-top">{{ $bookings->links() }}</div>@endif
</div>
@endsection
