{{-- Wraps create/edit forms: card, method spoofing, save/cancel buttons. --}}
@props(['action', 'model', 'back', 'files' => false])

<form method="POST" action="{{ $action }}" @if ($files) enctype="multipart/form-data" @endif>
    @csrf
    @if ($model->exists) @method('PUT') @endif

    <div class="panel">
        <div class="panel-body">
            <div class="row g-3">
                {{ $slot }}
            </div>
        </div>
        <div class="panel-head border-top border-bottom-0 justify-content-end">
            <a href="{{ $back }}" class="btn btn-light">Cancel</a>
            <button class="btn btn-brand px-4"><i class="fa-solid fa-floppy-disk me-1"></i>{{ $model->exists ? 'Save changes' : 'Create' }}</button>
        </div>
    </div>
</form>
