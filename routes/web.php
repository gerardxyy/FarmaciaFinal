<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MedicamentoController;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\LoteController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\ApiMedicamentosController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Autenticación (solo si NO está logueado)
Route::middleware('guest')->group(function () {
    Route::get('/login',    [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login',   [AuthController::class, 'login'])->name('login.submit');
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register',[AuthController::class, 'register'])->name('register.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Rutas protegidas: cualquier usuario autenticado
Route::middleware(['auth'])->group(function () {
    // Dashboard alias
    Route::get('/dashboard', fn() => redirect('/medicamentos'))->name('dashboard');

    Route::resource('medicamentos', MedicamentoController::class);

    // API de medicamentos (OpenFDA) - accesible para todos
    Route::get('/api-medicamentos',          [ApiMedicamentosController::class, 'index'])->name('api.medicamentos');
    Route::get('/api-medicamentos/buscar',   [ApiMedicamentosController::class, 'buscar'])->name('api.buscar');
    Route::post('/api-medicamentos/importar',[ApiMedicamentosController::class, 'importar'])->name('api.importar');
});

// Rutas protegidas: solo gerente
Route::middleware(['auth', 'gerente'])->group(function () {
    Route::resource('usuarios', UsuarioController::class);
    Route::post('/usuarios/{id}/enviar-correo', [UsuarioController::class, 'enviarCorreo'])->name('usuarios.enviarCorreo');

    Route::resource('proveedores', ProveedorController::class);
    Route::resource('lotes', LoteController::class);
});
