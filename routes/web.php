<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

Route::middleware(['auth', 'rol:administrador'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'admin'])
        ->name('admin.dashboard');

    Route::post('/admin/usuarios', [DashboardController::class, 'guardarAdmin'])
        ->name('admin.usuarios.guardar');
});

Route::middleware(['auth', 'rol:artesano'])->group(function () {
    Route::get('/artesano/dashboard', [DashboardController::class, 'artesano'])
        ->name('artesano.dashboard');

    Route::post('/artesano/productos', [DashboardController::class, 'guardarProducto'])
        ->name('artesano.productos.guardar');
});

Route::middleware(['auth', 'rol:comprador'])->group(function () {
    Route::get('/comprador/dashboard', [DashboardController::class, 'comprador'])
        ->name('comprador.dashboard');

    Route::post('/comprador/solicitudes', [DashboardController::class, 'guardarSolicitud'])
        ->name('comprador.solicitudes.guardar');
});

require __DIR__.'/auth.php';