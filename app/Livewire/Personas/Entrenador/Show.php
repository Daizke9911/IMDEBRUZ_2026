<?php

namespace App\Livewire\Personas\Entrenador;

use App\Livewire\Utils\ManejaUrlAnterior;
use App\Models\Persona;
use Livewire\Component;
use Livewire\Attributes\On;

class Show extends Component
{
    use ManejaUrlAnterior;

    public $entrenadorId;

    public function mount($id)
    {
        $this->entrenadorId = $id;
    }

    public function generarFichaTecnica()
    {
        $entrenador = Persona::with([
                'telefono.prefijo', 
                'nacionalidad', 
                'genero',
                'entrenador.disciplina',
                'comunidad.parroquia',
                'user' => function ($query) {
                    $query->withTrashed();
                }
            ])
            ->whereHas('entrenador') 
            ->findOrFail($this->entrenadorId);

        $relacionTelefono = $entrenador->telefono;
        $telefonoPrincipal = $relacionTelefono instanceof \Illuminate\Support\Collection 
            ? $relacionTelefono->first() 
            : $relacionTelefono;

        $telefono = ($telefonoPrincipal && $telefonoPrincipal->prefijo)
            ? '0' . $telefonoPrincipal->prefijo->codigo_operadora . '-' . $telefonoPrincipal->numero 
            : 'No registrado';

        $estatusCuenta = 'ACTIVA';
        if ($entrenador->user === null) {
            $estatusCuenta = 'SIN CUENTA DE USUARIO';
        } elseif ($entrenador->user->trashed()) {
            $estatusCuenta = 'ACCESO REVOCADO / SUSPENDIDO';
        }

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.entrenadorPDFIndividual', [
            'entrenador' => $entrenador,
            'telefono' => $telefono,
            'estatusCuenta' => $estatusCuenta,
            'fecha_reporte' => now()->format('d/m/Y h:i A')
        ]);

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'Ficha_Tecnica_Entrenador_' . $entrenador->cedula . '.pdf');
    }

    #[On('entrenador-actualizado')]
    public function render()
    {
        $entrenador = Persona::with([
                'telefono.prefijo', 
                'nacionalidad', 
                'genero',
                'entrenador.disciplina',
                'entrenador.atletas.persona.nacionalidad',
                'entrenador.institucionesDirigidas',
                'comunidad.parroquia',
                'user' => function ($query) {
                    $query->withTrashed();
                }
            ])
            ->whereHas('entrenador') 
            ->findOrFail($this->entrenadorId);
            
        $relacionTelefono = $entrenador->telefono;
        $telefonoPrincipal = $relacionTelefono instanceof \Illuminate\Support\Collection 
            ? $relacionTelefono->first() 
            : $relacionTelefono;

        $entrenador->telefono_movil = ($telefonoPrincipal && $telefonoPrincipal->prefijo)
            ? '0' . $telefonoPrincipal->prefijo->codigo_operadora . '-' . $telefonoPrincipal->numero 
            : 'No registrado';

        $camposRequeridos = ['experiencia_anios', 'fecha_ingreso', 'certificaciones'];
        $completo = true;

        if ($entrenador->entrenador) {
            foreach ($camposRequeridos as $campo) {
                if (empty($entrenador->entrenador->{$campo})) {
                    $completo = false;
                    break;
                }
            }
        } else {
            $completo = false;
        }

        if (empty($entrenador->correo) || $entrenador->telefono_movil === 'No registrado') {
            $completo = false;
        }

        $entrenador->perfil_completo = $completo;
        
        $entrenador->sin_cuenta = $entrenador->user === null;
        $entrenador->cuenta_suspendida = $entrenador->user && $entrenador->user->trashed();
        $entrenador->sin_rol_entrenador = $entrenador->user && !$entrenador->user->trashed() && !$entrenador->user->hasRole('entrenador');
        $entrenador->primer_inicio = $entrenador->user && !$entrenador->user->cambiar_contrasena;

        return view('livewire.personas.entrenador.show', [
            'entrenador' => $entrenador
        ])->layout('layouts.app');
    }
}