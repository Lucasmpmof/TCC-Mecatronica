<?php

/** SITE */

use App\Http\Controllers\Site\HomeController;
use App\Http\Controllers\Site\CardapioController;
use App\Http\Controllers\Site\ContatoController;
use App\Http\Controllers\Site\PedidosController;




/** ADMIN */

use App\Http\Controllers\Admin\DashController;
use App\Http\Controllers\Admin\CategoriaController;
use App\Http\Controllers\Admin\ProdutoController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\PedidosSaraController;



Route::get('/', [HomeController::class, 'home'])->name('home');
Route::view('/sobre', 'site.sobre.sobre')->name('sobre');
Route::get('/cardapio', [CardapioController::class, 'cardapio'])->name('cardapio.index');
Route::post('/pedidos', [PedidosController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('pedidos.store');
Route::get('/pedidos', fn () => redirect()->route('admin.pedidos.index'))
    ->middleware('auth:admin')
    ->name('pedidos');
// Region lookup has no data or page yet.
Route::get('/regiao', fn () => redirect()->route('contato'))->name('regiao.index');
Route::get('/contato', [ContatoController::class, 'contato'])->name('contato');

/** Submenu de cardapio */
Route::get('/cardapio/categoria/{id}', [CardapioController::class, 'show'])->name('cardapio.categoria');

/** Submenu de produto */
Route::get('/cardapio/produto/{slug}', [CardapioController::class, 'showProduto'])->name('cardapio.produto');

/** Submenu de regitão */
Route::get('/regiao/area/{id}', fn () => redirect()->route('contato'))->name('regiao.area');


Route::get('/home/produto/{slug}', [HomeController::class, 'linkProduto'])->name('banner');


// INICIO DO PREFIX ADMIN
Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'autenticar'])->name('login.autenticar');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    /*####################################
    #########   ROTAS PROTEGIDA   #######
    ####################################*/

    Route::middleware('auth:admin')->group(function () {

        Route::get('/', [DashController::class, 'index'])->name('dash');
        Route::get('/dashboard-preview', [DashController::class, 'preview'])->name('dash.preview');
        Route::get('/dashboard-original', [DashController::class, 'original'])->name('dash.original');
        Route::get('/pedidos', [PedidosSaraController::class, 'index'])->name('pedidos.index');
        Route::get('/pedidos/notificacoes', [PedidosSaraController::class, 'notificacoes'])->name('pedidos.notificacoes');
        Route::get('/categorias', [CategoriaController::class, 'index'])->name('categoria.index');
        Route::post('/categorias', [CategoriaController::class, 'store'])->name('categoria.store');

        // Desativar
        Route::patch('/categorias/{id}/desativar', [CategoriaController::class, 'desativar'])->name('categoria.desativar');
        // Ativar
        Route::patch('/categorias/{id}/ativar', [CategoriaController::class, 'ativar'])->name('categoria.ativar');

        // Editar
        Route::put('/categorias/{id}', [CategoriaController::class, 'update'])->name('categoria.update');


        Route::get('/produto', [ProdutoController::class, 'index'])->name('produto.index');
        Route::post('/produto', [ProdutoController::class, 'store'])->name('produto.store');
        Route::put('/produto/{id}', [ProdutoController::class, 'update'])->name('produto.update');
        Route::patch('/produto/{id}/desativar', [ProdutoController::class, 'desativar'])->name('produto.desativar');
        Route::patch('/produto/{id}/ativar', [ProdutoController::class, 'ativar'])->name('produto.ativar');
    });
}); // FIM DO PREFIX ADMIN