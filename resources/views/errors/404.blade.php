<!DOCTYPE html>
<html lang="pt-BR" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 — Página Não Encontrada | FastCall</title>
    @vite(['resources/css/app.css'])
</head>
<body class="error-page">
    <div class="error-card">
        <x-brand class="brand-lockup" style="justify-content:center;" />
        <p class="error-code" style="margin-top:1.2rem;">404</p>
        <h1 class="error-title">Página não encontrada</h1>
        <p class="error-text">
            O link acessado não existe, foi desativado ou o QR Code escaneado é inválido.
        </p>
        <div class="error-actions">
            <a href="{{ url('/') }}" class="btn btn-accent">Página inicial</a>
            <a href="javascript:history.back()" class="btn btn-outline">Voltar</a>
        </div>
    </div>
</body>
</html>
