<?php

namespace App\Livewire\Utils;

use Illuminate\Support\Facades\Session;

trait ManejaUrlAnterior
{
    public $urlOriginal;

    public function mountManejaUrlAnterior()
    {
        // URL en la que estamos parados ahorita (sin parámetros ?page=...)
        $currentUrl = url()->current(); 
        
        // ¡LA MAGIA!: Leemos el 'referer' crudo del navegador en lugar de url()->previous()
        // Esto funciona perfectamente con wire:navigate
        $refererUrl = request()->headers->get('referer');
        
        // Extraemos solo la base del referer para poder compararla limpiamente
        $refererBase = $refererUrl ? explode('?', $refererUrl)[0] : null;

        // 1. Verificamos si viene de otra página Y NO es un refresco interno de un componente Livewire
        if ($refererBase && $refererBase !== $currentUrl && !request()->routeIs('livewire.*')) {
            
            // Guardamos la URL exacta de donde viene (con todo y sus parámetros ej. ?page=2)
            $this->urlOriginal = $refererUrl;
            
            // Guardamos en sesión usando la URL actual como llave
            Session::put('origen_' . md5($currentUrl), $refererUrl);
            
        } else {
            // 2. Si dio F5 (referer es igual a la actual) o entró directo por URL,
            // recuperamos el verdadero origen de la sesión.
            $this->urlOriginal = Session::get('origen_' . md5($currentUrl));
        }
    }

    public function volver()
    {
        if ($this->urlOriginal) {
            
            // Verificamos que la ruta de origen no sea idéntica a la que estamos ahora
            $baseOriginal = explode('?', $this->urlOriginal)[0];
            
            if ($baseOriginal !== url()->current()) {
                // Limpiamos la memoria para no acumular basura en la sesión
                Session::forget('origen_' . md5(url()->current()));
                
                return $this->redirect($this->urlOriginal, navigate: true);
            }
        }

        // Fallback de seguridad por si el historial se rompe
        return $this->redirect(route('dashboard'), navigate: true);
    }
}