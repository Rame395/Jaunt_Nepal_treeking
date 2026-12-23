@extends('admin.layout')
@section('title', 'Pages')

@section('content')
<div class="panel">
    <div class="panel-head">
        <span class="text-secondary small">Manage standalone pages (Our Vision, Legal Documents, Why Jaunt Nepal, Responsible Travel, Terms, Payment, Privacy &amp; custom pages).</span>
        <a href="{{ route('admin.pages.create') }}" class="btn btn-brand btn-sm"><i class="fa-solid fa-plus me-1"></i>Add page</a>
    </div>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>URL</th>
                    <th>Template</th>
                    <th>Menu</th>
                    <th>Status</th>
                    <th>Order</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
            @forelse ($pages as $page)
                <tr>
                    <td class="fw-semibold">{{ $page->title }}</td>
                    <td>
                        <a href="{{ rtrim(config('frontend.url'), '/') }}/{{ $page->slug }}" target="_blank" class="text-decoration-none">
                            <code>/{{ $page->slug }}</code>
                            <i class="fa-solid fa-arrow-up-right-from-square ms-1 small text-secondary"></i>
                        </a>
                    </td>
                    <td><span class="badge text-bg-light border">{{ $templates[$page->template] ?? $page->template }}</span></td>
                    <td class="small text-secondary">{{ \App\Models\Page::MENU_GROUPS[$page->menu_group] ?? '—' }}</td>
                    <td>
                        @if ($page->is_active)
                            <span class="badge text-bg-success-subtle text-success">Active</span>
                        @else
                            <span class="badge text-bg-secondary-subtle text-secondary">Hidden</span>
                        @endif
                    </td>
                    <td>{{ $page->sort_order }}</td>
                    <td>
                        <x-admin.actions
                            :edit="route('admin.pages.edit', $page)"
                            :delete="route('admin.pages.destroy', $page)"
                            confirm="Delete this page?"
                        />
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-secondary py-4">No pages yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
