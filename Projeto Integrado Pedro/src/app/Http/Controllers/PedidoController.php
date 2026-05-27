<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\Produto;
use App\Services\FirebaseService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PedidoController extends Controller
{
    public function __construct(private FirebaseService $firebase) {}

    public function listarProdutos(): JsonResponse
    {
        $produtos = Produto::ativosAutomacao()
            ->orderBy('ordem_produto')
            ->get()
            ->map(fn (Produto $produto) => [
                'id' => $produto->id_produto,
                'slug' => $produto->slug_produto,
                'nome' => $produto->nome_produto,
                'preco' => (float) $produto->valor_produto,
                'custo' => (float) ($produto->custo_produto ?? 0),
                'servo' => (int) ($produto->servo_num ?? 0),
                'servo_num' => (int) ($produto->servo_num ?? 0),
            ]);

        return response()->json($produtos);
    }

    public function criar(Request $request): JsonResponse
    {
        $request->validate([
            'produto_slug' => 'required|string|exists:tbl_produto,slug_produto',
            'quantidade' => 'required|integer|min:1|max:99',
        ]);

        $produto = Produto::ativosAutomacao()
            ->where('slug_produto', $request->produto_slug)
            ->firstOrFail();

        $pedido = Pedido::create(Pedido::calcular($produto, (int) $request->quantidade));

        $firebaseKey = $this->firebase->publicarPedido([
            'produto_slug' => $produto->slug_produto,
            'quantidade' => $pedido->quantidade,
            'servo_num' => $produto->servo_num,
            'pedido_id' => $pedido->id_pedido,
        ]);

        if ($firebaseKey) {
            $pedido->update([
                'status' => 'enviado_firebase',
                'firebase_key' => $firebaseKey,
            ]);
        } else {
            $pedido->update([
                'status' => 'erro',
                'erro_msg' => 'Falha ao publicar no Firebase',
            ]);
        }

        return response()->json([
            'id' => $pedido->id_pedido,
            'status' => $pedido->status,
        ], 201);
    }

    public function atualizarStatus(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'status' => 'required|in:executando,concluido,erro',
            'erro_msg' => 'nullable|string|max:255',
        ]);

        $pedido = Pedido::findOrFail($id);

        $pedido->update([
            'status' => $request->status,
            'erro_msg' => $request->erro_msg,
        ]);

        if ($pedido->firebase_key) {
            if ($request->status === 'concluido') {
                $this->firebase->removerDaFila($pedido->firebase_key);
            } else {
                $this->firebase->atualizarStatus($pedido->firebase_key, $request->status);
            }
        }

        return response()->json(['ok' => true]);
    }

    public function dashboard(Request $request): JsonResponse
    {
        $periodo = $request->query('periodo', 'mes');
        $inicio = match ($periodo) {
            'hoje' => now()->startOfDay(),
            'semana' => now()->startOfWeek(),
            default => now()->startOfMonth(),
        };

        $pedidos = Pedido::with('produto')
            ->where('criado_em_pedido', '>=', $inicio)
            ->get();

        $receita = round($pedidos->sum('receita'), 2);
        $lucro = round($pedidos->sum('lucro'), 2);
        $margem = $receita > 0 ? round($lucro / $receita * 100, 1) : 0;
        $ticket = $pedidos->count() > 0 ? round($receita / $pedidos->count(), 2) : 0;

        $porProduto = $pedidos->groupBy('id_produto')->map(function ($grupo) {
            $produto = $grupo->first()->produto;

            return [
                'slug' => $produto?->slug_produto,
                'nome' => $produto?->nome_produto,
                'receita' => round($grupo->sum('receita'), 2),
                'lucro' => round($grupo->sum('lucro'), 2),
                'quantidade' => $grupo->sum('quantidade'),
                'pedidos' => $grupo->count(),
            ];
        })->values();

        return response()->json([
            'receita' => $receita,
            'lucro' => $lucro,
            'margem' => $margem,
            'ticket_medio' => $ticket,
            'total_pedidos' => $pedidos->count(),
            'concluidos' => $pedidos->where('status', 'concluido')->count(),
            'pendentes' => $pedidos
                ->whereIn('status', ['novo', 'enviado_firebase', 'executando'])
                ->count(),
            'por_produto' => $porProduto,
            'periodo' => $periodo,
        ]);
    }

    public function listar(Request $request): JsonResponse
    {
        $perPage = min((int) $request->query('per_page', 20), 500);

        $pedidos = Pedido::with('produto')
            ->orderBy('criado_em_pedido', 'desc')
            ->paginate($perPage);

        return response()->json($pedidos);
    }
}
