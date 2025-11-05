<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordRecoveryController;
use App\Http\Controllers\Auth\RegisterController;
use Illuminate\Support\Facades\Route;

// Ruta principal - redirige al login
Route::get('/', function () {
    return redirect()->route('login');
});

// Rutas de autenticación
Route::middleware('guest')->group(function () {
    // Login
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);

    // Registro
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);

    // Recuperación de contraseña
    Route::get('/password/recovery', [PasswordRecoveryController::class, 'showCedulaForm'])->name('password.recovery.cedula');
    Route::post('/password/recovery/verify-cedula', [PasswordRecoveryController::class, 'verifyCedula'])->name('password.recovery.verify-cedula');
    Route::post('/password/recovery/verify-questions', [PasswordRecoveryController::class, 'verifySecurityQuestions'])->name('password.recovery.verify-questions');
    Route::post('/password/recovery/update', [PasswordRecoveryController::class, 'updatePassword'])->name('password.recovery.update');
});

// Logout
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Dashboard (protegido)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');
