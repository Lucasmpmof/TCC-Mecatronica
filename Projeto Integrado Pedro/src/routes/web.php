<?php

// Site \\
use App\Http\Controllers\Site\HomeController;
use App\Http\Controllers\Site\SobreController;
use App\Http\Controllers\Site\CardapioController;
use App\Http\Controllers\Site\PedidosController;
use App\Http\Controllers\Site\RegiaoController;
use App\Http\Controllers\Site\ContatoController;
// Admin \\
use App\Http\Controllers\Admin\DashController;
use App\Http\Controllers\Admin\CategoriaController;

use App\Http\Controllers\Admin\ProdutoController;
use Illuminate\Support\Facades\Route;

// Rotas \\
Route::get('/', [HomeController::class, 'home'])->name('home');
Route::get('/home/produto/{slug}', [HomeController::class, 'linkProduto'])->name('banner');

Route::get('/sobre', [SobreController::class, 'sobre'])->name('sobre');

// Página de Cardápio
Route::get('/cardapio', [CardapioController::class,'cardapio'])->name('cardapio.index');
// Submenu Cardápio
Route::get('/cardapio/categoria/{id}', [CardapioController::class, 'show'])->name('cardapio.categoria');
// Submenu Produto
Route::get('/produto/produto/{slug}', [CardapioController::class, 'showProduto'])->name('cardapio.produto');

Route::get('/pedidos', [PedidosController::class, 'pedidos'])->name('pedidos');

// Página de Região
Route::get('/regiao', [RegiaoController::class, 'regiao'])->name('regiao.index');
// Submenu Região
Route::get('/regiao/area/{id}', [RegiaoController::class, 'show'])->name('regiao.area');


Route::get('/contato', [ContatoController::class, 'contato'])->name('contato');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashController::class, 'index'])->name('dash');

    Route::get('/categorias', [CategoriaController::class, 'index'])->name('categoria.index');
    Route::post('/categorias', [CategoriaController::class, 'store'])->name('categoria.store');
    Route::patch('/categorias/{id}/desativar', [CategoriaController::class, 'desativar'])->name('categoria.desativar');
    Route::patch('/categorias/{id}/ativar', [CategoriaController::class, 'ativar'])->name('categoria.ativar');
    Route::put('/categorias/{id}', [CategoriaController::class, 'update'])->name('categoria.update');
    

    Route::get('/produto', [ProdutoController::class, 'index'])->name('produto.index');
    Route::post('/produto', [ProdutoController::class, 'store'])->name('produto.store');
});


