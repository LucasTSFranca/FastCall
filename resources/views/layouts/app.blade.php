<!DOCTYPE html>
@php
    $savedCustomThemeColors = auth()->user()?->cores_tema_personalizado ?? [];
    $customThemeColors = array_merge(
        config('themes.personalizado.colors'),
        [
            'background' => $savedCustomThemeColors['background'] ?? config('themes.personalizado.colors.background'),
            'buttons' => $savedCustomThemeColors['buttons'] ?? $savedCustomThemeColors['primary'] ?? config('themes.personalizado.colors.buttons'),
            'text' => $savedCustomThemeColors['text'] ?? config('themes.personalizado.colors.text'),
        ],
    );
    $activeTheme = auth()->user()?->active_theme ?? 'dark';
    $userName = auth()->user()->nome;
    $userInitials = collect(explode(' ', trim($userName)))
        ->filter()
        ->take(2)
        ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('');
@endphp
<html lang="pt-BR" data-theme="{{ $activeTheme }}" data-theme-update-url="{{ route('theme.update') }}"
      style="--custom-background: {{ $customThemeColors['background'] }}; --custom-buttons: {{ $customThemeColors['buttons'] }}; --custom-text: {{ $customThemeColors['text'] }}; --custom-button-label: {{ \App\Support\ThemeColors::contrastText($customThemeColors['buttons']) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#5b4bf0">
    <title>@yield('title', 'FastCall') — Gestão de Filas</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<div class="app-shell">

    {{-- ── Sidebar ─────────────────────────────────────────────────────── --}}
    <aside class="sidebar" id="sidebar" aria-label="Menu principal">
        <div class="sidebar-head">
            <a href="{{ route('dashboard') }}" aria-label="FastCall — Painel principal">
                <x-brand />
            </a>
            <button type="button" class="icon-btn sidebar-close" data-sidebar-close aria-label="Fechar menu">
                <x-icon name="x" />
            </button>
        </div>

        <nav class="sidebar-nav" aria-label="Navegação principal">
            <p class="nav-section">Operação</p>
            <a href="{{ route('dashboard') }}"
               class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
               @if(request()->routeIs('dashboard')) aria-current="page" @endif>
                <span class="nav-icon"><x-icon name="home" :size="17" /></span>
                Painel
            </a>
            <a href="{{ route('queue.index') }}"
               class="nav-link {{ request()->routeIs('queue.*') ? 'active' : '' }}"
               @if(request()->routeIs('queue.*')) aria-current="page" @endif>
                <span class="nav-icon"><x-icon name="queue" :size="17" /></span>
                Fila
            </a>
            @if(auth()->user()->isAdmin() || auth()->user()->isManager())
                <a href="{{ route('reports.index') }}"
                   class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}"
                   @if(request()->routeIs('reports.*')) aria-current="page" @endif>
                    <span class="nav-icon"><x-icon name="chart" :size="17" /></span>
                    Relatórios
                </a>
            @endif
            @if(auth()->user()->canManageTables())
                <a href="{{ route('tables.index') }}"
                   class="nav-link {{ request()->routeIs('tables.*') ? 'active' : '' }}"
                   @if(request()->routeIs('tables.*')) aria-current="page" @endif>
                    <span class="nav-icon"><x-icon name="table" :size="17" /></span>
                    Mesas
                </a>
            @endif

            @if(auth()->user()->isAdmin())
                <p class="nav-section">Administração</p>
                <a href="{{ route('admin.companies.index') }}"
                   class="nav-link {{ request()->routeIs('admin.companies.*') ? 'active' : '' }}"
                   @if(request()->routeIs('admin.companies.*')) aria-current="page" @endif>
                    <span class="nav-icon"><x-icon name="building" :size="17" /></span>
                    Empresas
                </a>
                <a href="{{ route('admin.users.index') }}"
                   class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"
                   @if(request()->routeIs('admin.users.*')) aria-current="page" @endif>
                    <span class="nav-icon"><x-icon name="users" :size="17" /></span>
                    Usuários
                </a>
            @elseif(auth()->user()->isManager())
                <p class="nav-section">Equipe</p>
                <a href="{{ route('employees.create') }}"
                   class="nav-link {{ request()->routeIs('employees.*') ? 'active' : '' }}"
                   @if(request()->routeIs('employees.*')) aria-current="page" @endif>
                    <span class="nav-icon"><x-icon name="user-plus" :size="17" /></span>
                    Adicionar funcionário
                </a>
            @endif
        </nav>

        <div class="sidebar-foot">
            {{-- Seletor de tema --}}
            <div class="sidebar-panel">
                <p class="sidebar-panel-label"><x-icon name="palette" :size="13" /> Aparência</p>
                <div class="theme-control">
                    <div class="theme-switcher" role="group" aria-labelledby="theme-control-label">
                        <span id="theme-control-label" class="visually-hidden">Aparência</span>
                        @foreach(config('themes') as $themeKey => $theme)
                            <button
                                class="theme-dot theme-{{ $themeKey }} {{ $activeTheme === $themeKey ? 'active' : '' }}"
                                data-theme="{{ $themeKey }}"
                                style="--theme-swatch: {{ $themeKey === 'personalizado' ? $customThemeColors['buttons'] : $theme['swatch'] }}; --theme-secondary-swatch: {{ $themeKey === 'personalizado' ? $customThemeColors['background'] : $theme['secondary'] }}"
                                title="{{ $theme['name'] }} — {{ $theme['harmony'] }}"
                                aria-label="Usar tema {{ $theme['name'] }}, harmonia {{ $theme['harmony'] }}"
                                aria-pressed="{{ $activeTheme === $themeKey ? 'true' : 'false' }}"
                                type="button"
                            ></button>
                        @endforeach
                    </div>

                    <details class="theme-customizer" id="theme-customizer" {{ $activeTheme !== 'personalizado' ? 'hidden' : '' }}>
                        <summary>Personalizar cores</summary>
                        <form id="custom-theme-form" class="theme-customizer-panel">
                            <p>As cores personalizadas são opcionais e salvas somente para sua conta.</p>
                            @foreach([
                                'background' => 'Fundo',
                                'buttons' => 'Botões',
                                'text' => 'Textos',
                            ] as $colorKey => $colorLabel)
                                <label class="theme-color-field" for="theme-color-{{ $colorKey }}">
                                    <span>{{ $colorLabel }}</span>
                                    <input
                                        id="theme-color-{{ $colorKey }}"
                                        name="cores[{{ $colorKey }}]"
                                        type="color"
                                        value="{{ $customThemeColors[$colorKey] }}"
                                        data-custom-color="{{ $colorKey }}"
                                    >
                                </label>
                            @endforeach
                            <button class="btn btn-accent btn-sm" type="submit">Salvar cores</button>
                        </form>
                    </details>

                    <span id="theme-status" class="theme-status" role="status" aria-live="polite"></span>
                </div>
            </div>

            <div class="user-card">
                <span class="avatar" aria-hidden="true">{{ $userInitials }}</span>
                <span class="user-meta">
                    <span class="user-name">{{ $userName }}</span>
                    <span class="role-pill">{{ __('ui.roles.' . auth()->user()->perfil) }}</span>
                </span>
                <form method="POST" action="{{ route('logout') }}" style="margin-left:auto;">
                    @csrf
                    <button type="submit" class="icon-btn" title="Sair" aria-label="Sair da conta">
                        <x-icon name="logout" :size="18" />
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <div class="sidebar-backdrop" data-sidebar-close aria-hidden="true"></div>

    {{-- ── Conteúdo ────────────────────────────────────────────────────── --}}
    <div class="app-main">
        <header class="topbar">
            <button type="button" class="icon-btn icon-btn--bordered" data-sidebar-open aria-label="Abrir menu">
                <x-icon name="menu" :size="20" />
            </button>
            <a href="{{ route('dashboard') }}" class="brand-lockup" aria-label="FastCall — Painel">
                <x-brand />
            </a>
            <span class="avatar" aria-hidden="true">{{ $userInitials }}</span>
        </header>

        <main class="main-content">
            @if(session('success'))
                <div class="alert alert-success" role="status">
                    <x-icon name="check-circle" :size="18" />
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger" role="alert">
                    <x-icon name="alert" :size="18" />
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

@stack('scripts')
</body>
</html>
