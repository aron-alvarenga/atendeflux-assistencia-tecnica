<x-layouts.auth title="Criar conta" subtitle="Cadastre sua assistência para começar a usar o {{ config('app.name') }}.">
    <form method="POST" action="{{ route('register.store') }}" novalidate>
        @csrf

        <x-auth.input name="loja" label="Nome da loja" icon="shop"
                      placeholder="Ex.: Cell Fix Assistência" autocomplete="organization" required autofocus />

        <x-auth.input name="name" label="Seu nome" icon="person"
                      placeholder="Seu nome completo" autocomplete="name" required />

        <x-auth.input name="email" type="email" label="E-mail" icon="envelope"
                      placeholder="nome@empresa.com.br" autocomplete="email" required />

        <x-auth.input name="password" type="password" label="Senha" icon="shield-lock"
                      placeholder="••••••••" autocomplete="new-password" required
                      hint="Mínimo de 8 caracteres, com letras e números." />

        <x-auth.input name="password_confirmation" type="password" label="Confirme a senha" icon="shield-check"
                      placeholder="••••••••" autocomplete="new-password" required />

        <button type="submit" class="btn-login">
            <span>Criar conta</span>
            <i class="bi bi-arrow-right" aria-hidden="true"></i>
        </button>
    </form>

    <p class="login-footer-text mt-4">
        Já tem conta? <a href="{{ route('login') }}">Entrar</a>
    </p>
</x-layouts.auth>
