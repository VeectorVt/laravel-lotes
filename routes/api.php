<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LoteController;

// Rota para o usuário fazer login e pegar o Token
Route::post('/login', [AuthController::class, 'login']);

// Rotas trancadas (Exigem o Token no cabeçalho)
Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('lotes', LoteController::class);
});