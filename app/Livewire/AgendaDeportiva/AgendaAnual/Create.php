<?php

namespace App\Livewire\AgendaDeportiva\AgendaAnual;

use Livewire\Component;
use App\Models\AgendaAnual;
use Livewire\Attributes\Validate;

class Create extends Component
{
    // Usamos los atributos de Livewire 3 para la validación
    #[Validate('required|integer|unique:agendas_anuales,anio', message: 'Este año ya tiene una agenda registrada.')]
    public $anio;

    // Propiedad para controlar el estado del modal
    public $open = false; 

    public function mount()
    {
        // Sugerimos el año actual por defecto
        $this->anio = date('Y');
    }

    public function save()
    {
        $this->validate();

        AgendaAnual::create([
            'anio' => $this->anio,
            'estatus' => 'Borrador' // Inicia siempre en formulación
        ]);

        // Cerramos el modal
        $this->open = false;

        // Disparamos un evento para que el componente Index se actualice
        $this->dispatch('agenda-creada');
        
        // Reseteamos el año al actual para la próxima vez que se abra el modal
        $this->reset('anio');
        $this->anio = date('Y');
    }

    public function render()
    {
        return view('livewire.agenda-deportiva.agenda-anual.create');
    }
}