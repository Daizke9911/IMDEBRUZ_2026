<?php

namespace App\Livewire\AgendaDeportiva\AgendaAnual;

use App\Models\Actividad;
use App\Models\ActividadNomenclatura;
use Livewire\Component;
use Livewire\WithPagination;
use Carbon\Carbon;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Index extends Component
{
    use WithPagination;

    public $busqueda = '';
    public $estatusFiltro = '';
    public $nomenclaturaFiltro = '';

    public $sortField = 'fecha_inicio'; // Orden por defecto
    public $sortDirection = 'asc';
    
    public $mesActual;
    public $anioActual;

    public function mount()
    {
        $this->mesActual = now()->month;
        $this->anioActual = now()->year;
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
        
        $this->resetPage();
    }

    public function updatedBusqueda()
    {
        $this->resetPage();
    }

    public function updatedEstatusFiltro()
    {
        $this->resetPage();
    }

    public function updatedNomenclaturaFiltro() 
    {
        $this->resetPage();
    }

    public function mesAnterior()
    {
        $fecha = Carbon::create($this->anioActual, $this->mesActual, 1)->subMonth();
        $this->mesActual = $fecha->month;
        $this->anioActual = $fecha->year;
    }

    public function mesSiguiente()
    {
        $fecha = Carbon::create($this->anioActual, $this->mesActual, 1)->addMonth();
        $this->mesActual = $fecha->month;
        $this->anioActual = $fecha->year;
    }

    public function eliminarActividad($id)
    {
        $actividad = Actividad::findOrFail($id);
        $actividad->delete();
        $this->dispatch('notificar', 
            tipo: 'success', 
            mensaje: 'La actividad fue eliminada correctamente de la agenda.'
        );
    }

    public function render()
    {
        $proximosEventos = Actividad::with('nomenclatura')
            ->whereNull('actividad_padre_id')
            ->where('fecha_inicio', '>=', now())
            ->orderBy('fecha_inicio', 'asc')
            ->take(3)
            ->get();

        $eventosDelMes = Actividad::whereNull('actividad_padre_id')
            ->whereMonth('fecha_inicio', $this->mesActual)
            ->whereYear('fecha_inicio', $this->anioActual)
            ->get()
            ->groupBy(function ($evento) {
                return $evento->fecha_inicio->format('Y-m-d');
            });

        $nomenclaturas = ActividadNomenclatura::orderBy('codigo')->get(); 

        $actividades = Actividad::with(['nomenclatura', 'agendaAnual'])
            ->whereNull('actividad_padre_id')
            ->when($this->busqueda, function ($query) {
                $query->where('titulo', 'ilike', '%' . $this->busqueda . '%');
            })
            ->when($this->estatusFiltro, function ($query) {
                $query->where('estatus_verificacion', $this->estatusFiltro);
            })
            ->when($this->nomenclaturaFiltro, function ($query) {
                $query->where('nomenclatura_id', $this->nomenclaturaFiltro);
            })
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate(10);

        return view('livewire.agenda-deportiva.agenda-anual.index', [
            'actividades' => $actividades,
            'proximosEventos' => $proximosEventos,
            'eventosDelMes' => $eventosDelMes,
            'nomenclaturas' => $nomenclaturas,
        ])->layout('layouts.app');
    }
}