<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RecuperarController;
use App\Http\Controllers\FincaController;
use App\Http\Controllers\LoteController;
use App\Http\Controllers\TrabajadorController;
use App\Http\Controllers\CosechaController;
use App\Http\Controllers\PagoController;
use App\Http\Controllers\PrecioCafeController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return redirect()->route('login');
});

// ── Login ─────────────────────────────────────────────────
Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// ── Recuperación de contraseña ────────────────────────────
Route::get('/recuperar',         [RecuperarController::class, 'showForm'])->name('recuperar');
Route::post('/recuperar/enviar', [RecuperarController::class, 'enviarCodigo'])->name('recuperar.enviar');

Route::get('/verificar',  [RecuperarController::class, 'showVerificar'])->name('verificar');
Route::post('/verificar', [RecuperarController::class, 'verificarCodigo'])->name('verificar.post');

Route::get('/nueva-contrasena',  [RecuperarController::class, 'showNuevaContrasena'])->name('nueva_contrasena');
Route::post('/nueva-contrasena', [RecuperarController::class, 'guardarContrasena'])->name('nueva_contrasena.post');

// ── Dashboard (protegido con auth) ────────────────────────
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

// ── Rutas protegidas ───────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::resource('fincas', FincaController::class);
    Route::resource('lotes', LoteController::class);
    Route::resource('trabajadores', TrabajadorController::class)
        ->parameters(['trabajadores' => 'trabajador']);
    Route::resource('cosechas', CosechaController::class);
    Route::resource('pagos', PagoController::class);
    Route::resource('precios', PrecioCafeController::class)->except('show');
});


Route::get('/logout-forzado', [LoginController::class, 'logout']);