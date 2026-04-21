<?php

use App\Http\Controllers\Auth\VerifyEmailController;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::middleware('guest')->group(function () {
    Volt::route('register', 'pages.auth.register')
        ->name('register');

    Volt::route('login', 'pages.auth.login')
        ->name('login');

    Volt::route('forgot-password', 'pages.auth.forgot-password')
        ->name('password.request');

    Volt::route('reset-password/{token}', 'pages.auth.reset-password')
        ->name('password.reset');
});

Route::middleware(['auth', 'role:administrador|super_administrador'])->group(function () {
    Volt::route('verify-email', 'pages.auth.verify-email')
        ->name('verification.notice');

    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    Volt::route('confirm-password', 'pages.auth.confirm-password')
        ->name('password.confirm');

    //RUTAS PARA FORZAR CAMBIO DE CONTRASEÑA
    Route::get('/cambiar-clave-obligatorio', [\App\Http\Controllers\Auth\ForzarCambioClaveController::class, 'show'])
        ->name('password.forzar');
    Route::post('/cambiar-clave-obligatorio-store',[\App\Http\Controllers\Auth\ForzarCambioClaveController::class, 'update'])
        ->name('password.forzar.store');
    Route::post('/cambiar-clave-obligatorio-logout',[\App\Http\Controllers\Auth\ForzarCambioClaveController::class, 'logout'])
        ->name('password.forzar.logout');
});
