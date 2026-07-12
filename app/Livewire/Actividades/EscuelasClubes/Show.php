<?php

namespace App\Livewire\Actividades\EscuelasClubes;

use App\Livewire\Utils\ManejaUrlAnterior; 
use App\Services\Registros\EscuelaClubService; // Importamos el Service
use App\Models\Disciplina; 
use Livewire\Component; 
use Livewire\Attributes\On; 
use Livewire\WithPagination; 

class Show extends Component 
{
    use ManejaUrlAnterior, WithPagination; 

    public $escuelaId; 
    public $searchAtleta = ''; 
    public $disciplinaFiltro = ''; 
    public $mostrarSoloNoCubiertas = false; 
    public $sortField = 'nombre'; 
    public $sortDirection = 'asc'; 

    public function mount($id) 
    {
        $this->escuelaId = $id; 
    }

    #[On('escuela-actualizada')] 
    public function renderizarPerfil() 
    {
        // Al escuchar el evento, Livewire vuelve a ejecutar render() automáticamente[cite: 6]
    }

    public function sortBy($field) 
    {
        if ($this->sortField === $field) { 
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc'; 
        } else { 
            $this->sortField = $field; 
            $this->sortDirection = 'asc'; 
        }
    }

    public function generarFichaInstitucion(EscuelaClubService $service)
    {
        $escuela = $service->getProfileFull($this->escuelaId);

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.escuelasClubesPDFIndividual', [ 
            'escuela' => $escuela, 
            'fecha_reporte' => now()->format('d/m/Y h:i A') 
        ]); 

        return response()->streamDownload(function () use ($pdf) { 
            echo $pdf->output(); 
        }, 'Expediente_Institucion_' . str_replace(' ', '_', $escuela->nombre_escuela) . '.pdf'); 
    }

    public function updatingSearchAtleta() 
    {
        $this->resetPage('pageAtletas'); 
        $this->resetPage('pageEstudiantes'); 
    }

    public function updatingDisciplinaFiltro() 
    {
        $this->resetPage('pageAtletas'); 
    }

    public function updatingMostrarSoloNoCubiertas() 
    {
        $this->resetPage('pageAtletas'); 
    }

    public function render(EscuelaClubService $service)
    {
        $escuela = $service->getProfileFull($this->escuelaId);
        
        $todasDisciplinas = Disciplina::orderBy('nombre_disciplina')->get(); 
        $disciplinasClub = $escuela->disciplinas->pluck('id')->toArray(); 

        $filters = [
            'search' => $this->searchAtleta,
            'disciplina_filtro' => $this->disciplinaFiltro,
            'mostrar_no_cubiertas' => $this->mostrarSoloNoCubiertas,
            'sort_field' => $this->sortField,
            'sort_direction' => $this->sortDirection,
        ];

        $atletasPaginados = $service->getAtletasPaginados($this->escuelaId, $filters, 10, 'pageAtletas');
        $estudiantesPaginados = $service->getEstudiantesPaginados($this->escuelaId, $filters, 10, 'pageEstudiantes');

        return view('livewire.actividades.escuelas-clubes.show', [ 
            'escuela' => $escuela, 
            'atletas' => $atletasPaginados, 
            'estudiantes' => $estudiantesPaginados, 
            'todasDisciplinas' => $todasDisciplinas, 
            'disciplinasClub' => $disciplinasClub, 
        ])->layout('layouts.app'); 
    }
}