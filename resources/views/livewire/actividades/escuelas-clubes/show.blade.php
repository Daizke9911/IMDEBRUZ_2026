<div class="max-w-7xl mx-auto">
    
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
                <div class="h-24 w-24 sm:h-32 sm:w-32 rounded-full border-4 border-white bg-white shadow-md overflow-hidden flex items-center justify-center shrink-0">
                    @if($escuela->logo_url)
                        <img src="{{ asset('storage/' . $escuela->logo_url) }}" alt="Logo" class="h-full w-full object-cover">
                    @else
                        <i class='bx bx-buildings text-5xl text-slate-300'></i>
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
                    <span class="px-3 py-1 rounded-md text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200 flex items-center">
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

    {{-- LISTADO DE ATLETAS INSCRITOS --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden mt-6">
        <div class="px-6 py-4 border-b border-slate-100 bg-slate-50 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <h3 class="text-sm font-bold text-teal-600 uppercase tracking-wider">
                Atletas Inscritos ({{ $escuela->atletas_count }})
            </h3>
            
            <div class="flex flex-wrap gap-3">
                {{-- Buscador --}}
                <div class="relative">
                    <i class='bx bx-search absolute left-3 top-1/2 transform -translate-y-1/2 text-slate-400'></i>
                    <input wire:model.live.debounce.300ms="searchAtleta" 
                        type="text" 
                        placeholder="Buscar por nombre, apellido o cédula..." 
                        class="pl-9 pr-3 py-1.5 text-sm border border-slate-300 rounded-lg w-64 focus:ring-teal-500 focus:border-teal-500">
                </div>

                {{-- Filtro por disciplina --}}
                <select wire:model.live="disciplinaFiltro" 
                        class="text-sm border border-slate-300 rounded-lg px-3 py-1.5 focus:ring-teal-500">
                    <option value="">Todas las disciplinas</option>
                    @foreach($todasDisciplinas as $disciplina)
                        <option value="{{ $disciplina->id }}">{{ $disciplina->nombre_disciplina }}</option>
                    @endforeach
                </select>

                {{-- Checkbox para mostrar solo atletas con disciplinas no cubiertas --}}
                <label class="inline-flex items-center text-sm text-slate-600">
                    <input type="checkbox" 
                        wire:model.live="mostrarSoloNoCubiertas" 
                        class="rounded border-slate-300 text-teal-600 focus:ring-teal-500 mr-2">
                    Mostrar solo atletas con disciplinas NO cubiertas
                </label>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-100 text-slate-500 uppercase tracking-wider text-[11px] font-bold">
                    <tr>
                        <th class="px-6 py-3 cursor-pointer hover:bg-slate-200 transition-colors group text-left" wire:click="sortBy('nombre')">
                            <div class="flex items-center space-x-1">
                                <span>Nombre</span>
                                <span class="text-slate-400 group-hover:text-slate-600">
                                    @if($sortField === 'nombre')
                                        <i class='bx {{ $sortDirection === 'asc' ? 'bx-chevron-up' : 'bx-chevron-down' }} text-teal-600'></i>
                                    @else
                                        <i class='bx bx-sort'></i>
                                    @endif
                                </span>
                            </div>
                        </th>
                        <th class="px-6 py-3 cursor-pointer hover:bg-slate-200 transition-colors group text-left" wire:click="sortBy('apellido')">
                            <div class="flex items-center space-x-1">
                                <span>Apellido</span>
                                <span class="text-slate-400 group-hover:text-slate-600">
                                    @if($sortField === 'apellido')
                                        <i class='bx {{ $sortDirection === 'asc' ? 'bx-chevron-up' : 'bx-chevron-down' }} text-teal-600'></i>
                                    @else
                                        <i class='bx bx-sort'></i>
                                    @endif
                                </span>
                            </div>
                        </th>
                        <th class="px-6 py-3 cursor-pointer hover:bg-slate-200 transition-colors group text-left" wire:click="sortBy('cedula')">
                            <div class="flex items-center space-x-1">
                                <span>Cédula</span>
                                <span class="text-slate-400 group-hover:text-slate-600">
                                    @if($sortField === 'cedula')
                                        <i class='bx {{ $sortDirection === 'asc' ? 'bx-chevron-up' : 'bx-chevron-down' }} text-teal-600'></i>
                                    @else
                                        <i class='bx bx-sort'></i>
                                    @endif
                                </span>
                            </div>
                        </th>
                        <th class="px-6 py-3 cursor-pointer hover:bg-slate-200 transition-colors group text-left" wire:click="sortBy('edad')">
                            <div class="flex items-center space-x-1">
                                <span>Edad</span>
                                <span class="text-slate-400 group-hover:text-slate-600">
                                    @if($sortField === 'edad')
                                        <i class='bx {{ $sortDirection === 'asc' ? 'bx-chevron-up' : 'bx-chevron-down' }} text-teal-600'></i>
                                    @else
                                        <i class='bx bx-sort'></i>
                                    @endif
                                </span>
                            </div>
                        </th>
                        <th class="px-6 py-3">Disciplinas</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-slate-100">
                    @forelse($atletas as $atleta)
                        <tr class="hover:bg-slate-50 transition-colors {{ $atleta->disciplinas_no_cubiertas ? 'bg-red-50' : '' }}">
                            <td class="px-6 py-4 text-sm font-medium text-slate-800">{{ $atleta->persona->nombre }}</td>
                            <td class="px-6 py-4 text-sm text-slate-700">{{ $atleta->persona->apellido }}</td>
                            <td class="px-6 py-4 text-sm text-slate-700">{{ $atleta->persona->cedula ?? 'N/A' }}</td>
                            <td class="px-6 py-4 text-sm text-slate-700">{{ $atleta->edad }} años</td>
                            <td class="px-6 py-4 text-sm">
                                <div class="flex flex-wrap gap-1">
                                    @foreach($atleta->disciplinas as $disc)
                                        @php $cubierta = in_array($disc->id, $disciplinasClub); @endphp
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $cubierta ? 'bg-teal-100 text-teal-800' : 'bg-red-100 text-red-800' }} border {{ $cubierta ? 'border-teal-200' : 'border-red-200' }}">
                                            {{ $disc->nombre_disciplina }}
                                            @if(!$cubierta)
                                                <i class='bx bx-error-circle ml-1 text-red-500' title="Disciplina no ofrecida por el club"></i>
                                            @endif
                                        </span>
                                    @endforeach
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-slate-500">
                                No se encontraron atletas inscritos en este club.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 bg-slate-50 border-t border-slate-200">
            {{ $atletas->links() }}
        </div>
    </div>

    {{-- INYECTAMOS EL MODAL DE EDICIÓN --}}
    <livewire:actividades.escuelas-clubes.edit />

</div>