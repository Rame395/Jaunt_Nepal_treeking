{{-- Image upload with preview and a "remove" switch. --}}
@props(['name' => 'image', 'label' => 'Image', 'url' => null, 'col' => 'col-12'])

<div class="{{ $col }}">
    <label class="form-label" for="f-{{ $name }}">{{ $label }}</label>
    <div class="mb-2">
        <img id="preview-{{ $name }}" src="{{ $url }}" alt="" class="img-preview {{ $url ? '' : 'd-none' }}">
    </div>
    <input id="f-{{ $name }}" type="file" name="{{ $name }}" accept="image/*" data-preview="preview-{{ $name }}"
           class="form-control @error($name) is-invalid @enderror">
    @error($name)<div class="invalid-feedback">{{ $message }}</div>@enderror
    <div class="form-text">Any common image format, up to 4 MB.</div>
    @if ($url)
        <div class="form-check mt-1">
            <input class="form-check-input" type="checkbox" name="remove_{{ $name }}" value="1" id="rm-{{ $name }}">
            <label class="form-check-label small" for="rm-{{ $name }}">Remove current image</label>
        </div>
    @endif
</div>
