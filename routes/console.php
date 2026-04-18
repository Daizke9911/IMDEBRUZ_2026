<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use App\Models\User;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::call(function () {
    User::where('perfil_completado', false)
        ->where('created_at', '<', now()->subDays(2))
        ->forceDelete();
        
    User::where('cambiar_contrasena', false)
        ->where('created_at', '<', now()->subDays(2))
        ->delete();
})->daily();