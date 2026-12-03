@extends('admin.layout')
@section('title', 'Guides')

@section('content')
<div class="panel">
    <div class="panel-head">
        <span class="text-secondary small">The first 4 also appear on the home page.</span>
        <a href="{{ route('admin.guides.create') }}" class="btn btn-brand btn-sm"><i class="fa-solid fa-plus me-1"></i>Add guide</a>
    </div>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>#</th><th>Guide</th><th>Role</th><th>Experience</th><th>Languages</th><th></th></tr></thead>
            <tbody>
            @forelse ($guides as $g)
                <tr>
                    <td>{{ $g->sort_order }}</td>
                    <td class="fw-semibold">
                        @if ($g->photo_url)<img src="{{ $g->photo_url }}" class="thumb me-2" style="width:36px;height:36px;border-radius:50%" alt="">@endif
                        {{ $g->name }}
                    </td>
                    <td>{{ $g->role }}</td>
                    <td>{{ $g->years }} yrs</td>
                    <td class="small">{{ $g->langs }}</td>
                    <td><x-admin.actions :edit="route('admin.guides.edit', $g)" :delete="route('admin.guides.destroy', $g)" /></td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-secondary py-4">No guides yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
