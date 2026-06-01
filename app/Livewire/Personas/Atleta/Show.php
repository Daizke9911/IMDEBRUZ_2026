<?php

namespace App\Livewire\Personas\Atleta;

use App\Livewire\Utils\ManejaUrlAnterior;
use App\Models\Persona;
use Livewire\Component;
use Livewire\Attributes\On;
use Carbon\Carbon;

class Show extends Component
{
    use ManejaUrlAnterior;

    public $atletaId;

    public function mount($id)
    {
        $this->atletaId = $id;
    }

    #[On('atleta-actualizado')]
    public function render()
    {
        $atleta = Persona::with([
                'telefono.prefijo', 'nacionalidad', 'genero', 'comunidad.parroquia',
                'atleta.disciplinas',
                'atleta.escuelaClub',
                'atleta.entrenadores.persona',
                'atleta.academia',
                'atleta.socioeconomico',
                'atleta.representantes.persona.telefono.prefijo',
                'atleta.morfologico',
                'user' => function ($query) {
                    $query->withTrashed();
                }
            ])
            ->whereHas('atleta')
            ->findOrFail($this->atletaId);

        $edad = $atleta->fecha_nacimiento ? Carbon::parse($atleta->fecha_nacimiento)->age : 0;
        $atleta->es_mayor_12 = $edad > 12;
        $atleta->edad = $edad;

        $user = $atleta->user;
        $atleta->sin_cuenta = $user === null;
        $atleta->cuenta_suspendida = $user && $user->trashed();
        $atleta->sin_rol_atleta = $user && !$user->trashed() && !$user->hasRole('atleta');
        $atleta->primer_inicio = $user && !$user->trashed() && $user->hasRole('atleta') && !$user->cambiar_contrasena;

        $telefonoPrincipal = $atleta->telefono instanceof \Illuminate\Support\Collection ? $atleta->telefono->first() : $atleta->telefono;
            
        $atleta->telefono_movil = ($telefonoPrincipal && $telefonoPrincipal->prefijo)
            ? '0' . $telefonoPrincipal->prefijo->codigo_operadora . '-' . $telefonoPrincipal->numero 
            : 'No registrado';

        return view('livewire.personas.atleta.show', [
            'atleta' => $atleta
        ])->layout('layouts.app');
    }
}