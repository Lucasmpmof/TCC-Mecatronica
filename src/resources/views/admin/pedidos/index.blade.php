@extends('layout.admin')

@section('title', 'Pedidos S.A.R.A. | Admin')
@section('pg-titulo', 'Pedidos')
@section('link-topo', 'Pedidos')

@section('content')
<div class="sara-orders-page">
    <div class="sara-orders-heading">
        <div>
            <span class="sara-eyebrow">FLUXO DO PROJETO</span>
            <h1>Pedidos da dispensa</h1>
            <p>Cada solicitação aciona o compartimento correspondente à cor escolhida.</p>
        </div>
        <span class="sara-live-label"><span></span> Atualização automática</span>
    </div>

    <section class="sara-notifications" aria-live="polite" aria-label="Notificações recentes">
        @forelse ($notificacoesRecentes as $evento)
            @if ($evento->pedido)
                <div class="sara-notice {{ in_array($evento->evento, ['CAIU_NA_CAIXA', 'COMANDO_CONCLUIDO']) ? 'sara-notice-success' : 'sara-notice-warning' }}">
                    <i class="bi {{ in_array($evento->evento, ['CAIU_NA_CAIXA', 'COMANDO_CONCLUIDO']) ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill' }}"></i>
                    <span>{{ $evento->mensagem }}</span>
                    <small>Pedido {{ strtoupper(substr($evento->pedido->codigo_pedido, 0, 8)) }}</small>
                </div>
            @endif
        @empty
            <div class="sara-notice sara-notice-info">
                <i class="bi bi-info-circle-fill"></i>
                <span>As atualizações de acionamento da dispensa aparecerão aqui.</span>
            </div>
        @endforelse
    </section>

    <div id="sara-toast-list" class="sara-toast-list" aria-live="assertive"></div>

    <section class="sara-orders-card">
        <div class="sara-orders-card-heading">
            <div>
                <h2>Solicitações registradas</h2>
                <p><span id="sara-orders-count" data-count="{{ $pedidos->total() }}">{{ $pedidos->total() }}</span> pedidos</p>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table align-middle sara-orders-table">
                <thead>
                    <tr>
                        <th>Pedido</th>
                        <th>Item / cor</th>
                        <th>Etapa</th>
                        <th>Última atualização</th>
                        <th>Recebido</th>
                    </tr>
                </thead>
                <tbody id="sara-orders-rows">
                    @forelse ($pedidos as $pedido)
                        @php
                            $statusLabel = \App\Models\PedidoSara::STATUS_LABELS[$pedido->status_pedido] ?? $pedido->status_pedido;
                            $statusClass = match ($pedido->status_pedido) {
                                'AGUARDANDO_DISPENSA', 'ENVIADO_DISPENSA' => 'muted',
                                'EXECUTANDO_DISPENSA' => 'warning',
                                'COMANDO_CONCLUIDO' => 'success',
                                'ERRO_DISPENSA' => 'danger',
                                'AGUARDANDO_SENSOR' => 'muted',
                                'OBJETO_DETECTADO' => 'info',
                                'COR_IDENTIFICADA' => 'primary',
                                'EM_DIRECIONAMENTO' => 'warning',
                                'CAIU_NA_CAIXA' => 'success',
                                'COR_DIVERGENTE' => 'danger',
                                default => 'muted',
                            };
                        @endphp
                        <tr data-pedido-id="{{ $pedido->id_pedido_sara }}">
                            <td>
                                <strong>#{{ strtoupper(substr($pedido->codigo_pedido, 0, 8)) }}</strong>
                                <small class="d-block text-muted">S.A.R.A.</small>
                            </td>
                            <td>
                                <strong>{{ $pedido->nome_produto }}</strong>
                                <small class="d-block text-muted">Caixa {{ ucfirst(strtolower($pedido->cor_produto)) }}</small>
                            </td>
                            <td>
                                <span class="sara-status sara-status--{{ $statusClass }} js-pedido-status">{{ $statusLabel }}</span>
                            </td>
                            <td class="js-pedido-notificacao">{{ $pedido->eventos->last()?->mensagem ?? 'Aguardando a dispensa' }}</td>
                            <td>{{ $pedido->created_at?->format('d/m/Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr data-empty-row="true">
                            <td colspan="5" class="sara-empty">Ainda não há pedidos para a dispensa.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($pedidos->hasPages())
            <div class="sara-pagination">{{ $pedidos->links() }}</div>
        @endif
    </section>
</div>
@endsection

@push('plugins')
<style>
    .sara-orders-page { color:#4b4342; padding:28px 24px 42px; }
    .sara-orders-heading { align-items:center; display:flex; gap:20px; justify-content:space-between; margin:0 auto 22px; max-width:1440px; }
    .sara-eyebrow { color:#5fcac7; font-size:11px; font-weight:700; letter-spacing:1.6px; }
    .sara-orders-heading h1 { color:#4b4342; font-family:'Merienda One',cursive; font-size:28px; margin:7px 0 5px; }
    .sara-orders-heading p,.sara-orders-card-heading p { color:#796d6b; margin:0; }
    .sara-live-label { align-items:center; background:#eaf9f1; border-radius:18px; color:#299b61; display:flex; font-size:12px; gap:8px; padding:9px 13px; white-space:nowrap; }
    .sara-live-label span { background:#299b61; border-radius:50%; height:8px; width:8px; }
    .sara-notifications,.sara-orders-card { margin:0 auto 18px; max-width:1440px; }
    .sara-notice { align-items:center; border-radius:10px; display:flex; gap:10px; margin-bottom:9px; padding:13px 16px; }
    .sara-notice small { margin-left:auto; opacity:.75; }
    .sara-notice-success { background:#e8f8ef; color:#247c4b; }
    .sara-notice-warning { background:#fff3d6; color:#805500; }
    .sara-notice-info { background:#eaf7fb; color:#346d7a; }
    .sara-orders-card { background:#fff; border-radius:14px; box-shadow:0 5px 20px #4b43420d; overflow:hidden; }
    .sara-orders-card-heading { align-items:center; display:flex; justify-content:space-between; padding:20px 22px 14px; }
    .sara-orders-card-heading h2 { color:#4b4342; font-size:19px; margin:0 0 3px; }
    .sara-orders-table { margin:0; }
    .sara-orders-table thead th { background:#fffafa; border-bottom:1px solid #eee; color:#827674; font-size:12px; letter-spacing:.4px; padding:13px 18px; text-transform:uppercase; }
    .sara-orders-table tbody td { border-color:#f2eeee; color:#4b4342; padding:15px 18px; }
    .sara-orders-table small { font-size:12px; }
    .sara-status { border-radius:16px; display:inline-block; font-size:12px; font-weight:700; padding:6px 10px; white-space:nowrap; }
    .sara-status--muted { background:#f1eceb; color:#756c6a; }
    .sara-status--info { background:#e2f8ff; color:#075b78; }
    .sara-status--primary { background:#e7edff; color:#3e54a3; }
    .sara-status--warning { background:#fff3d6; color:#805500; }
    .sara-status--success { background:#e8f8ef; color:#247c4b; }
    .sara-status--danger { background:#fdeaea; color:#8a3030; }
    .sara-empty { color:#827674 !important; padding:32px !important; text-align:center; }
    .sara-pagination { padding:16px 22px; }
    .sara-toast-list { bottom:22px; display:grid; gap:10px; position:fixed; right:22px; z-index:1100; }
    .sara-toast { background:#247c4b; border-radius:10px; box-shadow:0 6px 24px #0002; color:#fff; max-width:min(420px,calc(100vw - 32px)); padding:15px 18px; }
    .sara-toast-warning { background:#805500; }
    @media (max-width:700px) { .sara-orders-page { padding:20px 12px; } .sara-orders-heading { align-items:flex-start; flex-direction:column; } .sara-orders-table { min-width:680px; } }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const endpoint = @json(route('admin.pedidos.notificacoes'));
    let lastEventId = Number(@json($ultimoEventoId));
    const rows = document.getElementById('sara-orders-rows');
    const count = document.getElementById('sara-orders-count');
    const toastList = document.getElementById('sara-toast-list');
    const statusClasses = {
        AGUARDANDO_DISPENSA: 'muted', ENVIADO_DISPENSA: 'muted',
        EXECUTANDO_DISPENSA: 'warning', COMANDO_CONCLUIDO: 'success', ERRO_DISPENSA: 'danger',
        AGUARDANDO_SENSOR: 'muted',
        OBJETO_DETECTADO: 'info',
        COR_IDENTIFICADA: 'primary',
        EM_DIRECIONAMENTO: 'warning',
        CAIU_NA_CAIXA: 'success',
        COR_DIVERGENTE: 'danger'
    };

    const findRow = (id) => Array.from(rows.querySelectorAll('tr[data-pedido-id]'))
        .find((row) => row.dataset.pedidoId === String(id));

    const createCell = (className, text) => {
        const cell = document.createElement('td');
        if (className) cell.className = className;
        if (text !== undefined) cell.textContent = text;
        return cell;
    };

    const addOrderRow = (event) => {
        const row = document.createElement('tr');
        row.dataset.pedidoId = String(event.id_pedido_sara);

        const orderCell = createCell('');
        const orderCode = document.createElement('strong');
        orderCode.textContent = '#' + String(event.codigo_pedido || '').slice(0, 8).toUpperCase();
        const source = document.createElement('small');
        source.className = 'd-block text-muted';
        source.textContent = 'S.A.R.A.';
        orderCell.append(orderCode, source);

        const productCell = createCell('');
        const productName = document.createElement('strong');
        productName.textContent = event.nome_produto || 'Produto';
        const color = document.createElement('small');
        color.className = 'd-block text-muted';
        const colorName = String(event.cor_produto || '').toLowerCase();
        color.textContent = 'Caixa ' + colorName.charAt(0).toUpperCase() + colorName.slice(1);
        productCell.append(productName, color);

        const statusCell = createCell('');
        const badge = document.createElement('span');
        badge.className = 'sara-status sara-status--muted js-pedido-status';
        statusCell.appendChild(badge);

        row.append(orderCell, productCell, statusCell);
        row.appendChild(createCell('js-pedido-notificacao'));
        row.appendChild(createCell('', event.criado_em || 'Agora'));
        rows.querySelector('[data-empty-row="true"]')?.remove();
        rows.prepend(row);

        count.dataset.count = String(Number(count.dataset.count || 0) + 1);
        count.textContent = count.dataset.count;
        return row;
    };

    const showToast = (event) => {
        const toast = document.createElement('div');
        toast.className = 'sara-toast' + (['COR_DIVERGENTE', 'ERRO_DISPENSA'].includes(event.status_pedido) ? ' sara-toast-warning' : '');
        toast.textContent = event.mensagem;
        toastList.appendChild(toast);
        window.setTimeout(() => toast.remove(), 9000);
    };

    const checkUpdates = async () => {
        try {
            const response = await fetch(endpoint + '?after_id=' + encodeURIComponent(lastEventId), {
                headers: { 'Accept': 'application/json' },
                credentials: 'same-origin'
            });
            if (!response.ok) return;

            const data = await response.json();
            for (const event of data.eventos) {
                lastEventId = Math.max(lastEventId, Number(event.id_evento_sara));
                let row = findRow(event.id_pedido_sara);
                if (!row && event.evento === 'PEDIDO_CRIADO') row = addOrderRow(event);
                if (row) {
                    const badge = row.querySelector('.js-pedido-status');
                    const message = row.querySelector('.js-pedido-notificacao');
                    if (badge) {
                        badge.textContent = event.status_label;
                        badge.className = 'sara-status sara-status--' + (statusClasses[event.status_pedido] || 'muted') + ' js-pedido-status';
                    }
                    if (message) message.textContent = event.evento === 'PEDIDO_CRIADO'
                        ? 'Aguardando a dispensa'
                        : event.mensagem;
                }
                if (event.notificacao) showToast(event);
            }
        } catch (error) {
            // A tela continua disponível se a conexão estiver temporariamente indisponível.
        }
    };

    window.setInterval(checkUpdates, 5000);
});
</script>
@endpush
