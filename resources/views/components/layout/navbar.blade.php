@php($user = auth()->user())

<header class="navbar-custom">
    <div class="navbar-left">
        <button type="button" class="btn-desktop-toggle d-none d-xl-flex align-items-center justify-content-center me-3"
                id="desktop-sidebar-toggle" aria-label="Recolher menu lateral" aria-pressed="false">
            <i class="bi bi-chevron-bar-left" aria-hidden="true"></i>
        </button>

        <button type="button" class="sidebar-toggle-btn me-2" id="sidebar-toggle"
                aria-label="Abrir menu" aria-controls="sidebar" aria-expanded="false">
            <i class="bi bi-list" aria-hidden="true"></i>
        </button>

        {{ $left ?? '' }}
    </div>

    <div class="navbar-actions">
        <button type="button" class="navbar-action-btn me-1" id="btn-fullscreen" aria-label="Tela cheia">
            <i class="bi bi-arrows-fullscreen" aria-hidden="true"></i>
        </button>

        @if ($user)
            <div class="dropdown ms-2">
                <button class="navbar-profile-btn dropdown-toggle" type="button" data-bs-toggle="dropdown"
                        aria-expanded="false" id="profile-dropdown">
                    <img src="{{ Vite::asset('resources/images/avatar.png') }}" alt="" class="navbar-profile-img">
                    <span class="navbar-profile-name d-none d-md-inline">{{ $user->name }}</span>
                    <i class="bi bi-chevron-down navbar-profile-caret" aria-hidden="true"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end dropdown-menu-profile" aria-labelledby="profile-dropdown">
                    <li class="dropdown-header">Olá, {{ str($user->name)->before(' ') }}!</li>
                    <li>
                        <span class="dropdown-item-text small text-muted-green">
                            <i class="bi bi-shop" aria-hidden="true"></i> {{ $user->loja?->nome }}
                            · {{ $user->papel?->label() }}
                        </span>
                    </li>
                    @can('update', $user->loja)
                        <li><a class="dropdown-item" href="{{ route('loja.edit') }}"><i class="bi bi-gear" aria-hidden="true"></i> Configurações</a></li>
                    @endcan
                    @if (Route::has('logout'))
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="bi bi-box-arrow-right" aria-hidden="true"></i> Sair
                                </button>
                            </form>
                        </li>
                    @endif
                </ul>
            </div>
        @endif
    </div>
</header>
