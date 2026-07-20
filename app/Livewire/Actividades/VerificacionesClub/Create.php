<?php

namespace App\Livewire\Actividades\VerificacionesClub;

use App\Livewire\Utils\ManejaUrlAnterior;
use Livewire\Component;
use App\Models\ClubVerificacion;
use App\Models\EscuelasClubes;
use App\Models\Comunidad;
use App\Models\Disciplina;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Livewire\Attributes\On;

class Create extends Component
{
    use ManejaUrlAnterior;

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

    public $searchComunidad = ''; // para filtrar si se desea, no obligatorio

    public function mount()
    {
        $this->clubes_collection = EscuelasClubes::orderBy('nombre_escuela', 'asc')->get();
        $this->comunidades_collection = Comunidad::orderBy('comunidad', 'asc')->get();
        
        $this->fecha_visita = Carbon::now()->format('Y-m-d');
        if (Auth::check() && Auth::user()->persona) {
            $this->visitador_nombre = Auth::user()->persona->nombre . ' ' . Auth::user()->persona->apellido;
        }
    }

    // Cuando se selecciona un club, cargamos sus disciplinas
    public function updatedEscuelaClubId($value)
    {
        if ($value) {
            $club = EscuelasClubes::with('disciplinas')->find($value);
            $this->disciplinas_disponibles = $club ? $club->disciplinas : collect();
        } else {
            $this->disciplinas_disponibles = [];
        }
        $this->disciplina_id = null;
    }

    // Listener para cuando se crea una comunidad desde el modal
    #[On('comunidad-creada')]
    public function comunidadCreada($id)
    {
        // Actualizar la lista de comunidades
        $this->comunidades_collection = Comunidad::orderBy('comunidad', 'asc')->get();
        // Seleccionar automáticamente la nueva comunidad
        $this->comunidad_id = $id;
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Comunidad seleccionada automáticamente.');
    }

    public function guardar()
    {
        $this->validate([
            'escuela_club_id' => 'required|exists:escuelas_clubes,id',
            'fecha_visita' => 'required|date|before_or_equal:today',
            'comunidad_id' => 'required|exists:comunidades,id',
            'disciplina_id' => 'required|exists:disciplinas,id',
            'visitador_nombre' => 'required|string|max:255',
            'representante_club_nombre' => 'nullable|string|max:255',
            'observaciones' => 'nullable|string',
        ]);

        try {
            DB::transaction(function () {
                ClubVerificacion::create([
                    'escuela_club_id' => $this->escuela_club_id,
                    'fecha_visita' => $this->fecha_visita,
                    'comunidad_id' => $this->comunidad_id,
                    'disciplina_id' => $this->disciplina_id,
                    'visitador_nombre' => $this->visitador_nombre,
                    'representante_club_nombre' => $this->representante_club_nombre,
                    'observaciones' => $this->observaciones,
                    'registrado_por_id' => Auth::id(),
                ]);
            });

            $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Acta de verificación registrada exitosamente.');
            return $this->redirectRoute('actividades.verificaciones.index', navigate: true);

        } catch (\Exception $e) {
            $this->dispatch('mostrar-alerta', tipo: 'error', mensaje: 'Error al guardar: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.actividades.verificaciones-club.create')->layout('layouts.app');
    }
}