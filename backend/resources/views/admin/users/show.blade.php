@extends('admin.layout')
@section('title', $user->name)

@section('content')
<a href="{{ route('admin.users.index') }}" class="small text-decoration-none d-inline-block mb-3"><i class="fa-solid fa-arrow-left me-1"></i>All users</a>

<div class="row g-3">
    <div class="col-lg-4 d-grid gap-3 align-content-start">
        <div class="panel text-center">
            <div class="panel-body">
                @if ($user->avatar_url)
                    <img src="{{ $user->avatar_url }}" alt="" style="width:88px;height:88px;border-radius:50%;object-fit:cover">
                @else
                    <span class="avatar-sm mx-auto" style="width:88px;height:88px;font-size:2rem">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                @endif
                <h2 class="h5 fw-bold mt-3 mb-0">{{ $user->name }}</h2>
                <div class="small"><a href="mailto:{{ $user->email }}">{{ $user->email }}</a></div>
                <div class="small text-secondary">Member since {{ $user->created_at->format('F Y') }}</div>
                @if ($user->bio)<p class="small mt-3 mb-0">{{ $user->bio }}</p>@endif
            </div>
            <ul class="list-group list-group-flush text-start small">
                <li class="list-group-item d-flex justify-content-between"><span class="text-secondary">Phone</span>{{ $user->phone ?: '—' }}</li>
                <li class="list-group-item d-flex justify-content-between"><span class="text-secondary">City</span>{{ $user->city ?: '—' }}</li>
                <li class="list-group-item d-flex justify-content-between"><span class="text-secondary">Country</span>{{ $user->country ?: '—' }}</li>
                <li class="list-group-item d-flex justify-content-between"><span class="text-secondary">Date of birth</span>{{ $user->date_of_birth?->format('d M Y') ?: '—' }}</li>
            </ul>
        </div>

        <form method="POST" action="{{ route('admin.users.update', $user) }}" class="panel">
            @csrf @method('PUT')
            <div class="panel-body d-grid gap-2">
                <label class="form-label mb-0">Role</label>
                <select name="role" class="form-select">
                    <option value="user" @selected(! $user->isAdmin())>User</option>
                    <option value="admin" @selected($user->isAdmin())>Admin (can open this dashboard)</option>
                </select>
                <button class="btn btn-brand">Update role</button>
            </div>
        </form>

        @unless ($user->is(auth()->user()))
            <form method="POST" action="{{ route('admin.users.destroy', $user) }}" data-confirm="Delete {{ $user->name }} and all their bookings?">
                @csrf @method('DELETE')
                <button class="btn btn-outline-danger w-100"><i class="fa-solid fa-trash me-1"></i>Delete user</button>
            </form>
        @endunless
    </div>

    <div class="col-lg-8 d-grid gap-3 align-content-start">
        <div class="panel">
            <div class="panel-head"><h2>Bookings ({{ $user->bookings->count() }})</h2></div>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead><tr><th>Reference</th><th>Trek</th><th>Date</th><th>Total</th><th>Status</th></tr></thead>
                    <tbody>
                    @forelse ($user->bookings as $b)
                        <tr>
                            <td><a href="{{ route('admin.bookings.show', $b) }}" class="fw-semibold text-decoration-none">{{ $b->reference }}</a></td>
                            <td>{{ $b->trek_name }}</td>
                            <td>{{ $b->travel_date->format('d M Y') }}</td>
                            <td>${{ number_format($b->total_price) }}</td>
                            <td><span class="status status-{{ $b->status }}">{{ $b->status }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-secondary py-4">No bookings.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="panel">
            <div class="panel-head"><h2>Trip requests ({{ $user->tripRequests->count() }})</h2></div>
            <div class="list-group list-group-flush">
                @forelse ($user->tripRequests as $r)
                    <a href="{{ route('admin.trip-requests.show', $r) }}" class="list-group-item list-group-item-action d-flex justify-content-between">
                        <span>{{ $r->destination }} · {{ $r->duration }}</span>
                        <span class="status status-{{ $r->status }}">{{ str_replace('_', ' ', $r->status) }}</span>
                    </a>
                @empty
                    <div class="list-group-item small text-secondary">None.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
