<x-layouts.app title="Usuários" subtitle="Equipe da {{ auth()->user()->loja->nome }}." :breadcrumbs="['Usuários' => null]">
    <div class="row g-4">
        <div class="col-12 col-xxl-8">
            <x-table :colspan="4">
                <x-slot:head>
                    <th>Nome</th>
                    <th>E-mail</th>
                    <th>Papel</th>
                    <th class="text-center">Ações</th>
                </x-slot:head>

                @foreach ($users as $user)
                    <tr>
                        <td class="table-product-name">
                            {{ $user->name }}
                            @if ($user->is(auth()->user()))
                                <span class="text-muted small">(você)</span>
                            @endif
                        </td>
                        <td>{{ $user->email }}</td>
                        <td>
                            @can('updatePapel', $user)
                                <form method="POST" action="{{ route('users.update', $user) }}" class="d-flex gap-2 align-items-center">
                                    @csrf
                                    @method('PUT')
                                    <label for="papel-{{ $user->id }}" class="visually-hidden">Papel de {{ $user->name }}</label>
                                    <select id="papel-{{ $user->id }}" name="papel" class="form-select-custom form-control-custom-sm"
                                            onchange="this.form.requestSubmit()">
                                        @foreach ($papeis as $value => $label)
                                            <option value="{{ $value }}" @selected($user->papel->value === $value)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    <noscript><x-button type="submit" size="sm" variant="light">Salvar</x-button></noscript>
                                </form>
                            @else
                                <x-badge :variant="$user->papel->badge()">{{ $user->papel->label() }}</x-badge>
                            @endcan
                        </td>
                        <td class="text-center">
                            @can('delete', $user)
                                <x-button variant="outline-danger" size="sm" icon="person-x"
                                          data-bs-toggle="modal" data-bs-target="#remover-{{ $user->id }}">
                                    Remover
                                </x-button>
                            @endcan
                        </td>
                    </tr>
                @endforeach
            </x-table>

            @if ($convites->isNotEmpty())
                <h2 class="h5 mt-4 mb-3">Convites pendentes</h2>
                <x-table :colspan="4">
                    <x-slot:head>
                        <th>E-mail</th>
                        <th>Papel</th>
                        <th>Expira</th>
                        <th class="text-center">Ações</th>
                    </x-slot:head>

                    @foreach ($convites as $convite)
                        <tr>
                            <td class="table-product-name">{{ $convite->email }}</td>
                            <td><x-badge :variant="$convite->papel->badge()">{{ $convite->papel->label() }}</x-badge></td>
                            <td>{{ $convite->expira_em->format('d/m/Y H:i') }}</td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <form method="POST" action="{{ route('convites.resend', $convite) }}">
                                        @csrf
                                        <x-button type="submit" variant="light" size="sm" icon="arrow-repeat">Reenviar</x-button>
                                    </form>
                                    <form method="POST" action="{{ route('convites.destroy', $convite) }}">
                                        @csrf
                                        @method('DELETE')
                                        <x-button type="submit" variant="outline-danger" size="sm" icon="x-lg">Cancelar</x-button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </x-table>
            @endif
        </div>

        <div class="col-12 col-xxl-4">
            <x-card title="Convidar pessoa" subtitle="Ela recebe um link por e-mail, válido por {{ \App\Models\Convite::VALIDADE_EM_DIAS }} dias.">
                <form method="POST" action="{{ route('convites.store') }}" novalidate>
                    @csrf
                    <x-input name="email" type="email" label="E-mail" placeholder="nome@exemplo.com" required />
                    <x-select name="papel" label="Papel" :options="$papeis" selected="tecnico" required
                              hint="Técnicos não acessam usuários, configurações nem o plano." />
                    <x-button type="submit" icon="send" class="w-100">Enviar convite</x-button>
                </form>
            </x-card>
        </div>
    </div>

    @foreach ($users as $user)
        @can('delete', $user)
            <x-modal id="remover-{{ $user->id }}" title="Remover {{ $user->name }}?">
                <p class="mb-0">{{ $user->name }} perde o acesso à {{ auth()->user()->loja->nome }} imediatamente. Esta ação não pode ser desfeita.</p>
                <x-slot:footer>
                    <x-button variant="light" data-bs-dismiss="modal">Voltar</x-button>
                    <form method="POST" action="{{ route('users.destroy', $user) }}">
                        @csrf
                        @method('DELETE')
                        <x-button type="submit" variant="danger" icon="person-x">Remover</x-button>
                    </form>
                </x-slot:footer>
            </x-modal>
        @endcan
    @endforeach
</x-layouts.app>
