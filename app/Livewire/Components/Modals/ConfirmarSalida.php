<?php

namespace App\Livewire\Components\Modals;

use Livewire\Component;
use Livewire\Attributes\On;

class ConfirmarSalida extends Component
{
    public $abierto = false;
    public $rutaDestino = '';

    #[On('abrir-modal-confirmar-salida')]
    public function abrir($ruta)
    {
        $this->rutaDestino = $ruta;
        $this->abierto = true;
    }

    public function confirmar()
    {
        return $this->redirectRoute($this->rutaDestino, navigate: true);
    }
    
    public function render()
    {
        return view('livewire.components.modals.confirmar-salida');
    }
}
