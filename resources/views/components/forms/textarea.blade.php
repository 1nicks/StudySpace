@props(['name', 'label', 'value' => null, 'hint' => null])

@php
    $describedBy = collect([$hint ? "{$name}-dica" : null, $errors->has($name) ? "{$name}-erro" : null])->filter()->implode(' ');
@endphp

<div class="mb-3">
    <label class="form-label" for="{{ $name }}">{{ $label }}</label>
    <textarea
        {{ $attributes->class(['form-control', 'is-invalid' => $errors->has($name)]) }}
        id="{{ $name }}"
        name="{{ $name }}"
        @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
        @error($name) aria-invalid="true" @enderror
    >{{ old($name, $value) }}</textarea>
    @if ($hint)
        <div class="form-text" id="{{ $name }}-dica">{{ $hint }}</div>
    @endif
    @error($name)
        <div class="invalid-feedback" id="{{ $name }}-erro">{{ $message }}</div>
    @enderror
</div>
