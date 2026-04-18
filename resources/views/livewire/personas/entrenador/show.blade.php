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
                @if ($entrenador->foto_perfil)
                    <img src="{{ asset('storage/' . $entrenador->foto_perfil) }}" alt="Foto de {{ $entrenador->nombre }}" class="h-full w-full object-cover">
                @else
                    <div class="h-full w-full flex items-center justify-center bg-gray-100 text-gray-400">
                        <i class='bx bx-user text-6xl'></i>
                    </div>
                @endif
            </div>

            <div class="text-center md:text-left flex-1 mt-2">
                <h1 class="text-3xl font-bold text-gray-900">{{ $entrenador->nombre }} {{ $entrenador->apellido }}</h1>
                <div class="mt-2 flex flex-wrap items-center justify-center md:justify-start gap-3">
                    
                    <span class="px-3 py-1 bg-sky-100 text-sky-800 text-xs font-semibold rounded-full uppercase tracking-wider">
                        {{ $entrenador->user ? $entrenador->user->rol->descripcion : 'ENTRENADOR' }}
                    </span>
                    
                    <span class="text-sm text-gray-500 flex items-center">
                        <i class='bx bx-id-card mr-1'></i> 
                        {{ strtoupper($entrenador->nacionalidad->nombre_nacionalidad ?? '') }}-{{ $entrenador->cedula }}
                    </span>

                    @if(!$entrenador->user)
                        <span class="px-2 py-1 bg-red-50 text-red-600 text-xs font-medium rounded border border-red-200 flex items-center">
                            <i class='bx bx-error-circle mr-1'></i> Acceso Vencido
                        </span>
                    @endif
                </div>
            </div>
            
            <div>
                <button wire:click="$dispatch('editar-entrenador', { id: {{ $entrenador->id }} })" class="bg-blue-50 text-blue-600 hover:bg-blue-100 px-4 py-2 rounded-lg text-sm font-medium transition flex items-center">
                    <i class='bx bx-edit mr-2'></i> Editar Perfil
                </button>
            </div>
        </div>

        <div class="p-8">

            @if($entrenador->user && $entrenador->user->perfil_completo)
                <h3 class="text-lg font-semibold text-gray-800 border-b border-gray-100 pb-3 mb-5">Información Personal</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    
                    <div>
                        <span class="block text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Correo Electrónico</span>
                        <div class="text-gray-900 font-medium flex items-center">
                            <i class='bx bx-envelope text-gray-400 mr-2 text-lg'></i>
                            {{ $entrenador->correo ?? 'No registrado'}}
                        </div>
                    </div>

                    <div>
                        <span class="block text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Teléfono</span>
                        <div class="text-gray-900 font-medium flex items-center">
                            <i class='bx bx-phone text-gray-400 mr-2 text-lg'></i>
                            @if($entrenador->prefijo)
                                0{{ $entrenador->prefijo->codigo_operadora }}-
                            @endif
                            {{ $entrenador->telefono ?? 'No registrado' }}
                        </div>
                    </div>

                    <div>
                        <span class="block text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Fecha de Nacimiento</span>
                        <div class="text-gray-900 font-medium flex items-center">
                            <i class='bx bx-calendar text-gray-400 mr-2 text-lg'></i>
                            @if($entrenador->fecha_nacimiento)
                                {{ \Carbon\Carbon::parse($entrenador->fecha_nacimiento)->format('d/m/Y') }}
                            @else
                                No registrada
                            @endif
                        </div>
                    </div>

                    <div>
                        <span class="block text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Género</span>
                        <div class="text-gray-900 font-medium flex items-center">
                            <i class='bx bx-user-pin text-gray-400 mr-2 text-lg'></i>
                            {{ $entrenador->genero->descripcion ?? 'No registrado' }}
                        </div>
                    </div>

                    <div class="md:col-span-2">
                        <span class="block text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Dirección de Domicilio</span>
                        <div class="text-gray-900 font-medium flex items-start">
                            <i class='bx bx-map text-gray-400 mr-2 text-lg mt-0.5'></i>
                            {{ $entrenador->direccion ?? 'No registrada' }}
                        </div>
                    </div>

                </div>
            @else
                
                <div class="bg-amber-50/50 border-2 border-dashed border-amber-200 rounded-2xl p-10 flex flex-col items-center justify-center text-center">
                    
                    <div class="h-20 w-20 bg-amber-100 text-amber-500 rounded-full flex items-center justify-center mb-5 shadow-sm">
                        <i class='bx bx-id-card text-4xl'></i>
                    </div>
                    
                    <h3 class="text-xl font-bold text-slate-800 mb-2">Perfil en espera de registro</h3>
                    
                    <p class="text-slate-500 max-w-lg mb-6">
                        Este entrenador cuenta con los datos de identificación básicos. Aún debe ingresar a la aplicación móvil o plataforma web por primera vez para completar su información de contacto, perfil médico y dirección.
                    </p>
                    
                    @if($entrenador->user)
                        <div class="inline-flex items-center text-sm text-amber-700 bg-amber-100/50 border border-amber-200 px-4 py-2 rounded-lg font-medium">
                            <i class='bx bx-time-five mr-2 text-lg'></i>
                            Recuerda que dispone de 48 horas desde su creación para hacer este proceso.
                        </div>
                    @else
                        <div class="inline-flex items-center text-sm text-red-600 bg-red-50 border border-red-200 px-4 py-2 rounded-lg font-medium">
                            <i class='bx bx-error-circle mr-2 text-lg'></i>
                            El tiempo límite de 48h expiró. Debes regenerar su acceso.
                        </div>
                    @endif
                    
                </div>
                @endif
        </div>
    </div>

    <livewire:personas.entrenador.edit />

</div>
