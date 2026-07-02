<?php

namespace App\Livewire\Ajustes;

use App\Notifications\SystemAlert;
use App\Services\NotificationService;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Models\Prefijo;

class Perfil extends Component
{
    use WithFileUploads;

    public $nombre, $apellido, $correo, $direccion;
    public $prefijo_id, $telefono;
    public $foto_perfil, $foto_perfil_nueva;

    public $cedula_completa;
    public $cargo;

    public $prefijo_collection;

    public function mount()
    {
        $user = Auth::user();
        
        $persona = $user->persona->load(['trabajador.cargo', 'telefono', 'nacionalidad']);

        $this->nombre = $persona->nombre;
        $this->apellido = $persona->apellido;
        $this->correo = $persona->correo;
        $this->direccion = $persona->direccion;
        $this->foto_perfil = $persona->foto_perfil;

        $this->cedula_completa = (strtoupper($persona->nacionalidad->nombre_nacionalidad) ?? 'V') . '-' . $persona->cedula;
        $this->cargo = $persona->trabajador->cargo->nombre_cargo ?? 'No especificado';

        $relacionTelefono = $persona->telefono;
        $telefonoPrincipal = $relacionTelefono instanceof \Illuminate\Support\Collection 
            ? $relacionTelefono->first() 
            : $relacionTelefono;

        if ($telefonoPrincipal) {
            $this->prefijo_id = $telefonoPrincipal->prefijo_id;
            $this->telefono = $telefonoPrincipal->numero;
        }

        $this->prefijo_collection = Prefijo::all();
    }

    public function actualizarPerfil()
    {
        $persona = Auth::user()->persona;

        $this->validate([
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'correo' => ['required', 'email', Rule::unique('personas', 'correo')->ignore($persona->id)->withoutTrashed()],
            'direccion' => 'nullable|string|max:150',
            'prefijo_id' => 'nullable|exists:prefijos,id',
            'telefono' => 'nullable|numeric|digits_between:6,8',
            'foto_perfil_nueva' => 'nullable|image|max:2048',
        ]);

        DB::transaction(function () use ($persona) {
            
            if ($this->foto_perfil_nueva) {
                $rutaFoto = $this->foto_perfil_nueva->store('fotos_perfil', 'public');
                $persona->foto_perfil = $rutaFoto;
            }

            $persona->update([
                'nombre' => $this->nombre,
                'apellido' => $this->apellido,
                'correo' => $this->correo,
                'direccion' => $this->direccion,
            ]);

            // Guardado Normalizado del Teléfono
            if (!empty($this->telefono) && !empty($this->prefijo_id)) {
                $persona->telefono()->updateOrCreate(
                    ['persona_id' => $persona->id],
                    ['prefijo_id' => $this->prefijo_id, 'numero' => $this->telefono]
                );
            } elseif (empty($this->telefono) && empty($this->prefijo_id)) {
                $persona->telefono()->delete();
            }

        });

        if($this->foto_perfil_nueva) {
            $this->foto_perfil = $persona->foto_perfil; 
            $this->foto_perfil_nueva = null;
        }

        $user = Auth::user();

        $user->notify(new SystemAlert(
            '¡Perfil Actualizado!',
            'Tu información de perfil se actualizó correctamente.'
        ));

        $this->dispatch('perfil-actualizado-header');

        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Tu información de perfil ha sido actualizada.');
    }

    public function render()
    {
        return view('livewire.ajustes.perfil')->layout('layouts.app');
    }
}
