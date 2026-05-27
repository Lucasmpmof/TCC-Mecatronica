<?php
// app/Http/Controllers/PedidoController.php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\Produto;
use App\Services\FirebaseService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class PedidoController extends Controller
{
    public function __construct(private FirebaseService $firebase) {}

    // --------------------------------------------------------
    // GET /api/produtos
    // Retorna produtos ativos para exibir no site de pedidos
    // --------------------------------------------------------
    public function listarProdutos(): JsonResponse
    {
        $produtos = Produto::ativos()
            ->select('id', 'slug', 'nome', 'preco')
            ->orderBy('nome')
            ->get();

        return response()->json($produtos);
    }

    // --------------------------------------------------------
    // POST /api/pedidos
    // Recebe o pedido do site → salva no MySQL → publica no Firebase
    // --------------------------------------------------------
    public function criar(Request $request): JsonResponse
    {
        $request->validate([
            'produto_slug' => 'required|string|exists:produtos,slug',
            'quantidade'   => 'required|integer|min:1|max:99',
        ]);

        $produto = Produto::where('slug', $request->produto_slug)->firstOrFail();

        // 1. Calcula e salva no MySQL
        $pedido = Pedido::create(
            Pedido::calcular($produto, $request->quantidade)
        );

        // 2. Publica no Firebase RTDB (só dados necessários para o ESP32)
        $firebaseKey = $this->firebase->publicarPedido([
            'produto_slug' => $produto->slug,
            'quantidade'   => $pedido->quantidade,
            'servo_num'    => $produto->servo_num,
            'pedido_id'    => $pedido->id,
        ]);

        if ($firebaseKey) {
            $pedido->update([
                'status'       => 'enviado_firebase',
                'firebase_key' => $firebaseKey,
            ]);
        } else {
            // Firebase falhou — pedido segue no MySQL, pode ser reenviado
            $pedido->update(['status' => 'erro', 'erro_msg' => 'Falha ao publicar no Firebase']);
        }

        return response()->json([
            'id'     => $pedido->id,
            'status' => $pedido->status,
        ], 201);
    }

    // --------------------------------------------------------
    // POST /api/pedidos/{id}/status
    // Webhook chamado pelo ESP32 para atualizar o status
    // --------------------------------------------------------
    public function atualizarStatus(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'status'   => 'required|in:executando,concluido,erro',
            'erro_msg' => 'nullable|string|max:255',
        ]);

        $pedido = Pedido::findOrFail($id);

        $pedido->update([
            'status'   => $request->status,
            'erro_msg' => $request->erro_msg ?? null,
        ]);

        // Quando concluído, remove da fila do Firebase (limpa o RTDB)
        if ($request->status === 'concluido' && $pedido->firebase_key) {
            $this->firebase->removerDaFila($pedido->firebase_key);
        }

        return response()->json(['ok' => true]);
    }

    // --------------------------------------------------------
    // GET /api/dashboard
    // Dados agregados para o dashboard (lê do MySQL)
    // --------------------------------------------------------
    public function dashboard(Request $request): JsonResponse
    {
        $periodo = $request->query('periodo', 'mes');
        $inicio  = match($periodo) {
            'hoje'   => now()->startOfDay(),
            'semana' => now()->startOfWeek(),
            'mes'    => now()->startOfMonth(),
            default  => now()->startOfMonth(),
        };

        $pedidos = Pedido::with('produto')
            ->where('created_at', '>=', $inicio)
            ->get();

        $receita  = $pedidos->sum('receita');
        $lucro    = $pedidos->sum('lucro');
        $margem   = $receita > 0 ? round($lucro / $receita * 100, 1) : 0;
        $ticket   = $pedidos->count() > 0 ? round($receita / $pedidos->count(), 2) : 0;

        $porProduto = $pedidos->groupBy('produto_id')->map(function ($grupo) {
            $p = $grupo->first()->produto;
            return [
                'slug'       => $p->slug,
                'nome'       => $p->nome,
                'receita'    => round($grupo->sum('receita'), 2),
                'lucro'      => round($grupo->sum('lucro'), 2),
                'quantidade' => $grupo->sum('quantidade'),
                'pedidos'    => $grupo->count(),
            ];
        })->values();

        return response()->json([
            'receita'      => $receita,
            'lucro'        => $lucro,
            'margem'       => $margem,
            'ticket_medio' => $ticket,
            'total_pedidos'=> $pedidos->count(),
            'concluidos'   => $pedidos->where('status', 'concluido')->count(),
            'pendentes'    => $pedidos->whereIn('status', ['novo','enviado_firebase','executando'])->count(),
            'por_produto'  => $porProduto,
            'periodo'      => $periodo,
        ]);
    }

    // --------------------------------------------------------
    // GET /api/pedidos
    // Lista paginada de pedidos para a tabela do dashboard
    // --------------------------------------------------------
    public function listar(Request $request): JsonResponse
    {
        $pedidos = Pedido::with('produto')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json($pedidos);
    }
}
