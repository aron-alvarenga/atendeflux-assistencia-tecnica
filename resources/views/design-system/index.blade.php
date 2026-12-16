<x-layouts.app
    title="Design system"
    subtitle="Layouts e componentes Blade do AtendeFlux. Página visível só em ambiente local."
    :breadcrumbs="['Design system' => null]"
>
    <x-slot:actions>
        <x-button variant="light" size="sm" icon="box-arrow-in-right" :href="route('design-system.layout', 'auth')">Layout auth</x-button>
        <x-button variant="light" size="sm" icon="globe" :href="route('design-system.layout', 'public')">Layout public</x-button>
    </x-slot:actions>

    <div class="row g-4 mb-4">
        {{-- Cores --}}
        <div class="col-12">
            <x-card title="Cores" subtitle="Tokens de resources/css/spark/main.css (seção 2). Use as variáveis, não hex novos.">
                <div class="row g-3">
                    @foreach ([
                        'forest-dark' => '--brand-forest-dark',
                        'forest-medium' => '--brand-forest-medium',
                        'forest-light' => '--brand-forest-light',
                        'lime' => '--brand-lime',
                        'green' => '--sys-green',
                        'red' => '--sys-red',
                        'orange' => '--sys-orange',
                        'canvas' => '--bs-body-bg',
                    ] as $swatch => $token)
                        <div class="col-6 col-md-3">
                            <div class="ds-swatch ds-swatch-{{ $swatch }} mb-2"></div>
                            <code class="small">{{ $token }}</code>
                        </div>
                    @endforeach
                </div>
            </x-card>
        </div>

        {{-- Botões --}}
        <div class="col-12 col-lg-6">
            <x-card title="Botões" subtitle="<x-button variant size icon href>" class="h-100">
                <h3 class="h6 mb-3">Variantes</h3>
                <div class="d-flex flex-wrap gap-2 mb-4">
                    <x-button>Primário</x-button>
                    <x-button variant="secondary">Secundário</x-button>
                    <x-button variant="light">Claro</x-button>
                    <x-button variant="danger">Perigo</x-button>
                    <x-button variant="warning">Atenção</x-button>
                </div>

                <h3 class="h6 mb-3">Contorno</h3>
                <div class="d-flex flex-wrap gap-2 mb-4">
                    <x-button variant="outline-primary">Contorno primário</x-button>
                    <x-button variant="outline-secondary">Contorno secundário</x-button>
                    <x-button variant="outline-danger">Contorno perigo</x-button>
                </div>

                <h3 class="h6 mb-3">Com ícone, link e tamanhos</h3>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <x-button icon="plus-lg">Nova OS</x-button>
                    <x-button variant="secondary" icon="whatsapp" href="#">Link</x-button>
                    <x-button size="lg">Grande</x-button>
                    <x-button size="sm">Pequeno</x-button>
                    <x-button disabled>Desabilitado</x-button>
                </div>
            </x-card>
        </div>

        {{-- Alertas --}}
        <div class="col-12 col-lg-6">
            <x-card title="Alertas" subtitle="<x-alert variant title dismissible>" class="h-100">
                <x-alert>Mensagem informativa padrão.</x-alert>
                <x-alert variant="success" title="Pronto:" dismissible>ordem de serviço salva com sucesso.</x-alert>
                <x-alert variant="danger" title="Erro:" dismissible>não foi possível enviar a mensagem.</x-alert>
                <x-alert variant="warning" title="Atenção:">peça com estoque abaixo do mínimo.</x-alert>
                <x-alert variant="info" title="Dica:">recolha o menu lateral pelo botão no topo.</x-alert>
            </x-card>
        </div>

        {{-- Formulário --}}
        <div class="col-12 col-lg-6">
            <x-card title="Campos" subtitle="<x-input> e <x-select> já exibem erros de validação" class="h-100">
                <x-input name="name" label="Nome do cliente" placeholder="Ex.: Maria da Silva" required />
                <x-input name="email" type="email" label="E-mail" placeholder="nome@exemplo.com" hint="Usado para enviar o comprovante da OS." />
                <x-input name="phone" label="WhatsApp" prepend="+55" placeholder="(67) 99999-9999" />
                <x-input name="price" label="Valor" prepend="R$" append="BRL" size="sm" />
                <x-input name="notes" type="textarea" label="Observações" placeholder="Defeito relatado pelo cliente..." />
                <x-input name="code" label="Código" value="OS-01024" readonly />
            </x-card>
        </div>

        <div class="col-12 col-lg-6">
            <x-card title="Seleção e validação" class="h-100">
                <x-select
                    name="status"
                    label="Status da OS"
                    placeholder="Selecione..."
                    :options="['open' => 'Aberta', 'repair' => 'Em reparo', 'ready' => 'Pronta']"
                    selected="repair"
                    required
                />
                <x-select name="technician" label="Técnico" placeholder="Sem técnico" :options="[]" hint="Opções também podem vir pelo slot.">
                    <option value="1">João</option>
                    <option value="2">Marina</option>
                </x-select>
                <x-input name="demo_invalid" label="Campo com erro" value="email-invalido" />
                <x-select name="demo_invalid_select" label="Seleção com erro" placeholder="Selecione..." :options="['a' => 'Opção A']" />
            </x-card>
        </div>

        {{-- Badges e modal --}}
        <div class="col-12 col-lg-6">
            <x-card title="Badges" subtitle="<x-badge variant>">
                <div class="d-flex flex-wrap gap-2">
                    <x-badge variant="success">Pronta</x-badge>
                    <x-badge variant="pending">Em reparo</x-badge>
                    <x-badge variant="failed">Cancelada</x-badge>
                    <x-badge variant="info">Aberta</x-badge>
                    <x-badge>Entregue</x-badge>
                </div>
            </x-card>
        </div>

        <div class="col-12 col-lg-6">
            <x-card title="Modal" subtitle="<x-modal id title size static>">
                <x-button icon="window" data-bs-toggle="modal" data-bs-target="#ds-modal">Abrir modal</x-button>
            </x-card>
        </div>

        {{-- Tabela + paginação --}}
        <div class="col-12">
            <x-table :colspan="6">
                <x-slot:toolbar>
                    <div class="table-search-box">
                        <i class="bi bi-search table-search-icon" aria-hidden="true"></i>
                        <input type="search" class="table-search-input" placeholder="Buscar OS ou cliente..." aria-label="Buscar">
                    </div>
                    <div class="table-filter-group">
                        <x-button variant="light" size="sm" icon="funnel">Filtrar</x-button>
                    </div>
                </x-slot:toolbar>

                <x-slot:head>
                    <th>OS</th>
                    <th>Cliente</th>
                    <th>Aparelho</th>
                    <th>Valor</th>
                    <th>Status</th>
                    <th class="text-center">Ações</th>
                </x-slot:head>

                @foreach ($orders as $order)
                    <tr>
                        <td class="table-order-id">{{ $order['number'] }}</td>
                        <td class="table-product-name">{{ $order['customer'] }}</td>
                        <td>{{ $order['device'] }}</td>
                        <td class="table-amount">{{ $order['total'] }}</td>
                        <td><x-badge :variant="$order['variant']">{{ $order['status'] }}</x-badge></td>
                        <td>
                            <div class="d-flex justify-content-center gap-1">
                                <a href="#" class="table-btn-action" title="Ver"><i class="bi bi-eye" aria-hidden="true"></i></a>
                                <a href="#" class="table-btn-action" title="Editar"><i class="bi bi-pencil" aria-hidden="true"></i></a>
                                <a href="#" class="table-btn-action delete" title="Excluir"><i class="bi bi-trash" aria-hidden="true"></i></a>
                            </div>
                        </td>
                    </tr>
                @endforeach

                <x-slot:footer>
                    <x-pagination :paginator="$orders" />
                </x-slot:footer>
            </x-table>
        </div>

        <div class="col-12">
            <x-table :colspan="3" empty="Nenhuma ordem de serviço cadastrada ainda.">
                <x-slot:head>
                    <th>OS</th>
                    <th>Cliente</th>
                    <th>Status</th>
                </x-slot:head>
            </x-table>
        </div>
    </div>

    <x-modal id="ds-modal" title="Cancelar ordem de serviço" static>
        <p class="mb-3">Tem certeza que deseja cancelar a <strong>OS-01024</strong>? O cliente será avisado.</p>
        <x-input name="reason" type="textarea" label="Motivo" required />

        <x-slot:footer>
            <x-button variant="light" data-bs-dismiss="modal">Voltar</x-button>
            <x-button variant="danger" icon="x-circle">Cancelar OS</x-button>
        </x-slot:footer>
    </x-modal>
</x-layouts.app>
