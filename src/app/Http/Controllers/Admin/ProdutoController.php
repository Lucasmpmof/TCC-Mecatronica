<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

use App\Models\Categoria;
use App\Models\Produto;

class ProdutoController extends Controller
{
    public function index()
    {
        $produtos = Produto::orderBy('ordem_produto')
            ->get();

        $cores = ['AZUL' => 'Azul', 'VERMELHO' => 'Vermelho', 'VERDE' => 'Verde'];
        $coresDisponiveis = $cores;

        $categoria = Categoria::where('status_categoria', 'ATIVO')
        ->orderBy('nome_categoria')
        ->get();


        return view('admin.produto.index', compact('produtos', 'categoria', 'cores', 'coresDisponiveis'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome_produto' => 'required|string|max:30',
            'id_categoria' => 'required|exists:tbl_categoria,id_categoria',
            'descricao_produto' => 'required|string',
            'tamanho_produto' => 'required|string|max:10',
            'unid_med_produto' => 'required|string|max:2',
            'valor_produto' => 'required|numeric|min:0',
            'cor_produto' => ['nullable', 'in:AZUL,VERMELHO,VERDE', Rule::unique('tbl_produtos', 'cor_produto')],
            'foto_produto' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'destaque_produto' => 'required|in:SIM,NAO',
            'ordem_produto' => 'required|integer',
            'status_produto' => 'required|in:ATIVO,INATIVO'
        ], ['cor_produto.unique' => 'Este compartimento já está associado a outro produto. Escolha outro ou remova a associação anterior.']);

        $fotoProduto = $request->file('foto_produto');
        $slugProduto = Str::slug($request->nome_produto);
        $nomeFoto = $slugProduto . '.' . $fotoProduto->getClientOriginalExtension();
        $fotoProduto->move(public_path('davilla/images/produto/'), $nomeFoto);
        $caminhoFoto = 'produto/' . $nomeFoto;


        Produto::create([
            'nome_produto' => $request->nome_produto,
            'slug_produto' => $slugProduto,
            'cor_produto' => $request->cor_produto,
            'id_categoria' => $request->id_categoria,
            'descricao_produto' => $request->descricao_produto,
            'tamanho_produto' => $request->tamanho_produto,
            'unid_med_produto' => $request->unid_med_produto,
            'valor_produto' => $request->valor_produto,
            'foto_produto' => $caminhoFoto,
            'destaque_produto' => $request->destaque_produto,
            'ordem_produto' => $request->ordem_produto,
            'status_produto' => $request->status_produto
        ]);

        return redirect()
        ->route('admin.produto.index')
        ->with('success', 'Produto cadastrado com sucesso!');
    }

    public function desativar($id)
    {
        //dd($id);

        $produto = Produto::findOrFail($id);

        //dd($categoria);
        $produto->update([
            'status_produto' => 'INATIVO',
        ]);

        return redirect()
        ->route('admin.produto.index')
        ->with('success', 'Produto desativada com sucesso');
    }

    public function ativar($id)
    {
        //dd($id);

        $produto = Produto::findOrFail($id);

        //dd($produto);
        $produto->update([
            'status_produto' => 'ATIVO',
        ]);

        return redirect()
        ->route('admin.produto.index')
        ->with('success', 'Produto ativada com sucesso');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nome_produto' => 'required|string|max:30',
            'id_categoria' => 'required|exists:tbl_categoria,id_categoria',
            'descricao_produto' => 'required|string',
            'tamanho_produto' => 'required|string|max:10',
            'unid_med_produto' => 'required|string|max:2',
            'valor_produto' => 'required|numeric|min:0',
            'cor_produto' => ['nullable', 'in:AZUL,VERMELHO,VERDE', Rule::unique('tbl_produtos', 'cor_produto')->ignore($id, 'id_produto')],
            'foto_produto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'destaque_produto' => 'required|in:SIM,NAO',
            'ordem_produto' => 'required|integer',
            'status_produto' => 'required|in:ATIVO,INATIVO'
        ], ['cor_produto.unique' => 'Este compartimento já está associado a outro produto. Escolha outro ou remova a associação anterior.']);

        $produto = Produto::findOrFail($id);

        $slugProduto = Str::slug($request->nome_produto);
        $caminhoFoto = $produto->foto_produto;

        if ($request->hasFile('foto_produto')) {
            $fotoProduto = $request->file('foto_produto');
            $nomeFoto = $slugProduto . '.' . $fotoProduto->getClientOriginalExtension();

            $fotoProduto->move(public_path('davilla/images/produto/'), $nomeFoto);

            $caminhoFoto = 'produto/' . $nomeFoto;
        }

        $produto->update([
            'nome_produto' => $request->nome_produto,
            'slug_produto' => $slugProduto,
            'cor_produto' => $request->cor_produto,
            'id_categoria' => $request->id_categoria,
            'descricao_produto' => $request->descricao_produto,
            'tamanho_produto' => $request->tamanho_produto,
            'unid_med_produto' => $request->unid_med_produto,
            'valor_produto' => $request->valor_produto,
            'foto_produto' => $caminhoFoto,
            'destaque_produto' => $request->destaque_produto,
            'ordem_produto' => $request->ordem_produto,
            'status_produto' => $request->status_produto
        ]);

        return redirect()
        ->route('admin.produto.index')
        ->with('success', 'produto atualizada com sucesso!');
    }

}
