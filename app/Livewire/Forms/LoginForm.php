<?php

namespace App\Livewire\Forms;

use App\Services\Auth\AuthService;
use Illuminate\Auth\Events\Lockout;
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

    protected AuthService $authService;

    // Inyectar el servicio (se llama automáticamente por Livewire)
    public function boot()
    {
        $this->authService = app(AuthService::class);
    }

    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        try {
            $this->authService->autenticarWeb($this->cedula, $this->password, $this->remember);
            RateLimiter::clear($this->throttleKey());
        } catch (ValidationException $e) {
            RateLimiter::hit($this->throttleKey());
            throw $e;
        }
    }

    protected function ensureIsNotRateLimited(): void
    {
        if (!RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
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

    protected function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->cedula) . '|' . request()->ip());
    }
}