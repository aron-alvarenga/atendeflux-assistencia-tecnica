@props([
    'title' => null,
    'subtitle' => null,
])

{{--
    Layout de autenticação (login, recuperação de senha, cadastro):
    cartão centralizado sobre o fundo do Spark Admin.
--}}
<x-layouts.base :title="$title">
    <div class="login-wrapper">
        <div class="login-bg-shape login-bg-shape-1"></div>
        <div class="login-bg-shape login-bg-shape-2"></div>

        <main {{ $attributes->class(['login-card']) }}>
            <a href="{{ url('/') }}" class="login-brand text-decoration-none">
                <i class="bi bi-tools" aria-hidden="true"></i>
                <span>{{ config('app.name') }}</span>
            </a>

            @if ($subtitle)
                <p class="login-subtitle">{{ $subtitle }}</p>
            @endif

            <x-layout.flash-messages />

            {{ $slot }}
        </main>
    </div>
</x-layouts.base>
