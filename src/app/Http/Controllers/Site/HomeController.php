<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Models\Categoria;
use App\Models\Produto;
use App\Models\Banner;

class HomeController extends Controller
{
    public function home()
    {
        $imagemBanner = Banner::where('status_banner', 'ATIVO')
        ->inRandomOrder()
        ->get();

        $filtroCategoria = Categoria::where('status_categoria', 'ATIVO')
        ->inRandomOrder()
        ->get();

        
        // Busca produtos ativos da categoria
        $listaProduto = Produto::with('CategoriaProduto')
        ->where('status_produto', 'ATIVO')
        ->whereHas('CategoriaProduto', fn ($q) => $q->where('status_categoria', 'ATIVO'))
        ->inRandomOrder()
        ->limit(8)
        ->get();
        

        return view('site.home.home', compact('filtroCategoria', 'listaProduto', 'imagemBanner'));
    }

    
    
    public function linkProduto(string $slug)
    {
        return redirect()->route('cardapio.produto', $slug);
    }

}
