<?php

namespace App\Livewire\Ajustes;

use App\Notifications\SystemAlert;
use App\Services\NotificationService;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class CambiarContrasenaPerfil extends Component
{
    public $password_actual;
    public $password_nueva;
    public $password_nueva_confirmation;

    public $password_verificada = false;

    public function updatedPasswordActual($value)
    {
        if (empty($value)) {
            $this->password_verificada = false;
            $this->resetErrorBag('password_actual');
            return;
        }

        if (Hash::check($value, Auth::user()->password)) {
            $this->password_verificada = true;
            $this->resetErrorBag('password_actual');
        } else {
            $this->password_verificada = false;
            $this->addError('password_actual', 'La contraseña actual es incorrecta.');
        }
    }

    public function guardarContrasena()
    {
        if (!Hash::check($this->password_actual, Auth::user()->password)) {
            $this->addError('password_actual', 'La contraseña actual es incorrecta.');
            return;
        }

        $this->validate([
            'password_nueva' => [
                'required',
                'string',
                'confirmed',
                Password::min(8)        // Mínimo 8 caracteres
                    ->letters()         // Debe contener al menos una letra
                    ->mixedCase()       // Debe contener mayúsculas y minúsculas
                    ->numbers()         // Debe contener al menos un número
                    ->symbols(),        // Debe contener al menos un símbolo/carácter especial
                    function ($attribute, $value, $fail) {
                        if (Hash::check($value, Auth::user()->password)) {
                            $fail('La nueva contraseña no puede ser igual a la contraseña actual.');
                        }
                    },
            ],
        ], [
            'password_nueva.confirmed' => 'Las nuevas contraseñas no coinciden.',
        ]);

        $user = Auth::user();
        
        $user->update([
            'password' => Hash::make($this->password_nueva),
            'cambiar_contrasena' => true
        ]);

        $user->notify(new SystemAlert(
            '¡Contraseña Actualizada!',
            'Tu contraseña ha sido cambiada correctamente.'
        ));

        $this->reset(['password_actual', 'password_nueva', 'password_nueva_confirmation', 'password_verificada']);

        $this->dispatch('mostrar-alerta', tipo: 'success', mensaje: 'Tu contraseña ha sido actualizada exitosamente por razones de seguridad.');
    }

    public function render()
    {
        return view('livewire.ajustes.cambiar-contrasena-perfil')->layout('layouts.app');
    }
}
