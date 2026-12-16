@extends('layouts.app')
@section('title', 'Relatório de Atendimentos')

@section('content')
<div class="page-header">
    <div>
        <p class="page-eyebrow"><x-icon name="chart" :size="13" /> Análise</p>
        <h1 class="page-title">Relatório de atendimentos</h1>
        <p class="page-subtitle">Filtre por empresa, pessoa, serviço ou período; exporte ou imprima o relatório.</p>
    </div>
    <div class="header-actions">
        <button type="button" class="btn btn-ghost" onclick="window.print()">
            Imprimir
        </button>
        <a href="{{ route('reports.export', array_filter($filters)) }}" class="btn btn-accent">
            <x-icon name="download" :size="16" /> Exportar CSV
        </a>
    </div>
</div>

<div class="card" style="margin-bottom:1.5rem;">
    <div class="card-body">
        <form method="GET" action="{{ route('reports.index') }}" class="report-filters">
            @if(auth()->user()->isAdmin())
                <div class="form-group">
                    <label class="form-label" for="empresa_id">Empresa</label>
                    <select class="form-select" id="empresa_id" name="empresa_id">
                        <option value="">Todas as empresas</option>
                        @foreach($companies as $company)
                            <option value="{{ $company->id }}" @selected(($filters['empresa_id'] ?? '') == $company->id)>
                                {{ $company->nome }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @else
                <div class="form-group">
                    <label class="form-label">Empresa</label>
                    <input class="form-input" value="{{ $companies->first()?->nome ?? 'Empresa não vinculada' }}" disabled>
                </div>
            @endif

            <div class="form-group">
                <label class="form-label" for="atendente_id">Quem atendeu</label>
                <select class="form-select" id="atendente_id" name="atendente_id">
                    <option value="">Todas as pessoas</option>
                    @foreach($attendants as $attendant)
                        <option value="{{ $attendant->id }}" @selected(($filters['atendente_id'] ?? '') == $attendant->id)>
                            {{ $attendant->nome }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="tipo_servico">Serviço</label>
                <select class="form-select" id="tipo_servico" name="tipo_servico">
                    <option value="">Todos os serviços</option>
                    @foreach($serviceTypes as $serviceType => $serviceLabel)
                        <option value="{{ $serviceType }}" @selected(($filters['tipo_servico'] ?? '') === $serviceType)>
                            {{ $serviceLabel }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="data_inicio">Data inicial</label>
                <input class="form-input" type="date" id="data_inicio" name="data_inicio"
                    value="{{ $filters['data_inicio'] ?? '' }}">
            </div>

            <div class="form-group">
                <label class="form-label" for="data_fim">Data final</label>
                <input class="form-input" type="date" id="data_fim" name="data_fim"
                    value="{{ $filters['data_fim'] ?? '' }}">
            </div>

            <div class="form-group report-filter-actions">
                <button type="submit" class="btn btn-accent">Aplicar filtros</button>
                <a href="{{ route('reports.index') }}" class="btn btn-ghost">Limpar</a>
            </div>
        </form>
    </div>
</div>

<div class="stats-grid" style="grid-template-columns:repeat(auto-fit,minmax(220px,1fr));">
    <div class="stat-card">
        <div class="stat-top">
            <span class="stat-label">Atendimentos registrados</span>
            <span class="stat-icon tone-violet"><x-icon name="receipt" :size="19" /></span>
        </div>
        <span class="stat-value">{{ $total }}</span>
        <span class="stat-foot">Com os filtros atuais</span>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <div>
            <p class="card-title">Resumo de atendimentos</p>
            <p class="card-subtitle">Contagens por empresa, responsável, serviço e situação</p>
        </div>
    </div>
    <div class="card-body card-body--flush">
        @if($rows->isEmpty())
            <div class="empty-state">
                <span class="empty-icon"><x-icon name="chart" :size="24" /></span>
                <p>Nenhum atendimento encontrado com os filtros selecionados.</p>
            </div>
        @else
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Data</th>
                        <th>Empresa</th>
                        <th>Atendente</th>
                        <th>Serviço</th>
                        <th>Situação</th>
                        <th>Quantidade</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($rows as $row)
                        <tr>
                            <td>{{ \Illuminate\Support\Carbon::parse($row->data)->format('d/m/Y') }}</td>
                            <td><strong>{{ $row->empresa }}</strong></td>
                            <td style="color:var(--text-secondary);">{{ $row->atendente ?? 'Não atribuído' }}</td>
                            <td>{{ $serviceTypes[$row->tipo_servico] ?? $row->tipo_servico }}</td>
                            <td>{{ __('ui.queue_status.' . $row->situacao) }}</td>
                            <td><strong>{{ $row->quantidade }}</strong></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
@endsection
