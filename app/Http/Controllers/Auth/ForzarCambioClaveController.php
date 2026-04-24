<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use App\Livewire\Actions\Logout;

class ForzarCambioClaveController extends Controller
{
    public function show()
    {
        return view('auth.forzar-cambio-clave');
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'password' => [
                'required',
                'string',
                'confirmed',
                Password::min(8)->letters()->numbers(),
                Password::defaults(),
                'not_in:' . $user->persona->cedula
            ],
        ], [
            'password.not_in' => 'Por razones de seguridad, no puedes utilizar tu número de cédula como contraseña.',
        ]);

        $user = Auth::user();
        $user->password = Hash::make($request->password);
        $user->cambiar_contrasena = true;
        $user->save();

        session()->flash('mostrar_bienvenida', true);

        return redirect()->route('dashboard')->with('status', '¡Contraseña actualizada! Bienvenido a IMDEBRUZ.');
    }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}