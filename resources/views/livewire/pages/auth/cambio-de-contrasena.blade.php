<?php

use App\Models\Persona;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rules\Password;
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
            'password' => [
                'required',
                'string',
                'confirmed',
                Password::min(8)        // Mínimo 8 caracteres
                    ->letters()         // Debe contener al menos una letra
                    ->mixedCase()       // Debe contener mayúsculas y minúsculas
                    ->numbers()         // Debe contener al menos un número
                    ->symbols()        // Debe contener al menos un símbolo/carácter especial
            ],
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

    {{-- Inicializamos Alpine y entrelazamos las variables con Livewire mediante $wire.entangle --}}
    <form wire:submit="resetPassword" class="animate-fade-in"
          x-data="{ 
              password: $wire.entangle('password'),
              password_confirmation: $wire.entangle('password_confirmation'),
              showPassword1: false,
              showPassword2: false,
              get strength() {
                  let score = 0;
                  if (!this.password) return score;
                  if (this.password.length >= 8) score += 20;
                  if (/[a-z]/.test(this.password)) score += 20;
                  if (/[A-Z]/.test(this.password)) score += 20;
                  if (/[0-9]/.test(this.password)) score += 20;
                  if (/[^A-Za-z0-9]/.test(this.password)) score += 20;
                  return score;
              },
              get barColor() {
                  if (this.strength <= 40) return 'bg-red-500';
                  if (this.strength <= 80) return 'bg-yellow-500';
                  return 'bg-green-500';
              }
          }">
        
        <div>
            <x-input-label for="email" value="Correo Electrónico" />
            <x-text-input wire:model="email" id="email" class="block mt-1 w-full bg-gray-50 text-gray-500" type="email" name="email" required readonly />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        {{-- NUEVA CONTRASEÑA --}}
        <div class="mt-4">
            <x-input-label for="password" value="Nueva Contraseña" />
            
            {{-- Input con Ojo y Bordes Dinámicos (Alpine maneja el x-model y Livewire lo recibe por entangle) --}}
            <div class="relative mt-1">
                <input id="password" 
                       :type="showPassword1 ? 'text' : 'password'" 
                       name="password" 
                       required autofocus autocomplete="new-password" 
                       x-model="password"
                       class="block w-full rounded-md shadow-sm pr-10 transition-colors border-2 focus:ring-0"
                       :class="strength === 100 ? 'border-green-500 focus:border-green-500 bg-green-50' : 'border-red-400 focus:border-red-500'" 
                />
                <button type="button" @click="showPassword1 = !showPassword1" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-500 hover:text-gray-700 outline-none">
                    <i class='bx text-xl' :class="showPassword1 ? 'bx-hide' : 'bx-show'"></i>
                </button>
            </div>

            {{-- Barra de Carga --}}
            <div class="w-full bg-gray-200 rounded-full h-1.5 mt-2 overflow-hidden">
                <div class="h-1.5 rounded-full transition-all duration-300 ease-out" 
                     :class="barColor" 
                     :style="`width: ${strength}%`"></div>
            </div>

            <x-input-error :messages="$errors->get('password')" class="mt-2" />

            {{-- Requisitos --}}
            <div class="mt-3 bg-gray-50 p-3 rounded-md border border-gray-100 text-xs sm:text-sm">
                <p class="font-semibold text-gray-700 mb-2">Tu contraseña debe contener al menos:</p>
                <ul class="space-y-1">
                    {{-- Utilizamos (password || '') para evitar errores de null si el input se vacía en Livewire --}}
                    <li class="flex items-center" :class="(password || '').length >= 8 ? 'text-green-600 font-bold' : 'text-gray-500'">
                        <i class='bx' :class="(password || '').length >= 8 ? 'bx-check-circle' : 'bx-circle'"></i> <span class="ml-1">8 caracteres</span>
                    </li>
                    <li class="flex items-center" :class="/[A-Z]/.test(password || '') ? 'text-green-600 font-bold' : 'text-gray-500'">
                        <i class='bx' :class="/[A-Z]/.test(password || '') ? 'bx-check-circle' : 'bx-circle'"></i> <span class="ml-1">Una letra mayúscula</span>
                    </li>
                    <li class="flex items-center" :class="/[0-9]/.test(password || '') ? 'text-green-600 font-bold' : 'text-gray-500'">
                        <i class='bx' :class="/[0-9]/.test(password || '') ? 'bx-check-circle' : 'bx-circle'"></i> <span class="ml-1">Un número</span>
                    </li>
                    <li class="flex items-center" :class="/[^A-Za-z0-9]/.test(password || '') ? 'text-green-600 font-bold' : 'text-gray-500'">
                        <i class='bx' :class="/[^A-Za-z0-9]/.test(password || '') ? 'bx-check-circle' : 'bx-circle'"></i> <span class="ml-1">Un carácter especial (!@#$%...)</span>
                    </li>
                </ul>
            </div>
        </div>

        {{-- REPETIR CONTRASEÑA --}}
        <div class="mt-5">
            <x-input-label for="password_confirmation" value="Confirmar Contraseña" />
            
            {{-- Input con Ojo y Bordes Dinámicos --}}
            <div class="relative mt-1">
                <input id="password_confirmation" 
                       :type="showPassword2 ? 'text' : 'password'" 
                       name="password_confirmation" 
                       required autocomplete="new-password" 
                       x-model="password_confirmation"
                       class="block w-full rounded-md shadow-sm pr-10 transition-colors border-2 focus:ring-0"
                       :class="(password_confirmation !== '' && password === password_confirmation) ? 'border-green-500 focus:border-green-500 bg-green-50' : 'border-red-400 focus:border-red-500'" 
                />
                <button type="button" @click="showPassword2 = !showPassword2" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-500 hover:text-gray-700 outline-none">
                    <i class='bx text-xl' :class="showPassword2 ? 'bx-hide' : 'bx-show'"></i>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-6">
            {{-- El botón interactúa bloqueándose por validación de Alpine y mostrando carga por Livewire --}}
            <button wire:loading.attr="disabled" 
                    wire:target="resetPassword" 
                    type="submit"
                    x-bind:disabled="strength < 100 || password !== password_confirmation"
                    class="bg-teal-600 hover:bg-teal-700 text-white px-4 py-2 rounded-md transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                {{ __('Restablecer Contraseña') }}
            </button>
        </div>
    </form>
</div>