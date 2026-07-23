<div class="max-w-7xl mx-auto" x-data="{ modalImagen: false }" @keydown.escape.window="modalImagen = false">
    
    {{-- CABECERA GLOBAL CON BOTÓN VOLVER --}}
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Expediente Institucional</h2>
            <p class="text-sm text-gray-500 mt-1">Visión global de la escuela, club u organización deportiva.</p>
        </div>
        @if($urlOriginal && $urlOriginal !== url()->current())
            <button wire:click="volver" class="text-gray-500 hover:text-gray-700 transition flex items-center bg-white px-4 py-2 rounded-lg border border-gray-200 shadow-sm">
                <i class='bx bx-arrow-back mr-2 text-lg'></i>
                Volver
            </button>
        @else
            <button x-data @click="window.history.length > 2 ? window.history.back() : Livewire.navigate('{{ route('dashboard') }}')" class="text-gray-500 hover:text-gray-700 transition flex items-center bg-white px-4 py-2 rounded-lg border border-gray-200 shadow-sm">
                <i class='bx bx-arrow-back mr-2 text-lg'></i>
                Volver
            </button>
        @endif
    </div>

    {{-- CABECERA DEL PERFIL DE LA INSTITUCIÓN --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden mb-6 relative">
        <div class="bg-gradient-to-r from-slate-800 to-slate-700 h-32 w-full"></div>
        <div class="px-6 sm:px-10 pb-8">
            <div class="relative flex justify-between items-end -mt-12 mb-4">
                <div class="h-24 w-24 sm:h-32 sm:w-32 rounded-full border-4 border-white bg-white shadow-md overflow-hidden flex items-center justify-center shrink-0 {{ $escuela->logo_url ? 'cursor-pointer hover:scale-105 transition-transform duration-300 ring-2 ring-transparent hover:ring-teal-300' : '' }}"
                    @if($escuela->logo_url) @click="modalImagen = true" title="Ver foto ampliada" @endif>
                
                    @if ($escuela->logo_url)
                        <img src="{{ asset('storage/' . $escuela->logo_url) }}" alt="Foto de {{ $escuela->nombre_escuela }}" class="h-full w-full object-cover">
                    @else
                        <div class="h-full w-full flex items-center justify-center bg-gray-100 text-gray-400">
                            <i class='bx bx-user text-6xl'></i>
                        </div>
                    @endif
                </div>
                
                {{-- NUEVA BOTONERA (IGUAL A ATLETAS/ENTRENADORES) --}}
                <div class="absolute top-16 right-0 flex flex-row items-end lg:items-center gap-2">
                    <span class="bg-emerald-100 text-emerald-800 text-xs font-bold px-3 py-2 rounded-lg border border-emerald-200 flex items-center shadow-sm">
                        <i class='bx bx-check-circle mr-1'></i> {{ strtoupper($escuela->estatus) }}
                    </span>
                    
                    <button wire:click="generarFichaInstitucion" wire:loading.attr="disabled" class="bg-red-50 text-red-600 border border-red-200 hover:bg-red-100 px-4 py-2 rounded-lg text-sm font-medium transition flex items-center shadow-sm lg:flex">
                        <span wire:loading.remove wire:target="generarFichaInstitucion" class="flex items-center">
                            <i class='bx bxs-file-pdf lg:mr-2'></i> <p class="hidden lg:inline">Imprimir Expediente</p>
                        </span>
                        <span wire:loading wire:target="generarFichaInstitucion" class="flex items-center">
                            <i class='bx bx-loader-alt animate-spin lg:mr-2'></i> <p class="hidden lg:inline">Generando...</p>
                        </span>
                    </button>

                    <button type="button" x-data @click="$dispatch('editar-escuela', { id: {{ $escuela->id }} })" class="bg-teal-50 text-teal-600 border border-teal-200 hover:bg-teal-100 px-4 py-2 rounded-lg text-sm font-medium transition flex items-center shadow-sm">
                        <i class='bx bx-edit lg:mr-2'></i> <span class="hidden lg:inline">Editar Institución</span>
                    </button>
                </div>
            </div>

            <div>
                <h1 class="text-3xl font-bold text-slate-900">{{ $escuela->nombre_escuela }}</h1>
                <div class="mt-2 flex flex-wrap gap-2">
                    {{-- Tipo de Organización --}}
                    <span class="px-3 py-1 rounded-md text-xs font-bold uppercase tracking-wider bg-slate-100 text-slate-600 border border-slate-200 flex items-center">
                        <i class='bx bx-category mr-1'></i> {{ $escuela->tipoOrganizacion->nombre ?? 'No definido' }}
                    </span>
                    
                    {{-- Naturaleza Jurídica / Sector --}}
                    @if($escuela->naturalezaJuridica)
                        @php $sector = strtolower($escuela->naturalezaJuridica->nombre); @endphp
                        @if($sector === 'público' || $sector === 'publico')
                            <span class="px-3 py-1 rounded-md text-xs font-bold bg-sky-50 text-sky-700 border border-sky-200 flex items-center">
                                <i class='bx bx-building-house mr-1'></i> Sector Público
                            </span>
                        @elseif($sector === 'privado')
                            <span class="px-3 py-1 rounded-md text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-200 flex items-center">
                                <i class='bx bx-building mr-1'></i> Sector Privado
                            </span>
                        @else
                            <span class="px-3 py-1 rounded-md text-xs font-bold bg-slate-100 text-slate-700 border border-slate-200 flex items-center">
                                <i class='bx bx-buildings mr-1'></i> Mixto / Otro
                            </span>
                        @endif
                    @else
                        <span class="px-3 py-1 rounded-md text-xs font-bold bg-gray-100 text-gray-500 border border-gray-200 flex items-center">
                            <i class='bx bx-question-mark mr-1'></i> Sector no definido
                        </span>
                    @endif

                    {{-- Club Legal --}}
                    @if($escuela->club_legal == '1')
                        <span class="px-3 py-1 rounded-md text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 flex items-center">
                            <i class='bx bx-check-shield mr-1'></i> Personalidad Jurídica
                        </span>
                    @else
                        <span class="px-3 py-1 rounded-md text-xs font-bold bg-gray-100 text-gray-500 border border-gray-200 flex items-center">
                            <i class='bx bx-file mr-1'></i> Sin registro legal
                        </span>
                    @endif

                    {{-- Atletas --}}
                    @if($escuela->atletas_count > 0)
                        <span class="px-3 py-1 rounded-md text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200 flex items-center">
                            <i class='bx bx-run mr-1'></i> {{ $escuela->atletas_count }} Atletas
                        </span>
                    @endif
                    
                    {{-- Estudiantes --}}
                    @if($escuela->academias_count > 0)
                        <span class="px-3 py-1 rounded-md text-xs font-bold bg-orange-50 text-orange-700 border border-orange-200 flex items-center">
                            <i class='bx bxs-graduation mr-1'></i> {{ $escuela->academias_count }} Estudiantes
                        </span>
                    @endif

                    @if($escuela->atletas_count === 0 && $escuela->academias_count === 0)
                        <span class="px-3 py-1 rounded-md text-xs font-bold bg-gray-100 text-gray-500 border border-gray-200 flex items-center">
                            <i class='bx bx-group mr-1'></i> Sin registros
                        </span>
                    @endif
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
                        <span class="block text-xs text-slate-500 font-medium">Tipo de Organización</span>
                        <span class="block text-sm font-bold text-slate-800">{{ $escuela->tipoOrganizacion->nombre ?? 'N/A' }}</span>
                    </li>
                    <li>
                        <span class="block text-xs text-slate-500 font-medium">Naturaleza Jurídica / Sector</span>
                        <span class="block text-sm font-bold text-slate-800">{{ $escuela->naturalezaJuridica->nombre ?? 'N/A' }}</span>
                    </li>
                    <li>
                        <span class="block text-xs text-slate-500 font-medium">Personalidad Jurídica</span>
                        <span class="block text-sm font-bold text-slate-800">{{ $escuela->club_legal == '1' ? 'Sí, legalmente constituido' : 'No registrado legalmente' }}</span>
                    </li>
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

    {{-- TABLA 1: ATLETAS (CLUB DEPORTIVO) --}}
    @if($escuela->atletas_count > 0 || $escuela->tipoOrganizacion->nombre !== 'Escuela Educativa')
        <div class="mb-6">
            <div class="flex flex-col lg:flex-row justify-between lg:items-end mb-4 mt-6 gap-4">
                <div>
                    <h3 class="text-lg font-bold text-blue-600 flex items-center">
                        <i class='bx bx-run text-xl mr-2'></i> Atletas Inscritos en el Club ({{ $escuela->atletas_count }})
                    </h3>
                </div>
                
                <div class="flex flex-wrap items-center gap-3">
                    <div class="relative w-full sm:w-64">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class='bx bx-search text-gray-400'></i>
                        </div>
                        <input wire:model.live.debounce.300ms="searchAtleta" type="text" placeholder="Buscar atleta..." class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg text-sm bg-white focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    
                    <select wire:model.live="disciplinaFiltro" class="block w-full sm:w-auto border border-gray-300 rounded-lg text-sm bg-white focus:ring-blue-500 focus:border-blue-500 py-2">
                        <option value="">Todas las disciplinas</option>
                        @foreach($todasDisciplinas as $disciplina)
                            <option value="{{ $disciplina->id }}">{{ $disciplina->nombre_disciplina }}</option>
                        @endforeach
                    </select>
                    
                    <label class="inline-flex items-center text-sm text-gray-600 font-medium cursor-pointer">
                        <input type="checkbox" wire:model.live="mostrarSoloNoCubiertas" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500 mr-2 shadow-sm">
                        Solo disciplinas no cubiertas
                    </label>
                </div>
            </div>

            <x-tabla>
                <x-slot name="head">
                    <x-tabla.heading sortable wire:click="sortBy('cedula')" :direction="$sortField === 'cedula' ? $sortDirection : null" class="rounded-tl-xl w-32">
                        Cédula
                    </x-tabla.heading>
                    
                    <x-tabla.heading sortable wire:click="sortBy('nombre')" :direction="$sortField === 'nombre' ? $sortDirection : null">
                        Nombre y Apellido
                    </x-tabla.heading>

                    <x-tabla.heading sortable wire:click="sortBy('edad')" :direction="$sortField === 'edad' ? $sortDirection : null" class="w-24">
                        Edad
                    </x-tabla.heading>
                    
                    <x-tabla.heading class="rounded-tr-xl">
                        Disciplinas Asignadas
                    </x-tabla.heading>

                    <x-tabla.heading class="rounded-tr-xl">
                        Acciones
                    </x-tabla.heading>
                </x-slot>

                @forelse($atletas as $atleta)
                    <x-tabla.row class="{{ $atleta->disciplinas_no_cubiertas ? 'bg-red-50 hover:bg-red-100' : '' }}">
                        <x-tabla.cell mobileLabel="Cédula">
                            <div class="text-gray-700 font-medium whitespace-nowrap lg:whitespace-normal flex justify-end lg:justify-start">
                                @if($atleta->persona->cedula)
                                    <span>{{ strtoupper($atleta->persona->nacionalidad->nombre_nacionalidad ?? 'V') }}-{{ $atleta->persona->cedula }}</span>
                                @else
                                    <span class="text-gray-400 italic">N/A</span>
                                @endif
                            </div>
                        </x-tabla.cell>
                        
                        <x-tabla.cell mobileLabel="Nombre">
                            <span class="text-gray-900 font-medium lg:font-normal">{{ $atleta->persona->nombre }} {{ $atleta->persona->apellido }}</span>
                        </x-tabla.cell>

                        <x-tabla.cell mobileLabel="Edad">
                            <span class="text-gray-600 font-medium">{{ $atleta->edad }} años</span>
                        </x-tabla.cell>
                        
                        <x-tabla.cell mobileLabel="Disciplinas">
                            <div class="flex flex-wrap gap-1 justify-end lg:justify-start">
                                @foreach($atleta->disciplinas as $disc)
                                    @php $cubierta = in_array($disc->id, $disciplinasClub); @endphp
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold {{ $cubierta ? 'bg-blue-100 text-blue-800 border border-blue-200' : 'bg-red-100 text-red-800 border border-red-200' }} shadow-sm">
                                        {{ ucfirst($disc->nombre_disciplina) }}
                                        @if(!$cubierta) <i class='bx bx-error-circle ml-1 text-red-500' title="Disciplina no ofrecida por el club"></i> @endif
                                    </span>
                                @endforeach
                            </div>
                        </x-tabla.cell>

                        <x-tabla.cell mobileLabel="Edad">
                            <a href="{{ route('personas.atletas.show', $atleta->persona_id) }}" wire:navigate 
                            class="text-teal-600 hover:text-teal-800 transition-colors p-2 bg-teal-50 rounded-lg border border-teal-200 shadow-sm" 
                            title="Ver Perfil del Atleta">
                                <i class='bx bx-user-circle text-lg'></i>
                            </a>
                        </x-tabla.cell>
                    </x-tabla.row>
                @empty
                    <x-tabla.row>
                        <td colspan="5" class="p-12 block lg:table-cell text-center text-gray-500 border-none">
                            <div class="flex flex-col items-center justify-center w-full">
                                <i class='bx bx-run text-5xl mb-3 text-blue-200'></i>
                                <p class="text-lg font-medium text-gray-700">No hay atletas registrados</p>
                                <p class="text-sm mt-1">El club deportivo no tiene nómina activa en este momento.</p>
                            </div>
                        </td>
                    </x-tabla.row>
                @endforelse

                @if($atletas->hasPages())
                    <x-slot name="pagination">
                        {{ $atletas->links() }}
                    </x-slot>
                @endif
            </x-tabla>
        </div>
    @endif

    {{-- TABLA 2: ESTUDIANTES (INSTITUCIÓN EDUCATIVA) --}}
    @if($escuela->academias_count > 0 || $escuela->tipoOrganizacion->nombre === 'Escuela Educativa')
        <div class="mb-6">
            <div class="flex flex-col lg:flex-row justify-between lg:items-end mb-4 mt-8 gap-4">
                <div>
                    <h3 class="text-lg font-bold text-orange-600 flex items-center">
                        <i class='bx bxs-graduation text-xl mr-2'></i> Estudiantes Registrados ({{ $escuela->academias_count }})
                    </h3>
                </div>
                
                <div class="flex flex-wrap items-center gap-3">
                    <div class="relative w-full sm:w-72">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class='bx bx-search text-gray-400'></i>
                        </div>
                        <input wire:model.live.debounce.300ms="searchAtleta" type="text" placeholder="Buscar por nombre o cédula..." class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg text-sm bg-white focus:outline-none focus:ring-1 focus:ring-orange-500 focus:border-orange-500">
                    </div>
                </div>
            </div>

            <x-tabla>
                <x-slot name="head">
                    <x-tabla.heading sortable wire:click="sortBy('cedula')" :direction="$sortField === 'cedula' ? $sortDirection : null" class="rounded-tl-xl w-32">
                        Cédula
                    </x-tabla.heading>
                    
                    <x-tabla.heading sortable wire:click="sortBy('nombre')" :direction="$sortField === 'nombre' ? $sortDirection : null">
                        Nombre y Apellido
                    </x-tabla.heading>

                    <x-tabla.heading sortable wire:click="sortBy('edad')" :direction="$sortField === 'edad' ? $sortDirection : null" class="w-24">
                        Edad
                    </x-tabla.heading>
                    
                    <x-tabla.heading class="w-40">
                        Nivel Académico
                    </x-tabla.heading>

                    <x-tabla.heading class="rounded-tr-xl w-32 text-center">
                        Turno
                    </x-tabla.heading>

                    <x-tabla.heading class="rounded-tr-xl">
                        Acciones
                    </x-tabla.heading>
                </x-slot>

                @forelse($estudiantes as $estudiante)
                    <x-tabla.row>
                        <x-tabla.cell mobileLabel="Cédula">
                            <div class="text-gray-700 font-medium whitespace-nowrap lg:whitespace-normal flex justify-end lg:justify-start">
                                @if($estudiante->persona->cedula)
                                    <span>{{ strtoupper($estudiante->persona->nacionalidad->nombre_nacionalidad ?? 'V') }}-{{ $estudiante->persona->cedula }}</span>
                                @else
                                    <span class="text-gray-400 italic">N/A</span>
                                @endif
                            </div>
                        </x-tabla.cell>
                        
                        <x-tabla.cell mobileLabel="Nombre">
                            <span class="text-gray-900 font-medium lg:font-normal">{{ $estudiante->persona->nombre }} {{ $estudiante->persona->apellido }}</span>
                        </x-tabla.cell>

                        <x-tabla.cell mobileLabel="Edad">
                            <span class="text-gray-600 font-medium">{{ $estudiante->edad }} años</span>
                        </x-tabla.cell>
                        
                        <x-tabla.cell mobileLabel="Nivel Académico">
                            <div class="flex flex-col items-end lg:items-start text-sm">
                                <span class="font-bold text-gray-800 capitalize">{{ $estudiante->nivel_academico }}</span>
                                @if($estudiante->grado_academico !== 'N/A')
                                    <span class="text-xs text-gray-500 font-medium mt-0.5"><i class='bx bx-book-reader mr-1'></i>{{ $estudiante->grado_academico }}</span>
                                @endif
                            </div>
                        </x-tabla.cell>

                        <x-tabla.cell mobileLabel="Turno" class="text-right lg:text-center">
                            @if($estudiante->turno_academico !== 'N/A')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-bold uppercase tracking-wider
                                    {{ $estudiante->turno_academico === 'manana' ? 'bg-amber-50 text-amber-700 border border-amber-200' : '' }}
                                    {{ $estudiante->turno_academico === 'tarde' ? 'bg-orange-50 text-orange-700 border border-orange-200' : '' }}
                                    {{ $estudiante->turno_academico === 'noche' ? 'bg-slate-800 text-white border border-slate-700' : '' }}
                                    {{ $estudiante->turno_academico === 'integral' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : '' }}">
                                    @if($estudiante->turno_academico === 'manana') <i class='bx bx-sun mr-1 text-sm'></i> @endif
                                    @if($estudiante->turno_academico === 'tarde') <i class='bx bx-cloud mr-1 text-sm'></i> @endif
                                    @if($estudiante->turno_academico === 'noche') <i class='bx bx-moon mr-1 text-sm'></i> @endif
                                    @if($estudiante->turno_academico === 'integral') <i class='bx bx-time mr-1 text-sm'></i> @endif
                                    {{ $estudiante->turno_academico === 'manana' ? 'Mañana' : $estudiante->turno_academico }}
                                </span>
                            @else
                                <span class="text-gray-400 italic text-xs">No asignado</span>
                            @endif
                        </x-tabla.cell>

                        <x-tabla.cell mobileLabel="Edad">
                            <a href="{{ route('personas.atletas.show', $estudiante->persona_id) }}" wire:navigate 
                            class="text-teal-600 hover:text-teal-800 transition-colors p-2 bg-teal-50 rounded-lg border border-teal-200 shadow-sm" 
                            title="Ver Perfil del Atleta">
                                <i class='bx bx-user-circle text-lg'></i>
                            </a>
                        </x-tabla.cell>
                    </x-tabla.row>
                @empty
                    <x-tabla.row>
                        <td colspan="6" class="p-12 block lg:table-cell text-center text-gray-500 border-none">
                            <div class="flex flex-col items-center justify-center w-full">
                                <i class='bx bxs-graduation text-5xl mb-3 text-orange-200'></i>
                                <p class="text-lg font-medium text-gray-700">No hay estudiantes registrados</p>
                                <p class="text-sm mt-1">La institución no cuenta con registros académicos asociados.</p>
                            </div>
                        </td>
                    </x-tabla.row>
                @endforelse

                @if($estudiantes->hasPages())
                    <x-slot name="pagination">
                        {{ $estudiantes->links() }}
                    </x-slot>
                @endif
            </x-tabla>
        </div>
    @endif

    {{-- INYECTAMOS EL MODAL DE EDICIÓN --}}
    <livewire:actividades.escuelas-clubes.edit />

    {{-- MODAL PARA VER IMAGEN EXPANDIDA (NUEVO) --}}
    @if ($escuela->logo_url)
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
                     src="{{ asset('storage/' . $escuela->logo_url) }}" 
                     alt="Foto de {{ $escuela->nombre_escuela }}" 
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