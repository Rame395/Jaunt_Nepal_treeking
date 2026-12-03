@extends('admin.layout')
@section('title', 'Users')

@section('content')
<div class="panel">
    <div class="panel-head">
        <form class="d-flex gap-2" method="GET">
            <input name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Name or email">
            <button class="btn btn-sm btn-light"><i class="fa-solid fa-magnifying-glass"></i></button>
        </form>
        <span class="text-secondary small">{{ $users->total() }} accounts</span>
    </div>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>User</th><th>Location</th><th>Phone</th><th>Bookings</th><th>Joined</th><th>Role</th><th></th></tr></thead>
            <tbody>
            @forelse ($users as $u)
                <tr>
                    <td class="fw-semibold">
                        <div class="d-flex align-items-center gap-2">
                            @if ($u->avatar_url)
                                <img src="{{ $u->avatar_url }}" class="avatar-sm" style="object-fit:cover" alt="">
                            @else
                                <span class="avatar-sm">{{ strtoupper(substr($u->name, 0, 1)) }}</span>
                            @endif
                            <div>{{ $u->name }}<div class="small text-secondary fw-normal">{{ $u->email }}</div></div>
                        </div>
                    </td>
                    <td class="small">{{ collect([$u->city, $u->country])->filter()->implode(', ') ?: '—' }}</td>
                    <td class="small">{{ $u->phone ?: '—' }}</td>
                    <td>{{ $u->bookings_count }}</td>
                    <td class="small">{{ $u->created_at->format('d M Y') }}</td>
                    <td>@if ($u->isAdmin())<span class="status status-confirmed">Admin</span>@else<span class="status" style="background:#eef2f7">User</span>@endif</td>
                    <td><x-admin.actions :show="route('admin.users.show', $u)" /></td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-secondary py-4">No users found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if ($users->hasPages())<div class="panel-body border-top">{{ $users->links() }}</div>@endif
</div>
@endsection
