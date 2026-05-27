<?php
// routes/api.php

use App\Http\Controllers\PedidoController;
use Illuminate\Support\Facades\Route;

// ── Produtos ────────────────────────────────────────────────
// Retorna lista de produtos ativos para o site de pedidos
Route::get('/produtos', [PedidoController::class, 'listarProdutos']);

// ── Pedidos ─────────────────────────────────────────────────
// Site envia pedido → Laravel salva no MySQL + publica no Firebase
Route::post('/pedidos', [PedidoController::class, 'criar']);

// ESP32 chama esta rota para atualizar o status do pedido
Route::post('/pedidos/{id}/status', [PedidoController::class, 'atualizarStatus']);

// Lista paginada de pedidos (para tabela do dashboard)
Route::get('/pedidos', [PedidoController::class, 'listar']);

// ── Dashboard ───────────────────────────────────────────────
// Métricas agregadas lidas do MySQL
// ?periodo=hoje|semana|mes
Route::get('/dashboard', [PedidoController::class, 'dashboard']);
