<div class="max-w-7xl mx-auto">
    
    {{-- BOTONERA SUPERIOR --}}
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        {{-- Si hay una URL original válida, mostramos el botón --}}
        @if($urlOriginal && $urlOriginal !== url()->current())
            <button wire:click="volver" class="text-gray-500 hover:text-gray-700 transition flex items-center bg-white px-4 py-2 rounded-lg border border-gray-200 shadow-sm">
                <i class='bx bx-arrow-back mr-2 text-lg'></i>
                Volver
            </button>
        @endif
        <div class="flex space-x-3">
            {{-- Dispara el Modal de Edición que inyectamos al final --}}
            <button type="button" x-data @click="$dispatch('editar-escuela', { id: {{ $escuela->id }} })" class="bg-amber-500 hover:bg-amber-600 text-white px-4 py-2 rounded-lg font-bold transition flex items-center shadow-sm text-sm">
                <i class='bx bx-edit-alt mr-2'></i> Editar Institución
            </button>
        </div>
    </div>

    {{-- CABECERA DEL PERFIL --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden mb-6">
        <div class="bg-gradient-to-r from-slate-800 to-slate-700 h-32 w-full"></div>
        <div class="px-6 sm:px-10 pb-8">
            <div class="relative flex justify-between items-end -mt-12 mb-4">
                <div class="h-24 w-24 sm:h-32 sm:w-32 rounded-full border-4 border-white bg-white shadow-md overflow-hidden flex items-center justify-center shrink-0">
                    @if($escuela->logo_url)
                        <img src="{{ asset('storage/' . $escuela->logo_url) }}" alt="Logo" class="h-full w-full object-cover">
                    @else
                        <i class='bx bx-buildings text-5xl text-slate-300'></i>
                    @endif
                </div>
                <div class="flex items-center space-x-2">
                    <span class="bg-emerald-100 text-emerald-800 text-xs font-bold px-3 py-1 rounded-full border border-emerald-200 flex items-center">
                        <i class='bx bx-check-circle mr-1'></i> {{ strtoupper($escuela->estatus) }}
                    </span>
                </div>
            </div>

            <div>
                <h1 class="text-3xl font-bold text-slate-900">{{ $escuela->nombre_escuela }}</h1>
                <div class="mt-2 flex flex-wrap gap-2">
                    <span class="px-3 py-1 rounded-md text-xs font-bold uppercase tracking-wider bg-slate-100 text-slate-600 border border-slate-200">
                        <i class='bx bx-category mr-1'></i> {{ str_replace('_', ' ', $escuela->tipo) }}
                    </span>
                    @if($escuela->sector === 'publico')
                        <span class="px-3 py-1 rounded-md text-xs font-bold uppercase tracking-wider bg-sky-50 text-sky-700 border border-sky-200"><i class='bx bx-building-house mr-1'></i> Sector Público</span>
                    @elseif($escuela->sector === 'privado')
                        <span class="px-3 py-1 rounded-md text-xs font-bold uppercase tracking-wider bg-indigo-50 text-indigo-700 border border-indigo-200"><i class='bx bx-building mr-1'></i> Sector Privado</span>
                    @else
                        <span class="px-3 py-1 rounded-md text-xs font-bold uppercase tracking-wider bg-slate-100 text-slate-700 border border-slate-200"><i class='bx bx-buildings mr-1'></i> Mixto</span>
                    @endif
                    <span class="px-3 py-1 rounded-md text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200">
                        <i class='bx bx-group mr-1'></i> {{ $escuela->atletas_count }} Atletas Inscritos
                    </span>
                </div>
                @if($escuela->descripcion)
                    <p class="mt-4 text-slate-600 text-sm max-w-4xl">{{ $escuela->descripcion }}</p>
                @endif
            </div>
        </div>
    </div>

    {{-- CUERPO DE LA INFORMACIÓN --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        {{-- COLUMNA IZQUIERDA: Info Admin y Contacto --}}
        <div class="lg:col-span-1 space-y-6">
            
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                <h3 class="text-sm font-bold text-teal-600 uppercase tracking-wider mb-4 border-b border-slate-100 pb-2">Información Legal</h3>
                <ul class="space-y-4">
                    <li>
                        <span class="block text-xs text-slate-500 font-medium">Identificador (RIF / Código DEA)</span>
                        <span class="block text-sm font-bold text-slate-800">{{ $escuela->identificador_legal ?: 'No registrado' }}</span>
                    </li>
                    <li>
                        <span class="block text-xs text-slate-500 font-medium">Fecha de Fundación</span>
                        <span class="block text-sm font-bold text-slate-800">
                            {{ $escuela->fecha_fundacion ? \Carbon\Carbon::parse($escuela->fecha_fundacion)->format('d/m/Y') : 'No registrada' }}
                        </span>
                    </li>
                </ul>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                <h3 class="text-sm font-bold text-teal-600 uppercase tracking-wider mb-4 border-b border-slate-100 pb-2">Instalación y Contacto</h3>
                <ul class="space-y-4 text-sm">
                    <li class="flex items-start">
                        <i class='bx bx-map-pin text-lg text-slate-400 mr-3 mt-0.5'></i>
                        <div>
                            {{-- MODIFICADO PARA MOSTRAR INSTALACIÓN -> COMUNIDAD --}}
                            <span class="block font-bold text-slate-800">{{ $escuela->instalacion->nombre_instalacion ?? 'Instalación no asignada' }}</span>
                            
                            @if($escuela->instalacion)
                                <span class="block text-slate-500 text-xs">
                                    {{ $escuela->instalacion->comunidad->comunidad ?? 'Comunidad N/A' }} 
                                    ({{ $escuela->instalacion->comunidad->parroquia->parroquia ?? 'Parroquia N/A' }})
                                </span>
                            @endif

                            @if($escuela->direccion)
                                <span class="block text-slate-600 mt-1 italic text-xs">{{ $escuela->direccion }}</span>
                            @endif
                        </div>
                    </li>
                    <li class="flex items-center">
                        <i class='bx bx-phone text-lg text-slate-400 mr-3'></i>
                        <span class="font-medium text-slate-800">{{ $escuela->telefono_contacto ?: 'No registrado' }}</span>
                    </li>
                    <li class="flex items-center">
                        <i class='bx bx-envelope text-lg text-slate-400 mr-3'></i>
                        <span class="font-medium text-slate-800">{{ $escuela->correo_contacto ?: 'No registrado' }}</span>
                    </li>
                </ul>
            </div>

        </div>

        {{-- COLUMNA DERECHA: Info Deportiva --}}
        <div class="lg:col-span-2 space-y-6">
            
            {{-- DIRECTOR / ENCARGADO --}}
            <div class="bg-sky-50 rounded-xl shadow-sm border border-sky-100 p-6 flex items-center justify-between">
                <div>
                    <h3 class="text-xs font-bold text-sky-800 uppercase tracking-wider mb-1">Director General / Encargado</h3>
                    @if($escuela->encargado)
                        <div class="text-lg font-bold text-slate-900">
                            {{ $escuela->encargado->persona->nombre }} {{ $escuela->encargado->persona->apellido }}
                        </div>
                        <div class="text-sm text-sky-700">C.I: {{ $escuela->encargado->persona->cedula ?? 'N/A' }}</div>
                    @else
                        <div class="text-sm italic text-slate-500">No se ha asignado un responsable legal o director en el sistema.</div>
                    @endif
                </div>
                <div class="h-12 w-12 bg-sky-200 rounded-full flex items-center justify-center text-sky-600 shrink-0">
                    <i class='bx bx-user-tie text-2xl'></i>
                </div>
            </div>

            {{-- DISCIPLINAS --}}
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                <h3 class="text-sm font-bold text-teal-600 uppercase tracking-wider mb-4 border-b border-slate-100 pb-2">Disciplinas Impartidas</h3>
                @if($escuela->disciplinas->count() > 0)
                    <div class="flex flex-wrap gap-2">
                        @foreach($escuela->disciplinas as $disciplina)
                            <span class="px-3 py-1.5 rounded-lg text-sm font-bold bg-teal-50 text-teal-700 border border-teal-200 flex items-center">
                                <i class='bx bx-football mr-2 opacity-70'></i> {{ $disciplina->nombre_disciplina }}
                            </span>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-slate-500 italic">No hay disciplinas registradas para esta institución.</p>
                @endif
            </div>

            {{-- CUERPO TÉCNICO --}}
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50">
                    <h3 class="text-sm font-bold text-teal-600 uppercase tracking-wider">Cuerpo Técnico / Entrenadores ({{ $escuela->entrenadores->count() }})</h3>
                </div>
                
                @if($escuela->entrenadores->count() > 0)
                    <ul class="divide-y divide-slate-100">
                        @foreach($escuela->entrenadores as $entrenador)
                            <li class="p-4 sm:px-6 hover:bg-slate-50 transition-colors flex items-center justify-between">
                                <div class="flex items-center">
                                    <div class="h-10 w-10 rounded-full bg-slate-200 flex items-center justify-center overflow-hidden shrink-0">
                                        @if($entrenador->persona->foto_perfil)
                                            <img src="{{ asset('storage/' . $entrenador->persona->foto_perfil) }}" class="h-full w-full object-cover">
                                        @else
                                            <i class='bx bx-user text-slate-400 text-xl'></i>
                                        @endif
                                    </div>
                                    <div class="ml-4">
                                        <p class="text-sm font-bold text-slate-800">{{ $entrenador->persona->nombre }} {{ $entrenador->persona->apellido }}</p>
                                        <p class="text-xs text-slate-500">{{ $entrenador->disciplina->nombre_disciplina ?? 'Multidisciplina' }}</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span class="inline-block px-2.5 py-1 bg-slate-100 text-slate-700 text-xs font-bold rounded border border-slate-200">
                                        {{ $entrenador->pivot->rol ?: 'Entrenador' }}
                                    </span>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <div class="p-8 text-center">
                        <i class='bx bx-group text-4xl text-slate-300 mb-2'></i>
                        <p class="text-sm text-slate-500 italic">No hay entrenadores vinculados a esta organización en este momento.</p>
                    </div>
                @endif
            </div>

        </div>
    </div>

    {{-- INYECTAMOS EL MODAL DE EDICIÓN --}}
    <livewire:actividades.escuelas-clubes.edit />

</div>