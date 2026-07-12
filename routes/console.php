<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Models\User;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

//PARA NO FUNDIR LA MEMORIA DEL SERVIDOR
Schedule::call(function () {
    User::where('created_at', '<', now()->subDays(2))
        ->where('cambiar_contrasena', false)
        ->chunkById(100, function ($usuariosVencidos) {
            foreach ($usuariosVencidos as $usuario) {
                $usuario->delete();
            }
        });
})->daily();

Schedule::command('app:notificar-actividades-proximas')->dailyAt('08:00');