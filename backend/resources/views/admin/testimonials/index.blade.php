@extends('admin.layout')
@section('title', 'Reviews')

@section('content')
@php $pending = $testimonials->where('source', 'website')->where('is_active', false)->count(); @endphp

@if ($pending)
    <div class="alert alert-warning d-flex align-items-center gap-2">
        <i class="fa-solid fa-hourglass-half"></i>
        <span><strong>{{ $pending }}</strong> {{ $pending === 1 ? 'review was' : 'reviews were' }} sent from the website and {{ $pending === 1 ? 'is' : 'are' }} waiting for approval.</span>
    </div>
@endif

<div class="panel">
    <div class="panel-head">
        <span class="text-secondary small">
            Visible reviews appear on the <a href="{{ rtrim(config('frontend.url'), '/') }}/reviews" target="_blank">/reviews</a> page; the newest ones also show on the home page.
            Reviews sent by travelers stay hidden until you approve them.
        </span>
        <a href="{{ route('admin.testimonials.create') }}" class="btn btn-brand btn-sm"><i class="fa-solid fa-plus me-1"></i>Add review</a>
    </div>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Traveler</th><th>Trip</th><th>Review</th><th>Rating</th><th>Source</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @forelse ($testimonials as $t)
                @php $isPending = $t->source === 'website' && ! $t->is_active; @endphp
                <tr @if ($isPending) class="table-warning" @endif>
                    <td class="fw-semibold">
                        {{ $t->name }}
                        <div class="small text-secondary fw-normal">{{ $t->country }}</div>
                        @if ($t->email)<div class="small fw-normal"><a href="mailto:{{ $t->email }}">{{ $t->email }}</a></div>@endif
                    </td>
                    <td>{{ $t->trip }}</td>
                    <td class="small text-secondary" style="max-width:340px">{{ \Illuminate\Support\Str::limit($t->text, 110) }}</td>
                    <td class="text-warning text-nowrap">@for ($i = 0; $i < $t->rating; $i++)<i class="fa-solid fa-star"></i>@endfor</td>
                    <td class="small">
                        @if ($t->source === 'website')
                            <span class="badge text-bg-info-subtle text-info-emphasis"><i class="fa-solid fa-globe me-1"></i>Website</span>
                        @else
                            <span class="badge text-bg-light border">Admin</span>
                        @endif
                        <div class="text-secondary">{{ $t->created_at?->format('d M Y') }}</div>
                    </td>
                    <td>
                        @if ($isPending)
                            <span class="status status-pending">Pending</span>
                        @else
                            {!! $t->is_active ? '<span class="status status-completed">Visible</span>' : '<span class="status status-closed">Hidden</span>' !!}
                        @endif
                    </td>
                    <td class="text-nowrap">
                        <div class="d-flex align-items-center gap-1 justify-content-end">
                            @unless ($t->is_active)
                                <form method="POST" action="{{ route('admin.testimonials.approve', $t) }}">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-sm btn-success" title="Approve and publish"><i class="fa-solid fa-check me-1"></i>Approve</button>
                                </form>
                            @endunless
                            <x-admin.actions :edit="route('admin.testimonials.edit', $t)" :delete="route('admin.testimonials.destroy', $t)" confirm="Delete this review?" />
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-secondary py-4">No reviews yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
