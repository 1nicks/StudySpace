@props(['name', 'label', 'options', 'value' => null, 'placeholder' => null])

@php($selected = (string) old($name, $value))

<div class="mb-3">
    <label class="form-label" for="{{ $name }}">{{ $label }}</label>
    <select
        {{ $attributes->class(['form-select', 'is-invalid' => $errors->has($name)]) }}
        id="{{ $name }}"
        name="{{ $name }}"
        @error($name) aria-invalid="true" aria-describedby="{{ $name }}-erro" @enderror
    >
        @if ($placeholder)
            <option value="">{{ $placeholder }}</option>
        @endif
        @foreach ($options as $optionValue => $optionLabel)
            <option value="{{ $optionValue }}" @selected($selected === (string) $optionValue)>{{ $optionLabel }}</option>
        @endforeach
    </select>
    @error($name)
        <div class="invalid-feedback" id="{{ $name }}-erro">{{ $message }}</div>
    @enderror
</div>
