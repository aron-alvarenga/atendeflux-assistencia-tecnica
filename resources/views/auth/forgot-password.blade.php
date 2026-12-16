<x-layouts.auth title="Esqueci a senha" subtitle="Informe seu e-mail e enviaremos um link para você criar uma nova senha.">
    <form method="POST" action="{{ route('password.email') }}" novalidate>
        @csrf

        <x-auth.input name="email" type="email" label="E-mail" icon="envelope"
                      placeholder="nome@empresa.com.br" autocomplete="email" required autofocus />

        <button type="submit" class="btn-login">
            <span>Enviar link</span>
            <i class="bi bi-send" aria-hidden="true"></i>
        </button>
    </form>

    <p class="login-footer-text mt-4">
        Lembrou a senha? <a href="{{ route('login') }}">Voltar para o login</a>
    </p>
</x-layouts.auth>
