<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FipeCargaController;
use App\Http\Controllers\MarcaController;
use App\Http\Controllers\AuthController;

Route::post('/carga-inicial', [FipeCargaController::class, 'cargaInicial']);

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/marcas', [MarcaController::class, 'index']);
    Route::get('/marcas/{marca}/veiculos', [VeiculoController::class, 'porMarca']);
    Route::put('/veiculos/{veiculo}', [VeiculoController::class, 'update']);
});
