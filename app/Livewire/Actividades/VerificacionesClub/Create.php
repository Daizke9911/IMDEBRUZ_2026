<?php

namespace App\Livewire\Actividades\VerificacionesClub;

use App\Livewire\Utils\ManejaUrlAnterior;
use Livewire\Component;
use App\Models\ClubVerificacion;
use App\Models\Escuelas_Clubes;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class Create extends Component
{
    use ManejaUrlAnterior;

    public $escuela_club_id;
    public $fecha_visita;
    public $comunidad;
    public $observaciones;
    public $visitador_nombre;
    public $representante_club_nombre;

    public $clubes_collection;

    public function mount()
    {
        $this->clubes_collection = Escuelas_Clubes::orderBy('nombre_escuela', 'asc')->get();
        
        $this->fecha_visita = Carbon::now()->format('Y-m-d');
        if(Auth::check() && Auth::user()->persona) {
            $this->visitador_nombre = Auth::user()->persona->nombre . ' ' . Auth::user()->persona->apellido;
        }
    }

    public function guardar()
    {
        $this->validate([
            'escuela_club_id' => 'required|exists:escuelas_clubes,id',
            'fecha_visita' => 'required|date|before_or_equal:today',
            'comunidad' => 'required|string|max:255',
            'visitador_nombre' => 'required|string|max:255',
            'representante_club_nombre' => 'nullable|string|max:255',
            'observaciones' => 'nullable|string',
        ]);

        ClubVerificacion::create([
            'escuela_club_id' => $this->escuela_club_id,
            'fecha_visita' => $this->fecha_visita,
            'comunidad' => $this->comunidad,
            'visitador_nombre' => $this->visitador_nombre,
            'representante_club_nombre' => $this->representante_club_nombre,
            'observaciones' => $this->observaciones,
            'registrado_por_id' => Auth::id(),
        ]);

        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Acta de verificación registrada exitosamente.');
        $this->redirectRoute('actividades.verificaciones.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.actividades.verificaciones-club.create')->layout('layouts.app');
    }

}
