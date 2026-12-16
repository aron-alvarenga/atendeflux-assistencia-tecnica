@props([
    'title' => null,
])

{{--
    Layout público, para páginas abertas ao cliente final sem login
    (ex.: aprovação de orçamento, acompanhamento de OS).
--}}
<x-layouts.base :title="$title">
    <div class="public-wrapper">
        <header class="public-header">
            <span class="sidebar-brand">
                <i class="bi bi-tools" aria-hidden="true"></i>
                <span>{{ $brand ?? config('app.name') }}</span>
            </span>
        </header>

        <main {{ $attributes->class(['public-main']) }}>
            <x-layout.flash-messages />

            {{ $slot }}
        </main>

        <footer class="public-footer">
            <strong>{{ config('app.name') }}</strong>
            <span class="footer-separator">|</span>
            <x-layout.template-credit />
        </footer>
    </div>
</x-layouts.base>
