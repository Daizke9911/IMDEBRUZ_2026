<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use App\Models\Atleta;
use App\Models\Entrenador;
use App\Models\Trabajador;
use App\Models\Disciplina;
use App\Models\Anuncio;

class Dashboard extends Component
{
    public $faltaSeguridad = false;
    
    public $totalAtletas = 0;
    public $totalEntrenadores = 0;
    public $totalTrabajadores = 0;
    public $totalDisciplinas = 0;

    public $ultimosAtletas;
    public $anunciosActivos;

    public function mount()
    {
        $user = Auth::user();

        if ($user->preguntasSeguridad()->count() < 3) {
            $this->faltaSeguridad = true;
        }

        $this->totalAtletas = Atleta::count();
        $this->totalEntrenadores = Entrenador::count();
        $this->totalTrabajadores = Trabajador::count();
        $this->totalDisciplinas = Disciplina::count();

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
    }

    public function render()
    {
        return view('livewire.dashboard')->layout('layouts.app');
    }
}
