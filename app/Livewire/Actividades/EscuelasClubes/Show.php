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

    public function updatingSearchAtleta()
    {
        $this->resetPage();
    }

    public function updatingDisciplinaFiltro()
    {
        $this->resetPage();
    }

    public function updatingMostrarSoloNoCubiertas()
    {
        $this->resetPage();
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

    public function render()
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

        $disciplinasClub = $escuela->disciplinas->pluck('id')->toArray();

        $todasDisciplinas = Disciplina::orderBy('nombre_disciplina')->get();

        $atletas = $escuela->atletas()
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
                    $q->where('disciplina_id', $this->disciplinaFiltro);
                });
            })
            ->when($this->mostrarSoloNoCubiertas, function ($q) use ($disciplinasClub) {
                $q->whereDoesntHave('disciplinas', function ($q) use ($disciplinasClub) {
                    $q->whereIn('disciplina_id', $disciplinasClub);
                });
            })
            ->get()
            ->map(function ($atleta) use ($disciplinasClub) {
                $atleta->disciplinas_no_cubiertas = $atleta->disciplinas->contains(function ($disc) use ($disciplinasClub) {
                    return !in_array($disc->id, $disciplinasClub);
                });
                $atleta->edad = \Carbon\Carbon::parse($atleta->persona->fecha_nacimiento)->age;
                return $atleta;
            });

        $atletas = $atletas->sortBy([
            [$this->sortField, $this->sortDirection]
        ]);

        $atletas = new \Illuminate\Pagination\LengthAwarePaginator(
            $atletas->forPage(\Illuminate\Pagination\Paginator::resolveCurrentPage(), 10),
            $atletas->count(),
            10,
            null,
            ['path' => request()->url(), 'query' => request()->query()]
        );

        return view('livewire.actividades.escuelas-clubes.show', compact('escuela', 'atletas', 'todasDisciplinas', 'disciplinasClub'))
            ->layout('layouts.app');
    }
}