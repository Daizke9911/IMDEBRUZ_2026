<?php

namespace App\Livewire\AgendaDeportiva\AgendaAnual;

use Livewire\Component;
use Livewire\Attributes\On;
use Illuminate\Validation\Rule;
use App\Services\AgendaDeportiva\AgendaAnualService;

class Edit extends Component
{
    public $agendaId;
    public $anio;
    public $open = false;

    #[On('abrir-modal-editar-agenda')]
    public function abrirModal($agendaId, AgendaAnualService $servicio)
    {
        $this->agendaId = $agendaId;
        
        $agenda = $servicio->findAgenda($agendaId);
        
        if ($agenda) {
            $this->anio = $agenda->anio;
            $this->resetValidation();
            $this->open = true;
        }
    }

    // Reglas de validación dinámicas (Se mantienen en Livewire)
    public function rules()
    {
        return [
            'anio' => [
                'required',
                'integer',
                Rule::unique('agendas_anuales', 'anio')->ignore($this->agendaId),
            ],
        ];
    }

    public function messages()
    {
        return [
            'anio.unique' => 'Este año ya tiene una agenda registrada.',
            'anio.required' => 'El campo año es obligatorio.',
        ];
    }

    public function update(AgendaAnualService $servicio)
    {
        $this->validate();

        $servicio->actualizarAgenda($this->agendaId, $this->anio);

        $this->open = false;
        
        $this->dispatch('agenda-actualizada');
    }

    public function render()
    {
        return view('livewire.agenda-deportiva.agenda-anual.edit');
    }
}