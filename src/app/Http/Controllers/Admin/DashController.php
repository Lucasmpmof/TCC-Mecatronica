<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\Produto;


class DashController extends Controller
{
    public function index()
    {
        return $this->preview();
    }

    public function original()
    {
        return view('admin.dash.dashboard');
    }

    public function preview()
    {
        $metricas = [
            'categorias' => Categoria::count(),
            'categoriasAtivas' => Categoria::where('status_categoria', 'ATIVO')->count(),
            'produtos' => Produto::count(),
            'produtosAtivos' => Produto::where('status_produto', 'ATIVO')->count(),
            'produtosDestaque' => Produto::where('destaque_produto', 'SIM')->count(),
            'produtosInativos' => Produto::where('status_produto', 'INATIVO')->count(),
        ];

        $produtosRecentes = Produto::with('CategoriaProduto')
            ->orderByDesc('atualizado_em_produto')
            ->limit(5)
            ->get();

        return view('admin.dash.dashboard-preview', compact('metricas', 'produtosRecentes'));
    }
}
