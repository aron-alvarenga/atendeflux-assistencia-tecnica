<x-layouts.public title="Orçamento OS-01024">
    <x-card title="Orçamento da OS-01024" subtitle="iPhone 13 · troca de tela">
        <x-slot:actions>
            <x-badge variant="pending">Aguardando aprovação</x-badge>
        </x-slot:actions>

        <x-table :colspan="3">
            <x-slot:head>
                <th>Item</th>
                <th>Qtd.</th>
                <th>Valor</th>
            </x-slot:head>
            <tr>
                <td class="table-product-name">Tela OLED iPhone 13</td>
                <td>1</td>
                <td class="table-amount">R$ 890,00</td>
            </tr>
            <tr>
                <td class="table-product-name">Mão de obra</td>
                <td>1</td>
                <td class="table-amount">R$ 150,00</td>
            </tr>
        </x-table>

        <div class="d-flex flex-wrap justify-content-end gap-2 mt-4">
            <x-button variant="outline-danger" icon="x-lg">Recusar</x-button>
            <x-button icon="check-lg">Aprovar orçamento</x-button>
        </div>
    </x-card>

    <p class="text-center text-muted-green small mt-4">
        Prévia do layout <code>public</code>. <a href="{{ route('design-system') }}">Voltar ao design system</a>
    </p>
</x-layouts.public>
