<?php

namespace App\Livewire\Actividades\VerificacionesClub;

use Livewire\Component;
use App\Models\ClubVerificacion;
use App\Models\Escuelas_Clubes;

class Edit extends Component
{
    public $acta_id;
    
    public $escuela_club_id;
    public $fecha_visita;
    public $comunidad;
    public $observaciones;
    public $visitador_nombre;
    public $representante_club_nombre;

    public $clubes_collection;
    
    public $modalConfirmacion = false;

    public function mount($id)
    {
        $this->acta_id = $id;
        $acta = ClubVerificacion::findOrFail($id);
        
        $this->clubes_collection = Escuelas_Clubes::orderBy('nombre_escuela', 'asc')->get();
        
        $this->fill([
            'escuela_club_id' => $acta->escuela_club_id,
            'fecha_visita' => $acta->fecha_visita->format('Y-m-d'),
            'comunidad' => $acta->comunidad,
            'observaciones' => $acta->observaciones,
            'visitador_nombre' => $acta->visitador_nombre,
            'representante_club_nombre' => $acta->representante_club_nombre,
        ]);
    }

    public function confirmarActualizacion()
    {
        $this->validate([
            'escuela_club_id' => 'required|exists:escuelas_clubes,id',
            'fecha_visita' => 'required|date|before_or_equal:today',
            'comunidad' => 'required|string|max:255',
            'visitador_nombre' => 'required|string|max:255',
            'representante_club_nombre' => 'nullable|string|max:255',
            'observaciones' => 'nullable|string',
        ]);

        $this->modalConfirmacion = true;
    }

    public function actualizar()
    {
        $acta = ClubVerificacion::findOrFail($this->acta_id);
        
        $acta->update([
            'escuela_club_id' => $this->escuela_club_id,
            'fecha_visita' => $this->fecha_visita,
            'comunidad' => $this->comunidad,
            'visitador_nombre' => $this->visitador_nombre,
            'representante_club_nombre' => $this->representante_club_nombre,
            'observaciones' => $this->observaciones,
        ]);

        // 4. Cerramos modal, mostramos alerta y redirigimos
        $this->modalConfirmacion = false;
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Acta de verificación actualizada correctamente.');
        $this->redirectRoute('actividades.verificaciones.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.actividades.verificaciones-club.edit')->layout('layouts.app');
    }
}
