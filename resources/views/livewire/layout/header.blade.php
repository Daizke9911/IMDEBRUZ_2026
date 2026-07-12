<?php

use App\Livewire\Actions\Logout;
use Livewire\Volt\Component;
use Livewire\Attributes\On;
use Illuminate\Support\Facades\Auth;

new class extends Component
{
    #[On('perfil-actualizado-header')]
    public function refrescarHeader(): void
    {
        // :)
    }

    // Apaga el "Ping" marcando todo como leído en la base de datos
    public function marcarTodasComoLeidas(): void
    {
        if(Auth::user()->unreadNotifications->isNotEmpty()) {
            Auth::user()->unreadNotifications->markAsRead();
        }
    }

    // Elimina permanentemente una notificación específica
    public function eliminarNotificacion($id): void
    {
        $notificacion = Auth::user()->notifications()->where('id', $id)->first();
        if($notificacion) {
            $notificacion->delete();
        }
    }

    // Vacía completamente el buzón del usuario
    public function limpiarNotificaciones(): void
    {
        Auth::user()->notifications()->delete();
    }

    /**
     * Log the current user out of the application.
     */
    public function logout(Logout $logout): void
    {
        $logout();
        $this->redirect('/', navigate: true);
    }

    // Pasar datos a la vista
    public function with(): array
    {
        return [
            // Listamos las notificaciones (limitado a 50 para no sobrecargar si hay muchas)
            'notificaciones' => Auth::user()->notifications()->take(50)->get(),
            // Contador exclusivo para el "Ping" rojo
            'cantidadNoLeidas' => Auth::user()->unreadNotifications()->count()
        ];
    }
}; ?>

<header
    class="flex-shrink-0 md:border-t-8 h-16 flex items-center justify-between max-md:px-4"
    :class="temas[tema].border + ' ' + temas[tema].maxBg">
    <button @click="sidebarOpen = true"
        class="text-gray-50 md:text-gray-500 focus:outline-none md:hidden hover:text-gray-300">
        <i class='bx bx-menu text-3xl'></i>
    </button>

    <div class="relative max-md:hidden max-md:pl-14 w-full h-full flex">
    
        <div class="absolute left-52 pb-2 pr-2 w-[100%] max-w-[calc(100%-12rem)] h-5 md:[clip-path:polygon(0px_0,calc(100%-20px)_0,100%_0px,100%_calc(0%),calc(100%-55px)_100%,20px_100%,0_calc(100%-0px),0_20px)]"
        :class="temas[tema].bg + ' ' + temas[tema].maxBg"></div>

        <div class="pb-2 pr-2 w-80 h-full md:[clip-path:polygon(0px_0,calc(100%-20px)_0,100%_0px,100%_calc(0%),calc(100%-55px)_100%,20px_100%,0_calc(100%-0px),0_20px)]"
        :class="temas[tema].bg + ' ' + temas[tema].maxBg">
            <h1 class="text-xl font-semibold text-gray-500 bg-white/90 shadow-xl h-full w-72 flex items-center pl-3 pr-20 [clip-path:polygon(0px_0,calc(100%-20px)_0,100%_0px,100%_calc(100%-33px),calc(100%-32px)_100%,20px_100%,0_calc(100%-0px),0_20px)]">
                {{ Str::before(Auth::user()->persona->nombre, ' ') }} {{ Str::before(Auth::user()->persona->apellido, ' ') }}
            </h1>
        </div>
    </div>
    
    <div class="flex items-center space-x-4 sm:pr-6 lg:pr-8 md:pt-3">
        
        <div x-data="{ openNotifications: false }" @click.outside="openNotifications = false" class="relative">
            
            <button @click="openNotifications = !openNotifications; if(openNotifications) { $wire.marcarTodasComoLeidas() }" 
                    :class="openNotifications ? 'bg-white text-slate-800 shadow-md scale-105' : 'text-gray-400 hover:text-gray-500 hover:bg-white/50'"
                    class="p-1.5 rounded-full transition-all duration-200 relative focus:outline-none flex items-center mt-1">
                
                <i class='bx bx-bell text-2xl'></i>
                
                @if($cantidadNoLeidas > 0)
                    <span class="absolute -top-1 right-0 inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-bold leading-none text-white bg-red-500 rounded-full animate-pulse border-2 border-transparent"
                          :class="openNotifications ? 'border-white' : ''">
                        {{ $cantidadNoLeidas }}
                    </span>
                @endif
            </button>

            <div x-show="openNotifications" 
                style="display: none;"
                x-transition:enter="transition ease-out duration-100" 
                x-transition:enter-start="transform opacity-0 scale-95" 
                x-transition:enter-end="transform opacity-100 scale-100" 
                x-transition:leave="transition ease-in duration-75" 
                x-transition:leave-start="transform opacity-100 scale-100" 
                x-transition:leave-end="transform opacity-0 scale-95" 
                class="absolute max-sm:-right-12 sm:right-0 mt-3 w-[90vw] max-w-[350px] sm:w-80 origin-top-right bg-white border border-gray-100 rounded-xl shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none z-50 overflow-hidden">
                
                <div class="px-4 py-3 border-b border-gray-100 bg-slate-50 flex justify-between items-center rounded-t-xl">
                    <span class="text-sm font-bold text-gray-900">Notificaciones</span>
                    
                    @if($notificaciones->count() > 0)
                        <button wire:click.stop="limpiarNotificaciones" class="text-xs text-red-500 hover:text-red-700 font-medium transition-colors flex items-center gap-1">
                            <i class='bx bx-trash'></i> Limpiar buzón
                        </button>
                    @endif
                </div>
                
                <div class="max-h-80 overflow-y-auto" wire:poll.10s>
                    @forelse($notificaciones as $notificacion)
                        <div class="w-full text-left px-4 py-3 border-b border-gray-50 hover:bg-slate-50 transition-colors flex items-start gap-3 group relative">
                            
                            <div class="mt-0.5 flex-shrink-0">
                                <i class='bx bx-info-circle text-blue-500 text-xl'></i>
                            </div>
                            
                            <div class="flex-1 min-w-0 pr-6">
                                <p class="text-sm font-medium text-gray-900 truncate {{ $notificacion->read_at ? '' : 'font-bold' }}">
                                    {{ $notificacion->data['title'] ?? 'Alerta del Sistema' }}
                                </p>
                                <p class="text-xs text-gray-600 whitespace-normal break-words mt-0.5">
                                    {!! $notificacion->data['message'] ?? '' !!}
                                </p>
                                <span class="text-[10px] text-gray-400 mt-1 block font-medium">
                                    {{ $notificacion->created_at->diffForHumans() }}
                                </span>
                            </div>

                            <button wire:click.stop="eliminarNotificacion('{{ $notificacion->id }}')" 
                                    class="absolute right-3 top-3 text-gray-300 hover:text-red-500 transition-colors opacity-0 group-hover:opacity-100 focus:opacity-100 p-1 rounded-md">
                                <i class='bx bx-x text-lg'></i>
                            </button>

                        </div>
                    @empty
                        <div class="px-4 py-8 text-sm text-gray-400 text-center flex flex-col items-center gap-2">
                            <i class='bx bx-check-shield text-4xl text-gray-300'></i>
                            <p>Tu buzón está vacío</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
        
        <div x-data="{ openProfile: false }" class="relative">
            
            <button @click="openProfile = !openProfile" @click.outside="openProfile = false" class="focus:outline-none flex items-center transition-opacity hover:opacity-80 rounded-full ring-2 ring-transparent overflow-hidden"
            :class="temas[tema].ringF + ' ' + temas[tema].ringH">
                @if (Auth::user()->persona->foto_perfil)
                    <div class="h-12 w-12 flex items-center justify-center text-white font-bold"
                    :class="temas[tema].maxBg">
                        <img src="{{ asset('storage/' . Auth::user()->persona->foto_perfil) }}" alt="Foto de {{ Auth::user()->persona->nombre }}" class="h-11 w-11 rounded-full object-cover">
                    </div>
                @else
                    <div class="h-10 w-10 bg-white flex items-center justify-center text-blue-600 md:text-white font-bold"
                    :class="temas[tema].text + ' ' + temas[tema].mdBg">
                        <i class='bx bx-user text-2xl'></i>
                    </div>
                @endif
            </button>

            <div x-show="openProfile" 
                    style="display: none;"
                    x-transition:enter="transition ease-out duration-100" 
                    x-transition:enter-start="transform opacity-0 scale-95" 
                    x-transition:enter-end="transform opacity-100 scale-100" 
                    x-transition:leave="transition ease-in duration-75" 
                    x-transition:leave-start="transform opacity-100 scale-100" 
                    x-transition:leave-end="transform opacity-0 scale-95" 
                    class="absolute right-0 mt-3 w-56 origin-top-right bg-white border border-gray-100 rounded-xl shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none z-50">
                
                <div class="">
                    <div class="px-4 py-3 border-b border-gray-100 md:hidden bg-slate-50 rounded-t-xl mb-1">
                        <p class="text-sm font-bold text-gray-900 truncate">{{ Auth::user()->persona->nombre }} {{ Auth::user()->persona->apellido }}</p>
                        <p class="text-xs text-gray-500 truncate">{{ Auth::user()->persona->correo ?? 'Usuario del Sistema' }}</p>
                    </div>

                    <a href="{{ route('ajustes.perfil') }}" class="flex items-center px-4 py-2.5 text-sm text-gray-700 hover:bg-slate-50 transition-colors w-full text-left">
                        <i class='bx bx-cog mr-3 text-xl text-gray-400'></i> 
                        Ajustes del Sistema
                    </a>
                    
                    <hr class="border-gray-100 my-1">
                    
                    <button type="submit" wire:click="logout" class="flex items-center px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 transition-colors w-full text-left font-medium">
                        <i class='bx bx-log-out mr-3 text-xl text-red-500'></i> 
                        Cerrar Sesión
                    </button>
                </div>
            </div>

        </div>

    </div>
</header>