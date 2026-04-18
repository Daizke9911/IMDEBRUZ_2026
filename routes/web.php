<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

Route::get('/cambiar-clave-obligatorio', [\App\Http\Controllers\Auth\ForzarCambioClaveController::class, 'show'])
    ->middleware(['auth'])
    ->name('password.forzar');
Route::post('/cambiar-clave-obligatorio-store',[\App\Http\Controllers\Auth\ForzarCambioClaveController::class, 'update'])
    ->middleware(['auth'])
    ->name('password.forzar.store');
Route::post('/cambiar-clave-obligatorio-logout',[\App\Http\Controllers\Auth\ForzarCambioClaveController::class, 'logout'])
    ->middleware(['auth'])
    ->name('password.forzar.logout');

    //RUTAS DE PERSONAS//////////////////////////
    //Usuarios
Route::get('personas/usuarios',\App\Livewire\Personas\Usuario\Index::class)
    ->middleware(['auth'])
    ->name('personas.usuarios.index');
Route::get('personas/usuarios/create',\App\Livewire\Personas\Usuario\Create::class)
    ->middleware(['auth'])
    ->name('personas.usuarios.create');
Route::get('personas/usuarios/{id}', \App\Livewire\Personas\Usuario\Show::class)
    ->middleware(['auth'])
    ->name('personas.usuarios.show');
    //Entrenadores
Route::get('personas/entrenadores',\App\Livewire\Personas\Entrenador\Index::class)
    ->middleware(['auth'])
    ->name('personas.entrenadores.index');
Route::get('personas/entrenadores/create',\App\Livewire\Personas\Entrenador\Create::class)
    ->middleware(['auth'])
    ->name('personas.entrenadores.create');
Route::get('personas/entrenadores/{id}', \App\Livewire\Personas\Entrenador\Show::class)
    ->middleware(['auth'])
    ->name('personas.entrenadores.show');
    //Atletas
Route::get('personas/atletas',\App\Livewire\Personas\Atleta\Index::class)
    ->middleware(['auth'])
    ->name('personas.atletas.index');
Route::get('personas/atletas/create',\App\Livewire\Personas\Atleta\Create::class)
    ->middleware(['auth'])
    ->name('personas.atletas.create');
Route::get('personas/atletas/{id}', \App\Livewire\Personas\Atleta\Show::class)
    ->middleware(['auth'])
    ->name('personas.atletas.show');

    //RUTAS DE ACTIVIDADES//////////////////////////
    //Eventos
require __DIR__.'/auth.php';

