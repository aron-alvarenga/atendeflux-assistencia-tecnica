<x-layouts.auth title="Acesso negado" class="text-center">
    <div class="error-title-huge" aria-hidden="true">
        <span>4</span>
        <i class="bi bi-asterisk"></i>
        <span>3</span>
    </div>

    <h1 class="error-subtitle">Acesso negado</h1>
    <p class="error-desc">
        Você não tem permissão para acessar esta página. Se precisar, fale com o administrador da sua loja.
    </p>

    <div class="error-actions-group">
        <x-button :href="url('/')" icon="house">Voltar ao início</x-button>
    </div>
</x-layouts.auth>
