<?php

namespace App\Livewire\Actividades\EscuelasClubes;

use App\Livewire\Utils\ManejaUrlAnterior;
use App\Models\Disciplina;
use App\Models\EscuelasClubes;
use App\Models\Persona;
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
        // Al escuchar el evento, Livewire vuelve a ejecutar render() automáticamente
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

    public function generarFichaInstitucion()
    {
        $escuela = EscuelasClubes::with([
            'tipoOrganizacion',
            'naturalezaJuridica',
            'instalacion.comunidad.parroquia',
            'encargado.persona',
            'disciplinas',
            'entrenadores.persona',
            'entrenadores.disciplina'
        ])
        ->withCount('atletas')
        ->findOrFail($this->escuelaId);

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

    public function render()
    {
        $escuela = EscuelasClubes::with([
            'tipoOrganizacion',
            'naturalezaJuridica',
            'instalacion.comunidad.parroquia',
            'encargado.persona',
            'disciplinas',
            'entrenadores.persona',
            'entrenadores.disciplina',
        ])
        ->withCount(['atletas', 'academias'])
        ->findOrFail($this->escuelaId);

        $todasDisciplinas = Disciplina::orderBy('nombre_disciplina')->get();
        $disciplinasClub = $escuela->disciplinas->pluck('id')->toArray();

        // ==========================================
        // 1. CONSULTA DE ATLETAS (CLUB DEPORTIVO)
        // ==========================================
        $atletasQuery = $escuela->atletas()
            ->with(['disciplinas', 'persona'])
            ->whereHas('persona', function ($q) {
                $q->when($this->searchAtleta, function ($q) {
                    $q->whereRaw('LOWER(nombre) LIKE ?', ['%' . strtolower($this->searchAtleta) . '%'])
                      ->orWhereRaw('LOWER(apellido) LIKE ?', ['%' . strtolower($this->searchAtleta) . '%'])
                      ->orWhere('cedula', 'LIKE', '%' . $this->searchAtleta . '%');
                });
            })
            ->when($this->disciplinaFiltro, function ($q) {
                $q->whereHas('disciplinas', function ($q) {
                    $q->where('disciplinas.id', $this->disciplinaFiltro);
                });
            })
            ->when($this->mostrarSoloNoCubiertas, function ($q) use ($disciplinasClub) {
                $q->whereDoesntHave('disciplinas', function ($q) use ($disciplinasClub) {
                    $q->whereIn('disciplinas.id', $disciplinasClub);
                });
            });

        $atletasCol = $atletasQuery->get()->map(function ($atleta) use ($disciplinasClub) {
            $atleta->disciplinas_no_cubiertas = $atleta->disciplinas->contains(function ($disc) use ($disciplinasClub) {
                return !in_array($disc->id, $disciplinasClub);
            });
            $atleta->edad = \Carbon\Carbon::parse($atleta->persona->fecha_nacimiento)->age;
            return $atleta;
        });

        $atletasCol = $atletasCol->sortBy([
            [$this->sortField === 'edad' ? 'edad' : 'persona.' . $this->sortField, $this->sortDirection]
        ]);

        $pageAtletas = $this->getPage('pageAtletas');
        $atletasPaginados = (new \Illuminate\Pagination\LengthAwarePaginator(
            $atletasCol->forPage($pageAtletas, 10),
            $atletasCol->count(),
            10,
            $pageAtletas,
            ['path' => \Illuminate\Pagination\Paginator::resolveCurrentPath(), 'pageName' => 'pageAtletas']
        ))->onEachSide(-2);

        // ==========================================
        // 2. CONSULTA DE ESTUDIANTES (ACADEMIA)
        // ==========================================
        $estudiantesQuery = \App\Models\AtletaAcademia::with(['atleta.persona'])
            ->where('institucion_id', $this->escuelaId)
            ->whereHas('atleta.persona', function ($q) {
                $q->when($this->searchAtleta, function ($q) {
                    $q->whereRaw('LOWER(nombre) LIKE ?', ['%' . strtolower($this->searchAtleta) . '%'])
                      ->orWhereRaw('LOWER(apellido) LIKE ?', ['%' . strtolower($this->searchAtleta) . '%'])
                      ->orWhere('cedula', 'LIKE', '%' . $this->searchAtleta . '%');
                });
            });

        $estudiantesCol = $estudiantesQuery->get()->map(function ($registro) {
            $atleta = $registro->atleta;
            $atleta->grado_academico = $registro->grado ?? 'N/A';
            $atleta->nivel_academico = $registro->nivel_academico ?? 'N/A';
            $atleta->turno_academico = $registro->turno ?? 'N/A';
            $atleta->edad = \Carbon\Carbon::parse($atleta->persona->fecha_nacimiento)->age;
            return $atleta;
        });

        $estudiantesCol = $estudiantesCol->sortBy([
            [$this->sortField === 'edad' ? 'edad' : 'persona.' . $this->sortField, $this->sortDirection]
        ]);

        $pageEstudiantes = $this->getPage('pageEstudiantes');
        $estudiantesPaginados = (new \Illuminate\Pagination\LengthAwarePaginator(
            $estudiantesCol->forPage($pageEstudiantes, 10),
            $estudiantesCol->count(),
            10,
            $pageEstudiantes,
            ['path' => \Illuminate\Pagination\Paginator::resolveCurrentPath(), 'pageName' => 'pageEstudiantes']
        ))->onEachSide(-2);

        return view('livewire.actividades.escuelas-clubes.show', [
            'escuela' => $escuela,
            'atletas' => $atletasPaginados,
            'estudiantes' => $estudiantesPaginados,
            'todasDisciplinas' => $todasDisciplinas,
            'disciplinasClub' => $disciplinasClub,
        ])->layout('layouts.app');
    }
}