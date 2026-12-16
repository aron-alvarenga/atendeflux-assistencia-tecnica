<x-layouts.auth title="Página não encontrada" class="text-center">
    <div class="error-title-huge" aria-hidden="true">
        <span>4</span>
        <i class="bi bi-asterisk"></i>
        <span>4</span>
    </div>

    <h1 class="error-subtitle">Página não encontrada</h1>
    <p class="error-desc">
        A página que você procura pode ter sido removida, mudado de endereço ou estar indisponível no momento.
    </p>

    <div class="error-actions-group">
        <x-button :href="url('/')" icon="house">Voltar ao início</x-button>
    </div>
</x-layouts.auth>
