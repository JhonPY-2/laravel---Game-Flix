<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\InicioController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\User\PerfilController;
use App\Http\Controllers\ResenaController;
use App\Http\Controllers\PdfController; 
 

// Ruta nueva — comprobante individual por alquiler
// web.php
Route::get('/admin/alquileres/{alquiler}/pdf', [AdminController::class, 'descargarPdf'])
    ->name('admin.alquileres.pdf');


// Rutas de reseñas (requieren login)
Route::middleware(['auth'])->group(function () {
    Route::post('/producto/{producto}/resenas', [ResenaController::class, 'store'])->name('resenas.store');
    Route::delete('/resenas/{resena}', [ResenaController::class, 'destroy'])->name('resenas.destroy');
});

// ── Raíz ──────────────────────────────────────────────────
Route::get('/', fn() => redirect()->route('inicio'));
Route::get('/producto/{id}', [InicioController::class, 'show'])->name('producto.show');

// ── Inicio ────────────────────────────────────────────────
Route::get('/inicio', [InicioController::class, 'index'])->name('inicio');
Route::get('/alquilar/{id}', [InicioController::class, 'verAlquiler'])->name('alquilar');
Route::post('/alquilar/{id}', [InicioController::class, 'store'])->name('alquilar.store')->middleware('auth');

// ── Autenticación ─────────────────────────────────────────
Route::get('/login',   [AuthController::class, 'getFormLoginUser'])->name('login');
Route::post('/login',  [AuthController::class, 'loginUser']);

Route::get('/registe', [AuthController::class, 'getFormRegisterUser'])->name('registe');
Route::post('/registe',[AuthController::class, 'registerUser']);

Route::get('/logout',  [AuthController::class, 'logoutUser'])->name('logout');

Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/bienvenida', [AdminController::class, 'bienvenida'])->name('admin.bienvenida');
    Route::get('/',                          [AdminController::class, 'index'])->name('admin');
    Route::get('/productos/crear',           [AdminController::class, 'createProducto'])->name('admin.productos.create'); // ← AGREGA ESTA
    Route::post('/productos',                [AdminController::class, 'storeProducto'])->name('admin.productos.store');
    Route::get('/productos/{id}/editar',     [AdminController::class, 'editProducto'])->name('admin.productos.edit');
    Route::patch('/productos/{id}',          [AdminController::class, 'updateProducto'])->name('admin.productos.update');
    Route::delete('/productos/{id}',         [AdminController::class, 'destroyProducto'])->name('admin.productos.destroy');
    Route::patch('/alquileres/{id}/cancelar',[AdminController::class, 'cancelarAlquiler'])->name('admin.alquileres.cancelar');
    Route::delete('/usuarios/{id}',          [AdminController::class, 'destroyUsuario'])->name('admin.usuarios.destroy');
});

// ── Usuario ───────────────────────────────────────────────
Route::middleware(['auth', 'role:usuario'])->group(function () {
    Route::get('/perfil',                      [PerfilController::class, 'index'])->name('perfil');
    Route::patch('/perfil/actualizar',         [PerfilController::class, 'actualizar'])->name('perfil.actualizar');
    Route::patch('/perfil/password',           [PerfilController::class, 'cambiarPassword'])->name('perfil.password');
    Route::patch('/alquileres/{id}/cancelar',  [PerfilController::class, 'cancelarAlquiler'])->name('alquileres.cancelar');
    Route::get('/perfil/exportar/pdf',         [PerfilController::class, 'exportarPdf'])->name('perfil.exportar.pdf');   // ← AGREGA
    Route::get('/perfil/exportar/excel',       [PerfilController::class, 'exportarExcel'])->name('perfil.exportar.excel'); // ← AGREGA
});


Route::middleware(['auth'])->group(function () {
    Route::get('/favoritos', [App\Http\Controllers\FavoritoController::class, 'index'])->name('favoritos.index');
    Route::post('/favoritos/{producto}', [App\Http\Controllers\FavoritoController::class, 'toggle'])->name('favoritos.toggle');
});

Route::get('/alquileres/exportar', [AdminController::class, 'exportarExcel'])
    ->name('admin.alquileres.export');


    
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});
