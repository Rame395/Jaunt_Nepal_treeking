@extends('admin.layout')
@section('title', 'Blog posts')

@section('content')
<div class="panel">
    <div class="panel-head">
        <span class="text-secondary small">{{ $posts->total() }} posts</span>
        <a href="{{ route('admin.posts.create') }}" class="btn btn-brand btn-sm"><i class="fa-solid fa-plus me-1"></i>New post</a>
    </div>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th></th><th>Title</th><th>Category</th><th>Date</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @forelse ($posts as $p)
                <tr>
                    <td><img src="{{ $p->image_url }}" class="thumb" alt=""></td>
                    <td class="fw-semibold">{{ $p->title }}</td>
                    <td>{{ $p->category }}</td>
                    <td>{{ $p->published_at?->format('d M Y') }}</td>
                    <td>{!! $p->is_published ? '<span class="status status-completed">Published</span>' : '<span class="status status-pending">Draft</span>' !!}</td>
                    <td><x-admin.actions :edit="route('admin.posts.edit', $p)" :delete="route('admin.posts.destroy', $p)" /></td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-secondary py-4">No posts yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if ($posts->hasPages())<div class="panel-body border-top">{{ $posts->links() }}</div>@endif
</div>
@endsection
