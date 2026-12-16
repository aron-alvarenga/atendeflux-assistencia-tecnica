<x-layouts.auth title="Entrar" subtitle="Entre para acessar o painel da sua assistência.">
    <form method="GET" action="{{ route('design-system') }}">
        <div class="login-form-group">
            <label for="email" class="login-form-label">E-mail</label>
            <div class="login-input-group">
                <i class="bi bi-envelope input-icon" aria-hidden="true"></i>
                <input type="email" id="email" name="email" class="login-input" placeholder="nome@empresa.com.br" autocomplete="email">
            </div>
        </div>

        <div class="login-form-group">
            <label for="password" class="login-form-label">Senha</label>
            <div class="login-input-group">
                <i class="bi bi-shield-lock input-icon" aria-hidden="true"></i>
                <input type="password" id="password" name="password" class="login-input login-input-password" placeholder="••••••••" autocomplete="current-password">
                <button type="button" class="password-toggle-btn" data-password-toggle="password" aria-label="Mostrar senha" aria-pressed="false">
                    <i class="bi bi-eye" aria-hidden="true"></i>
                </button>
            </div>
        </div>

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

    <p class="login-footer-text">
        Prévia do layout <code>auth</code>. <a href="{{ route('design-system') }}">Voltar ao design system</a>
    </p>
</x-layouts.auth>
