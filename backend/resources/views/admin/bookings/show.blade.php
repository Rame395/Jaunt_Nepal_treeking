@extends('admin.layout')
@section('title', 'Booking '.$booking->reference)

@section('content')
<a href="{{ route('admin.bookings.index') }}" class="small text-decoration-none d-inline-block mb-3"><i class="fa-solid fa-arrow-left me-1"></i>All bookings</a>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="panel">
            <div class="panel-head">
                <h2>{{ $booking->trek_name }}</h2>
                <span class="status status-{{ $booking->status }}">{{ $booking->status }}</span>
            </div>
            <div class="panel-body">
                <div class="row g-3">
                    <div class="col-sm-4"><div class="small text-secondary">Travel date</div><strong>{{ $booking->travel_date->format('l, d M Y') }}</strong></div>
                    <div class="col-sm-4"><div class="small text-secondary">Travelers</div><strong>{{ $booking->travelers }}</strong></div>
                    <div class="col-sm-4"><div class="small text-secondary">Booked on</div><strong>{{ $booking->created_at->format('d M Y, H:i') }}</strong></div>
                    <div class="col-sm-4"><div class="small text-secondary">Price per person</div><strong>${{ number_format($booking->price_per_person, 2) }}</strong></div>
                    <div class="col-sm-4"><div class="small text-secondary">Total</div><strong class="fs-5">${{ number_format($booking->total_price, 2) }}</strong></div>
                    <div class="col-sm-4"><div class="small text-secondary">Trek page</div>
                        @if ($booking->trek)<a href="{{ config('frontend.url') }}/trekking/{{ $booking->trek->slug }}" target="_blank">Open <i class="fa-solid fa-arrow-up-right-from-square small"></i></a>@else<span class="text-secondary">Trek removed</span>@endif
                    </div>
                    <div class="col-12"><div class="small text-secondary">Traveler's notes</div><p class="mb-0">{{ $booking->notes ?: '—' }}</p></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4 d-grid gap-3 align-content-start">
        <div class="panel">
            <div class="panel-head"><h2>Traveler</h2></div>
            <div class="panel-body">
                @php
                    $travelerName = $booking->contact_name ?: $booking->user?->name;
                    $travelerEmail = $booking->contact_email ?: $booking->user?->email;
                    $travelerPhone = $booking->contact_phone ?: $booking->user?->phone;
                @endphp
                <div class="fw-semibold">{{ $travelerName ?: '—' }}</div>
                @if ($travelerEmail)<div class="small"><a href="mailto:{{ $travelerEmail }}">{{ $travelerEmail }}</a></div>@endif
                @if ($travelerPhone)<div class="small">{{ $travelerPhone }}</div>@endif
                @if ($booking->user)
                    <a href="{{ route('admin.users.show', $booking->user) }}" class="btn btn-sm btn-light mt-2">View profile</a>
                @else
                    <span class="badge text-bg-light mt-2">Guest booking</span>
                @endif
            </div>
        </div>

        <form method="POST" action="{{ route('admin.bookings.update', $booking) }}" class="panel">
            @csrf @method('PUT')
            <div class="panel-head"><h2>Update booking</h2></div>
            <div class="panel-body d-grid gap-3">
                <div>
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        @foreach (\App\Models\Booking::STATUSES as $s)
                            <option value="{{ $s }}" @selected($booking->status === $s)>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label">Note to traveler</label>
                    <textarea name="admin_note" rows="3" class="form-control" placeholder="Shown on the traveler's profile">{{ old('admin_note', $booking->admin_note) }}</textarea>
                </div>
                <button class="btn btn-brand">Save</button>
            </div>
        </form>

        <form method="POST" action="{{ route('admin.bookings.destroy', $booking) }}" data-confirm="Delete this booking permanently?">
            @csrf @method('DELETE')
            <button class="btn btn-outline-danger w-100"><i class="fa-solid fa-trash me-1"></i>Delete booking</button>
        </form>
    </div>
</div>
@endsection
