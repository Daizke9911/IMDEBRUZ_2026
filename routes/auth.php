<?php

use App\Http\Controllers\Auth\VerifyEmailController;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::middleware('guest')->group(function () {
/*     Volt::route('register', 'pages.auth.register')
        ->name('register'); */

    Volt::route('login', 'pages.auth.login')
        ->name('login')
        ->middleware('throttle:6,1');

    Volt::route('recuperar_acceso', 'pages.auth.recuperar-acceso')
        ->name('password.request')
        ->middleware('throttle:3,1');

    Volt::route('cambio_de_contrasena/{token}', 'pages.auth.cambio-de-contrasena')
        ->name('password.reset');
});

Route::middleware(['auth'])->group(function () {
    Volt::route('verify-email', 'pages.auth.verify-email')
        ->name('verification.notice');

    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');
});

Route::middleware(['auth', 'role:administrador|super_administrador'])->group(function () {

    Volt::route('confirm-password', 'pages.auth.confirm-password')
        ->name('password.confirm');

    //RUTAS PARA FORZAR CAMBIO DE CONTRASEÑA
    Route::get('/cambiar-clave-obligatorio', [\App\Http\Controllers\Auth\ForzarCambioClaveController::class, 'show'])
        ->name('password.forzar')
        ->middleware('throttle:6,1');
    Route::post('/cambiar-clave-obligatorio-store',[\App\Http\Controllers\Auth\ForzarCambioClaveController::class, 'update'])
        ->name('password.forzar.store')
        ->middleware('throttle:6,1');
    Route::post('/cambiar-clave-obligatorio-logout',[\App\Http\Controllers\Auth\ForzarCambioClaveController::class, 'logout'])
        ->name('password.forzar.logout');

    //RUTAS DE AJUSTES
    Route::get('/ajustes/perfil', \App\Livewire\Ajustes\Perfil::class)
        ->name('ajustes.perfil');
    Route::get('/ajustes/preguntas', \App\Livewire\Ajustes\PreguntasSeguridad::class)
        ->name('ajustes.preguntas');
    Route::get('/ajustes/cambiar-contrasena', \App\Livewire\Ajustes\CambiarContrasenaPerfil::class)
        ->name('ajustes.cambiar-contrasena-perfil');
    Route::get('/ajustes/configuracion-sistema', \App\Livewire\Ajustes\ConfiguracionSistema::class)
        ->name('ajustes.configuracion-sistema');
    Route::get('/ajustes/informacion-sistema', \App\Livewire\Ajustes\InformacionSistema::class)
        ->name('ajustes.informacion-sistema');
});
