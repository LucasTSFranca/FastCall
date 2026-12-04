<div wire:poll.5s>
    <div class="card">
        <div class="card-header">
            <div>
                <p class="card-title">Chamados ativos</p>
                <p class="card-subtitle">Atualizados automaticamente a cada 5 segundos</p>
            </div>
            <span class="badge-count" id="queue-count">{{ $calls->count() }}</span>
        </div>

        <div class="card-body card-body--flush">
            @if($overdueCalls->isNotEmpty())
                <div style="padding:1rem 1.4rem 0;">
                    <div class="alert alert-warning overdue-notification" role="status" aria-live="polite" style="margin-bottom:0;">
                        <span style="display:grid;place-items:center;width:2rem;height:2rem;border-radius:0.7rem;background:var(--warning-soft);flex:0 0 auto;">
                            <x-icon name="alert" :size="17" />
                        </span>
                        <div>
                            <strong>
                                {{ $overdueCalls->count() === 1 ? 'Há uma mesa aguardando há mais de 5 minutos.' : "Há {$overdueCalls->count()} mesas aguardando há mais de 5 minutos." }}
                            </strong>
                            <ul>
                                @foreach($overdueCalls as $overdueCall)
                                    <li>
                                        {{ $overdueCall->table->display_name }} —
                                        {{ \App\Models\QueueCall::SERVICE_TYPES[$overdueCall->tipo_servico] ?? $overdueCall->tipo_servico }}
                                        ({{ $overdueCall->chamado_em->diffForHumans() }})
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            @if($calls->isEmpty())
                <div class="empty-state">
                    <span class="empty-icon"><x-icon name="check-circle" :size="24" /></span>
                    <p style="font-size:0.98rem;font-weight:700;color:var(--text-primary);">
                        Nenhuma mesa aguardando atendimento.
                    </p>
                    <p>
                        Os chamados aparecerão aqui em tempo real conforme as mesas escanearem o QR Code.
                    </p>
                </div>
            @else
                <table class="data-table queue-table" id="queue-table">
                    <thead>
                        <tr>
                            <th style="width:44px;">
                                <input type="checkbox" id="select-all" title="Selecionar todos os chamados" aria-label="Selecionar todos os chamados">
                            </th>
                            <th style="width:64px;">#</th>
                            <th>Mesa</th>
                            <th>Serviço</th>
                            <th>Situação</th>
                            <th>Aguardando há</th>
                            <th>Atendente</th>
                            <th style="width:200px;">Ações</th>
                        </tr>
                    </thead>
                    <tbody id="queue-tbody">
                        @foreach($calls as $call)
                            <tr class="queue-row {{ $overdueCalls->contains('id', $call->id) ? 'queue-row-overdue' : '' }}" data-call-id="{{ $call->id }}" data-status="{{ $call->situacao }}" wire:key="queue-call-{{ $call->id }}">
                                <td>
                                    <input
                                        type="checkbox"
                                        name="chamado_ids[]"
                                        form="batch-form"
                                        value="{{ $call->id }}"
                                        class="row-checkbox"
                                    >
                                </td>
                                <td><span class="badge-count">{{ $call->posicao_atual ?? '—' }}</span></td>
                                <td>
                                    <strong style="color:var(--text-primary);">{{ $call->table->display_name }}</strong>
                                    @if(!auth()->user()->empresa_id && $call->company)
                                        <span class="role-pill" style="margin-left:0.35rem;">{{ $call->company->nome }}</span>
                                    @endif
                                    @if($call->table->identificador !== $call->table->nome_exibicao)
                                        <br>
                                        <small style="color:var(--text-muted);">Identificador: {{ $call->table->identificador }}</small>
                                    @endif
                                </td>
                                <td>
                                    <span style="display:inline-flex;align-items:center;gap:0.4rem;">
                                        <x-icon :name="$call->tipo_servico === 'pedir_conta' ? 'receipt' : 'bell'" :size="15" />
                                        {{ \App\Models\QueueCall::SERVICE_TYPES[$call->tipo_servico] ?? $call->tipo_servico }}
                                    </span>
                                </td>
                                <td>
                                    <span class="status-badge status-{{ $call->situacao }}">
                                        {{ __('ui.queue_status.' . $call->situacao) }}
                                    </span>
                                </td>
                                <td style="color:var(--text-muted);font-size:0.85rem;">
                                    {{ $call->chamado_em->diffForHumans() }}
                                </td>
                                <td style="color:var(--text-secondary);font-size:0.875rem;">
                                    {{ $call->attendant?->nome ?? '—' }}
                                </td>
                                <td>
                                    <div class="actions-cell">
                                        @if($call->isWaiting())
                                            <form method="POST" action="{{ route('queue.attend', $call) }}">
                                                @csrf
                                                <button type="submit" class="btn btn-accent btn-sm">
                                                    <x-icon name="bell" :size="14" /> Atender
                                                </button>
                                            </form>
                                        @endif
                                        <form method="POST" action="{{ route('queue.close', $call) }}">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-sm">
                                                <x-icon name="check" :size="14" /> Fechar
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
</div>
