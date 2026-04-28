<?php

use App\Models\Persona;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    #[Locked]
    public string $token = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    /**
     * Mount the component.
     */
    public function mount(string $token): void
    {
        $this->token = $token;
        $this->email = request()->string('email');
    }

    /**
     * Reset the password for the given user.
     */
    public function resetPassword(): void
    {
        $this->validate([
            'token' => ['required'],
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        $tokenRecord = DB::table('password_reset_tokens')->where('email', $this->email)->first();

        // Laravel guarda los tokens encriptados. Verificamos que el token de la URL coincida con el de la DB.
        if (!$tokenRecord || !Hash::check($this->token, $tokenRecord->token)) {
            $this->addError('email', trans('passwords.token'));
            return;
        }

        $persona = Persona::where('correo', $this->email)->first();

        if (!$persona || !$persona->user) {
            $this->addError('email', trans('passwords.user'));
            return;
        }

        $user = $persona->user;
        $user->forceFill([
            'password' => Hash::make($this->password),
            'remember_token' => Str::random(60),
        ])->save();

        event(new PasswordReset($user));

        DB::table('password_reset_tokens')->where('email', $this->email)->delete();

        Session::flash('status', trans('passwords.reset'));
        $this->redirectRoute('login', navigate: true);
    }
}; ?>

<div class="w-full sm:max-w-md m-auto px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg">
    <div class="mb-6 text-sm text-gray-600 text-center">
        {{ __('Ingresa tu nueva contraseña. Asegúrate de que sea segura.') }}
    </div>

    <form wire:submit="resetPassword" class="animate-fade-in">
        <div>
            <x-input-label for="email" value="Correo Electrónico" />
            <x-text-input wire:model="email" id="email" class="block mt-1 w-full bg-gray-50 text-gray-500" type="email" name="email" required readonly />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" value="Nueva Contraseña" />
            <x-text-input wire:model="password" id="password" class="block mt-1 w-full" type="password" name="password" required autofocus autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password_confirmation" value="Confirmar Contraseña" />
            <x-text-input wire:model="password_confirmation" id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-6">
            <button wire:loading.attr="disabled" wire:target="resetPassword" class="bg-teal-600 hover:bg-teal-700 text-white px-4 py-2 rounded-md transition-colors">
                {{ __('Restablecer Contraseña') }}
            </button>
        </div>
    </form>
</div>