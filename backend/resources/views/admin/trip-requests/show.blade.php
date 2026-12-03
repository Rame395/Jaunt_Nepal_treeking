@extends('admin.layout')
@section('title', 'Trip request from '.$req->name)

@section('content')
<a href="{{ route('admin.trip-requests.index') }}" class="small text-decoration-none d-inline-block mb-3"><i class="fa-solid fa-arrow-left me-1"></i>All trip requests</a>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="panel">
            <div class="panel-head"><h2>{{ $req->destination }} · {{ $req->duration }}</h2><span class="status status-{{ $req->status }}">{{ str_replace('_', ' ', $req->status) }}</span></div>
            <div class="panel-body row g-3">
                <div class="col-sm-4"><div class="small text-secondary">Travelers</div><strong>{{ $req->travelers }}</strong></div>
                <div class="col-sm-4"><div class="small text-secondary">Preferred month</div><strong>{{ $req->month ? \Illuminate\Support\Carbon::parse($req->month.'-01')->format('F Y') : '—' }}</strong></div>
                <div class="col-sm-4"><div class="small text-secondary">Budget per person</div><strong>{{ $req->budget ?: 'Not sure yet' }}</strong></div>
                <div class="col-12"><div class="small text-secondary mb-1">Interests</div>
                    @forelse ($req->interests ?? [] as $i)<span class="badge text-bg-light border me-1">{{ $i }}</span>@empty — @endforelse
                </div>
                <div class="col-12"><div class="small text-secondary">Notes</div><p class="mb-0" style="white-space:pre-line">{{ $req->notes ?: '—' }}</p></div>
            </div>
        </div>
    </div>
    <div class="col-lg-4 d-grid gap-3 align-content-start">
        <div class="panel">
            <div class="panel-head"><h2>Contact</h2></div>
            <div class="panel-body">
                <div class="fw-semibold">{{ $req->name }}</div>
                <div class="small"><a href="mailto:{{ $req->email }}?subject=Your {{ $req->destination }} trip">{{ $req->email }}</a></div>
                @if ($req->phone)<div class="small">{{ $req->phone }}</div>@endif
                @if ($req->user)<a href="{{ route('admin.users.show', $req->user) }}" class="btn btn-sm btn-light mt-2">Registered user</a>@else<div class="small text-secondary mt-2">Sent as a guest</div>@endif
            </div>
        </div>
        <form method="POST" action="{{ route('admin.trip-requests.update', $req) }}" class="panel">
            @csrf @method('PUT')
            <div class="panel-body d-grid gap-2">
                <label class="form-label mb-0">Status</label>
                <select name="status" class="form-select">
                    @foreach (\App\Models\TripRequest::STATUSES as $s)
                        <option value="{{ $s }}" @selected($req->status === $s)>{{ ucfirst(str_replace('_', ' ', $s)) }}</option>
                    @endforeach
                </select>
                <button class="btn btn-brand">Save</button>
            </div>
        </form>
        <form method="POST" action="{{ route('admin.trip-requests.destroy', $req) }}" data-confirm="Delete this request?">
            @csrf @method('DELETE')
            <button class="btn btn-outline-danger w-100"><i class="fa-solid fa-trash me-1"></i>Delete</button>
        </form>
    </div>
</div>
@endsection
