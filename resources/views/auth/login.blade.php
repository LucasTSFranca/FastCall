<!DOCTYPE html>
<html lang="pt-BR" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#5b4bf0">
    <title>FastCall — Acessar</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="auth-page">
<div class="auth-shell">
    <aside class="auth-visual">
        <img src="{{ asset('images/hero-dining.jpg') }}" alt="Salão de restaurante com mesas postas" fetchpriority="high">
        <div class="auth-visual-content">
            <x-brand class="brand-on-dark" />
            <h1>Atendimento à mesa,<br>sem espera.</h1>
            <p>
                Os clientes chamam o atendente pelo QR Code da mesa e a sua equipa vê
                cada pedido na fila em tempo real.
            </p>
            <ul class="auth-points">
                <li><x-icon name="bolt" :size="14" /> Fila em tempo real</li>
                <li><x-icon name="qr" :size="14" /> QR Code e NFC</li>
                <li><x-icon name="palette" :size="14" /> Tema claro e escuro</li>
            </ul>
        </div>
    </aside>

    <main class="auth-panel">
        <div class="auth-form-wrap">
            <div class="auth-toolbar">
                <button type="button" class="theme-toggle-btn" data-public-theme-toggle aria-label="Alternar entre tema claro e escuro">
                    <x-icon name="sun" :size="15" class="icon-sun" />
                    <x-icon name="moon" :size="15" class="icon-moon" />
                    Tema
                </button>
            </div>

            <div class="auth-form-head">
                <h2>Acesse sua conta</h2>
                <p>Entre para acompanhar a fila e os atendimentos do seu salão.</p>
            </div>

            <div class="auth-card">
                @if($errors->any())
                    <div class="alert alert-danger" role="alert">
                        <x-icon name="alert" :size="17" />
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="form-group">
                        <label class="form-label" for="email">E-mail</label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            class="form-input"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="email"
                            placeholder="seu@email.com"
                        >
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="password">Senha</label>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            class="form-input"
                            required
                            autocomplete="current-password"
                            placeholder="••••••••"
                        >
                    </div>

                    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.25rem;">
                        <label class="form-toggle">
                            <input type="checkbox" name="remember">
                            <span class="form-label" style="margin:0;">Manter conectado</span>
                        </label>
                    </div>

                    <button type="submit" class="btn btn-accent" style="width:100%;justify-content:center;padding:0.8rem;">
                        Entrar
                    </button>
                </form>
            </div>

            <p class="auth-foot">
                FastCall &copy; {{ date('Y') }} — Tecnologia em atendimento gastronômico
            </p>
        </div>
    </main>
</div>
</body>
</html>
