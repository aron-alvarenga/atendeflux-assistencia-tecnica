@props([
    'paginator',
])

{{--
    Paginação com resumo ("Mostrando 1 a 15 de 40 registros").
    Aceita LengthAwarePaginator, Paginator e CursorPaginator.
--}}
@if ($paginator->isNotEmpty())
    @php
        $isLengthAware = $paginator instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator;
        $links = $isLengthAware ? $paginator->onEachSide(1) : $paginator;
    @endphp

    <div {{ $attributes->class(['pagination-custom w-100']) }}>
        <span class="table-pagination-info">
            @if ($isLengthAware)
                Mostrando {{ $paginator->firstItem() }} a {{ $paginator->lastItem() }} de {{ $paginator->total() }} registros
            @else
                Mostrando {{ $paginator->count() }} registros
            @endif
        </span>

        {{ $links->links('pagination::spark') }}
    </div>
@endif
