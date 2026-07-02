<?php

namespace App\Livewire\Ajustes;

use App\Notifications\SystemAlert;
use App\Services\NotificationService;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ConfiguracionSistema extends Component
{
    use WithFileUploads;

    public $tema_color;

    public $nuevaFoto;
    public $numeroFotoActualizar = null;
    public $modalImagenAbierto = false;

public $coloresDisponibles = [
        'default' => ['nombre' => 'Azul IMDEBRUZ (Base)', 'hex' => 'bg-blue-600', 'border' => 'border-blue-600', 'text' => 'text-blue-700'],
        'zinc'    => ['nombre' => 'Gris Oscuro / Negro', 'hex' => 'bg-zinc-800', 'border' => 'border-zinc-800', 'text' => 'text-zinc-800'],
        'rose'    => ['nombre' => 'Rosa Neón', 'hex' => 'bg-rose-500', 'border' => 'border-rose-500', 'text' => 'text-rose-600'],
        'emerald' => ['nombre' => 'Verde Esmeralda', 'hex' => 'bg-emerald-500', 'border' => 'border-emerald-500', 'text' => 'text-emerald-600'],
        'red'     => ['nombre' => 'Rojo Carmesí', 'hex' => 'bg-red-600', 'border' => 'border-red-600', 'text' => 'text-red-600'],
        'amber'   => ['nombre' => 'Amarillo Ámbar', 'hex' => 'bg-amber-500', 'border' => 'border-amber-500', 'text' => 'text-amber-600'],
        'purple'  => ['nombre' => 'Morado Real', 'hex' => 'bg-purple-600', 'border' => 'border-purple-600', 'text' => 'text-purple-600'],
        'ocean'   => ['nombre' => 'Océano (Gris Oscuro + Teal)', 'hex' => 'bg-slate-900', 'border' => 'border-slate-900', 'text' => 'text-teal-600'],
        'sunset'  => ['nombre' => 'Atardecer (Naranja + Morado)', 'hex' => 'bg-orange-500', 'border' => 'border-orange-500', 'text' => 'text-purple-700'],
        'forest'  => ['nombre' => 'Bosque (Verde Oscuro + Ámbar)', 'hex' => 'bg-emerald-900', 'border' => 'border-emerald-900', 'text' => 'text-amber-600'],
        'neon'    => ['nombre' => 'Neón (Índigo Profundo + Rosa)', 'hex' => 'bg-indigo-950', 'border' => 'border-indigo-950', 'text' => 'text-pink-600'],
        'mocha'   => ['nombre' => 'Café Mocha (Piedra + Ámbar)', 'hex' => 'bg-stone-800', 'border' => 'border-stone-800', 'text' => 'text-amber-600'],
        'wine'    => ['nombre' => 'Vino Real (Tinto + Dorado)', 'hex' => 'bg-rose-950', 'border' => 'border-rose-950', 'text' => 'text-yellow-600'],
        'boreal'  => ['nombre' => 'Aurora (Azul Noche + Lima)', 'hex' => 'bg-sky-950', 'border' => 'border-sky-950', 'text' => 'text-lime-600'],
        'cyber'   => ['nombre' => 'Hacker (Violeta + Cian)', 'hex' => 'bg-fuchsia-950', 'border' => 'border-fuchsia-950', 'text' => 'text-cyan-600'],
    ];

    public function mount()
    {
        $this->tema_color = Auth::user()->tema_color ?? 'default';
    }

    public function seleccionarColor($color)
    {
        if (array_key_exists($color, $this->coloresDisponibles)) {
            $this->tema_color = $color;
        }
    }

    public function guardarConfiguracion()
    {
        $user = Auth::user();
        $user->update(['tema_color' => $this->tema_color]);
        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Configuración guardada. Recarga la página para ver los cambios.');
        $this->dispatch('tema-actualizado', color: $this->tema_color);
    }



    public function getFotosActualesProperty()
    {
        $fotos = [
            1 => asset('img/placeholder.jpg'),
            2 => asset('img/placeholder.jpg'),
            3 => asset('img/placeholder.jpg'),
        ];

        if(Storage::disk('public')->exists('galeria_login')) {
            $archivos = Storage::disk('public')->files('galeria_login');

            foreach ($archivos as $archivo) {
                if (preg_match('/foto-login-(1|2|3)\./', $archivo, $matches)) {
                    $numero = $matches[1];
                    $fotos[$numero] = Storage::url($archivo) . '?v=' . filemtime(Storage::disk('public')->path($archivo));
                }
            }
        }

        return $fotos;
    }

    public function abrirModalFoto($numero)
    {
        $this->numeroFotoActualizar = $numero;
        $this->nuevaFoto = null;
        $this->modalImagenAbierto = true;
    }

    public function cerrarModalFoto()
    {
        $this->modalImagenAbierto = false;
        $this->numeroFotoActualizar = null;
        $this->nuevaFoto = null;
    }

    public function guardarNuevaFoto()
    {
        $this->validate([
            'nuevaFoto' => 'required|image|max:2048', 
        ], [
            'nuevaFoto.required' => 'Debes seleccionar una imagen para actualizar.',
            'nuevaFoto.image' => 'El archivo debe ser una imagen válida (JPG, PNG, etc).',
            'nuevaFoto.max' => 'La imagen es muy pesada. Máximo 2MB.',
        ]);

        if(Storage::disk('public')->exists('galeria_login')) {
            $archivosViejos = Storage::disk('public')->files('galeria_login');
            foreach ($archivosViejos as $archivo) {
                if (str_contains($archivo, 'foto-login-' . $this->numeroFotoActualizar . '.')) {
                    Storage::disk('public')->delete($archivo);
                }
            }
        }

        $extension = $this->nuevaFoto->getClientOriginalExtension();
        $nombreArchivo = 'foto-login-' . $this->numeroFotoActualizar . '.' . $extension;
        
        $this->nuevaFoto->storeAs('galeria_login', $nombreArchivo, 'public');

        $user = Auth::user();

        $user->notify(new SystemAlert(
            '¡Imagen Actualizada!',
            'La imagen del login se actualizó correctamente.'
        ));

        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Imagen ' . $this->numeroFotoActualizar . ' del login actualizada exitosamente.');
        
        $this->cerrarModalFoto();
    }

    public function render()
    {
        return view('livewire.ajustes.configuracion-sistema')->layout('layouts.app');
    }
}