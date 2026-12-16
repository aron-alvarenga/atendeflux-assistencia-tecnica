@props([
    'title' => null,
    'subtitle' => null,
])

{{-- Slot opcional "actions": botões à direita do título. --}}
<div {{ $attributes->class(['card border-light shadow-sm p-4']) }}>
    @if ($title || isset($actions))
        <div class="d-flex flex-wrap align-items-start justify-content-between gap-2 mb-4">
            <div>
                @if ($title)
                    <h2 class="card-title h5 mb-0">{{ $title }}</h2>
                @endif
                @if ($subtitle)
                    <p class="text-muted-green small mb-0 mt-1">{{ $subtitle }}</p>
                @endif
            </div>
            @isset($actions)
                <div class="d-flex flex-wrap gap-2">{{ $actions }}</div>
            @endisset
        </div>
    @endif

    {{ $slot }}
</div>
