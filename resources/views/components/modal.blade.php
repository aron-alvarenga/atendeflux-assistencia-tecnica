@props([
    'id',
    'title',
    'size' => null,      // sm, lg, xl
    'static' => false,   // true: não fecha ao clicar fora (use em formulários)
])

{{--
    Abrir: <x-button data-bs-toggle="modal" data-bs-target="#meu-modal">Abrir</x-button>
    Slot opcional "footer" para os botões de ação.
--}}
<div {{ $attributes->class(['modal fade modal-custom'])->merge([
    'id' => $id,
    'tabindex' => '-1',
    'aria-labelledby' => $id.'-title',
    'aria-hidden' => 'true',
    'data-bs-backdrop' => $static ? 'static' : null,
]) }}>
    <div @class(['modal-dialog modal-dialog-centered modal-dialog-scrollable', 'modal-'.$size => $size])>
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title h5" id="{{ $id }}-title">{{ $title }}</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <div class="modal-body">
                {{ $slot }}
            </div>
            @isset($footer)
                <div class="modal-footer">{{ $footer }}</div>
            @endisset
        </div>
    </div>
</div>
