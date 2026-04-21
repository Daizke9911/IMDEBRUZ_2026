<?php

namespace App\Livewire\Forms;

use App\Models\Persona;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Validate;
use Livewire\Form;

class LoginForm extends Form
{
    #[Validate('required|integer|digits_between:6,11')]
    public string $cedula = '';

    #[Validate('required|string')]
    public string $password = '';

    #[Validate('boolean')]
    public bool $remember = false;

    /**
     * Attempt to authenticate the request's credentials.
     *
     * @throws ValidationException
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        $persona = Persona::where('cedula', $this->cedula)->first();

        if (! $persona || ! $persona->user || ! Hash::check($this->password, $persona->user->password)) {
            
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'form.cedula' => trans('auth.failed'),
            ]);
        }

        if (!$persona->trabajador && (!$persona->user->hasRole('administrador') || !$persona->user->hasRole('super_administrador'))) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'form.cedula' => 'Acceso denegado. Los entrenadores y atletas deben ingresar al sistema a través de la Aplicación Móvil.',
            ]);
        }

        Auth::login($persona->user, $this->remember);

        Auth::logoutOtherDevices($this->password);

        RateLimiter::clear($this->throttleKey());

        session()->flash('mostrar_bienvenida', true);
    }

    /**
     * Ensure the authentication request is not rate limited.
     */
    protected function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout(request()));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'form.cedula' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the authentication rate limiting throttle key.
     */
    protected function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->cedula).'|'.request()->ip());
    }
}
