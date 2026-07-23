<div class="max-w-5xl mx-auto" x-data="{ modalImagen: false }" @keydown.escape.window="modalImagen = false">
    
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Perfil del Trabajador</h2>
            <p class="text-sm text-gray-500 mt-1">Detalles completos del trabajador del sistema</p>
        </div>
        <button 
            x-data 
            @click="window.history.length > 2 ? window.history.back() : Livewire.navigate('{{ route('dashboard') }}')" 
            class="text-gray-500 hover:text-gray-700 transition flex items-center bg-white px-4 py-2 rounded-lg border border-gray-200 shadow-sm">
            <i class='bx bx-arrow-back mr-2 text-lg'></i>
            Volver
        </button>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        
        <div class="bg-gradient-to-r from-slate-50 to-slate-100 px-8 py-8 border-b border-gray-200 flex flex-col lg:flex-row items-center lg:items-start space-y-4 lg:space-y-0 lg:space-x-6">
            
            <div class="shrink-0 h-32 w-32 rounded-full border-4 border-white shadow-md overflow-hidden bg-white {{ $trabajador->foto_perfil ? 'cursor-pointer hover:scale-105 transition-transform duration-300 ring-2 ring-transparent hover:ring-teal-300' : '' }}" 
                @if($trabajador->foto_perfil) @click="modalImagen = true" title="Ver foto ampliada" @endif>
                
                @if ($trabajador->foto_perfil)
                    <img src="{{ asset('storage/' . $trabajador->foto_perfil) }}" alt="Foto de {{ $trabajador->nombre }}" class="h-full w-full object-cover">
                @else
                    <div class="h-full w-full flex items-center justify-center bg-gray-100 text-gray-400">
                        <i class='bx bx-user text-6xl'></i>
                    </div>
                @endif
            </div>

            <div class="text-center lg:text-left flex-1 mt-2">
                <h1 class="text-3xl font-bold text-gray-900">{{ $trabajador->nombre }} {{ $trabajador->apellido }}</h1>
                <div class="mt-2 flex items-center justify-center lg:justify-start space-x-3">
                    <span class="px-3 py-1 bg-teal-100 text-teal-800 text-xs font-semibold rounded-full uppercase tracking-wider">
                        {{$trabajador->trabajador->cargo->nombre_cargo   ?? 'Cargo no asignado'}}
                    </span>
                    <span class="text-sm text-gray-600 flex items-center font-medium bg-white px-2 py-1 rounded-md border border-gray-200">
                        <i class='bx bx-id-card mr-1'></i> {{ strtoupper($trabajador->nacionalidad->nombre_nacionalidad) }}-{{ $trabajador->cedula }}
                    </span> 
                    @if($trabajador->sin_cuenta)
                        <span class="px-2 py-1 bg-gray-100 text-gray-600 text-xs font-medium rounded border border-gray-200 flex items-center">
                            <i class='bx bx-user-x mr-1'></i> Sin Cuenta
                        </span>
                    @elseif($trabajador->cuenta_suspendida)
                        <span class="px-2 py-1 bg-red-50 text-red-600 text-xs font-medium rounded border border-red-200 flex items-center">
                            <i class='bx bx-block mr-1'></i> Acceso Revocado
                        </span>
                    @elseif(!$trabajador->primer_inicio)
                        <span class="px-2 py-1 bg-yellow-50 text-yellow-700 text-xs font-medium rounded border border-yellow-200 flex items-center">
                            <i class='bx bx-key mr-1'></i> Clave Temporal
                        </span>
                    @else
                        <span class="px-2 py-1 bg-green-50 text-green-600 text-xs font-medium rounded border border-green-200 flex items-center">
                            <i class='bx bx-check-shield mr-1'></i> Cuenta Activa
                        </span>
                    @endif
                </div> 
            </div>
            
            <div class="flex items-center space-x-2 mt-4 lg:mt-0">
                <button wire:click="generarFichaTrabajador" wire:loading.attr="disabled" class="bg-red-50 text-red-600 border border-red-200 hover:bg-red-100 px-4 py-2 rounded-lg text-sm font-medium transition flex items-center shadow-sm">
                    <span wire:loading.remove wire:target="generarFichaTrabajador" class="flex items-center">
                        <i class='bx bxs-file-pdf mr-2'></i> Imprimir Ficha
                    </span>
                    <span wire:loading wire:target="generarFichaTrabajador" class="flex items-center">
                        <i class='bx bx-loader-alt animate-spin mr-2'></i> Generando...
                    </span>
                </button>

                <button wire:click="$dispatch('editar-trabajador', { id: {{ $trabajador->id }} })" class="bg-teal-50 text-teal-600 border border-teal-200 hover:bg-teal-100 px-4 py-2 rounded-lg text-sm font-medium transition flex items-center shadow-sm">
                    <i class='bx bx-edit mr-2'></i> Editar Perfil
                </button>
            </div>
        </div>

        <div class="p-8">
            <h3 class="text-lg font-semibold text-gray-800 border-b border-gray-100 pb-3 mb-5">Información Personal</h3>
            
            <div class="grid grid-cols-1 lg:grid-cols-2 lg:grid-cols-3 gap-6">
                
                <div>
                    <span class="block text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Correo Electrónico</span>
                    <div class="text-gray-900 font-medium flex items-center">
                        <i class='bx bx-envelope text-gray-400 mr-2 text-lg'></i>
                        {{ $trabajador->correo }}
                    </div>
                </div>

                <div>
                    <span class="block text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Teléfono</span>
                    <div class="text-gray-900 font-medium flex items-center">
                        <i class='bx bx-phone text-gray-400 mr-2 text-lg'></i>
                        {{ $trabajador->telefono_movil ?? 'No registrado' }}
                    </div>
                </div>

                <div>
                    <span class="block text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Fecha de Nacimiento</span>
                    <div class="text-gray-900 font-medium flex items-center">
                        <i class='bx bx-calendar text-gray-400 mr-2 text-lg'></i>
                        @if($trabajador->fecha_nacimiento)
                            {{ \Carbon\Carbon::parse($trabajador->fecha_nacimiento)->format('d/m/Y') }}
                        @else
                            No registrada
                        @endif
                    </div>
                </div>

                <div>
                    <span class="block text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Género</span>
                    <div class="text-gray-900 font-medium flex items-center">
                        <i class='bx bx-user-pin text-gray-400 mr-2 text-lg'></i>
                        {{ $trabajador->genero->descripcion ?? 'No registrado' }}
                    </div>
                </div>

                <div class="lg:col-span-2">
                    <span class="block text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Dirección de Domicilio</span>
                    <div class="text-gray-900 font-medium flex items-start">
                        <i class='bx bx-map text-gray-400 mr-2 text-lg mt-0.5'></i>
                        {{ ucfirst($trabajador->comunidad->parroquia->parroquia ?? 'No registrado') }} - {{ $trabajador->comunidad->comunidad ?? 'No registrado' }} - {{ $trabajador->direccion ?? 'No registrada' }}
                    </div>
                </div>

            </div>
        </div>
    </div>


    <livewire:personas.trabajador.edit />

    {{-- MODAL PARA VER IMAGEN EXPANDIDA (NUEVO) --}}
    @if ($trabajador->foto_perfil)
        <template x-teleport="body">
            <div x-show="modalImagen" 
                 style="display: none;"
                 class="fixed inset-0 z-[99999] flex items-center justify-center bg-slate-900/90 backdrop-blur-sm p-4"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0">
                 
                <!-- Botón de cerrar -->
                <div class="flex items-center gap-3">
                    <span class="hidden sm:inline-flex absolute top-[calc(37px)] right-20 items-center justify-center px-1.5 py-0.5 text-[10px] font-bold text-slate-400 bg-white border border-slate-300 rounded shadow-sm cursor-default">
                        ESC
                    </span>
                    <button @click="modalImagen = false" class="absolute top-6 right-6 text-white hover:text-teal-400 transition transform hover:scale-110 focus:outline-none">
                        <i class='bx bx-x text-5xl'></i>
                    </button>
                </div>

                <!-- Imagen agrandada -->
                <img @click.outside="modalImagen = false" 
                     @keydown.window.escape="modalImagen = false"
                     src="{{ asset('storage/' . $trabajador->foto_perfil) }}" 
                     alt="Foto de {{ $trabajador->nombre }}" 
                     class="max-w-full max-h-[90vh] object-contain rounded-2xl shadow-2xl ring-4 ring-white/10"
                     x-show="modalImagen"
                     x-transition:enter="transition ease-out duration-300 delay-75"
                     x-transition:enter-start="opacity-0 scale-90 translate-y-4"
                     x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="opacity-100 scale-100"
                     x-transition:leave-end="opacity-0 scale-95">
            </div>
        </template>
    @endif

</div>
