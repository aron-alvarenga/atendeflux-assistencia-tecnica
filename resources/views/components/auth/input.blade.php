@props([
    'name',
    'label',
    'type' => 'text',
    'icon' => null,       // Bootstrap Icon, ex.: "envelope"
    'id' => null,
    'value' => null,
    'hint' => null,
])

{{-- Campo no estilo da tela de login do Spark Admin, com erro de validação e botão de mostrar senha. --}}
@php
    $errors ??= new \Illuminate\Support\ViewErrorBag;
    $id ??= $name;
    $isPassword = $type === 'password';
    $hasError = $errors->has($name);
    $describedBy = collect([$hint ? $id.'-hint' : null, $hasError ? $id.'-error' : null])->filter()->implode(' ');
@endphp

<div class="login-form-group">
    <label for="{{ $id }}" class="login-form-label">{{ $label }}</label>
    <div @class(['login-input-group', 'is-invalid' => $hasError])>
        @if ($icon)
            <i class="bi bi-{{ $icon }} input-icon" aria-hidden="true"></i>
        @endif

        <input type="{{ $type }}" {{ $attributes->class([
            'login-input',
            'login-input-password' => $isPassword,
            'is-invalid-custom' => $hasError,
        ])->merge([
            'id' => $id,
            'name' => $name,
            'value' => $isPassword ? null : old($name, $value),
            'aria-invalid' => $hasError ? 'true' : null,
            'aria-describedby' => $describedBy ?: null,
        ]) }}>

        @if ($isPassword)
            <button type="button" class="password-toggle-btn" data-password-toggle="{{ $id }}"
                    aria-label="Mostrar senha" aria-pressed="false">
                <i class="bi bi-eye" aria-hidden="true"></i>
            </button>
        @endif
    </div>

    @if ($hint)
        <small id="{{ $id }}-hint" class="form-hint-custom">{{ $hint }}</small>
    @endif

    @error($name)
        <div id="{{ $id }}-error" class="form-feedback-custom invalid-custom">
            <i class="bi bi-exclamation-circle-fill" aria-hidden="true"></i> {{ $message }}
        </div>
    @enderror
</div>
