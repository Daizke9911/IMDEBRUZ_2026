<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Models\User;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::call(function () {
    $usuariosVencidos = User::where('created_at', '<', now()->subDays(2))
        ->where('cambiar_contrasena', false)
        ->get();

    foreach ($usuariosVencidos as $usuario) {
        $usuario->delete();
    }

})->daily();