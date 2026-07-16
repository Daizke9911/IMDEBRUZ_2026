<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use App\Models\Atleta;
use App\Models\Entrenador;
use App\Models\Trabajador;
use App\Models\Disciplina;
use App\Models\Anuncio;
use App\Models\Actividad;
use App\Models\AgendaAnual;
use App\Models\PlanFisico;
use App\Models\PlanNutricional;
use App\Models\ClubVerificacion;
use App\Models\EscuelasClubes;
use App\Models\FraseMotivacional;
use Carbon\Carbon;

class Dashboard extends Component
{
    public $faltaSeguridad = false;
    public $mostrarTour = false;
    
    public $totalAtletas = 0;
    public $totalEntrenadores = 0;
    public $totalTrabajadores = 0;
    public $totalDisciplinas = 0;
    public $totalAgendasPublicadas = 0;
    public $totalPlanesFisicosActivos = 0;
    public $totalNucleosNutricionalesActivos = 0;
    public $totalAnunciosPorVencer = 0;
    public $atletasNuevosMes = 0;
    public $clubesNuevosMes = 0;
    public $frases;

    public $ultimosAtletas;
    public $anunciosActivos;
    public $ultimasVerificaciones;
    
    public $proximasActividades;

    public $totalClubes = 0;

    public function mount()
    {
        $this->totalClubes = \App\Models\EscuelasClubes::count();
        
        $user = Auth::user();

        if ($user->primera_sesion === false) {
            $this->mostrarTour = true;
        }

        if ($user->preguntasSeguridad()->count() < 3) {
            $this->faltaSeguridad = true;
        }

        $this->totalAtletas = Atleta::count();
        $this->totalEntrenadores = Entrenador::count();
        $this->totalTrabajadores = Trabajador::count();
        $this->totalDisciplinas = Disciplina::count();
        $this->totalAgendasPublicadas = AgendaAnual::where('estatus', 'Publicada')->count();
        $this->totalPlanesFisicosActivos = PlanFisico::whereDate('fecha_inicio', '<=', Carbon::today())
            ->whereDate('fecha_fin', '>=', Carbon::today())
            ->count();
        $this->totalNucleosNutricionalesActivos = PlanNutricional::whereDate('fecha_inicio', '<=', Carbon::today())
            ->whereDate('fecha_fin', '>=', Carbon::today())
            ->count();
        $this->totalAnunciosPorVencer = Anuncio::where('esta_activo', true)
            ->whereNotNull('expira_el')
            ->whereBetween('expira_el', [Carbon::today(), Carbon::today()->addDays(7)])
            ->count();
        $this->atletasNuevosMes = Atleta::whereYear('created_at', Carbon::today()->year)
            ->whereMonth('created_at', Carbon::today()->month)
            ->count();
        $this->clubesNuevosMes = EscuelasClubes::whereYear('created_at', Carbon::today()->year)
            ->whereMonth('created_at', Carbon::today()->month)
            ->count();

        $this->ultimosAtletas = Atleta::with(['persona', 'disciplinas'])
            ->latest()
            ->take(5)
            ->get();

        $this->anunciosActivos = Anuncio::where('esta_activo', true)
            ->where(function ($query) {
                $query->whereNull('expira_el')
                      ->orWhere('expira_el', '>=', now());
            })
            ->latest()
            ->get();

        $this->ultimasVerificaciones = ClubVerificacion::with(['escuelaClub', 'disciplina'])
            ->latest('fecha_visita')
            ->take(5)
            ->get();

        $this->proximasActividades = Actividad::with(['nomenclatura', 'padre', 'agendaAnual'])
            ->whereHas('agendaAnual', function ($query) {
                $query->where('estatus', 'Publicada');
            })
            ->whereDate('fecha_inicio', '>=', Carbon::today())
            ->orderBy('fecha_inicio', 'asc')
            ->take(5)
            ->get();

        $this->frases = FraseMotivacional::where('activa', true)
            ->inRandomOrder()
            ->take(5)
            ->get();
    }

    public function completarTour()
    {
        $user = Auth::user();
        $user->primera_sesion = true;
        $user->save();
        
        $this->mostrarTour = false;
    }

    public function render()
    {
        return view('livewire.dashboard')->layout('layouts.app');
    }
}