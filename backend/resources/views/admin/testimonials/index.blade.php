@extends('admin.layout')
@section('title', 'Testimonials')

@section('content')
<div class="panel">
    <div class="panel-head">
        <span class="text-secondary small">The 3 newest visible reviews appear on the home page.</span>
        <a href="{{ route('admin.testimonials.create') }}" class="btn btn-brand btn-sm"><i class="fa-solid fa-plus me-1"></i>Add testimonial</a>
    </div>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Traveler</th><th>Trip</th><th>Review</th><th>Rating</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @forelse ($testimonials as $t)
                <tr>
                    <td class="fw-semibold">{{ $t->name }}<div class="small text-secondary fw-normal">{{ $t->country }}</div></td>
                    <td>{{ $t->trip }}</td>
                    <td class="small text-secondary" style="max-width:340px">{{ \Illuminate\Support\Str::limit($t->text, 90) }}</td>
                    <td class="text-warning text-nowrap">@for ($i = 0; $i < $t->rating; $i++)<i class="fa-solid fa-star"></i>@endfor</td>
                    <td>{!! $t->is_active ? '<span class="status status-completed">Visible</span>' : '<span class="status status-closed">Hidden</span>' !!}</td>
                    <td><x-admin.actions :edit="route('admin.testimonials.edit', $t)" :delete="route('admin.testimonials.destroy', $t)" /></td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-secondary py-4">No testimonials yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
