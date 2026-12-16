<x-layouts.auth title="Entrar" subtitle="Entre para acessar o painel da sua assistência.">
    <form method="POST" action="{{ route('login.store') }}" novalidate>
        @csrf

        <x-auth.input name="email" type="email" label="E-mail" icon="envelope"
                      placeholder="nome@empresa.com.br" autocomplete="username" required autofocus />

        <x-auth.input name="password" type="password" label="Senha" icon="shield-lock"
                      placeholder="••••••••" autocomplete="current-password" required />

        <div class="login-options">
            <label class="custom-control-label">
                <input type="checkbox" class="custom-checkbox-input" name="remember" value="1" @checked(old('remember'))>
                <span>Lembrar de mim</span>
            </label>
            <a href="{{ route('password.request') }}" class="forgot-password-link">Esqueci a senha</a>
        </div>

        <button type="submit" class="btn-login">
            <span>Entrar</span>
            <i class="bi bi-arrow-right" aria-hidden="true"></i>
        </button>
    </form>

    <p class="login-footer-text mt-4">
        Ainda não tem conta? <a href="{{ route('register') }}">Cadastre-se</a>
    </p>
</x-layouts.auth>
