<x-layouts.auth title="Redefinir senha" subtitle="Crie uma nova senha para a sua conta.">
    <form method="POST" action="{{ route('password.update') }}" novalidate>
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <x-auth.input name="email" type="email" label="E-mail" icon="envelope"
                      :value="$request->query('email')" autocomplete="username" required />

        <x-auth.input name="password" type="password" label="Nova senha" icon="shield-lock"
                      placeholder="••••••••" autocomplete="new-password" required autofocus
                      hint="Mínimo de 8 caracteres, com letras e números." />

        <x-auth.input name="password_confirmation" type="password" label="Confirme a nova senha" icon="shield-check"
                      placeholder="••••••••" autocomplete="new-password" required />

        <button type="submit" class="btn-login">
            <span>Salvar nova senha</span>
            <i class="bi bi-check-lg" aria-hidden="true"></i>
        </button>
    </form>

    <p class="login-footer-text mt-4">
        <a href="{{ route('login') }}">Voltar para o login</a>
    </p>
</x-layouts.auth>
