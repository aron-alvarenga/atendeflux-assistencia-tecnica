<x-layouts.auth title="Convite inválido" class="text-center">
    <div class="mb-3 text-lime empty-state-icon">
        <i class="bi bi-envelope-x" aria-hidden="true"></i>
    </div>
    <h1 class="error-subtitle">Convite inválido ou expirado</h1>
    <p class="error-desc">
        Este link não vale mais. Peça ao administrador da loja para reenviar o convite.
    </p>
    <div class="error-actions-group">
        <x-button :href="route('login')" icon="box-arrow-in-right">Ir para o login</x-button>
    </div>
</x-layouts.auth>
