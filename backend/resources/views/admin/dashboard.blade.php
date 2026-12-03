@extends('admin.layout')
@section('title', 'Dashboard')

@section('content')
<div class="panel dashboard-brand mb-3">
    <img src="{{ $siteSettings['logo'] }}" alt="{{ $siteSettings['site_name'] }} logo">
    <div>
        <div class="small text-secondary">Welcome to the admin workspace</div>
        <h2 class="h5 mb-0">{{ $siteSettings['site_name'] }}</h2>
        <span class="small text-secondary">{{ $siteSettings['tagline'] }}</span>
    </div>
    <div class="ms-auto d-flex flex-wrap gap-2">
        <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.treks.create') }}"><i class="fa-solid fa-plus me-1"></i>Add trek</a>
        <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.menus.edit') }}"><i class="fa-solid fa-bars me-1"></i>Menus</a>
        <a class="btn btn-sm btn-brand" href="{{ route('admin.settings.edit') }}"><i class="fa-solid fa-sliders me-1"></i>Settings</a>
    </div>
</div>
@php
    $cards = [
        ['Confirmed revenue', '$'.number_format($stats['revenue']), 'fa-sack-dollar', '#e3f5e9', '#1d6b3a'],
        ['Total bookings', $stats['bookings'], 'fa-calendar-check', '#e3edfa', '#0b3f80'],
        ['Pending bookings', $stats['pending'], 'fa-hourglass-half', '#fff4d6', '#8a5a00'],
        ['Registered travelers', $stats['users'], 'fa-users', '#f1e8fb', '#5b2a8c'],
    ];
@endphp

<div class="row g-3 mb-3">
    @foreach ($cards as [$label, $num, $icon, $bg, $fg])
        <div class="col-sm-6 col-xl-3">
            <div class="panel stat-card">
                <span class="stat-icon" style="background: {{ $bg }}; color: {{ $fg }}"><i class="fa-solid {{ $icon }}"></i></span>
                <div><div class="num">{{ $num }}</div><div class="lbl">{{ $label }}</div></div>
            </div>
        </div>
    @endforeach
</div>

<div class="row g-3 mb-3">
    <div class="col-lg-8">
        <div class="panel h-100">
            <div class="panel-head"><h2>Bookings, last 6 months</h2></div>
            <div class="panel-body"><canvas id="bookingsChart" height="110"></canvas></div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="panel h-100">
            <div class="panel-head"><h2>Needs attention</h2></div>
            <div class="list-group list-group-flush">
                <a href="{{ route('admin.bookings.index', ['status' => 'pending']) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3">
                    <span><i class="fa-solid fa-hourglass-half text-warning me-2"></i>Pending bookings</span><span class="badge text-bg-warning">{{ $stats['pending'] }}</span>
                </a>
                <a href="{{ route('admin.trip-requests.index', ['status' => 'new']) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3">
                    <span><i class="fa-solid fa-route text-primary me-2"></i>New trip requests</span><span class="badge text-bg-primary">{{ $stats['new_requests'] }}</span>
                </a>
                <a href="{{ route('admin.messages.index') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3">
                    <span><i class="fa-solid fa-envelope text-danger me-2"></i>Unread messages</span><span class="badge text-bg-danger">{{ $stats['unread_messages'] }}</span>
                </a>
                <a href="{{ route('admin.treks.index') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3">
                    <span><i class="fa-solid fa-mountain text-secondary me-2"></i>Treks listed</span><span class="badge text-bg-secondary">{{ $stats['treks'] }}</span>
                </a>
            </div>
            <div class="panel-body border-top">
                <div class="small text-secondary mb-2">Bookings by status</div>
                @foreach ($byStatus as $status => $count)
                    <div class="d-flex justify-content-between small mb-1"><span class="status status-{{ $status }}">{{ $status }}</span><strong>{{ $count }}</strong></div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-xl-8">
        <div class="panel">
            <div class="panel-head"><h2>Recent bookings</h2><a href="{{ route('admin.bookings.index') }}" class="small">View all</a></div>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead><tr><th>Reference</th><th>Traveler</th><th>Trek</th><th>Date</th><th>Total</th><th>Status</th></tr></thead>
                    <tbody>
                    @forelse ($recentBookings as $b)
                        <tr>
                            <td><a href="{{ route('admin.bookings.show', $b) }}" class="fw-semibold text-decoration-none">{{ $b->reference }}</a></td>
                            <td>{{ $b->user?->name }}</td>
                            <td>{{ $b->trek_name }}</td>
                            <td>{{ $b->travel_date->format('d M Y') }}</td>
                            <td>${{ number_format($b->total_price) }}</td>
                            <td><span class="status status-{{ $b->status }}">{{ $b->status }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-secondary py-4">No bookings yet.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-xl-4 d-grid gap-3 align-content-start">
        <div class="panel">
            <div class="panel-head"><h2>Most booked treks</h2></div>
            <div class="panel-body">
                @forelse ($topTreks as $t)
                    <div class="d-flex justify-content-between mb-2"><span>{{ $t->trek_name }}</span><strong>{{ $t->total }}</strong></div>
                @empty
                    <p class="text-secondary small mb-0">No data yet.</p>
                @endforelse
            </div>
        </div>
        <div class="panel">
            <div class="panel-head"><h2>Latest messages</h2><a href="{{ route('admin.messages.index') }}" class="small">All</a></div>
            <div class="list-group list-group-flush">
                @forelse ($recentMessages as $m)
                    <a href="{{ route('admin.messages.show', $m) }}" class="list-group-item list-group-item-action">
                        <div class="d-flex justify-content-between"><strong class="small">{{ $m->name }}</strong><small class="text-secondary">{{ $m->created_at->diffForHumans() }}</small></div>
                        <div class="small text-truncate {{ $m->read_at ? 'text-secondary' : 'fw-semibold' }}">{{ $m->subject }}</div>
                    </a>
                @empty
                    <div class="list-group-item small text-secondary">No messages.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    new Chart(document.getElementById('bookingsChart'), {
        type: 'bar',
        data: {
            labels: @json($chart->pluck('label')),
            datasets: [{ label: 'Bookings', data: @json($chart->pluck('count')), backgroundColor: '#0b3f80', borderRadius: 6, maxBarThickness: 42 }]
        },
        options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } }, x: { grid: { display: false } } } }
    });
</script>
@endpush
