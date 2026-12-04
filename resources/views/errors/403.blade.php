<!DOCTYPE html>
<html lang="pt-BR" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 — Acesso Não Autorizado | FastCall</title>
    @vite(['resources/css/app.css'])
</head>
<body class="error-page">
    <div class="error-card">
        <x-brand class="brand-lockup" style="justify-content:center;" />
        <p class="error-code" style="margin-top:1.2rem;">403</p>
        <h1 class="error-title">Acesso não autorizado</h1>
        <p class="error-text">
            Você não possui permissão para acessar este recurso ou seu perfil de usuário não tem os privilégios necessários.
        </p>
        <div class="error-actions">
            <a href="{{ route('dashboard') }}" class="btn btn-accent">Voltar ao início</a>
            <a href="javascript:history.back()" class="btn btn-outline">Voltar</a>
        </div>
    </div>
</body>
</html>
