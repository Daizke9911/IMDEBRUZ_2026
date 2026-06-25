<?php

namespace App\Livewire\AgendaDeportiva\AgendaAnual;

use Livewire\Component;
use App\Models\AgendaAnual;
use Livewire\Attributes\On;
use Illuminate\Validation\Rule;

class Edit extends Component
{
    public $agendaId;
    public $anio;
    public $open = false;

    // Escuchamos el evento para abrir el modal
    #[On('abrir-modal-editar-agenda')]
    public function abrirModal($agendaId)
    {
        $this->agendaId = $agendaId;
        
        // Buscamos la agenda y cargamos su año en el input
        $agenda = AgendaAnual::findOrFail($agendaId);
        $this->anio = $agenda->anio;
        
        $this->resetValidation();
        $this->open = true;
    }

    // Reglas de validación dinámicas
    public function rules()
    {
        return [
            'anio' => [
                'required',
                'integer',
                // Validar que sea único, pero ignorando la agenda que estamos editando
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

    public function update()
    {
        $this->validate();

        $agenda = AgendaAnual::findOrFail($this->agendaId);
        $agenda->update([
            'anio' => $this->anio,
        ]);

        $this->open = false;
        
        // Avisamos al Index que los datos cambiaron
        $this->dispatch('agenda-actualizada');
    }

    public function render()
    {
        return view('livewire.agenda-deportiva.agenda-anual.edit');
    }
}