@props([
    'name',
    'label' => null,
    'options' => [],       // [valor => rótulo]; ou passe <option> no slot
    'selected' => null,
    'placeholder' => null, // primeira opção vazia, ex.: "Selecione..."
    'id' => null,
    'hint' => null,
    'required' => false,
])

@php
    $errors ??= new \Illuminate\Support\ViewErrorBag;
    $id ??= str_replace(['[', ']'], ['-', ''], $name);
    $errorKey = trim(str_replace(['[', ']'], ['.', ''], $name), '.');
    $hasError = $errors->has($errorKey);
    $current = (string) old($errorKey, $selected);
    $describedBy = collect([$hint ? $id.'-hint' : null, $hasError ? $id.'-error' : null])->filter()->implode(' ');
@endphp

<div class="mb-3">
    @if ($label)
        <label for="{{ $id }}" class="form-label-custom">
            {{ $label }}@if ($required)<span class="form-required" aria-hidden="true">*</span>@endif
        </label>
    @endif

    <select {{ $attributes->class(['form-select-custom', 'is-invalid-custom' => $hasError])->merge([
        'id' => $id,
        'name' => $name,
        'required' => $required,
        'aria-invalid' => $hasError ? 'true' : null,
        'aria-describedby' => $describedBy ?: null,
    ]) }}>
        @if ($placeholder)
            <option value="" @selected($current === '')>{{ $placeholder }}</option>
        @endif

        @foreach ($options as $value => $text)
            <option value="{{ $value }}" @selected($current === (string) $value)>{{ $text }}</option>
        @endforeach

        {{ $slot }}
    </select>

    @if ($hint)
        <small id="{{ $id }}-hint" class="form-hint-custom">{{ $hint }}</small>
    @endif

    @error($errorKey)
        <div id="{{ $id }}-error" class="form-feedback-custom invalid-custom">
            <i class="bi bi-exclamation-circle-fill" aria-hidden="true"></i> {{ $message }}
        </div>
    @enderror
</div>
