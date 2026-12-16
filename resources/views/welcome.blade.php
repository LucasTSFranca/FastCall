<!DOCTYPE html>
<html lang="pt-BR" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#5b4bf0">
    <title>FastCall — Sistema de Chamados e Filas por QR Code e NFC</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="landing">
<div class="landing-inner">
    <nav class="landing-nav">
        <x-brand />
        <div class="landing-actions">
            <button type="button" class="theme-toggle-btn" data-public-theme-toggle aria-label="Alternar entre tema claro e escuro">
                <x-icon name="sun" :size="15" class="icon-sun" />
                <x-icon name="moon" :size="15" class="icon-moon" />
                Tema
            </button>
            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-accent">Acessar painel</a>
            @else
                <a href="{{ route('login') }}" class="btn btn-accent">Acessar o sistema</a>
            @endauth
        </div>
    </nav>

    <section class="landing-hero">
        <div>
            <span class="landing-eyebrow"><span class="pulse-dot"></span> Fila em tempo real</span>
            <h1 class="landing-title">O atendimento do seu salão, <em>sem atrito</em>.</h1>
            <p class="landing-lead">
                Sistema de gestão de filas e chamados por QR Code / NFC para restaurantes.
                O cliente pede pelo smarthphone, a equipe vê na hora.
            </p>
            <div class="landing-cta">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-accent btn-lg">
                        <x-icon name="home" :size="18" /> Ir para o painel
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-accent btn-lg">
                        <x-icon name="bolt" :size="18" /> Entrar no sistema
                    </a>
                @endauth
            </div>
        </div>

        <div class="landing-media">
            <img src="{{ asset('images/hero-food.jpg') }}" alt="Mesa de restaurante servida com pratos" fetchpriority="high">
            <span class="landing-media-badge">
                <span class="pulse-dot"></span> Mesa X chamou o atendente
            </span>
        </div>
    </section>

    <div class="landing-grid">
        <div class="feature-card">
            <span class="feature-icon"><x-icon name="device" :size="20" /></span>
            <strong>Feito para celular</strong>
            <span>Acesse pelo navegador, sem instalar aplicativo.</span>
        </div>
        <div class="feature-card">
            <span class="feature-icon"><x-icon name="bolt" :size="20" /></span>
            <strong>Fila atualizada</strong>
            <span>Acompanhe o status sem precisar recarregar a página.</span>
        </div>
        <div class="feature-card">
            <span class="feature-icon"><x-icon name="palette" :size="20" /></span>
            <strong>Três temas</strong>
            <span>Escolha entre os modos escuro, claro e personalizado.</span>
        </div>
        <div class="feature-card">
            <span class="feature-icon"><x-icon name="shield" :size="20" /></span>
            <strong>Acesso por perfil</strong>
            <span>Recursos adequados para administradores, gerentes e atendentes.</span>
        </div>
    </div>

    <p class="landing-foot">
        FastCall &copy; {{ date('Y') }} — Tecnologia em atendimento gastronômico
    </p>
</div>
</body>
</html>
