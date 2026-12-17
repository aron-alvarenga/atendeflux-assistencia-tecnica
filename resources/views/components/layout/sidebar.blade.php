@php
    $user = auth()->user();

    $allowed = function (array $item) use ($user): bool {
        if (! isset($item['can'])) {
            return true;
        }

        [$ability, $argument] = $item['can'];

        return (bool) $user?->can($ability, $argument === 'loja' ? $user->loja : $argument);
    };

    $sections = collect(config('navigation', []))
        ->reject(fn (array $section) => ($section['local'] ?? false) && ! app()->isLocal())
        ->map(function (array $section) use ($allowed) {
            $section['items'] = collect($section['items'] ?? [])
                ->filter(fn (array $item) => \Illuminate\Support\Facades\Route::has($item['route']))
                ->filter($allowed)
                ->all();

            return $section;
        })
        ->filter(fn (array $section) => $section['items'] !== []);
@endphp

<aside class="sidebar-wrapper" id="sidebar" aria-label="Menu principal">
    <a href="{{ url('/') }}" class="sidebar-brand">
        <i class="bi bi-tools" aria-hidden="true"></i>
        <span>{{ config('app.name') }}</span>
    </a>

    <nav class="flex-grow-1 overflow-y-auto">
        @foreach ($sections as $section)
            <div class="sidebar-menu-section">
                <div class="sidebar-menu-title">{{ $section['title'] }}</div>
                <ul class="sidebar-menu-list">
                    @foreach ($section['items'] as $item)
                        @php($active = request()->routeIs($item['active'] ?? $item['route'].'*'))
                        <li class="sidebar-menu-item">
                            <a href="{{ route($item['route']) }}"
                               @class(['sidebar-menu-link', 'active' => $active])
                               title="{{ $item['label'] }}"
                               @if ($active) aria-current="page" @endif>
                                <i class="bi {{ $item['icon'] }}" aria-hidden="true"></i>
                                <span>{{ $item['label'] }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </nav>

    @if ($user)
        <div class="sidebar-profile">
            <img src="{{ Vite::asset('resources/images/avatar.png') }}" alt="" class="sidebar-profile-img">
            <div class="sidebar-profile-info">
                <div class="sidebar-profile-name">{{ $user->name }}</div>
                <div class="sidebar-profile-email">{{ $user->email }}</div>
            </div>
        </div>
    @endif
</aside>
