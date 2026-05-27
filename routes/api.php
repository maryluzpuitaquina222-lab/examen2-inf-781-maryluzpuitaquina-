<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ApiProductController;

// Protegemos las rutas con el middleware de autenticación por Token (Sanctum)
Route::middleware('auth:sanctum')->group(function () {

    // Consulta de productos: exige el permiso 'ver productos' pero del guard 'api'
    Route::get('/products', [ApiProductController::class, 'index'])
         ->middleware('permission:ver productos,api');

    // Confirmar entrega: exige el permiso 'confirmar entrega' del guard 'api'
    Route::post('/deliveries/{id}/confirm', [ApiProductController::class, 'confirmDelivery'])
         ->middleware('permission:confirmar entrega,api');
         
});