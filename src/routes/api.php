<?php

use App\Http\Controllers\Api\SaraDeviceController;
use Illuminate\Support\Facades\Route;

Route::prefix('sara')->name('api.sara.')->middleware('throttle:120,1')->group(function (): void {
    Route::get('/pedidos/proximo', [SaraDeviceController::class, 'proximo'])->name('pedidos.proximo');
    Route::post('/pedidos/{codigoPedido}/eventos', [SaraDeviceController::class, 'registrarEvento'])
        ->name('pedidos.eventos');
});