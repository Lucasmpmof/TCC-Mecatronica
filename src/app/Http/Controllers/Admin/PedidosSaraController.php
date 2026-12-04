<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EventoSara;
use App\Models\PedidoSara;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PedidosSaraController extends Controller
{
    public function index(): View
    {
        $pedidos = PedidoSara::with('eventos')
            ->orderByDesc('id_pedido_sara')
            ->paginate(25);

        $notificacoesRecentes = EventoSara::with('pedido')
            ->whereIn('evento', ['CAIU_NA_CAIXA', 'COR_DIVERGENTE', 'COMANDO_CONCLUIDO', 'ERRO_DISPENSA'])
            ->orderByDesc('id_evento_sara')
            ->limit(5)
            ->get();

        $ultimoEventoId = (int) (EventoSara::max('id_evento_sara') ?? 0);

        return view('admin.pedidos.index', compact(
            'pedidos',
            'notificacoesRecentes',
            'ultimoEventoId'
        ));
    }

    public function notificacoes(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'after_id' => ['nullable', 'integer', 'min:0'],
        ]);

        $eventos = EventoSara::with('pedido')
            ->where('id_evento_sara', '>', $validated['after_id'] ?? 0)
            ->orderBy('id_evento_sara')
            ->limit(30)
            ->get()
            ->map(function (EventoSara $evento): array {
                $pedido = $evento->pedido;
                $status = match ($evento->evento) {
                    'PEDIDO_CRIADO' => $pedido?->status_pedido ?? 'AGUARDANDO_DISPENSA',
                    'COR_DIVERGENTE' => 'COR_DIVERGENTE',
                    default => $evento->evento,
                };

                return [
                    'id_evento_sara' => $evento->id_evento_sara,
                    'id_pedido_sara' => $evento->id_pedido_sara,
                    'codigo_pedido' => $pedido?->codigo_pedido,
                    'nome_produto' => $pedido?->nome_produto,
                    'cor_produto' => $pedido?->cor_produto,
                    'criado_em' => $pedido?->created_at?->format('d/m/Y H:i'),
                    'evento' => $evento->evento,
                    'status_pedido' => $status,
                    'status_label' => PedidoSara::STATUS_LABELS[$status] ?? 'Atualizado',
                    'mensagem' => $evento->mensagem,
                    'notificacao' => in_array($evento->evento, ['CAIU_NA_CAIXA', 'COR_DIVERGENTE', 'COMANDO_CONCLUIDO', 'ERRO_DISPENSA'], true),
                ];
            })
            ->values();

        return response()->json(['eventos' => $eventos]);
    }
}
