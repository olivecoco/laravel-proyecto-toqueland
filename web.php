<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegistroController;

// --- RUTAS PÚBLICAS ---
Route::get('/', function () {
    return view('login');
})->name('login');

Route::post('/login-proceso', [LoginController::class, 'login'])->name('login.post');

Route::get('/registro', function () {
    return view('registro');
})->name('registro');

Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Esta ruta debe coincidir con el action del form
Route::post('/enviar-registro', [RegistroController::class, 'registrarUsuario'])->name('usuario.registrar');

// --- RUTAS PROTEGIDAS (Requieren Login) ---
Route::middleware(['auth'])->group(function () {

    Route::get('/bienvenida', function () {
        return view('bienvenida');
    })->name('bienvenida');

    // Panel Ambiental (CRUD)
    Route::get('/panel-ambiental', [RegistroController::class, 'index'])->name('jardin.index');

    Route::post('/guardar-jardin', [RegistroController::class, 'guardarJardin'])->name('jardin.guardar');

    // Dentro del grupo middleware auth:
    Route::get('/editar-jardin/{id}', [RegistroController::class, 'editarJardin'])->name('jardin.editar');

    Route::middleware(['auth'])->group(function () {
        Route::get('/panel-ambiental', [RegistroController::class, 'index'])->name('jardin.index');
        Route::post('/guardar-jardin', [RegistroController::class, 'guardarJardin'])->name('jardin.guardar');
        Route::get('/editar-jardin/{id}', [RegistroController::class, 'editarJardin'])->name('jardin.editar');
        Route::put('/actualizar-jardin/{id}', [RegistroController::class, 'actualizarJardin'])->name('jardin.actualizar');
        Route::delete('/eliminar-jardin/{id}', [RegistroController::class, 'eliminarJardin'])->name('jardin.eliminar');
    });
});