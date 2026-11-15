<div class="max-w-5xl mx-auto" x-data="{ modalImagen: false }" @keydown.escape.window="modalImagen = false">
    
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Perfil del Entrenador</h2>
            <p class="text-sm text-gray-500 mt-1">Detalles completos del usuario del sistema</p>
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
        
        {{-- CABECERA DEL PERFIL --}}
        <div class="bg-gradient-to-r from-slate-50 to-slate-100 px-8 py-8 border-b border-gray-200 flex flex-col md:flex-row items-center md:items-start space-y-4 md:space-y-0 md:space-x-6 relative">
            
            <div class="shrink-0 h-32 w-32 rounded-full border-4 border-white shadow-md overflow-hidden bg-white {{ $entrenador->foto_perfil ? 'cursor-pointer hover:scale-105 transition-transform duration-300 ring-2 ring-transparent hover:ring-teal-300' : '' }}" 
                @if($entrenador->foto_perfil) @click="modalImagen = true" title="Ver foto ampliada" @endif>
                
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
                <div class="mt-3 flex flex-wrap items-center justify-center md:justify-start gap-3">
                    
                    <span class="px-3 py-1 bg-teal-100 text-teal-800 text-[11px] font-bold rounded-full uppercase tracking-wider border border-teal-200 flex items-center">
                        <i class='bx bx-medal mr-1 text-sm'></i> Entrenador de {{ $entrenador->entrenador->disciplina->nombre_disciplina ?? 'Disciplina N/A' }}
                    </span>
                    
                    <span class="text-sm text-gray-600 flex items-center font-medium bg-white px-3 py-1 rounded-full border border-gray-200 shadow-sm">
                        <i class='bx bx-id-card mr-2 text-gray-400'></i> 
                        {{ strtoupper($entrenador->nacionalidad->nombre_nacionalidad ?? '') }}-{{ $entrenador->cedula }}
                    </span>

                    {{-- ETIQUETAS DINÁMICAS DE ESTADO DE CUENTA --}}
                    @if($entrenador->sin_cuenta)
                        <span class="px-2 py-1 bg-gray-100 text-gray-600 text-xs font-medium rounded border border-gray-200 flex items-center"><i class='bx bx-user-x mr-1'></i> Sin Usuario</span>
                    @elseif($entrenador->sin_rol_entrenador)
                        <span class="px-2 py-1 bg-indigo-50 text-indigo-700 text-xs font-medium rounded border border-indigo-200"><i class='bx bx-id-card mr-1'></i> Sin Rol de Entrenador</span>
                    @elseif($entrenador->cuenta_suspendida)
                        <span class="px-2 py-1 bg-red-50 text-red-600 text-xs font-medium rounded border border-red-200 flex items-center"><i class='bx bx-block mr-1'></i> Expirado</span>
                    @elseif($entrenador->primer_inicio)
                        <span class="px-2 py-1 bg-yellow-50 text-yellow-700 text-xs font-medium rounded border border-yellow-200 flex items-center"><i class='bx bx-key mr-1'></i> En Espera</span>
                    @else
                        <span class="px-2 py-1 bg-green-50 text-green-600 text-xs font-medium rounded border border-green-200 flex items-center"><i class='bx bx-check-shield mr-1'></i> Cuenta Activa</span>
                    @endif
                </div>
            </div>
            
            <div class="absolute top-6 right-6 flex items-center space-x-2">
                {{-- BOTÓN IMPRIMIR FICHA --}}
                <button wire:click="generarFichaTecnica" wire:loading.attr="disabled" class="bg-red-50 text-red-600 border border-red-200 hover:bg-red-100 px-4 py-2 rounded-lg text-sm font-medium transition flex items-center shadow-sm md:flex">
                    <span wire:loading.remove wire:target="generarFichaTecnica" class="flex items-center">
                        <i class='bx bxs-file-pdf lg:mr-2'></i> <p class="hidden lg:inline">Imprimir Ficha</p>
                    </span>
                    <span wire:loading wire:target="generarFichaTecnica" class="flex items-center">
                        <i class='bx bx-loader-alt animate-spin lg:mr-2'></i>  <p class="hidden lg:inline">Generando...</p>
                    </span>
                </button>

                {{-- BOTÓN EDITAR PERFIL --}}
                <button wire:click="$dispatch('editar-entrenador', { id: {{ $entrenador->id }} })" class="bg-teal-50 text-teal-600 border border-teal-200 hover:bg-teal-100 px-4 py-2 rounded-lg text-sm font-medium transition flex items-center shadow-sm">
                    <i class='bx bx-edit lg:mr-2'></i> <span class="hidden lg:inline">Editar Perfil</span>
                </button>
            </div>
        </div>

        <div class="p-8">

            {{-- BANNER DE PERFIL INCOMPLETO (El aviso que te gustó) --}}
            @if(!$entrenador->perfil_completo)
                <div class="mb-8 bg-amber-50 border border-amber-200 rounded-xl p-5 flex items-start shadow-sm relative overflow-hidden">
                    <div class="absolute right-0 top-0 h-full w-2 bg-amber-400"></div>
                    <div class="h-10 w-10 bg-amber-100 text-amber-600 rounded-full flex items-center justify-center mr-4 shrink-0">
                        <i class='bx bx-info-circle text-2xl'></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-amber-900 uppercase tracking-wider mb-1">Perfil Básico de Entrenador</h4>
                        <p class="text-sm text-amber-800 leading-relaxed max-w-3xl">
                            Este entrenador ha sido registrado con sus datos de identificación básicos. Aún debe completar algunos datos de su expediente profesional (experiencia, certificaciones) o de contacto.
                        </p>
                        <div class="mt-3 text-xs font-semibold text-amber-700 bg-amber-100/50 inline-block px-3 py-1 rounded-md border border-amber-200/50">
                            Puede completar estos datos editando su perfil manualmente, o esperando a que inicie sesión por primera vez.
                        </div>
                    </div>
                </div>
            @endif

            {{-- SECCIÓN 1: INFORMACIÓN PERSONAL --}}
            <div class="mb-8">
                <h3 class="text-lg font-bold text-slate-800 border-b border-gray-200 pb-2 mb-5 flex items-center">
                    <i class='bx bx-user-circle mr-2 text-teal-600 text-xl'></i> Información Personal
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 bg-gray-50 p-6 rounded-xl border border-gray-100">
                    
                    <div>
                        <span class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Correo Electrónico</span>
                        <div class="text-gray-900 font-medium flex items-center {{ empty($entrenador->correo) ? 'text-gray-400 italic' : '' }}">
                            <i class='bx bx-envelope text-gray-400 mr-2 text-lg'></i>
                            {{ $entrenador->correo ?? 'No registrado'}}
                        </div>
                    </div>

                    <div>
                        <span class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Teléfono</span>
                        <div class="text-gray-900 font-medium flex items-center {{ $entrenador->telefono_movil == 'No registrado' ? 'text-gray-400 italic' : '' }}">
                            <i class='bx bx-phone text-gray-400 mr-2 text-lg'></i>
                            {{ $entrenador->telefono_movil }}
                        </div>
                    </div>

                    <div>
                        <span class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Fecha de Nacimiento</span>
                        <div class="text-gray-900 font-medium flex items-center {{ empty($entrenador->fecha_nacimiento) ? 'text-gray-400 italic' : '' }}">
                            <i class='bx bx-calendar text-gray-400 mr-2 text-lg'></i>
                            @if($entrenador->fecha_nacimiento)
                                {{ \Carbon\Carbon::parse($entrenador->fecha_nacimiento)->format('d/m/Y') }}
                                <span class="ml-2 text-sm text-gray-500 font-normal">({{ \Carbon\Carbon::parse($entrenador->fecha_nacimiento)->age }} años)</span>
                            @else
                                No registrada
                            @endif
                        </div>
                    </div>

                    <div>
                        <span class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Género</span>
                        <div class="text-gray-900 font-medium flex items-center {{ empty($entrenador->genero_id) ? 'text-gray-400 italic' : '' }}">
                            <i class='bx bx-user-pin text-gray-400 mr-2 text-lg'></i>
                            {{ $entrenador->genero->descripcion ?? 'No registrado' }}
                        </div>
                    </div>

                    <div class="md:col-span-2">
                        <span class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Dirección de Domicilio</span>
                        <div class="text-gray-900 font-medium flex items-start {{ empty($entrenador->direccion) ? 'text-gray-400 italic' : '' }}">
                            <i class='bx bx-map text-gray-400 mr-2 text-lg mt-0.5'></i>
                            {{ ucfirst($entrenador->comunidad->parroquia->parroquia ?? 'No registrado') }} - {{ $entrenador->comunidad->comunidad ?? 'No registrado' }} - {{ $entrenador->direccion ?? 'No registrada' }}
                        </div>
                    </div>
                </div>
            </div>

            {{-- SECCIÓN 2: INFORMACIÓN LABORAL/PROFESIONAL --}}
            <div>
                <h3 class="text-lg font-bold text-slate-800 border-b border-gray-200 pb-2 mb-5 flex items-center">
                    <i class='bx bx-briefcase text-teal-600 text-xl mr-2'></i> Información Profesional
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 bg-blue-50/50 p-6 rounded-xl border border-blue-100">
                    
                    <div>
                        <span class="block text-[11px] font-bold text-blue-800 uppercase tracking-wider mb-1">Años de Experiencia</span>
                        <div class="text-gray-900 font-medium flex items-center {{ $entrenador->entrenador->experiencia_anios === null ? 'text-gray-400 italic' : '' }}">
                            <i class='bx bx-timer text-blue-400 mr-2 text-xl'></i>
                            {{ $entrenador->entrenador->experiencia_anios !== null ? $entrenador->entrenador->experiencia_anios . ' años' : 'No registrados' }}
                        </div>
                    </div>

                    <div>
                        <span class="block text-[11px] font-bold text-blue-800 uppercase tracking-wider mb-1">Fecha de Ingreso a la Institución</span>
                        <div class="text-gray-900 font-medium flex items-center {{ empty($entrenador->entrenador->fecha_ingreso) ? 'text-gray-400 italic' : '' }}">
                            <i class='bx bx-calendar-star text-blue-400 mr-2 text-xl'></i>
                            @if($entrenador->entrenador->fecha_ingreso)
                                {{ \Carbon\Carbon::parse($entrenador->entrenador->fecha_ingreso)->format('d/m/Y') }}
                            @else
                                No registrada
                            @endif
                        </div>
                    </div>

                    <div class="md:col-span-2">
                        <span class="block text-[11px] font-bold text-blue-800 uppercase tracking-wider mb-2">Certificaciones y Estudios</span>
                        <div class="bg-white p-4 rounded-lg border border-blue-100 text-gray-700 whitespace-pre-wrap {{ empty($entrenador->entrenador->certificaciones) ? 'text-gray-400 italic text-sm' : 'font-medium' }}">
                            {{ $entrenador->entrenador->certificaciones ?: 'No hay certificaciones o estudios registrados en este perfil.' }}
                        </div>
                    </div>

                </div>
            </div>

            {{-- ========================================== --}}
            {{-- SECCIÓN 3: INSTITUCIONES DIRIGIDAS         --}}
            {{-- ========================================== --}}
            @if($entrenador->entrenador && $entrenador->entrenador->institucionesDirigidas->isNotEmpty())
                <div class="mt-8">
                    <h3 class="text-lg font-bold text-slate-800 border-b border-gray-200 pb-2 mb-5 flex items-center">
                        <i class='bx bx-building-house text-teal-600 text-xl mr-2'></i> 
                        {{ $entrenador->entrenador->institucionesDirigidas->count() > 1 ? 'Instituciones Dirigidas' : 'Institución Deportiva' }}
                    </h3>
                    
                    <div class="grid grid-cols-1 {{ $entrenador->entrenador->institucionesDirigidas->count() > 1 ? 'md:grid-cols-2' : '' }} gap-4">
                        @foreach($entrenador->entrenador->institucionesDirigidas as $club)
                            <div class="bg-gray-50 p-5 rounded-xl border border-gray-200 flex flex-col justify-between shadow-sm hover:border-gray-300 transition">
                                <div class="flex items-center mb-4">
                                    <div class="h-12 w-12 bg-indigo-100 text-indigo-600 rounded-full flex items-center justify-center mr-4 shrink-0">
                                        <i class='bx bx-buildings text-2xl'></i>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <h4 class="text-md font-bold text-gray-900 truncate" title="{{ $club->nombre_escuela }}">
                                            {{ $club->nombre_escuela }}
                                        </h4>
                                        <p class="text-xs text-gray-500 mt-0.5">
                                            {{ $club->identificador_legal ? 'ID / RIF: ' . $club->identificador_legal : 'Club/Escuela a cargo' }}
                                        </p>
                                    </div>
                                </div>

                                <div class="pt-3 border-t border-gray-200 flex items-center justify-between">
                                    <span class="text-xs font-semibold px-2 py-0.5 rounded {{ $club->estatus ? 'bg-green-100 text-green-700' : 'bg-gray-200 text-gray-700' }}">
                                        {{ $club->estatus ? 'Activo' : 'Inactivo' }}
                                    </span>

                                    <a href="{{ route('actividades.escuelas.show', $club->id) }}" 
                                    class="bg-white border border-gray-300 text-gray-700 hover:bg-gray-100 hover:text-indigo-600 px-3 py-1.5 rounded-lg text-xs font-medium transition flex items-center shadow-sm">
                                        <i class='bx bx-link-external mr-1.5'></i> Ver Perfil
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- ========================================== --}}
            {{-- SECCIÓN 4: LISTADO DE ATLETAS A CARGO      --}}
            {{-- ========================================== --}}
            <div class="mt-8">
                <h3 class="text-lg font-bold text-slate-800 border-b border-gray-200 pb-2 mb-5 flex items-center">
                    <i class='bx bx-group text-teal-600 text-xl mr-2'></i> Atletas a Cargo
                </h3>
                
                @if($entrenador->entrenador->atletas && $entrenador->entrenador->atletas->isNotEmpty())
                    <x-tabla>
                        <x-slot name="head">
                            <x-tabla.heading>Cédula</x-tabla.heading>
                            <x-tabla.heading>Atleta</x-tabla.heading>
                            <x-tabla.heading>Rol en Equipo</x-tabla.heading>
                            <x-tabla.heading isActions="true">Estatus</x-tabla.heading>
                        </x-slot>
                        
                        @foreach($entrenador->entrenador->atletas as $atleta)
                            <x-tabla.row>
                                <x-tabla.cell mobileLabel="Cédula" class="font-medium">
                                    {{ strtoupper($atleta->persona->nacionalidad->nombre_nacionalidad ?? 'V') }}-{{ $atleta->persona->cedula }}
                                </x-tabla.cell>
                                
                                <x-tabla.cell mobileLabel="Atleta">
                                    <div class="flex items-center">
                                        @if($atleta->persona->foto_perfil)
                                            <img src="{{ asset('storage/' . $atleta->persona->foto_perfil) }}" alt="Foto" class="h-8 w-8 rounded-full object-cover mr-3 border border-gray-200">
                                        @else
                                            <div class="h-8 w-8 rounded-full bg-gray-100 text-gray-400 flex items-center justify-center mr-3 border border-gray-200">
                                                <i class='bx bx-user'></i>
                                            </div>
                                        @endif
                                        <span>{{ $atleta->persona->nombre }} {{ $atleta->persona->apellido }}</span>
                                    </div>
                                </x-tabla.cell>

                                <x-tabla.cell mobileLabel="Rol en Equipo">
                                    {{-- Utilizamos el valor de la tabla pivote --}}
                                    <span class="px-2 py-1 bg-teal-50 text-teal-700 text-xs font-medium rounded border border-teal-200 inline-block">
                                        {{ $atleta->pivot->rol ?? 'Asignado' }}
                                    </span>
                                </x-tabla.cell>

                                <x-tabla.cell mobileLabel="Estatus" isActions="true">
                                    @if($atleta->trashed())
                                        <span class="text-red-500 font-medium text-sm flex items-center justify-end lg:justify-center">
                                            <i class='bx bx-user-x mr-1'></i> Inactivo
                                        </span>
                                    @else
                                        <span class="text-green-600 font-medium text-sm flex items-center justify-end lg:justify-center">
                                            <i class='bx bx-user-check mr-1'></i> Activo
                                        </span>
                                    @endif
                                </x-tabla.cell>
                            </x-tabla.row>
                        @endforeach
                    </x-tabla>
                @else
                    {{-- Empty State si no tiene atletas manejados directamente --}}
                    <div class="bg-gray-50 border border-gray-200 border-dashed rounded-xl p-8 text-center flex flex-col items-center justify-center">
                        <div class="h-12 w-12 bg-white rounded-full shadow-sm flex items-center justify-center text-gray-400 mb-3 border border-gray-100">
                            <i class='bx bx-user-x text-2xl'></i>
                        </div>
                        <h4 class="text-gray-900 font-medium mb-1">Sin atletas asignados</h4>
                        <p class="text-sm text-gray-500 max-w-sm">
                            Este entrenador no maneja directamente a ningún atleta en este momento.
                        </p>
                    </div>
                @endif
            </div>

        </div>
    </div>

    {{-- MODAL DE EDICIÓN --}}
    <livewire:personas.entrenador.edit />

    {{-- MODAL PARA VER IMAGEN EXPANDIDA (NUEVO) --}}
    @if ($entrenador->foto_perfil)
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
                     src="{{ asset('storage/' . $entrenador->foto_perfil) }}" 
                     alt="Foto de {{ $entrenador->nombre }}" 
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