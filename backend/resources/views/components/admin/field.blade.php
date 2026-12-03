{{--
    One form field.
    <x-admin.field name="price" label="Price (USD)" type="number" :value="$trek->price" />
    type: text | number | email | date | textarea | select | checkbox
--}}
@props(['name', 'label', 'type' => 'text', 'value' => null, 'options' => [], 'help' => null, 'rows' => 4, 'required' => false, 'col' => 'col-12'])

@php $val = old($name, $value); @endphp

<div class="{{ $col }}">
    @if ($type === 'checkbox')
        <div class="form-check form-switch mt-2">
            <input type="hidden" name="{{ $name }}" value="0">
            <input class="form-check-input" type="checkbox" role="switch" id="f-{{ $name }}" name="{{ $name }}" value="1" @checked($val)>
            <label class="form-check-label" for="f-{{ $name }}">{{ $label }}</label>
        </div>
    @else
        <label class="form-label" for="f-{{ $name }}">{{ $label }} @if ($required)<span class="text-danger">*</span>@endif</label>

        @if ($type === 'textarea')
            <textarea id="f-{{ $name }}" name="{{ $name }}" rows="{{ $rows }}" @required($required)
                class="form-control @error($name) is-invalid @enderror" {{ $attributes }}>{{ $val }}</textarea>
        @elseif ($type === 'select')
            <select id="f-{{ $name }}" name="{{ $name }}" @required($required) class="form-select @error($name) is-invalid @enderror" {{ $attributes }}>
                @foreach ($options as $optValue => $optLabel)
                    <option value="{{ $optValue }}" @selected((string) $val === (string) $optValue)>{{ $optLabel }}</option>
                @endforeach
            </select>
        @else
            <input id="f-{{ $name }}" type="{{ $type }}" name="{{ $name }}" value="{{ $val }}" @required($required)
                class="form-control @error($name) is-invalid @enderror" {{ $attributes }}>
        @endif

        @error($name)<div class="invalid-feedback">{{ $message }}</div>@enderror
    @endif

    @if ($help)<div class="form-text">{{ $help }}</div>@endif
</div>
