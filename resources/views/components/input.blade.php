@props([
    'name',
    'label' => null,
    'type' => 'text',
    'id' => null,
    'value' => null,
    'hint' => null,
    'size' => null,     // sm, lg
    'prepend' => null,  // texto ou HTML antes do campo
    'append' => null,   // texto ou HTML depois do campo
    'required' => false,
])

@php
    $errors ??= new \Illuminate\Support\ViewErrorBag;
    $id ??= str_replace(['[', ']'], ['-', ''], $name);
    $errorKey = trim(str_replace(['[', ']'], ['.', ''], $name), '.');
    $hasError = $errors->has($errorKey);
    $isTextarea = $type === 'textarea';
    $currentValue = $type === 'password' ? null : old($errorKey, $value);
    $describedBy = collect([$hint ? $id.'-hint' : null, $hasError ? $id.'-error' : null])->filter()->implode(' ');

    $inputAttributes = $attributes->class([
        'form-control-custom',
        'form-control-custom-'.$size => $size,
        'is-invalid-custom' => $hasError,
    ])->merge([
        'id' => $id,
        'name' => $name,
        'required' => $required,
        'aria-invalid' => $hasError ? 'true' : null,
        'aria-describedby' => $describedBy ?: null,
    ]);
@endphp

<div class="mb-3">
    @if ($label)
        <label for="{{ $id }}" class="form-label-custom">
            {{ $label }}@if ($required)<span class="form-required" aria-hidden="true">*</span>@endif
        </label>
    @endif

    @if ($prepend || $append)
        <div class="input-group-custom">
            @if ($prepend)<span class="input-group-text-custom">{{ $prepend }}</span>@endif
    @endif

    @if ($isTextarea)
        <textarea {{ $inputAttributes->merge(['rows' => 3]) }}>{{ $currentValue }}</textarea>
    @else
        <input type="{{ $type }}" value="{{ $currentValue }}" {{ $inputAttributes }}>
    @endif

    @if ($prepend || $append)
            @if ($append)<span class="input-group-text-custom">{{ $append }}</span>@endif
        </div>
    @endif

    @if ($hint)
        <small id="{{ $id }}-hint" class="form-hint-custom">{{ $hint }}</small>
    @endif

    @error($errorKey)
        <div id="{{ $id }}-error" class="form-feedback-custom invalid-custom">
            <i class="bi bi-exclamation-circle-fill" aria-hidden="true"></i> {{ $message }}
        </div>
    @enderror
</div>
