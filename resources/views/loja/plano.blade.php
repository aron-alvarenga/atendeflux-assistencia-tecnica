<x-layouts.app title="Plano" subtitle="Assinatura da {{ $loja->nome }}." :breadcrumbs="['Plano' => null]">
    <div class="row">
        <div class="col-12 col-lg-8 col-xl-6">
            <x-card title="Plano atual">
                <x-slot:actions>
                    <x-badge variant="info">Período de teste</x-badge>
                </x-slot:actions>

                <dl class="row mb-0">
                    <dt class="col-6 text-muted fw-semibold">Usuários na equipe</dt>
                    <dd class="col-6 text-end">{{ $usuarios }}</dd>
                    <dt class="col-6 text-muted fw-semibold">Loja criada em</dt>
                    <dd class="col-6 text-end mb-0">{{ $loja->created_at->format('d/m/Y') }}</dd>
                </dl>
            </x-card>

            <x-alert variant="info" class="mt-4">
                Planos, limites e ativação após o pagamento chegam em breve.
            </x-alert>
        </div>
    </div>
</x-layouts.app>
