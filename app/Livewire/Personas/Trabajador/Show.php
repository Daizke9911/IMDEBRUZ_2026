<?php

namespace App\Livewire\Personas\Trabajador;

use App\Livewire\Utils\ManejaUrlAnterior;
use App\Models\Persona;
use App\Models\Trabajador;
use Livewire\Component;
use Livewire\Attributes\On;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class Show extends Component
{
    use ManejaUrlAnterior, AuthorizesRequests;

    public $trabajadorId;

    public function mount($id)
    {
        $this->trabajadorId = $id;

        $persona = Persona::with('trabajador')->findOrFail($id);
        
        $this->authorize('view', $persona->trabajador);
    }

    public function generarFichaTrabajador()
    {
        $trabajador = Persona::with([
                'telefono.prefijo', 
                'nacionalidad', 
                'genero',
                'trabajador.cargo',
                'comunidad.parroquia',
                'user' => function ($query) {
                    $query->withTrashed();
                }
            ])
            ->whereHas('trabajador') 
            ->findOrFail($this->trabajadorId);

        $telefonoPrincipal = $trabajador->telefono->first();
        $telefono = ($telefonoPrincipal && $telefonoPrincipal->prefijo)
            ? '0' . $telefonoPrincipal->prefijo->codigo_operadora . '-' . $telefonoPrincipal->numero 
            : 'No registrado';

        $estatusCuenta = 'ACTIVA';
        if ($trabajador->user === null) {
            $estatusCuenta = 'SIN CUENTA DE USUARIO';
        } elseif ($trabajador->user->trashed()) {
            $estatusCuenta = 'ACCESO REVOCADO / SUSPENDIDO';
        }

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.trabajadorPDFIndividual', [
            'trabajador' => $trabajador,
            'telefono' => $telefono,
            'estatusCuenta' => $estatusCuenta,
            'fecha_reporte' => now()->format('d/m/Y h:i A')
        ]);

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'Ficha_Personal_' . $trabajador->cedula . '.pdf');
    }

    #[On('trabajador-actualizado')]
    public function render()
    {
        $trabajador = Persona::with([
                'telefono.prefijo', 
                'nacionalidad', 
                'genero',
                'trabajador.cargo',
                'comunidad.parroquia',
                'user' => function ($query) {
                    $query->withTrashed();
                }
            ])
            ->whereHas('trabajador') 
            ->findOrFail($this->trabajadorId);

        $trabajador->sin_cuenta = $trabajador->user === null;
        $trabajador->cuenta_suspendida = $trabajador->user && $trabajador->user->trashed();
        $trabajador->primer_inicio = $trabajador->user && $trabajador->user->cambiar_contrasena;

        $telefonoPrincipal = $trabajador->telefono->first();
            
        $trabajador->telefono_movil = ($telefonoPrincipal && $telefonoPrincipal->prefijo)
            ? '0' . $telefonoPrincipal->prefijo->codigo_operadora . '-' . $telefonoPrincipal->numero 
            : 'No registrado';

        return view('livewire.personas.trabajador.show', [
            'trabajador' => $trabajador
        ])->layout('layouts.app');
    }
}
