<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

use Illuminate\Http\Request;
use App\Models\Categoria;
use App\Models\Produto;

class CardapioController extends Controller
{
    public function cardapio()
    {
        // Buscar categoria no banco para montar a lista de filtro
        $filtroCategoria = Categoria::where('status_categoria', 'ATIVO')
        ->orderBy('ordem_categoria')
        ->get();

        // Busca produtos ativos da categoria
        $listaProduto = Produto::with('CategoriaProduto')
        ->where('status_produto', 'ATIVO')
        ->whereIn('cor_produto', ['AZUL', 'VERMELHO', 'VERDE'])
        ->whereHas('CategoriaProduto', function ($query) {
            $query->where('status_categoria', 'ATIVO');
        })
        ->orderBy('ordem_produto')
        ->get();
        
        //dd($listaProduto);

        $categoriaAtiva = 'all';

        return view('site.cardapio.cardapio', compact(
            'filtroCategoria', 
            'listaProduto',
            'categoriaAtiva'
        ));
    }

    public function showProduto($slug){
        
        $produto = Produto::with('CategoriaProduto')
        ->where('status_produto', 'ATIVO')
        ->whereIn('cor_produto', ['AZUL', 'VERMELHO', 'VERDE'])
        ->whereHas('CategoriaProduto', function ($query){
            $query->where('status_categoria', 'ATIVO');
        })
        ->where('slug_produto', $slug)
        ->firstOrFail();

        // dd($produto);

        $produtosRelacionados = Produto::where('status_produto', 'ATIVO')
        ->whereIn('cor_produto', ['AZUL', 'VERMELHO', 'VERDE'])
        ->whereHas('CategoriaProduto', function ($query){
            $query->where('status_categoria', 'ATIVO');
        })
        ->where('id_categoria', $produto->id_categoria)
        ->where('id_produto', '!=', $produto->id_produto)
        ->orderBy('ordem_produto')
        ->get();

        $listaCategoria = Categoria::where('status_categoria', 'ATIVO')
        ->orderBy('ordem_categoria')
        ->get();

        return view('site.produto.produto', compact('produto', 'produtosRelacionados', 'listaCategoria'));
    }

    public function show($id)
    {
        $filtroCategoria = Categoria::where('status_categoria', 'ATIVO')
        ->orderBy('ordem_categoria')
        ->get();

        $listaProduto = Produto::with('CategoriaProduto')
        ->where('status_produto', 'ATIVO')
        ->whereIn('cor_produto', ['AZUL', 'VERMELHO', 'VERDE'])
        ->whereHas('CategoriaProduto', function ($query){
            $query->where('status_categoria', 'ATIVO');
        })
        ->orderBy('ordem_produto')
        ->get();

        $categoriaAtiva = '.categoria-'. $id;

        return view('site.cardapio.cardapio', compact('filtroCategoria', 'listaProduto', 'categoriaAtiva'));
    }
}