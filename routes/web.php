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

Route::get('/cambiar-clave-obligatorio', \App\Livewire\Auth\ForzarCambioClave::class)
    ->middleware(['auth'])
    ->name('password.forzar');

Route::get('personas/usuarios',\App\Livewire\Personas\Usuario\Index::class)
    ->middleware(['auth'])
    ->name('personas.usuarios.index');

Route::get('personas/usuarios/create',\App\Livewire\Personas\Usuario\Create::class)
    ->middleware(['auth'])
    ->name('personas.usuarios.create');

require __DIR__.'/auth.php';

use App\Livewire\Auth\ForzarCambioClave;

