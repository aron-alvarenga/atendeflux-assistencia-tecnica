@props([
    'variant' => 'neutral', // success, pending, failed, info, neutral
])

<span {{ $attributes->class(['badge-table', $variant]) }}>{{ $slot }}</span>
