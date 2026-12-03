@extends('admin.layout')
@section('title', 'Messages')

@section('content')
<div class="panel">
    <div class="panel-head"><span class="text-secondary small">From the Contact page. Unread messages are in bold.</span></div>
    <div class="table-responsive">
        <table class="table align-middle table-hover">
            <thead><tr><th>From</th><th>Subject</th><th>Received</th><th></th></tr></thead>
            <tbody>
            @forelse ($messages as $m)
                <tr class="{{ $m->read_at ? '' : 'unread' }}">
                    <td>{{ $m->name }}<div class="small text-secondary fw-normal">{{ $m->email }}</div></td>
                    <td><a href="{{ route('admin.messages.show', $m) }}" class="text-decoration-none text-reset">{{ $m->subject }}</a>
                        <div class="small text-secondary fw-normal text-truncate" style="max-width:420px">{{ $m->message }}</div></td>
                    <td class="small">{{ $m->created_at->diffForHumans() }}</td>
                    <td><x-admin.actions :show="route('admin.messages.show', $m)" :delete="route('admin.messages.destroy', $m)" /></td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-secondary py-4">No messages.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if ($messages->hasPages())<div class="panel-body border-top">{{ $messages->links() }}</div>@endif
</div>
@endsection
