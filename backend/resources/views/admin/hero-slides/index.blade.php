@extends('admin.layout')
@section('title', 'Hero section')

@section('content')
<div class="panel">
    <div class="panel-head">
        <span class="text-secondary small">Slides shown in the home page hero banner.</span>
        <a href="{{ route('admin.hero-slides.create') }}" class="btn btn-brand btn-sm"><i class="fa-solid fa-plus me-1"></i>Add slide</a>
    </div>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th></th><th>Title</th><th>Badge</th><th>Button</th><th>Order</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @forelse ($slides as $s)
                <tr>
                    <td><img src="{{ $s->image_url }}" class="thumb" alt=""></td>
                    <td class="fw-semibold">
                        {{ $s->title }}
                        @if ($s->subtitle)
                            <div class="small text-secondary fw-normal">{{ \Illuminate\Support\Str::limit($s->subtitle, 70) }}</div>
                        @endif
                    </td>
                    <td>{{ $s->badge ?: '—' }}</td>
                    <td class="small">{{ $s->button_text ?: '—' }}@if($s->button_url)<div class="text-secondary">{{ $s->button_url }}</div>@endif</td>
                    <td>{{ $s->sort_order }}</td>
                    <td>
                        <span class="badge {{ $s->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">
                            {{ $s->is_active ? 'Active' : 'Hidden' }}
                        </span>
                    </td>
                    <td><x-admin.actions :edit="route('admin.hero-slides.edit', $s)" :delete="route('admin.hero-slides.destroy', $s)" /></td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-secondary py-4">No hero slides yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
