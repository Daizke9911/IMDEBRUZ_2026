<?php

use App\Livewire\Actions\Logout;
use Livewire\Volt\Component;
use Livewire\Attributes\On;

new class extends Component
{
    #[On('perfil-actualizado-header')]
    public function refrescarHeader(): void
    {
        // :)
    }

    /**
     * Log the current user out of the application.
     */
    public function logout(Logout $logout): void
    {
        $logout();

        $this->redirect('/', navigate: true);
    }
}; ?>

<header
    class="flex-shrink-0 md:border-t-8 border-blue-600 max-md:bg-blue-600 h-16 flex items-center justify-between max-md:px-4"
    :class="temas[tema].border + ' ' + temas[tema].maxBg">
    <button @click="sidebarOpen = true"
        class="text-gray-50 md:text-gray-500 focus:outline-none md:hidden hover:text-gray-300">
        <i class='bx bx-menu text-3xl'></i>
    </button>

    <div class="bg-blue-600 max-md:pl-14 pb-2 pr-2 w-72 h-full md:[clip-path:polygon(0px_0,calc(100%-20px)_0,100%_0px,100%_calc(0%),calc(100%-55px)_100%,20px_100%,0_calc(100%-0px),0_20px)]"
    :class="temas[tema].bg + ' ' + temas[tema].maxBg">
        <h1 class="max-md:hidden text-xl font-semibold text-gray-500 bg-white/90 shadow-xl h-full flex items-center pl-8 pr-20 [clip-path:polygon(0px_0,calc(100%-20px)_0,100%_0px,100%_calc(0%),calc(100%-50px)_100%,20px_100%,0_calc(100%-0px),0_20px)]">
            {{ Auth::user()->persona->nombre }} {{ Auth::user()->persona->apellido }}
        </h1>
    </div>
    
    <div class="flex items-center space-x-4 sm:pr-6 lg:pr-8 md:pt-3">
        
        <button class="text-gray-400 hover:text-gray-500 transition-colors">
            <i class='bx bx-bell text-2xl'></i>
        </button>
        
        <div x-data="{ openProfile: false }" class="relative">
            
            <button @click="openProfile = !openProfile" @click.outside="openProfile = false" class="focus:outline-none flex items-center transition-opacity hover:opacity-80 rounded-full ring-2 ring-transparent hover:ring-blue-300 focus:ring-blue-400 overflow-hidden"
            :class="temas[tema].ringF + ' ' + temas[tema].ringH">
                @if (Auth::user()->persona->foto_perfil)
                    <div class="h-12 w-12 bg-blue-800 flex items-center justify-center text-white font-bold"
                    :class="temas[tema].maxBg">
                        <img src="{{ asset('storage/' . Auth::user()->persona->foto_perfil) }}" alt="Foto de {{ Auth::user()->persona->nombre }}" class="h-11 w-11 rounded-full object-cover">
                    </div>
                @else
                    <div class="h-10 w-10 bg-white md:bg-blue-600 flex items-center justify-center text-blue-600 md:text-white font-bold"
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