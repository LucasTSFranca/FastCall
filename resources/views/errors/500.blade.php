<!DOCTYPE html>
<html lang="pt-BR" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>500 — Erro Interno | FastCall</title>
    @vite(['resources/css/app.css'])
</head>
<body class="error-page">
    <div class="error-card">
        <x-brand class="brand-lockup" style="justify-content:center;" />
        <p class="error-code" style="margin-top:1.2rem;">500</p>
        <h1 class="error-title">Erro inesperado</h1>
        <p class="error-text">
            Ocorreu uma falha temporária ao processar a solicitação. Por favor, tente novamente em alguns instantes.
        </p>
        <div class="error-actions">
            <a href="{{ url('/') }}" class="btn btn-accent">Página inicial</a>
            <button onclick="location.reload()" class="btn btn-outline">Recarregar</button>
        </div>
    </div>
</body>
</html>
