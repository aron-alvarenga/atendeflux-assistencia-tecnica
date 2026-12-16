@props([
    'title' => null,
    'subtitle' => null,
    'breadcrumbs' => [],
])

{{--
    Layout das telas internas: menu lateral, barra superior, cabeçalho da página e rodapé.
    Uso: <x-layouts.app title="Clientes" subtitle="..." :breadcrumbs="['Clientes' => null]">
             <x-slot:actions>...</x-slot:actions>
             conteúdo
         </x-layouts.app>
--}}
<x-layouts.base :title="$title">
    <x-layout.sidebar />

    <div class="main-wrapper">
        <x-layout.navbar />

        @if ($title)
            <div class="page-header">
                <div>
                    <h1 class="page-title">{{ $title }}</h1>
                    @if ($subtitle)
                        <p class="page-subtitle">{{ $subtitle }}</p>
                    @endif
                </div>

                <div class="d-flex flex-wrap align-items-center gap-3">
                    @if ($breadcrumbs)
                        <nav aria-label="Trilha de navegação">
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item">
                                    <a href="{{ url('/') }}" class="text-decoration-none text-muted-green">Início</a>
                                </li>
                                @foreach ($breadcrumbs as $label => $url)
                                    @if ($url && ! $loop->last)
                                        <li class="breadcrumb-item">
                                            <a href="{{ $url }}" class="text-decoration-none text-muted-green">{{ $label }}</a>
                                        </li>
                                    @else
                                        <li class="breadcrumb-item active text-main" aria-current="page">{{ $label }}</li>
                                    @endif
                                @endforeach
                            </ol>
                        </nav>
                    @endif

                    {{ $actions ?? '' }}
                </div>
            </div>
        @endif

        <x-layout.flash-messages />

        <main class="flex-grow-1">
            {{ $slot }}
        </main>

        <x-layout.footer />
    </div>

    @isset($scripts)
        <x-slot:scripts>{{ $scripts }}</x-slot:scripts>
    @endisset
</x-layouts.base>
