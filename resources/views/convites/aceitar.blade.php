<x-layouts.auth title="Aceitar convite" subtitle="Você foi convidado para a equipe da {{ $convite->loja->nome }} como {{ $convite->papel->label() }}.">
    <form method="POST" action="{{ route('convites.aceitar.store', $token) }}" novalidate>
        @csrf

        <div class="login-form-group">
            <span class="login-form-label">E-mail</span>
            <div class="login-input-group">
                <i class="bi bi-envelope input-icon" aria-hidden="true"></i>
                <input type="email" class="login-input" value="{{ $convite->email }}" disabled aria-label="E-mail">
            </div>
        </div>

        <x-auth.input name="name" label="Seu nome" icon="person"
                      placeholder="Seu nome completo" autocomplete="name" required autofocus />

        <x-auth.input name="password" type="password" label="Crie uma senha" icon="shield-lock"
                      placeholder="••••••••" autocomplete="new-password" required
                      hint="Mínimo de 8 caracteres, com letras e números." />

        <x-auth.input name="password_confirmation" type="password" label="Confirme a senha" icon="shield-check"
                      placeholder="••••••••" autocomplete="new-password" required />

        <button type="submit" class="btn-login">
            <span>Entrar na equipe</span>
            <i class="bi bi-arrow-right" aria-hidden="true"></i>
        </button>
    </form>
</x-layouts.auth>
