<?php

namespace App\Livewire\Ajustes;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class ConfiguracionSistema extends Component
{
    public $tema_color;

    public $coloresDisponibles = [
        'default' => ['nombre' => 'Azul IMDEBRUZ (Base)', 'hex' => 'bg-blue-600', 'border' => 'border-blue-600', 'text' => 'text-blue-700'],
        'zinc'    => ['nombre' => 'Gris Oscuro / Negro', 'hex' => 'bg-zinc-800', 'border' => 'border-zinc-800', 'text' => 'text-zinc-800'],
        'rose'    => ['nombre' => 'Rosa Neón', 'hex' => 'bg-rose-500', 'border' => 'border-rose-500', 'text' => 'text-rose-600'],
        'emerald' => ['nombre' => 'Verde Esmeralda', 'hex' => 'bg-emerald-500', 'border' => 'border-emerald-500', 'text' => 'text-emerald-600'],
        'red'     => ['nombre' => 'Rojo Carmesí', 'hex' => 'bg-red-600', 'border' => 'border-red-600', 'text' => 'text-red-600'],/* 
        'amber'   => ['nombre' => 'Amarillo Ámbar', 'hex' => 'bg-amber-500', 'border' => 'border-amber-500', 'text' => 'text-amber-600'], */
        'purple'  => ['nombre' => 'Morado Real', 'hex' => 'bg-purple-600', 'border' => 'border-purple-600', 'text' => 'text-purple-600'],
    ];

    public function mount()
    {
        $this->tema_color = Auth::user()->tema_color ?? 'default';
    }

    public function seleccionarColor($color)
    {
        if (array_key_exists($color, $this->coloresDisponibles)) {
            $this->tema_color = $color;
        }
    }

    public function guardarConfiguracion()
    {
        $user = Auth::user();
        
        $user->update([
            'tema_color' => $this->tema_color
        ]);

        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Configuración guardada. Recarga la página para ver los cambios en todo el sistema.');
        
        $this->dispatch('tema-actualizado', color: $this->tema_color);
    }

    public function render()
    {
        return view('livewire.ajustes.configuracion-sistema')->layout('layouts.app');
    }
}
