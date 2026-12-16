<x-layouts.auth title="Entrar" subtitle="Entre para acessar o painel da sua assistência.">
    <form method="GET" action="{{ route('design-system') }}">
        <x-auth.input name="email" type="email" label="E-mail" icon="envelope" placeholder="nome@empresa.com.br" />
        <x-auth.input name="password" type="password" label="Senha" icon="shield-lock" placeholder="••••••••" />

        <div class="login-options">
            <label class="custom-control-label">
                <input type="checkbox" class="custom-checkbox-input" name="remember">
                <span>Lembrar de mim</span>
            </label>
            <a href="#" class="forgot-password-link">Esqueci a senha</a>
        </div>

        <button type="submit" class="btn-login">
            <span>Entrar</span>
            <i class="bi bi-arrow-right" aria-hidden="true"></i>
        </button>
    </form>

    <p class="login-footer-text mt-4">
        Prévia do layout <code>auth</code> com <code>&lt;x-auth.input&gt;</code>. As telas reais estão em <code>resources/views/auth</code>.
        <a href="{{ route('design-system') }}">Voltar ao design system</a>
    </p>
</x-layouts.auth>
