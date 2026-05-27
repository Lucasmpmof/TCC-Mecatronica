<?php

use App\Http\Controllers\PedidoController;
use Illuminate\Support\Facades\Route;

Route::get('/produtos', [PedidoController::class, 'listarProdutos']);
Route::post('/pedidos', [PedidoController::class, 'criar']);
Route::post('/pedidos/{id}/status', [PedidoController::class, 'atualizarStatus']);
Route::get('/pedidos', [PedidoController::class, 'listar']);
Route::get('/dashboard', [PedidoController::class, 'dashboard']);
Route::get('/esp32/{dispositivo}/comando', [PedidoController::class, 'proximoPedidoEsp32']);
