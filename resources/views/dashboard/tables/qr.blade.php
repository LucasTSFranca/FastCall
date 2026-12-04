@extends('layouts.app')
@section('title', 'QR Code — ' . $table->display_name)

@section('content')
<div class="page-header">
    <div>
        <p class="page-eyebrow"><x-icon name="qr" :size="13" /> Mesa {{ $table->identificador }}</p>
        <h1 class="page-title">QR Code — {{ $table->display_name }}</h1>
        <p class="page-subtitle">Fixe este QR Code na mesa para que os clientes possam chamar atendimento.</p>
    </div>
    <div class="header-actions">
        <a href="{{ route('tables.index') }}" class="btn btn-ghost">
            <x-icon name="arrow-left" :size="16" /> Voltar
        </a>
    </div>
</div>

<div class="qr-container">
    <div class="card" style="width:100%;max-width:440px;">
        <div class="card-body" style="text-align:center;">
            <div class="qr-wrapper">
                {!! $qrCode !!}
            </div>

            <div style="margin-top:1.5rem;">
                <p class="form-hint" style="margin-bottom:0.35rem;">URL do QR Code:</p>
                <code class="code-block">{{ $url }}</code>
            </div>

            <div style="display:flex;gap:0.6rem;justify-content:center;margin-top:1.5rem;flex-wrap:wrap;">
                <button onclick="window.print()" class="btn btn-accent">
                    <x-icon name="printer" :size="16" /> Imprimir
                </button>
                <a href="{{ $url }}" target="_blank" class="btn btn-ghost">
                    <x-icon name="bolt" :size="16" /> Testar link
                </a>
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    .sidebar, .topbar, .page-header, .btn { display: none !important; }
    .app-shell { display: block; }
    .main-content { padding: 0; }
    .qr-container { margin: 0; }
    .card { border: none; box-shadow: none; }
    .qr-wrapper { background: #fff; padding: 1rem; }
}
</style>
@endsection
