<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\InicioController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\EditUsuController;
use App\Http\Controllers\TarjetasController;
use App\Http\Controllers\MovimientosController;
use App\Http\Controllers\TransferenciasController;
use App\Http\Controllers\BuzonController;
use App\Http\Controllers\AjustesController;

Route::middleware('auth')->group(function() {
    Route::get('/inicio', [InicioController::class, 'index'])->name('inicio');
    Route::redirect('/', '/inicio');
    
    Route::get('/usuario', [UsuarioController::class, 'index'])->name('usuario');
    Route::get('/usuario/editar', [EditUsuController::class, 'edit'])->name('usuario.editar');
    Route::put('/usuario/actualizar', [EditUsuController::class, 'update'])->name('usuario.actualizar');

    Route::get('/tarjetas', [TarjetasController::class, 'index'])->name('tarjetas');
    Route::redirect('/tarjeta', '/tarjetas');
    Route::get('tarjetas/detalles/{id}', [TarjetasController::class, 'show'])->name('tarjetas.detalles');
    Route::delete('tarjetas/tarjetas/{id}', [TarjetasController::class, 'destroy'])->name('tarjetas.borrar');
    Route::get('/tarjetas/crear', [TarjetasController::class, 'create'])->name('tarjetas.crear');
    Route::post('/tarjetas/crear', [TarjetasController::class, 'store'])->name('tarjetas.guardar');

    Route::get('/movimientos', [MovimientosController::class, 'index'])->name('movimientos');
    Route::redirect('/movimiento', 'movimientos');
    Route::post('/movimientos/realizar', [MovimientosController::class, 'store'])->name('movimientos.realizar');

    Route::get('/transferencias', [TransferenciasController::class, 'index'])->name('transferencias');
    Route::redirect('/transferencia', 'transferencias');
    Route::post('/transferencias/realizar', [TransferenciasController::class, 'store'])->name('transferencias.realizar');

    Route::get('/buzon', [BuzonController::class, 'index'])->name('buzon');

    Route::get('/ajustes', [AjustesController::class, 'index'])->name('ajustes');
});

Route::get('/login', [AuthController::class, 'login'])->name("login");
Route::post('/login', [AuthController::class, 'loginPost'])->name('login.post');

Route::get('/registrarse', [AuthController::class, 'register'])->name('register');
Route::post('/registrarse', [AuthController::class, 'registerPost'])->name('register.post');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/contrasena', [AuthController::class, 'password'])->name('password.request');
Route::post('/contrasena', [AuthController::class, 'store'])->name('password.email');
Route::get('/restaurarContra/{token}', [AuthController::class, 'resetForm'])->name('password.reset');
Route::post('/restaurarContra', [AuthController::class, 'updatePassword'])->name('password.update');

// Route::get('/laravel', function () {
//     return view('welcome');
// });