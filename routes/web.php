<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return redirect()->route('admin.index');
});

Route::prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin.index');
    Route::get('/adopciones', [AdminController::class, 'adopciones'])->name('admin.adopciones');
    Route::get('/adopciones/crear', [AdminController::class, 'createAdopcion'])->name('admin.adopciones.create');
    Route::post('/adopciones', [AdminController::class, 'storeAdopcion'])->name('admin.adopciones.store');
    Route::get('/productos', [AdminController::class, 'productos'])->name('admin.productos');
    Route::get('/productos/crear', [AdminController::class, 'createProducto'])->name('admin.productos.create');
    Route::post('/productos', [AdminController::class, 'storeProducto'])->name('admin.productos.store');
    Route::get('/citas', [AdminController::class, 'citas'])->name('admin.citas');
    Route::post('/citas', [AdminController::class, 'storeCita'])->name('admin.citas.store');
    
    // Notifications
    Route::get('/voluntarios', [AdminController::class, 'voluntarios'])->name('admin.voluntarios');
    Route::get('/adoptantes', [AdminController::class, 'adoptantes'])->name('admin.adoptantes');
    Route::get('/veterinarios', [AdminController::class, 'veterinarios'])->name('admin.veterinarios');
    Route::get('/solicitudes', [AdminController::class, 'solicitudes'])->name('admin.solicitudes');
    Route::get('/citas-agendadas', [AdminController::class, 'citas_agendadas'])->name('admin.citas_agendadas');
    
    // Historia
    Route::get('/historia', [AdminController::class, 'historia'])->name('admin.historia');
    Route::post('/historia', [AdminController::class, 'updateHistoria'])->name('admin.historia.update');
});
