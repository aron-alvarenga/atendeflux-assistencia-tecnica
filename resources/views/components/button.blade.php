@props([
    'variant' => 'primary', // primary, secondary, light, danger, warning, outline-primary, outline-secondary, outline-danger
    'size' => null,         // sm, lg
    'icon' => null,         // nome do Bootstrap Icon, ex.: "plus-lg"
    'href' => null,         // se informado, renderiza <a>
    'type' => 'button',
])

@php
    $classes = [
        'btn-custom',
        'btn-custom-'.$variant,
        'btn-custom-'.$size => $size,
    ];
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($classes) }}>
        @if ($icon)<i class="bi bi-{{ $icon }}" aria-hidden="true"></i>@endif
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->class($classes) }}>
        @if ($icon)<i class="bi bi-{{ $icon }}" aria-hidden="true"></i>@endif
        {{ $slot }}
    </button>
@endif
