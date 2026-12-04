<style>
    .pedidos-lista {
        padding: 42px 0 64px;
    }

    .pedidos-lista__cabecalho {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 24px;
    }

    .pedidos-lista__cabecalho h2 {
        margin: 0 0 6px;
        color: #071a2b;
        font-size: 28px;
    }

    .pedidos-lista__cabecalho p,
    .pedidos-lista__contador {
        margin: 0;
        color: #66717c;
    }

    .pedido-card {
        margin-bottom: 16px;
        padding: 22px 24px;
        border: 1px solid #e8edf0;
        border-left: 4px solid #00bbf1;
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 8px 22px rgba(7, 26, 43, .06);
    }

    .pedido-card__topo {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 18px;
    }

    .pedido-card__numero {
        margin: 0;
        color: #071a2b;
        font-size: 20px;
        font-weight: 700;
    }

    .pedido-status {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .pedido-status--aguardando { color: #805500; background: #fff3d6; }
    .pedido-status--andamento { color: #075b78; background: #e2f8ff; }
    .pedido-status--finalizado { color: #25643a; background: #e7f6eb; }
    .pedido-status--cancelado { color: #8a3030; background: #fdeaea; }
    .pedido-status--outro { color: #46515b; background: #edf1f3; }

    .pedido-card__itens {
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .pedido-card__item {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        padding: 7px 0;
        border-bottom: 1px solid #f0f2f3;
        color: #35414a;
    }

    .pedido-card__item:last-child { border-bottom: 0; }

    .pedido-card__destino {
        color: #66717c;
        font-size: 13px;
        white-space: nowrap;
    }

    .pedidos-lista__vazio {
        padding: 36px 24px;
        border: 1px dashed #cbd5da;
        border-radius: 12px;
        background: #fff;
        text-align: center;
    }

    .pedidos-lista__vazio h3 {
        margin: 0 0 8px;
        color: #071a2b;
        font-size: 20px;
    }

    .pedidos-lista__vazio p {
        margin: 0;
        color: #66717c;
    }

    @media (max-width: 575px) {
        .pedidos-lista__cabecalho,
        .pedido-card__topo {
            align-items: flex-start;
            flex-direction: column;
        }

        .pedidos-lista__cabecalho h2 {
            font-size: 24px;
        }

        .pedido-card {
            padding: 18px;
        }
    }
</style>

<section class="pedidos-lista">
    <div class="auto-container">
        <div class="pedidos-lista__cabecalho">
            <div>
                <h2>Acompanhe seus pedidos</h2>
                <p>Consulte os pedidos registrados e o andamento de cada um.</p>
            </div>
            <p class="pedidos-lista__contador">
                {{ $pedidos->total() }} {{ $pedidos->total() === 1 ? 'pedido encontrado' : 'pedidos encontrados' }}
            </p>
        </div>

        @forelse ($pedidos as $pedido)
            @php
                $status = strtoupper(trim($pedido->status_venda));
                $statusClasses = [
                    'PENDENTE' => 'aguardando',
                    'AGUARDANDO' => 'aguardando',
                    'EM ESPERA' => 'aguardando',
                    'EM ANDAMENTO' => 'andamento',
                    'EM PREPARO' => 'andamento',
                    'FINALIZADA' => 'finalizado',
                    'FINALIZADO' => 'finalizado',
                    'CONCLUIDA' => 'finalizado',
                    'ENTREGUE' => 'finalizado',
                    'CANCELADA' => 'cancelado',
                    'CANCELADO' => 'cancelado',
                ];
                $statusLabels = [
                    'PENDENTE' => 'Aguardando',
                    'AGUARDANDO' => 'Aguardando',
                    'EM ESPERA' => 'Em espera',
                    'EM ANDAMENTO' => 'Em andamento',
                    'EM PREPARO' => 'Em preparo',
                    'FINALIZADA' => 'Finalizado',
                    'FINALIZADO' => 'Finalizado',
                    'CONCLUIDA' => 'Concluído',
                    'ENTREGUE' => 'Entregue',
                    'CANCELADA' => 'Cancelado',
                    'CANCELADO' => 'Cancelado',
                ];
                $statusClass = $statusClasses[$status] ?? 'outro';
                $statusLabel = $statusLabels[$status] ?? ucfirst(strtolower(str_replace(['_', '-'], ' ', $status)));
            @endphp

            <article class="pedido-card">
                <div class="pedido-card__topo">
                    <div>
                        <h3 class="pedido-card__numero">Pedido #{{ $pedido->id_venda }}</h3>

                    </div>
                    <span class="pedido-status pedido-status--{{ $statusClass }}" aria-label="Status do pedido">
                        {{ $statusLabel }}
                    </span>
                </div>

                <ul class="pedido-card__itens">
                    @forelse ($itensPorPedido->get($pedido->id_venda, collect()) as $item)
                        <li class="pedido-card__item">
                            <span>{{ $item->nome_produto }}</span>
                            @if (in_array($item->cor_produto, ['AZUL', 'VERMELHO', 'VERDE'], true))
                                <span class="pedido-card__destino">Caixa {{ ucfirst(strtolower($item->cor_produto)) }}</span>
                            @endif
                        </li>
                    @empty
                        <li class="pedido-card__item">Itens não informados.</li>
                    @endforelse
                </ul>


            </article>
        @empty
            <div class="pedidos-lista__vazio">
                <h3>Nenhum pedido cadastrado</h3>
                <p>Quando novos pedidos forem registrados, eles aparecerão aqui com seus itens e status.</p>
            </div>
        @endforelse

        @if ($pedidos->hasPages())
            <div class="text-center">
                {{ $pedidos->links('pagination::bootstrap-4') }}
            </div>
        @endif
    </div>
</section>
