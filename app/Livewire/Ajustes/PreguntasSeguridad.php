<?php

namespace App\Livewire\Ajustes;

use App\Notifications\SystemAlert;
use App\Services\NotificationService;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class PreguntasSeguridad extends Component
{
    public $pregunta_1, $respuesta_1;
    public $pregunta_2, $respuesta_2;
    public $pregunta_3, $respuesta_3;

    public $tienePreguntas = false;
    public $modalPassword = false;
    public $password_actual;

    public function mount()
    {
        $user = Auth::user();
        $preguntasGuardadas = $user->preguntasSeguridad;

        if ($preguntasGuardadas->count() === 3) {
            $this->tienePreguntas = true;
            $this->pregunta_1 = $preguntasGuardadas[0]->pregunta;
            $this->pregunta_2 = $preguntasGuardadas[1]->pregunta;
            $this->pregunta_3 = $preguntasGuardadas[2]->pregunta;
        }
    }

    public function solicitarConfirmacion()
    {
        $this->validate([
            'pregunta_1' => 'required|string|max:255|different:pregunta_2|different:pregunta_3',
            'respuesta_1' => 'required|string|max:255',
            
            'pregunta_2' => 'required|string|max:255|different:pregunta_1|different:pregunta_3',
            'respuesta_2' => 'required|string|max:255',
            
            'pregunta_3' => 'required|string|max:255|different:pregunta_1|different:pregunta_2',
            'respuesta_3' => 'required|string|max:255',
        ], [
            'pregunta_1.different' => 'No puedes repetir la misma pregunta de seguridad.',
            'pregunta_2.different' => 'No puedes repetir la misma pregunta de seguridad.',
            'pregunta_3.different' => 'No puedes repetir la misma pregunta de seguridad.',
        ]);

        $this->password_actual = '';
        $this->resetErrorBag('password_actual');
        $this->modalPassword = true;
    }

    public function guardarPreguntas()
    {
        $this->validate([
            'password_actual' => 'required|string',
        ]);

        $user = Auth::user();

        if (!Hash::check($this->password_actual, $user->password)) {
            $this->addError('password_actual', 'La contraseña ingresada es incorrecta.');
            return;
        }

        DB::transaction(function () use ($user) {
            
            $user->preguntasSeguridad()->forceDelete();

            $user->preguntasSeguridad()->createMany([
                ['pregunta' => $this->pregunta_1, 'respuesta' => $this->respuesta_1],
                ['pregunta' => $this->pregunta_2, 'respuesta' => $this->respuesta_2],
                ['pregunta' => $this->pregunta_3, 'respuesta' => $this->respuesta_3],
            ]);
            
        });

        $this->tienePreguntas = true;
        $this->modalPassword = false;

        $user->notify(new SystemAlert(
            '¡Preguntas Actualizadas!',
            'Tus preguntas de seguridad se actualizaron correctamente.'
        ));
        
        $this->reset(['respuesta_1', 'respuesta_2', 'respuesta_3', 'password_actual']);

        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Tus preguntas de seguridad han sido actualizadas.');
    }

    public function render()
    {
        return view('livewire.ajustes.preguntas-seguridad')->layout('layouts.app');
    }
}
