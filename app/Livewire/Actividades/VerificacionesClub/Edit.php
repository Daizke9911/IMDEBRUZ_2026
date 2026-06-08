<?php

namespace App\Livewire\Actividades\VerificacionesClub;

use Livewire\Component;
use App\Models\ClubVerificacion;
use App\Models\EscuelasClubes;
use App\Models\Comunidad;
use App\Models\Disciplina;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\On;

class Edit extends Component
{
    public $acta_id;
    
    public $escuela_club_id;
    public $fecha_visita;
    public $comunidad_id;
    public $disciplina_id;
    public $observaciones;
    public $visitador_nombre;
    public $representante_club_nombre;

    public $clubes_collection;
    public $comunidades_collection;
    public $disciplinas_disponibles = [];
    
    public $modalConfirmacion = false;

    public function mount($id)
    {
        $this->acta_id = $id;
        $acta = ClubVerificacion::with(['escuelaClub.disciplinas'])->findOrFail($id);
        
        $this->clubes_collection = EscuelasClubes::orderBy('nombre_escuela', 'asc')->get();
        $this->comunidades_collection = Comunidad::orderBy('comunidad', 'asc')->get();
        
        // Cargar disciplinas del club seleccionado
        if ($acta->escuela_club_id) {
            $club = EscuelasClubes::with('disciplinas')->find($acta->escuela_club_id);
            $this->disciplinas_disponibles = $club ? $club->disciplinas : collect();
        } else {
            $this->disciplinas_disponibles = collect();
        }
        
        $this->fill([
            'escuela_club_id' => $acta->escuela_club_id,
            'fecha_visita' => $acta->fecha_visita instanceof \Carbon\Carbon ? $acta->fecha_visita->format('Y-m-d') : $acta->fecha_visita,
            'comunidad_id' => $acta->comunidad_id,
            'disciplina_id' => $acta->disciplina_id,
            'observaciones' => $acta->observaciones,
            'visitador_nombre' => $acta->visitador_nombre,
            'representante_club_nombre' => $acta->representante_club_nombre,
        ]);
    }

    // Cuando se cambia el club, actualizamos las disciplinas disponibles
    public function updatedEscuelaClubId($value)
    {
        if ($value) {
            $club = EscuelasClubes::with('disciplinas')->find($value);
            $this->disciplinas_disponibles = $club ? $club->disciplinas : collect();
        } else {
            $this->disciplinas_disponibles = collect();
        }
        $this->disciplina_id = null;
    }

    #[On('comunidad-creada')]
    public function comunidadCreada($id)
    {
        // Actualizar lista de comunidades
        $this->comunidades_collection = Comunidad::orderBy('comunidad', 'asc')->get();
        $this->comunidad_id = $id;
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Comunidad seleccionada automáticamente.');
    }

    public function confirmarActualizacion()
    {
        $this->validate([
            'escuela_club_id' => 'required|exists:escuelas_clubes,id',
            'fecha_visita' => 'required|date|before_or_equal:today',
            'comunidad_id' => 'required|exists:comunidads,id',
            'disciplina_id' => 'required|exists:disciplinas,id',
            'visitador_nombre' => 'required|string|max:255',
            'representante_club_nombre' => 'nullable|string|max:255',
            'observaciones' => 'nullable|string',
        ]);

        $this->modalConfirmacion = true;
    }

    public function actualizar()
    {
        $this->validate([
            'escuela_club_id' => 'required|exists:escuelas_clubes,id',
            'fecha_visita' => 'required|date|before_or_equal:today',
            'comunidad_id' => 'required|exists:comunidads,id',
            'disciplina_id' => 'required|exists:disciplinas,id',
            'visitador_nombre' => 'required|string|max:255',
            'representante_club_nombre' => 'nullable|string|max:255',
            'observaciones' => 'nullable|string',
        ]);

        try {
            DB::transaction(function () {
                $acta = ClubVerificacion::findOrFail($this->acta_id);
                $acta->update([
                    'escuela_club_id' => $this->escuela_club_id,
                    'fecha_visita' => $this->fecha_visita,
                    'comunidad_id' => $this->comunidad_id,
                    'disciplina_id' => $this->disciplina_id,
                    'visitador_nombre' => $this->visitador_nombre,
                    'representante_club_nombre' => $this->representante_club_nombre,
                    'observaciones' => $this->observaciones,
                ]);
            });

            $this->modalConfirmacion = false;
            $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Acta de verificación actualizada correctamente.');
            $this->redirectRoute('actividades.verificaciones.index', navigate: true);
        } catch (\Exception $e) {
            $this->modalConfirmacion = false;
            $this->dispatch('mostrar-alerta', tipo: 'error', mensaje: 'Error al actualizar: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.actividades.verificaciones-club.edit')->layout('layouts.app');
    }
}