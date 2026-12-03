@extends('admin.layout')
@section('title', $message->subject)

@section('content')
<a href="{{ route('admin.messages.index') }}" class="small text-decoration-none d-inline-block mb-3"><i class="fa-solid fa-arrow-left me-1"></i>All messages</a>

<div class="panel" style="max-width: 820px">
    <div class="panel-head">
        <div>
            <h2>{{ $message->subject }}</h2>
            <div class="small text-secondary">{{ $message->name }} &lt;{{ $message->email }}&gt; @if ($message->phone) · {{ $message->phone }} @endif</div>
        </div>
        <small class="text-secondary">{{ $message->created_at->format('d M Y, H:i') }}</small>
    </div>
    <div class="panel-body" style="white-space: pre-line">{{ $message->message }}</div>
    <div class="panel-head border-top border-bottom-0 justify-content-end">
        <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" data-confirm="Delete this message?">
            @csrf @method('DELETE')
            <button class="btn btn-outline-danger"><i class="fa-solid fa-trash me-1"></i>Delete</button>
        </form>
        <a href="mailto:{{ $message->email }}?subject=Re: {{ rawurlencode($message->subject) }}" class="btn btn-brand"><i class="fa-solid fa-reply me-1"></i>Reply by email</a>
    </div>
</div>
@endsection
