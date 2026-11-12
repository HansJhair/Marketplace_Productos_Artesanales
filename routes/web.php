<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductoController;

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

    Route::get('/artesano/productos', [ProductoController::class, 'index'])
        ->name('artesano.productos.index');

    Route::post('/artesano/productos', [ProductoController::class, 'store'])
        ->name('artesano.productos.store');
});


Route::middleware(['auth', 'rol:comprador'])->group(function () {
    Route::get('/comprador/dashboard', [DashboardController::class, 'comprador'])
        ->name('comprador.dashboard');

    Route::post('/comprador/solicitudes', [DashboardController::class, 'guardarSolicitud'])
        ->name('comprador.solicitudes.guardar');

    Route::get('/comprador/mis-solicitudes', [DashboardController::class, 'misSolicitudes'])
        ->name('comprador.solicitudes.index');
});

require __DIR__.'/auth.php';
