<x-layouts.app title="Configurações" subtitle="Dados da sua assistência." :breadcrumbs="['Configurações' => null]">
    <div class="row">
        <div class="col-12 col-lg-8 col-xl-6">
            <x-card title="Dados da loja">
                <form method="POST" action="{{ route('loja.update') }}" novalidate>
                    @csrf
                    @method('PUT')

                    <x-input name="nome" label="Nome da loja" :value="$loja->nome" required />

                    <x-button type="submit" icon="check-lg">Salvar</x-button>
                </form>
            </x-card>
        </div>
    </div>
</x-layouts.app>
