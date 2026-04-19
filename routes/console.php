<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use App\Models\User;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::call(function () {
    $usuariosVencidos = User::where('created_at', '<', now()->subDays(2))
        ->where(function ($query) {
            $query->where('perfil_completado', false)
                  ->orWhere('cambiar_contrasena', false);
        })
        ->get();

    foreach ($usuariosVencidos as $usuario) {
        
        if(!$usuario->perfil_completado){
            $usuario->forceDelete(); 
        }else{
            $usuario->delete();
        }
    }

})->daily();