<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\MovementController;
use App\Http\Controllers\RoleController;

// Ruta pública
Route::get('/', function () {
    return view('welcome');
});

// Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Perfil de usuario
Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});

// Auth Breeze
require __DIR__.'/auth.php';

// =========================================================================
// PRODUCTOS
// =========================================================================
Route::middleware(['auth'])->group(function () {

    Route::resource('products', ProductController::class);

});

// =========================================================================
// MOVIMIENTOS
// =========================================================================

// Mostrar vista de movimientos
Route::get('/movements', function () {
    return view('movements.index');
})->middleware('auth');

// Registrar movimiento
Route::post('/movements', [MovementController::class, 'store'])
    ->middleware('auth');

// Aprobar movimiento
Route::post('/movements/approve', [MovementController::class, 'approve'])
    ->middleware('auth');

// =========================================================================
// ROLES
// =========================================================================
Route::middleware(['auth', 'permission:gestionar roles'])->group(function () {

    Route::get('/roles', [RoleController::class, 'index'])
        ->name('roles.index');

    Route::post('/roles', [RoleController::class, 'store'])
        ->name('roles.store');

    Route::put('/roles/{id}/permissions', [RoleController::class, 'updatePermissions'])
        ->name('roles.permissions');

    Route::delete('/roles/{id}', [RoleController::class, 'destroy'])
        ->name('roles.destroy');

});
