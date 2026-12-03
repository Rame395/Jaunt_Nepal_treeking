{{-- Edit + delete buttons for a table row. --}}
@props(['edit' => null, 'delete' => null, 'show' => null, 'confirm' => 'Delete this item? This cannot be undone.'])

<div class="d-flex justify-content-end gap-1">
    @if ($show)
        <a href="{{ $show }}" class="btn btn-sm btn-light" title="View"><i class="fa-solid fa-eye"></i></a>
    @endif
    @if ($edit)
        <a href="{{ $edit }}" class="btn btn-sm btn-light" title="Edit"><i class="fa-solid fa-pen"></i></a>
    @endif
    @if ($delete)
        <form method="POST" action="{{ $delete }}" data-confirm="{{ $confirm }}">
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-light text-danger" title="Delete"><i class="fa-solid fa-trash"></i></button>
        </form>
    @endif
</div>
