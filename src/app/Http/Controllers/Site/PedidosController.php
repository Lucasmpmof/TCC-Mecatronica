<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\EventoSara;
use App\Models\PedidoSara;
use App\Models\Produto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PedidosController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id_produto' => ['required', 'integer', 'exists:tbl_produtos,id_produto'],
        ]);

        $produto = Produto::query()
            ->where('id_produto', $validated['id_produto'])
            ->where('status_produto', 'ATIVO')
            ->whereHas('CategoriaProduto', fn ($q) => $q->where('status_categoria', 'ATIVO'))
            ->whereIn('cor_produto', ['AZUL', 'VERMELHO', 'VERDE'])
            ->first();

        if ($produto === null || Produto::where('cor_produto', $produto->cor_produto)->count() !== 1) {
            return back()->withErrors([
                'id_produto' => 'Este produto não está disponível para pedido no momento.',
            ]);
        }

        $pedido = DB::transaction(function () use ($produto): PedidoSara {
            $pedido = PedidoSara::create([
                'codigo_pedido' => (string) Str::uuid(),
                'id_produto' => $produto->id_produto,
                'nome_produto' => $produto->nome_produto,
                'cor_produto' => $produto->cor_produto,
                'status_pedido' => 'AGUARDANDO_DISPENSA',
            ]);

            EventoSara::create([
                'id_pedido_sara' => $pedido->id_pedido_sara,
                'evento' => 'PEDIDO_CRIADO',
                'cor_detectada' => null,
                'mensagem' => 'Pedido recebido; aguardando a dispensa do compartimento.',
                'recebido_em' => now(),
            ]);

            return $pedido;
        });

        return redirect()
            ->route('cardapio.produto', $produto->slug_produto)
            ->with('pedido_sara', [
                'codigo' => $pedido->codigo_pedido,
                'status' => PedidoSara::STATUS_LABELS[$pedido->status_pedido],
            ]);
    }
}
