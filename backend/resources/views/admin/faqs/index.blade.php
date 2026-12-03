@extends('admin.layout')
@section('title', 'FAQs')

@section('content')
<div class="panel">
    <div class="panel-head">
        <span class="text-secondary small">Shown on the home page, in this order.</span>
        <a href="{{ route('admin.faqs.create') }}" class="btn btn-brand btn-sm"><i class="fa-solid fa-plus me-1"></i>Add FAQ</a>
    </div>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>#</th><th>Question</th><th>Answer</th><th></th></tr></thead>
            <tbody>
            @forelse ($faqs as $f)
                <tr>
                    <td>{{ $f->sort_order }}</td>
                    <td class="fw-semibold">{{ $f->question }}</td>
                    <td class="small text-secondary">{{ \Illuminate\Support\Str::limit($f->answer, 100) }}</td>
                    <td><x-admin.actions :edit="route('admin.faqs.edit', $f)" :delete="route('admin.faqs.destroy', $f)" /></td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-secondary py-4">No FAQs yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
