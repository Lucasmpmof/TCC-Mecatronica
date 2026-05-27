<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Produto;

use Illuminate\Http\Request;

class PedidosController extends Controller
{
    public function pedidos()
    {
        $produtos = Produto::ativosAutomacao()
            ->orderBy('ordem_produto')
            ->get();

        return view('site.pedidos.pedidos', compact('produtos'));
    }
}
