<div class="max-w-6xl mx-auto">
    
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Expediente del Atleta</h2>
            <p class="text-sm text-gray-500 mt-1">Visión global del perfil deportivo, académico y socioeconómico.</p>
        </div>
        <button 
            x-data 
            @click="window.history.length > 2 ? window.history.back() : Livewire.navigate('{{ route('dashboard') }}')" 
            class="text-gray-500 hover:text-gray-700 transition flex items-center bg-white px-4 py-2 rounded-lg border border-gray-200 shadow-sm">
            <i class='bx bx-arrow-back mr-2 text-lg'></i>
            Volver
        </button>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden mb-6">
        
        <div class="bg-gradient-to-r from-slate-50 to-slate-100 px-8 py-8 border-b border-gray-200 flex flex-col lg:flex-row items-center lg:items-start space-y-4 lg:space-y-0 lg:space-x-6 relative">
            
            <div class="shrink-0 h-32 w-32 rounded-full border-4 border-white shadow-md overflow-hidden bg-white">
                @if ($atleta->foto_perfil)
                    <img src="{{ asset('storage/' . $atleta->foto_perfil) }}" alt="Foto de {{ $atleta->nombre }}" class="h-full w-full object-cover">
                @else
                    <div class="h-full w-full flex items-center justify-center bg-gray-100 text-gray-400">
                        <i class='bx bx-user text-6xl'></i>
                    </div>
                @endif
            </div>

            <div class="text-center lg:text-left flex-1 mt-2">
                <h1 class="text-3xl font-bold text-gray-900">{{ $atleta->nombre }} {{ $atleta->apellido }}</h1>
                
                <div class="mt-3 flex flex-wrap items-center justify-center lg:justify-start gap-2">
                    
                    {{-- MÚLTIPLES DISCIPLINAS --}}
                    @forelse($atleta->atleta->disciplinas as $disciplina)
                        <span class="px-3 py-1 bg-teal-100 text-teal-800 text-[11px] font-bold rounded-full uppercase tracking-wider border border-teal-200 flex items-center">
                            <i class='bx bx-run mr-1 text-sm'></i> {{ $disciplina->nombre_disciplina }}
                        </span>
                    @empty
                        <span class="px-3 py-1 bg-gray-100 text-gray-500 text-[11px] font-bold rounded-full uppercase tracking-wider border border-gray-200 flex items-center">
                            <i class='bx bx-run mr-1 text-sm'></i> Sin Disciplina
                        </span>
                    @endforelse
                    
                    <span class="text-sm text-gray-600 flex items-center font-medium bg-white px-3 py-1 rounded-full border border-gray-200 shadow-sm ml-1">
                        <i class='bx bx-id-card mr-2 text-gray-400'></i> 
                        @if($atleta->cedula)
                            {{ strtoupper($atleta->nacionalidad->nombre_nacionalidad ?? '') }}-{{ $atleta->cedula }}
                        @else
                            <span class="italic text-gray-400">Sin documento</span>
                        @endif
                    </span>

                    @if(!$atleta->es_mayor_12)
                        <span class="px-2 py-1 bg-gray-100 text-gray-600 text-xs font-medium rounded border border-gray-200"><i class='bx bx-child mr-1'></i> {{ $atleta->edad }} años</span>
                    @elseif($atleta->sin_cuenta)
                        <span class="px-2 py-1 bg-slate-100 text-slate-600 text-xs font-medium rounded border border-slate-200"><i class='bx bx-user-x mr-1'></i> Sin Usuario</span>
                    @elseif($atleta->sin_rol_atleta)
                        <span class="px-2 py-1 bg-indigo-50 text-indigo-700 text-xs font-medium rounded border border-indigo-200"><i class='bx bx-id-card mr-1'></i> Sin Rol de Atleta</span>
                    @elseif($atleta->cuenta_suspendida)
                        <span class="px-2 py-1 bg-red-50 text-red-600 text-xs font-medium rounded border border-red-200"><i class='bx bx-block mr-1'></i> Revocado</span>
                    @elseif($atleta->primer_inicio)
                        <span class="px-2 py-1 bg-yellow-50 text-yellow-700 text-xs font-medium rounded border border-yellow-200"><i class='bx bx-key mr-1'></i> Cambiar Clave</span>
                    @else
                        <span class="px-2 py-1 bg-green-50 text-green-600 text-xs font-medium rounded border border-green-200"><i class='bx bx-check-shield mr-1'></i> Activo</span>
                    @endif
                </div>
            </div>
            
            <div class="absolute top-6 right-6 flex items-center space-x-2">
                {{-- BOTÓN IMPRIMIR EXPEDIENTE --}}
                <button wire:click="generarFichaAtleta" wire:loading.attr="disabled" class="bg-red-50 text-red-600 border border-red-200 hover:bg-red-100 px-4 py-2 rounded-lg text-sm font-medium transition flex items-center shadow-sm lg:flex">
                    <span wire:loading.remove wire:target="generarFichaAtleta" class="flex items-center">
                        <i class='bx bxs-file-pdf lg:mr-2'></i> <p class="hidden lg:inline">Imprimir Expediente</p>
                    </span>
                    <span wire:loading wire:target="generarFichaAtleta" class="flex items-center">
                        <i class='bx bx-loader-alt animate-spin lg:mr-2'></i> <p class="hidden lg:inline">Generando...</p>
                    </span>
                </button>

                {{-- BOTÓN EDITAR PERFIL --}}
                <button wire:click="$dispatch('editar-atleta', { id: {{ $atleta->id }} })" class="bg-teal-50 text-teal-600 border border-teal-200 hover:bg-teal-100 px-4 py-2 rounded-lg text-sm font-medium transition flex items-center shadow-sm">
                    <i class='bx bx-edit lg:mr-2'></i> <span class="hidden lg:inline">Editar Perfil</span>
                </button>
            </div>
        </div>

        <div class="p-8 grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="lg:col-span-1 space-y-8">
                
                {{-- INFORMACIÓN PERSONAL --}}
                <div>
                    <h3 class="text-base font-bold text-slate-800 border-b border-gray-200 pb-2 mb-4 flex items-center">
                        <i class='bx bx-user-circle mr-2 text-teal-600 text-xl'></i> Perfil Personal
                    </h3>
                    <div class="space-y-4 bg-gray-50 p-5 rounded-xl border border-gray-100">
                        <div>
                            <span class="block text-[11px] font-bold text-gray-500 uppercase tracking-wider">Fecha de Nacimiento</span>
                            <div class="text-gray-900 font-medium mt-0.5">
                                @if($atleta->fecha_nacimiento)
                                    {{ \Carbon\Carbon::parse($atleta->fecha_nacimiento)->format('d/m/Y') }} <span class="text-sm text-gray-500">({{ $atleta->edad }} años)</span>
                                @else <span class="text-gray-400 italic">No registrada</span> @endif
                            </div>
                        </div>
                        <div>
                            <span class="block text-[11px] font-bold text-gray-500 uppercase tracking-wider">Género</span>
                            <div class="text-gray-900 font-medium mt-0.5">{{ $atleta->genero->descripcion ?? 'No registrado' }}</div>
                        </div>
                        <div>
                            <span class="block text-[11px] font-bold text-gray-500 uppercase tracking-wider">Contacto</span>
                            <div class="text-gray-900 font-medium mt-0.5">
                                <i class='bx bx-phone text-gray-400 mr-1'></i> 
                                {{ $atleta->telefono_movil ?? 'Sin teléfono' }}
                            </div>
                            @if($atleta->correo)
                                <div class="text-gray-900 font-medium mt-1 text-sm">
                                    <i class='bx bx-envelope text-gray-400 mr-1'></i> {{ $atleta->correo }}
                                </div>
                            @endif
                        </div>
                        <div>
                            <span class="block text-[11px] font-bold text-gray-500 uppercase tracking-wider">Dirección</span>
                            <div class="text-gray-900 font-medium mt-0.5 text-sm">{{ ucfirst($atleta->comunidad->parroquia->parroquia ?? 'No registrado') }} - {{ $atleta->comunidad->comunidad ?? 'No registrado' }} - {{ $atleta->direccion ?? 'No registrada' }}</div>
                        </div>
                    </div>
                </div>

                {{-- MORFOLOGÍA Y SALUD --}}
                @if($atleta->atleta->morfologico)
                <div>
                    <h3 class="text-base font-bold text-slate-800 border-b border-gray-200 pb-2 mb-4 flex items-center">
                        <i class='bx bx-body mr-2 text-teal-600 text-xl'></i> Morfología y Médica
                    </h3>
                    
                    @if($atleta->atleta->morfologico->alergico_medicamentos)
                        <div class="bg-red-50 border border-red-200 p-3 rounded-lg mb-4 flex items-start">
                            <i class='bx bx-error-circle text-red-500 mt-0.5 mr-2 text-lg'></i>
                            <div>
                                <span class="block text-xs font-bold text-red-800 uppercase">Alerta Médica (Alergias)</span>
                                <span class="text-sm text-red-700 font-medium">{{ $atleta->atleta->morfologico->especificacion_alergia }}</span>
                            </div>
                        </div>
                    @endif

                    <div class="grid grid-cols-2 gap-4 bg-gray-50 p-5 rounded-xl border border-gray-100">
                        <div>
                            <span class="block text-[11px] font-bold text-gray-500 uppercase tracking-wider">Estatura</span>
                            <div class="text-gray-900 font-medium">{{ $atleta->atleta->morfologico->estatura ? $atleta->atleta->morfologico->estatura . ' Mts' : 'N/A' }}</div>
                        </div>
                        <div>
                            <span class="block text-[11px] font-bold text-gray-500 uppercase tracking-wider">Peso</span>
                            <div class="text-gray-900 font-medium">{{ $atleta->atleta->morfologico->peso ? $atleta->atleta->morfologico->peso . ' Kg' : 'N/A' }}</div>
                        </div>
                        <div class="col-span-2">
                            <span class="block text-[11px] font-bold text-gray-500 uppercase tracking-wider">Tallas</span>
                            <div class="text-xs text-gray-700 mt-1 space-y-1">
                                <p><b>Zapato:</b> {{ $atleta->atleta->morfologico->talla_zapato ?? '-' }}</p>
                                <p><b>Franela:</b> {{ $atleta->atleta->morfologico->talla_franela ?? '-' }}</p>
                                <p><b>Short:</b> {{ $atleta->atleta->morfologico->talla_short ?? '-' }}</p>
                                <p><b>Mono/Chaqueta:</b> {{ $atleta->atleta->morfologico->talla_mono ?? '-' }} / {{ $atleta->atleta->morfologico->talla_chaqueta ?? '-' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            </div>


            {{-- INFORMACIÓN DEPORTIVA (Entrenadores y Club) --}}
            <div class="lg:col-span-2 space-y-8">
                <div>
                    <h3 class="text-base font-bold text-slate-800 border-b border-gray-200 pb-2 mb-4 flex items-center">
                        <i class='bx bx-run mr-2 text-teal-600 text-xl'></i> Entorno Deportivo
                    </h3>
                    
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-4">
                        
                        {{-- CLUB / ESCUELA (CORREGIDO PARA MANY-TO-MANY) --}}
                        <div class="bg-emerald-50 border border-emerald-100 p-4 rounded-xl flex items-center justify-between transition-all hover:shadow-sm">
                            <div class="flex items-center">
                                <div class="h-12 w-12 bg-emerald-100 rounded-full flex items-center justify-center text-emerald-600 mr-4 shrink-0">
                                    <i class='bx bx-building-house text-2xl'></i>
                                </div>
                                <div>
                                    <span class="block text-[11px] font-bold text-emerald-800 uppercase tracking-wider">Escuela / Club</span>
                                    @php
                                        $clubes = $atleta->atleta->escuelasClubes ?? collect();
                                    @endphp
                                    @if($clubes instanceof \Illuminate\Support\Collection && $clubes->count() > 0)
                                        <span class="text-gray-900 font-bold text-sm">
                                            {{ $clubes->pluck('nombre_escuela')->implode(', ') }}
                                        </span>
                                    @else
                                        <span class="text-gray-900 font-bold text-sm">Atleta Independiente</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        
                        {{-- TARJETA DE ENTRENADORES --}}
                        <div class="bg-blue-50 border border-blue-100 p-4 rounded-xl">
                            <span class="block text-[11px] font-bold text-blue-800 uppercase tracking-wider mb-2">Cuerpo Técnico Asignado</span>
                            <div class="space-y-2">
                                @forelse($atleta->atleta->entrenadores as $entrenador)
                                    <div class="flex items-center justify-between bg-white p-2 rounded-lg border border-blue-100 shadow-sm transition-all hover:border-blue-200">
                                        <div class="flex items-center">
                                            <div class="h-8 w-8 rounded-full bg-gray-200 overflow-hidden mr-3 shrink-0 border border-gray-100">
                                                @if($entrenador->persona->foto_perfil)
                                                    <img src="{{ asset('storage/' . $entrenador->persona->foto_perfil) }}" class="h-full w-full object-cover">
                                                @else
                                                    <i class='bx bx-user text-gray-400 text-xl mt-1 ml-1'></i>
                                                @endif
                                            </div>
                                            <div>
                                                <p class="text-sm font-bold text-gray-800 leading-tight">{{ $entrenador->persona->nombre }} {{ $entrenador->persona->apellido }}</p>
                                                <p class="text-[10px] font-semibold text-blue-600 uppercase">{{ $entrenador->pivot->rol ?? 'Entrenador' }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <p class="text-sm text-gray-500 italic">No tiene entrenadores asignados.</p>
                                @endforelse
                            </div>
                        </div>

                    </div>

                    @if($atleta->atleta->observaciones)
                        <div class="bg-gray-50 border border-gray-200 p-4 rounded-xl">
                            <span class="block text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-1">Observaciones Deportivas</span>
                            <p class="text-sm text-gray-700">{{ $atleta->atleta->observaciones }}</p>
                        </div>
                    @endif
                </div>

                {{-- INFORMACIÓN ACADÉMICA --}}
                @if($atleta->atleta->academia)
                <div>
                    <h3 class="text-base font-bold text-slate-800 border-b border-gray-200 pb-2 mb-4 flex items-center">
                        <i class='bx bxs-graduation mr-2 text-teal-600 text-xl'></i> Vida Académica
                    </h3>
                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 bg-gray-50 p-5 rounded-xl border border-gray-100">
                        <div class="col-span-2 lg:col-span-4">
                            <span class="block text-[11px] font-bold text-gray-500 uppercase tracking-wider">Institución</span>
                            <div class="text-gray-900 font-medium">{{ $atleta->atleta->academia->nombre_institucion ?? 'No registrada' }}</div>
                        </div>
                        <div>
                            <span class="block text-[11px] font-bold text-gray-500 uppercase tracking-wider">Nivel</span>
                            <div class="text-gray-900 font-medium capitalize">{{ $atleta->atleta->academia->nivel_academico ?? '-' }}</div>
                        </div>
                        <div>
                            <span class="block text-[11px] font-bold text-gray-500 uppercase tracking-wider">Grado/Año</span>
                            <div class="text-gray-900 font-medium">{{ $atleta->atleta->academia->grado ?? '-' }}</div>
                        </div>
                        <div>
                            <span class="block text-[11px] font-bold text-gray-500 uppercase tracking-wider">Turno</span>
                            <div class="text-gray-900 font-medium capitalize">{{ $atleta->atleta->academia->turno ?? '-' }}</div>
                        </div>
                        <div>
                            <span class="block text-[11px] font-bold text-gray-500 uppercase tracking-wider">Maestro Guía</span>
                            <div class="text-gray-900 font-medium">{{ $atleta->atleta->academia->maestro_guia ?? '-' }}</div>
                        </div>
                    </div>
                </div>
                @endif

                {{-- SOCIOECONÓMICO Y FAMILIARES --}}
                @if($atleta->atleta->socioeconomico || $atleta->atleta->representantes->count() > 0)
                <div>
                    <h3 class="text-base font-bold text-slate-800 border-b border-gray-200 pb-2 mb-4 flex items-center">
                        <i class='bx bx-home-heart mr-2 text-teal-600 text-xl'></i> Entorno Familiar y Socioeconómico
                    </h3>
                    
                    {{-- Familiares --}}
                    <div class="mb-4 space-y-3">
                        @foreach($atleta->atleta->representantes as $representante)
                            <div class="flex items-center justify-between bg-sky-50 border border-sky-100 p-4 rounded-xl">
                                <div class="flex items-center">
                                    <div class="h-10 w-10 bg-sky-200 text-sky-700 rounded-full flex items-center justify-center mr-4 shrink-0">
                                        <i class='bx bx-user-pin text-xl'></i>
                                    </div>
                                    <div>
                                        <p class="font-bold text-gray-800">{{ $representante->persona->nombre }} {{ $representante->persona->apellido }}</p>
                                        
                                        @php
                                            $telRep = $representante->persona->telefono instanceof \Illuminate\Support\Collection ? $representante->persona->telefono->first() : $representante->persona->telefono;
                                        @endphp
                                        
                                        <p class="text-xs text-gray-500">
                                            CI: {{ $representante->persona->cedula ?? 'N/A' }} | 
                                            Telf: @if($telRep && $telRep->prefijo) 0{{ $telRep->prefijo->codigo_operadora }}-{{ $telRep->numero }} @else N/A @endif
                                        </p>
                                        
                                        @if($representante->profesion_oficio)
                                            <p class="text-xs text-gray-500 mt-0.5"><i class='bx bx-briefcase mr-1'></i>{{ $representante->profesion_oficio }}</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span class="inline-block px-3 py-1 bg-sky-200 text-sky-800 text-[10px] font-bold rounded-full uppercase tracking-wider mb-1">
                                        {{ $representante->pivot->parentesco }}
                                    </span>
                                    @if($representante->pivot->es_representante_legal)
                                        <span class="block text-[10px] font-bold text-red-600 uppercase"><i class='bx bxs-star'></i> Rep. Legal</span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Socioeconómico --}}
                    @if($atleta->atleta->socioeconomico)
                        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 bg-gray-50 p-5 rounded-xl border border-gray-100">
                            <div>
                                <span class="block text-[11px] font-bold text-gray-500 uppercase tracking-wider">Hermanos</span>
                                <div class="text-gray-900 font-medium">{{ $atleta->atleta->socioeconomico->numero_hermanos }}</div>
                            </div>
                            <div>
                                <span class="block text-[11px] font-bold text-gray-500 uppercase tracking-wider">Ingreso (Bs)</span>
                                <div class="text-gray-900 font-medium">{{ $atleta->atleta->socioeconomico->ingreso_familiar_mensual ?? 'N/A' }}</div>
                            </div>
                            <div class="col-span-2">
                                <span class="block text-[11px] font-bold text-gray-500 uppercase tracking-wider">Vivienda</span>
                                <div class="text-gray-900 font-medium capitalize">{{ $atleta->atleta->socioeconomico->condicion_vivienda ?? '-' }} ({{ $atleta->atleta->socioeconomico->material_vivienda ?? '-' }})</div>
                            </div>
                        </div>
                    @endif
                </div>
                @endif

            </div>
        </div>
    </div>
    
    <livewire:personas.atleta.edit />
</div>