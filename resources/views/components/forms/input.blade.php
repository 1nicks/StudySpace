@props(['name', 'label', 'type' => 'text', 'value' => null, 'hint' => null])

@php
    $describedBy = collect([$hint ? "{$name}-dica" : null, $errors->has($name) ? "{$name}-erro" : null])->filter()->implode(' ');
@endphp

<div class="mb-3">
    <label class="form-label" for="{{ $name }}">{{ $label }}</label>
    <input
        {{ $attributes->class(['form-control', 'is-invalid' => $errors->has($name)]) }}
        type="{{ $type }}"
        id="{{ $name }}"
        name="{{ $name }}"
        @if ($type !== 'password') value="{{ old($name, $value) }}" @endif
        @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
        @error($name) aria-invalid="true" @enderror
    >
    @if ($hint)
        <div class="form-text" id="{{ $name }}-dica">{{ $hint }}</div>
    @endif
    @error($name)
        <div class="invalid-feedback" id="{{ $name }}-erro">{{ $message }}</div>
    @enderror
</div>
