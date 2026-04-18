<div class="max-w-5xl mx-auto py-8 px-4">
    
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Perfil del Entrenador</h2>
            <p class="text-sm text-gray-500 mt-1">Detalles completos del usuario del sistema</p>
        </div>
        <a href="{{ route('personas.entrenadores.index') }}" class="text-gray-500 hover:text-gray-700 transition flex items-center bg-white px-4 py-2 rounded-lg border border-gray-200 shadow-sm" wire:navigate>
            <i class='bx bx-arrow-back mr-2'></i> Volver a la lista
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        
        <div class="bg-gradient-to-r from-slate-50 to-slate-100 px-8 py-8 border-b border-gray-200 flex flex-col md:flex-row items-center md:items-start space-y-4 md:space-y-0 md:space-x-6">
            
            <div class="shrink-0 h-32 w-32 rounded-full border-4 border-white shadow-md overflow-hidden bg-white">
                @if ($entrenador->persona->foto_perfil)
                    <img src="{{ asset('storage/' . $entrenador->persona->foto_perfil) }}" alt="Foto de {{ $entrenador->persona->nombre }}" class="h-full w-full object-cover">
                @else
                    <div class="h-full w-full flex items-center justify-center bg-gray-100 text-gray-400">
                        <i class='bx bx-user text-6xl'></i>
                    </div>
                @endif
            </div>

            <div class="text-center md:text-left flex-1 mt-2">
                <h1 class="text-3xl font-bold text-gray-900">{{ $entrenador->persona->nombre }} {{ $entrenador->persona->apellido }}</h1>
                <div class="mt-2 flex items-center justify-center md:justify-start space-x-3">
                    <span class="px-3 py-1 bg-sky-100 text-sky-800 text-xs font-semibold rounded-full uppercase tracking-wider">
                        {{ $entrenador->rol->descripcion }}
                    </span>
                    <span class="text-sm text-gray-500 flex items-center">
                        <i class='bx bx-id-card mr-1'></i> {{ $entrenador->persona->nacionalidad_id === 1 ? 'V' : 'E' }}-{{ $entrenador->persona->cedula }}
                    </span>
                </div>
            </div>
            
            <div>
                <button wire:click="$dispatch('editar-entrenador', { id: {{ $entrenador->id }} })" class="bg-blue-50 text-blue-600 hover:bg-blue-100 px-4 py-2 rounded-lg text-sm font-medium transition flex items-center">
                    <i class='bx bx-edit mr-2'></i> Editar Perfil
                </button>
            </div>
        </div>

        <div class="p-8">
            <h3 class="text-lg font-semibold text-gray-800 border-b border-gray-100 pb-3 mb-5">Información Personal</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                
                <div>
                    <span class="block text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Correo Electrónico</span>
                    <div class="text-gray-900 font-medium flex items-center">
                        <i class='bx bx-envelope text-gray-400 mr-2 text-lg'></i>
                        {{ $entrenador->persona->correo }}
                    </div>
                </div>

                <div>
                    <span class="block text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Teléfono</span>
                    <div class="text-gray-900 font-medium flex items-center">
                        <i class='bx bx-phone text-gray-400 mr-2 text-lg'></i>
                        @if($entrenador->persona->prefijo)
                            {{ $entrenador->persona->prefijo->codigo_operadora }}-
                        @endif
                        {{ $entrenador->persona->telefono ?? 'No registrado' }}
                    </div>
                </div>

                <div>
                    <span class="block text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Fecha de Nacimiento</span>
                    <div class="text-gray-900 font-medium flex items-center">
                        <i class='bx bx-calendar text-gray-400 mr-2 text-lg'></i>
                        @if($entrenador->persona->fecha_nacimiento)
                            {{ \Carbon\Carbon::parse($entrenador->persona->fecha_nacimiento)->format('d/m/Y') }}
                        @else
                            No registrada
                        @endif
                    </div>
                </div>

                <div>
                    <span class="block text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Género</span>
                    <div class="text-gray-900 font-medium flex items-center">
                        <i class='bx bx-user-pin text-gray-400 mr-2 text-lg'></i>
                        {{ $entrenador->persona->genero->descripcion ?? 'No registrado' }}
                    </div>
                </div>

                <div class="md:col-span-2">
                    <span class="block text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Dirección de Domicilio</span>
                    <div class="text-gray-900 font-medium flex items-start">
                        <i class='bx bx-map text-gray-400 mr-2 text-lg mt-0.5'></i>
                        {{ $entrenador->persona->direccion ?? 'No registrada' }}
                    </div>
                </div>

            </div>
        </div>
    </div>

    <livewire:personas.entrenador.edit />

</div>
