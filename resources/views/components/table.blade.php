@props([
    'empty' => 'Nenhum registro encontrado.',
    'colspan' => 1,
])

{{--
    Uso:
    <x-table :colspan="3">
        <x-slot:toolbar>busca e filtros</x-slot:toolbar>
        <x-slot:head><th>Nome</th>...</x-slot:head>
        @foreach ($itens as $item) <tr>...</tr> @endforeach
        <x-slot:footer><x-pagination :paginator="$itens" /></x-slot:footer>
    </x-table>
    Sem linhas no slot, mostra a mensagem de "empty" ocupando "colspan" colunas.
--}}
<div {{ $attributes->class(['table-card-custom']) }}>
    @isset($toolbar)
        <div class="table-header-control">{{ $toolbar }}</div>
    @endisset

    <div class="table-responsive">
        <table class="table-custom">
            @isset($head)
                <thead>
                    <tr>{{ $head }}</tr>
                </thead>
            @endisset
            <tbody>
                @if ($slot->isEmpty())
                    <tr>
                        <td colspan="{{ $colspan }}" class="text-center text-muted-green py-5">{{ $empty }}</td>
                    </tr>
                @else
                    {{ $slot }}
                @endif
            </tbody>
        </table>
    </div>

    @isset($footer)
        <div class="table-footer-control">{{ $footer }}</div>
    @endisset
</div>
