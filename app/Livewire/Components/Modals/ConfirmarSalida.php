<?php

namespace App\Livewire\Components\Modals;

use App\Livewire\Utils\ManejaUrlAnterior;
use Livewire\Component;
use Livewire\Attributes\On;

class ConfirmarSalida extends Component
{
    use ManejaUrlAnterior;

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
        return $this->volver();
    }
    
    public function render()
    {
        return view('livewire.components.modals.confirmar-salida');
    }
}
