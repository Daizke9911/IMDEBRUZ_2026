<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use App\Livewire\Actions\Logout;
use Livewire\Component;

class ForzarCambioClave extends Component
{
    public $password = '';
    public $password_confirmation = '';

    public function guardar()
    {
        $this->validate([
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user = Auth::user();

        $user->password = Hash::make($this->password);
        
        $user->primera_sesion = false;
        
        $user->save();

        session()->flash('status', '¡Contraseña actualizada! Bienvenido a IMDEBRUZ.');
        $this->redirectRoute('dashboard', navigate: true);
    }

    public function logout(Logout $logout): void
    {
        $logout();

        $this->redirect('/', navigate: true);
    }

    public function render()
    {
        // Forzamos que use el layout limpio (sin barra lateral)
        return view('livewire.auth.forzar-cambio-clave')->layout('layouts.guest');
    }
}
