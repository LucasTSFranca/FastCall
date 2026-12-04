<!DOCTYPE html>
<html lang="pt-BR" data-theme="{{ $table->company->tema ?? 'dark' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="{{ config('themes')[$table->company->tema ?? 'dark']['swatch'] ?? '#5b4bf0' }}">
    <title>FastCall — {{ $table->display_name }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="client-page">

<div class="client-shell">
    <header class="client-hero">
        <img src="{{ asset('images/hero-table.jpg') }}" alt="Mesa de restaurante à espera de atendimento">
        <div class="client-hero-top">
            <x-brand class="brand-on-dark" />
            <span class="hero-eyebrow" style="margin:0;"><span class="pulse-dot"></span> Ao vivo</span>
        </div>

        <div class="client-table-block">
            <span class="client-company">{{ $table->company->nome }}</span>
            <h1 class="client-table-name">{{ $table->display_name }}</h1>
        </div>
    </header>

    <main class="client-body">
        {{-- ── Estado: Sem chamado ────────────────────────────────────────── --}}
        <div id="state-idle" class="{{ $activeCall ? 'hidden' : '' }}">
            <div class="client-card">
                <p class="client-hint">Escolha como podemos ajudar você.</p>
                <div class="client-service-actions">
                    <button class="btn-call-main btn-service" data-service="atendimento" type="button">
                        <x-icon name="bell" :size="21" /> Chamar Atendente
                    </button>
                    <button class="btn-call-secondary btn-service" data-service="pedir_conta" type="button">
                        <x-icon name="receipt" :size="21" /> Pedir a Conta
                    </button>
                </div>
            </div>
        </div>

        {{-- ── Estado: Na Fila ────────────────────────────────────────────── --}}
        <div
            id="state-waiting"
            class="{{ $activeCall ? '' : 'hidden' }}"
            data-call-id="{{ $activeCall?->id }}"
        >
            <div class="client-card">
                <p class="queue-label" id="requested-service">
                    {{ $activeCall?->tipo_servico === 'pedir_conta' ? 'Pedido de conta' : 'Atendimento solicitado' }}
                </p>
                <p class="queue-label">Sua posição na fila</p>
                <div class="queue-position" id="queue-position">
                    {{ $activePosition ?? '—' }}
                </div>
                <p class="queue-subtitle" id="queue-subtitle" aria-live="polite">
                    Aguarde, um atendente virá até você em breve.
                </p>
                <div class="queue-animation">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </div>
            <div style="height:0.75rem;"></div>
            <button id="btn-cancel" class="btn-cancel" type="button">
                Cancelar e sair da fila
            </button>
        </div>

        {{-- ── Estado: Em Atendimento ─────────────────────────────────────── --}}
        <div id="state-progress" class="hidden">
            <div class="client-card progress-card">
                <div class="progress-icon"><x-icon name="bell" :size="30" /></div>
                <h2>{{ $activeCall?->tipo_servico === 'pedir_conta' ? 'Sua conta está a caminho!' : 'Atendente a caminho!' }}</h2>
                <p id="progress-description">
                    {{ $activeCall?->tipo_servico === 'pedir_conta' ? 'Estamos preparando sua conta.' : 'Um atendente está se dirigindo à sua mesa agora.' }}
                </p>
            </div>
        </div>

        {{-- ── Estado: Atendimento concluído ──────────────────────────────── --}}
        <div id="state-done" class="hidden">
            <div class="client-card">
                <div class="state-done-icon"><x-icon name="check-circle" :size="30" /></div>
                <h2 style="font-size:1.3rem;font-weight:800;">Atendimento encerrado!</h2>
                <p style="color:var(--text-secondary);margin:0.4rem 0 1.4rem;">
                    Obrigado! Esperamos que sua visita tenha sido ótima.
                </p>
                <button type="button" class="btn-call-main" onclick="location.reload()">
                    <x-icon name="bell" :size="20" /> Chamar novamente
                </button>
            </div>
        </div>
    </main>

    <p class="client-foot">FastCall — atendimento à mesa por QR Code e NFC</p>
</div>

<script>
const QR_TOKEN = '{{ $table->token_qr }}';
const CSRF     = document.querySelector('meta[name="csrf-token"]').content;
let   CALL_ID  = {{ $activeCall?->id ?? 'null' }};
let   CALL_TYPE = @json($activeCall?->tipo_servico ?? 'atendimento');
let   pollInterval = null;

// ── Utilitário de troca de estado ────────────────────────────────────────
function showState(id) {
    ['state-idle', 'state-waiting', 'state-progress', 'state-done'].forEach(s => {
        document.getElementById(s).classList.add('hidden');
    });
    document.getElementById(id).classList.remove('hidden');
}

// ── Solicitar um serviço ──────────────────────────────────────────────────
document.querySelectorAll('.btn-service').forEach((btn) => {
    btn.addEventListener('click', async () => {
        const requestedType = btn.dataset.service;
        const originalText = btn.textContent;
        btn.disabled = true;
        btn.textContent = 'Enviando...';

        try {
            const res = await fetch(`/call/${QR_TOKEN}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': CSRF,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ tipo_servico: requestedType }),
            });

            const data = await res.json();

            if (data.success) {
                CALL_ID = data.call_id;
                CALL_TYPE = data.tipo_servico;
                document.getElementById('queue-position').textContent = data.position;
                document.getElementById('requested-service').textContent =
                    CALL_TYPE === 'pedir_conta' ? 'Pedido de conta' : 'Atendimento solicitado';
                document.querySelector('#state-progress h2').textContent =
                    CALL_TYPE === 'pedir_conta' ? 'Sua conta está a caminho!' : 'Atendente a caminho!';
                document.getElementById('progress-description').textContent =
                    CALL_TYPE === 'pedir_conta' ? 'Estamos preparando sua conta.' : 'Um atendente está se dirigindo à sua mesa agora.';
                showState('state-waiting');
                startPolling();
            } else {
                throw new Error('O chamado não foi aceito.');
            }
        } catch (e) {
            console.error('Não foi possível enviar o chamado.', e);
            alert('Não foi possível enviar seu chamado. Tente novamente.');
            btn.disabled = false;
            btn.textContent = originalText;
        }
    });
});

// ── Cancelar chamado ─────────────────────────────────────────────────────
document.getElementById('btn-cancel').addEventListener('click', async () => {
    try {
        const response = await fetch(`/call/${QR_TOKEN}/cancel`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': CSRF,
                'Accept': 'application/json',
            },
        });
        if (!response.ok) {
            throw new Error(`A solicitação falhou com o código ${response.status}.`);
        }
    } catch (e) {
        console.error('Não foi possível cancelar o chamado.', e);
        alert('Não foi possível cancelar seu chamado. Tente novamente.');
        return;
    }

    CALL_ID = null;
    stopPolling();
    showState('state-idle');
});

// ── Polling de posição ────────────────────────────────────────────────────
function startPolling() {
    if (pollInterval) clearInterval(pollInterval);

    pollInterval = setInterval(async () => {
        if (!CALL_ID) return;

        try {
            const res  = await fetch(`/call/${QR_TOKEN}/position/${CALL_ID}`, {
                headers: { 'Accept': 'application/json' },
            });
            const data = await res.json();

            if (!res.ok) {
                throw new Error(`A solicitação falhou com o código ${res.status}.`);
            }

            if (data.status === 'em_atendimento') {
                showState('state-progress');
                stopPolling();
            } else if (data.status === 'concluido' || data.status === 'closed') {
                CALL_ID = null;
                stopPolling();
                showState('state-done');
            } else if (data.status === 'cancelado') {
                CALL_ID = null;
                stopPolling();
                showState('state-idle');
            } else {
                // Atualiza posição
                document.getElementById('queue-position').textContent = data.position;

                const ahead = data.ahead ?? 0;
                const subtitle = document.getElementById('queue-subtitle');
                if (ahead === 0) {
                    subtitle.textContent = 'Você é o próximo! Um atendente virá em breve.';
                } else {
                    subtitle.textContent = `${ahead} chamado${ahead > 1 ? 's' : ''} à sua frente.`;
                }
            }
        } catch (e) {
            document.getElementById('queue-subtitle').textContent =
                'Não foi possível atualizar a fila. Tentaremos novamente em instantes.';
            console.warn('Não foi possível atualizar a posição na fila.', e);
        }
    }, 4000);
}

function stopPolling() {
    if (pollInterval) {
        clearInterval(pollInterval);
        pollInterval = null;
    }
}

// Iniciar polling se já houver chamado ativo ao carregar a página
if (CALL_ID) startPolling();
</script>

</body>
</html>
