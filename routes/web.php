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

    Route::get('/admin/usuarios/{id}/editar', [DashboardController::class, 'editarAdmin'])
        ->name('admin.usuarios.editar');

    Route::put('/admin/usuarios/{id}', [DashboardController::class, 'actualizarAdmin'])
        ->name('admin.usuarios.actualizar');

    Route::delete('/admin/usuarios/{id}', [DashboardController::class, 'eliminarAdmin'])
        ->name('admin.usuarios.eliminar');
});

Route::middleware(['auth', 'rol:artesano'])->group(function () {
    Route::get('/artesano/dashboard', [DashboardController::class, 'artesano'])
        ->name('artesano.dashboard');

    Route::get('/artesano/productos', [ProductoController::class, 'index'])
        ->name('artesano.productos.index');

    Route::post('/artesano/productos', [ProductoController::class, 'store'])
        ->name('artesano.productos.store');

    Route::get('/artesano/productos/{id}/editar', [ProductoController::class, 'edit'])
        ->name('artesano.productos.edit');

    Route::put('/artesano/productos/{id}', [ProductoController::class, 'update'])
        ->name('artesano.productos.update');

    Route::delete('/artesano/productos/{id}', [ProductoController::class, 'destroy'])
        ->name('artesano.productos.destroy');

    Route::get('/artesano/solicitudes', [DashboardController::class, 'solicitudesArtesano'])
        ->name('artesano.solicitudes.index');

    Route::put('/artesano/solicitudes/{id}', [DashboardController::class, 'actualizarEstadoSolicitud'])
        ->name('artesano.solicitudes.update');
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
