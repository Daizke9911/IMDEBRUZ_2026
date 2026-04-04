<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class ForzarCambioClave
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && !Auth::user()->cambiar_contrasena) {
            
            $rutasPermitidas = [
                'password.forzar',
                'password.forzar.store',
                'password.forzar.logout'
            ];

            if (!in_array($request->route()->getName(), $rutasPermitidas)) {
                return redirect()->route('password.forzar');
            }
        }

        return $next($request);
    }
}