@extends('layouts.app')
@section('title', 'Painel')

@php
    $hour = (int) now()->format('G');
    $greeting = $hour < 12 ? 'Bom dia' : ($hour < 18 ? 'Boa tarde' : 'Boa noite');
    $firstName = \Illuminate\Support\Str::of(auth()->user()->nome)->explode(' ')->first();
@endphp

@section('content')
<section class="hero">
    <div class="hero-copy">
        <span class="hero-eyebrow"><span class="pulse-dot"></span> Ao vivo</span>
        <h1 class="hero-title">{{ $greeting }}, {{ $firstName }}.</h1>
        <p class="hero-text">
            Este é o pulso do seu salão agora: {{ $waitingCount }}
            {{ $waitingCount === 1 ? 'mesa aguardando' : 'mesas aguardando' }}
            e {{ $inProgressCount }} em atendimento.
        </p>
        <div class="hero-actions">
            <a href="{{ route('queue.index') }}" class="btn btn-accent">
                <x-icon name="queue" :size="17" /> Abrir a fila
            </a>
            @if(auth()->user()->canManageTables())
                <a href="{{ route('tables.index') }}" class="btn btn-ghost">
                    <x-icon name="table" :size="17" /> Gerir mesas
                </a>
            @endif
        </div>
    </div>

    <div class="hero-media">
        <img src="{{ asset('images/hero-dining.jpg') }}" alt="Salão de restaurante com mesas postas" loading="lazy">
        <span class="hero-chip"><x-icon name="bell" :size="14" /> Atendimento por QR Code e NFC</span>
    </div>
</section>

{{-- Cards de estatísticas --}}
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-top">
            <span class="stat-label">Aguardando</span>
            <span class="stat-icon tone-violet"><x-icon name="clock" :size="19" /></span>
        </div>
        <span class="stat-value">{{ $waitingCount }}</span>
        <span class="stat-foot">Chamados na fila neste momento</span>
    </div>
    <div class="stat-card">
        <div class="stat-top">
            <span class="stat-label">Em atendimento</span>
            <span class="stat-icon tone-amber"><x-icon name="bell" :size="19" /></span>
        </div>
        <span class="stat-value">{{ $inProgressCount }}</span>
        <span class="stat-foot">Mesas já assumidas pela equipa</span>
    </div>
    <div class="stat-card">
        <div class="stat-top">
            <span class="stat-label">Total hoje</span>
            <span class="stat-icon tone-blue"><x-icon name="chart" :size="19" /></span>
        </div>
        <span class="stat-value">{{ $totalToday }}</span>
        <span class="stat-foot">Atendimentos registados hoje</span>
    </div>
    <div class="stat-card">
        <div class="stat-top">
            <span class="stat-label">Mesas ativas</span>
            <span class="stat-icon tone-emerald"><x-icon name="table" :size="19" /></span>
        </div>
        <span class="stat-value">{{ $tablesCount }}</span>
        <span class="stat-foot">Mesas disponíveis para chamados</span>
    </div>
</div>

{{-- Últimos chamados --}}
<div class="card">
    <div class="card-header">
        <div>
            <p class="card-title">Fila atual</p>
            <p class="card-subtitle">Próximos da vez</p>
        </div>
        <a href="{{ route('queue.index') }}" class="btn btn-ghost btn-sm">Ver tudo</a>
    </div>
    <div class="card-body card-body--flush">
        @if($recentCalls->isEmpty())
            <div class="empty-state">
                <span class="empty-icon"><x-icon name="check-circle" :size="24" /></span>
                <p>Nenhuma mesa aguardando atendimento.</p>
            </div>
        @else
            <table class="data-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Mesa</th>
                        <th>Situação</th>
                        <th>Aguardando</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentCalls as $call)
                    <tr>
                        <td><span class="badge-count">{{ $call->posicao }}</span></td>
                        <td><strong>{{ $call->table->display_name }}</strong></td>
                        <td>
                            <span class="status-badge status-{{ $call->situacao }}">
                                {{ __('ui.queue_status.' . $call->situacao) }}
                            </span>
                        </td>
                        <td style="color:var(--text-muted);font-size:0.85rem;">
                            {{ $call->chamado_em->diffForHumans() }}
                        </td>
                        <td style="text-align:right;">
                            <a href="{{ route('queue.index') }}" class="btn btn-ghost btn-sm">Gerir</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
// Auto-refresh do dashboard a cada 10s
setTimeout(() => location.reload(), 10000);
</script>
@endpush
