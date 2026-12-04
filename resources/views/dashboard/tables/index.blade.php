@extends('layouts.app')
@section('title', 'Mesas')

@section('content')
<div class="page-header">
    <div>
        <p class="page-eyebrow"><x-icon name="table" :size="13" /> Salão</p>
        <h1 class="page-title">Gerenciar mesas</h1>
        <p class="page-subtitle">Cada mesa tem o seu QR Code — ative, edite ou imprima quando precisar.</p>
    </div>
    <div class="header-actions">
        <a href="{{ route('tables.create') }}" class="btn btn-accent">
            <x-icon name="plus" :size="16" /> Nova mesa
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body card-body--flush">
        @if($tables->isEmpty())
            <div class="empty-state">
                <span class="empty-icon"><x-icon name="table" :size="24" /></span>
                <p>Nenhuma mesa cadastrada.</p>
                <a href="{{ route('tables.create') }}" class="btn btn-accent" style="margin-top:0.5rem;">Criar primeira mesa</a>
            </div>
        @else
            <table class="data-table">
                <thead>
                    <tr>
                        @if(!auth()->user()->empresa_id)
                            <th>Empresa</th>
                        @endif
                        <th>Identificador</th>
                        <th>Nome de exibição</th>
                        <th>Etiqueta NFC</th>
                        <th>Situação</th>
                        <th>Chamados ativos</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tables as $table)
                    <tr>
                        @if(!auth()->user()->empresa_id)
                        <td style="color:var(--text-secondary);font-size:0.875rem;">
                            {{ $table->company?->nome ?? '—' }}
                        </td>
                        @endif
                        <td><strong>{{ $table->identificador }}</strong></td>
                        <td style="color:var(--text-secondary);">{{ $table->nome_exibicao ?? '—' }}</td>
                        <td style="font-size:0.78rem;color:var(--text-muted);font-family:ui-monospace,monospace;">
                            {{ $table->identificador_etiqueta_nfc ?? '—' }}
                        </td>
                        <td>
                            <form method="POST" action="{{ route('tables.toggle', $table) }}" style="display:inline;">
                                @csrf
                                <button type="submit"
                                        class="status-badge {{ $table->ativo ? 'status-concluido' : 'status-cancelado' }}"
                                        style="cursor:pointer;border:none;font:inherit;padding:0.28rem 0.6rem;"
                                        title="Clique para {{ $table->ativo ? 'desativar' : 'ativar' }} esta mesa">
                                    {{ $table->ativo ? 'Ativa' : 'Inativa' }}
                                </button>
                            </form>
                        </td>
                        <td>
                            @if($table->active_calls_count > 0)
                                <span class="badge-count">{{ $table->active_calls_count }}</span>
                            @else
                                <span style="color:var(--text-muted);">—</span>
                            @endif
                        </td>
                        <td>
                            <div class="actions-cell">
                                <a href="{{ route('tables.qr', $table) }}" class="btn btn-ghost btn-sm" title="Ver QR Code">
                                    <x-icon name="qr" :size="14" /> QR
                                </a>
                                <a href="{{ route('tables.edit', $table) }}" class="btn btn-outline btn-sm">
                                    Editar
                                </a>
                                <form method="POST" action="{{ route('tables.destroy', $table) }}"
                                      onsubmit="return confirm('Remover a mesa {{ $table->display_name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        Remover
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="pagination-wrapper">
                {{ $tables->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
