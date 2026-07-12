<?php

namespace App\Livewire\Personas\Atleta;

use App\Livewire\Utils\ManejaUrlAnterior;
use App\Services\Personas\AtletaService;
use Livewire\Component;
use Livewire\Attributes\On;

class Show extends Component
{
    use ManejaUrlAnterior;

    protected $atletaService;
    public $atletaId;

    public function boot(AtletaService $atletaService)
    {
        $this->atletaService = $atletaService;
    }

    public function mount($id)
    {
        $this->atletaId = $id;
    }

    public function generarFichaAtleta()
    {
        $atleta = \App\Models\Persona::with([
            'telefono.prefijo', 
            'nacionalidad', 
            'genero',
            'comunidad.parroquia',
            'atleta.disciplinas',
            'atleta.escuelasClubes',
            'atleta.entrenadores.persona',
            'atleta.academia.institucion',
            'atleta.morfologico',
            'atleta.representantes.persona.telefono.prefijo',
            'user' => function ($query) {
                $query->withTrashed();
            }
        ])
        ->whereHas('atleta')
        ->findOrFail($this->atletaId);

        $relacionTelefono = $atleta->telefono;
        $telefonoPrincipal = $relacionTelefono instanceof \Illuminate\Support\Collection 
            ? $relacionTelefono->first() 
            : $relacionTelefono;

        $telefono = ($telefonoPrincipal && $telefonoPrincipal->prefijo)
            ? '0' . $telefonoPrincipal->prefijo->codigo_operadora . '-' . $telefonoPrincipal->numero 
            : 'No registrado';

        $atleta->edad = $atleta->fecha_nacimiento ? \Carbon\Carbon::parse($atleta->fecha_nacimiento)->age : 0;
        
        $estatusCuenta = 'ACTIVO';
        if ($atleta->edad <= 12) {
            $estatusCuenta = 'N/A (MENOR DE 12 AÑOS)';
        } elseif ($atleta->user === null) {
            $estatusCuenta = 'SIN CUENTA DE USUARIO';
        } elseif ($atleta->user->trashed()) {
            $estatusCuenta = 'ACCESO REVOCADO';
        } elseif (!$atleta->user->hasRole('atleta')) {
            $estatusCuenta = 'SIN ROL EN SISTEMA';
        }

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.atletaPDFIndividual', [
            'atleta' => $atleta,
            'telefono' => $telefono,
            'estatusCuenta' => $estatusCuenta,
            'fecha_reporte' => now()->format('d/m/Y h:i A')
        ]);

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'Expediente_Atleta_' . $atleta->cedula . '.pdf');
    }

    #[On('atleta-actualizado')]
    public function render()
    {
        $atleta = $this->atletaService->obtenerAtleta($this->atletaId);
        return view('livewire.personas.atleta.show', compact('atleta'))->layout('layouts.app');
    }
}