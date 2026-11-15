<?php

use App\Models\Persona;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public string $opcion = 'preguntas';

    public string $correo = '';

    public int $pasoPreguntas = 1;
    public string $cedula = '';
    public string $respuestaSecreta = '';
    public $preguntaActiva = null;

    public function sendPasswordResetLink(): void
    {
        $this->validate(['correo' => 'required|string|email']);

        $persona = Persona::where('correo', $this->correo)->first();

        if (!$persona || !$persona->user) {
            $this->addError('correo', trans('passwords.user'));
            return;
        }

        $user = $persona->user;
        $token = Password::broker()->createToken($user);
        $user->sendPasswordResetNotification($token);

        $this->reset('correo');
        session()->flash('status', trans('passwords.sent'));
    }

    public function buscarPreguntas(): void
    {
        $this->validate(['cedula' => 'required|string']);

        $persona = Persona::where('cedula', $this->cedula)->first();

        if (!$persona || !$persona->user) {
            $this->addError('cedula', 'No se encontró ningún usuario con esta cédula.');
            return;
        }

        if ($persona->user->preguntasSeguridad()->count() === 0) {
            $this->addError('cedula', 'No tienes preguntas de seguridad configuradas. Utiliza el método de correo.');
            return;
        }

        $this->preguntaActiva = $persona->user->preguntasSeguridad()->inRandomOrder()->first();
        
        $this->pasoPreguntas = 2;
    }

    public function verificarRespuesta(): void
    {
        $this->validate(['respuestaSecreta' => 'required|string']);

        $respuestaLimpia = trim($this->respuestaSecreta);

        if (!Hash::check($respuestaLimpia, $this->preguntaActiva->respuesta)) {
            $this->addError('respuestaSecreta', 'La respuesta es incorrecta.');
            return;
        }

        $user = $this->preguntaActiva->user;
        $token = Password::broker()->createToken($user);

        $this->redirect(route('password.reset', ['token' => $token, 'email' => $user->persona->correo]), navigate: true);
    }
}; ?>

<div class="w-full sm:max-w-md m-auto px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg">
    <div class="mb-6 text-sm text-gray-600 text-center">
        {{ __('¿Olvidaste tu contraseña? Elige tu método de recuperación preferido y sigue los pasos.') }}
    </div>

    <div class="flex justify-center border-b border-gray-200 mb-6">
        {{--RECUPERACION POR CORREO DESHABILITADA--}}
        {{--<button wire:click="$set('opcion', 'correo')" 
                class="px-4 py-2 text-sm font-medium transition-colors border-b-2 {{ $opcion === 'correo' ? 'border-teal-600 text-teal-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
            Por Correo Electrónico
        </button>--}}
        <button wire:click="$set('opcion', 'preguntas')" 
                class="px-4 py-2 text-sm font-medium transition-colors border-b-2 {{ $opcion === 'preguntas' ? 'border-teal-600 text-teal-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
            Por Preguntas de Seguridad
        </button>
    </div>

    @if (session('status'))
        <div class="mb-4 p-4 text-sm text-teal-800 bg-teal-50 border border-teal-200 rounded-lg animate-fade-in">
            {{ session('status') }}
        </div>
    @endif

    @if($opcion === 'correo')
        <form wire:submit="sendPasswordResetLink" class="animate-fade-in">
            <div>
                <x-input-label for="correo" value="Correo Electrónico Registrado" />
                <x-text-input wire:model="correo" id="correo" class="block mt-1 w-full" type="email" required autofocus />
                <x-input-error :messages="$errors->get('correo')" class="mt-2" />
            </div>

            <div class="flex items-center justify-end mt-6">
                <button wire:loading.attr="disabled" wire:target="sendPasswordResetLink" class="bg-teal-600 hover:bg-teal-700 text-white px-4 py-2 rounded-md transition-colors">
                    {{ __('Enviar Enlace') }}
                </button>
            </div>
        </form>
    @endif

    @if($opcion === 'preguntas')
        <div class="animate-fade-in">
            
            @if($pasoPreguntas === 1)
                <form wire:submit="buscarPreguntas">
                    <div>
                        <x-input-label for="cedula" value="Ingresa tu Cédula de Identidad" />
                        <x-text-input wire:model="cedula" id="cedula" class="block mt-1 w-full" type="text" required autofocus />
                        <x-input-error :messages="$errors->get('cedula')" class="mt-2" />
                    </div>

                    <div class="flex items-center justify-end mt-6">
                        <button wire:loading.attr="disabled" wire:target="buscarPreguntas" class="bg-teal-600 hover:bg-teal-700 text-white px-4 py-2 rounded-md transition-colors">
                            {{ __('Continuar') }}
                        </button>
                    </div>
                </form>
            @endif

            @if($pasoPreguntas === 2)
                <form wire:submit="verificarRespuesta">
                    <div class="bg-teal-50 border border-teal-200 rounded-lg p-4 mb-4">
                        <p class="text-sm text-teal-800 font-semibold mb-1">Pregunta de Seguridad:</p>
                        <p class="text-lg text-teal-900">{{ $preguntaActiva->pregunta }}</p>
                    </div>

                    <div>
                        <x-input-label for="respuestaSecreta" value="Tu Respuesta" />
                        <x-text-input wire:model="respuestaSecreta" id="respuestaSecreta" class="block mt-1 w-full" type="text" required autofocus autocomplete="off" />
                        <x-input-error :messages="$errors->get('respuestaSecreta')" class="mt-2" />
                    </div>

                    <div class="flex items-center justify-between mt-6">
                        <button type="button" wire:click="$set('pasoPreguntas', 1)" class="bg-zinc-900 p-3 rounded-md hover:bg-zinc-600 text-sm text-gray-100 hover:text-gray-300">
                            Volver
                        </button>

                        <button wire:loading.attr="disabled" wire:target="verificarRespuesta" class="bg-teal-600 hover:bg-teal-700 text-white px-4 py-2 rounded-md transition-colors">
                            {{ __('Verificar Respuesta') }}
                        </button>
                    </div>
                </form>
            @endif
        </div>
    @endif

    <div class="w-full mt-6 text-center">
        <a href="{{ route('login') }}" class="w-full px-16 py-2 rounded-md bg-gray-100 hover:bg-gray-300 text-sm text-gray-700 hover:text-gray-900">
            Regresar al Login
        </a>
    </div>
</div>