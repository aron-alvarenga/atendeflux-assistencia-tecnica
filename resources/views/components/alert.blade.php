@props([
    'variant' => 'primary', // primary, success, danger, warning, info
    'title' => null,
    'icon' => null,
    'dismissible' => false,
])

@php
    $icon ??= [
        'success' => 'check-circle-fill',
        'danger' => 'exclamation-triangle-fill',
        'warning' => 'exclamation-circle-fill',
        'info' => 'lightbulb-fill',
    ][$variant] ?? 'info-circle-fill';
@endphp

<div {{ $attributes->class(['alert-custom', 'alert-custom-'.$variant])->merge([
    'role' => in_array($variant, ['danger', 'warning']) ? 'alert' : 'status',
]) }}>
    <i class="bi bi-{{ $icon }} alert-custom-icon" aria-hidden="true"></i>
    <div class="alert-custom-content">
        @if ($title)<strong>{{ $title }}</strong> @endif{{ $slot }}
    </div>
    @if ($dismissible)
        <button type="button" class="alert-custom-close" data-dismiss="alert-custom" aria-label="Fechar">
            <i class="bi bi-x-lg" aria-hidden="true"></i>
        </button>
    @endif
</div>
