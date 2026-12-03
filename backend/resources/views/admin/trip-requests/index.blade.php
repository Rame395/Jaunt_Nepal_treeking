@extends('admin.layout')
@section('title', 'Trip requests')

@section('content')
<div class="panel">
    <div class="panel-head">
        <form method="GET">
            <select name="status" class="form-select form-select-sm" style="width:170px" onchange="this.form.submit()">
                <option value="">All statuses</option>
                @foreach (\App\Models\TripRequest::STATUSES as $s)
                    <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst(str_replace('_', ' ', $s)) }}</option>
                @endforeach
            </select>
        </form>
        <span class="text-secondary small">From the “Customize your trip” form</span>
    </div>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Received</th><th>Name</th><th>Destination</th><th>Duration</th><th>People</th><th>Budget</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @forelse ($requests as $r)
                <tr>
                    <td class="small">{{ $r->created_at->format('d M Y') }}</td>
                    <td class="fw-semibold">{{ $r->name }}<div class="small text-secondary fw-normal">{{ $r->email }}</div></td>
                    <td>{{ $r->destination }}</td>
                    <td>{{ $r->duration }}</td>
                    <td>{{ $r->travelers }}</td>
                    <td class="small">{{ $r->budget ?: '—' }}</td>
                    <td><span class="status status-{{ $r->status }}">{{ str_replace('_', ' ', $r->status) }}</span></td>
                    <td><x-admin.actions :show="route('admin.trip-requests.show', $r)" /></td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center text-secondary py-4">No trip requests.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if ($requests->hasPages())<div class="panel-body border-top">{{ $requests->links() }}</div>@endif
</div>
@endsection
