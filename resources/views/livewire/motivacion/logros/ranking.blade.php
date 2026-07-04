<div x-data="{ open: false }">
    <!-- ENCABEZADO -->
    <div class="flex flex-col lg:flex-row justify-between lg:items-center mb-6 gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Ranking del Sistema</h2>
            <p class="text-sm text-gray-500 mt-1">Clasificación automática de atletas, entrenadores y organizaciones.</p>
        </div>

        <div class="flex items-center gap-3">
            <!-- BOTÓN DE EXPORTAR PDF (Dinámico según la pestaña) -->
            <button wire:click="generarReportePdf(tipoRanking)" wire:loading.attr="disabled" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg flex items-center shadow-sm text-sm font-bold transition-colors">
                <span wire:loading.remove wire:target="generarReportePdf" class="flex items-center">
                    <i class='bx bxs-file-pdf mr-2 text-lg'></i>
                    <span class="hidden sm:inline">Exportar Ranking</span>
                </span>
                <span wire:loading wire:target="generarReportePdf" class="flex items-center">
                    <i class='bx bx-loader-alt animate-spin mr-2 text-lg'></i>
                    <span class="hidden sm:inline">Generando...</span>
                </span>
            </button>

            <!-- BOTÓN DE AYUDA -->
            <button @click="open = true" class="flex items-center justify-center h-9 w-9 bg-white border border-gray-300 rounded-lg text-slate-500 hover:text-teal-600 hover:border-teal-400 shadow-sm transition-all focus:outline-none" title="¿Cómo funciona este módulo?">
                <i class='bx bx-info-circle text-xl p-1'></i>
            </button>
        </div>
    </div>

    <!-- NAVEGACIÓN SUPERIOR -->
    <div class="block lg:flex justify-between border-b border-gray-200 pb-4 mb-6">
        <div class="grid sm:flex max-sm:grid-cols-1 flex-wrap items-center gap-1 bg-gray-100/50 p-1 rounded-xl w-full sm:w-fit shadow-sm">
            <a href="{{ route('motivacion.logros.index') }}" wire:navigate class="flex items-center px-5 py-2.5 rounded-lg text-sm font-medium text-gray-500 hover:text-gray-700 hover:bg-white/50 transition-all duration-200">
                <i class='bx bx-trophy mr-2 text-lg opacity-70'></i> Logros
            </a>
            <a href="{{ route('motivacion.logros.ranking') }}" wire:navigate class="flex items-center px-5 py-2.5 rounded-lg text-sm font-bold bg-white text-teal-600 shadow-sm transition-all duration-300">
                <i class='bx bx-award mr-2 text-lg opacity-70'></i> Ranking
            </a>
            <a href="{{ route('motivacion.logros.clasificaciones') }}" wire:navigate class="flex items-center px-5 py-2.5 rounded-lg text-sm font-medium text-gray-500 hover:text-gray-700 hover:bg-white/50 transition-all duration-200">
                <i class='bx bx-list-ul mr-2 text-lg'></i> Niveles y Posiciones
            </a>
            <a href="{{ route('motivacion.logros.estadisticas') }}" wire:navigate class="flex items-center px-5 py-2.5 rounded-lg text-sm font-medium text-gray-500 hover:text-gray-700 hover:bg-white/50 transition-all duration-200">
                <i class='bx bx-pie-chart mr-2 text-lg opacity-70'></i> Estadísticas
            </a>
        </div>
    </div>

    <!-- CONTENEDOR PRINCIPAL DEL LEADERBOARD -->
    <div class="mt-8 bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        
        <!-- HEADER OSCURO Y FILTROS -->
        <div class="bg-gradient-to-r from-slate-800 to-slate-900 px-6 py-5 flex flex-col md:flex-row justify-between items-center gap-4">
            <h3 class="font-bold text-white flex items-center text-lg">
                <i class='bx bx-bar-chart-alt-2 text-teal-400 text-2xl mr-2'></i> Rendimiento e Impacto Deportivo
            </h3>
            
            <div class="flex flex-wrap items-center gap-2 w-full md:w-auto">
                <select wire:model.live="filtroAnio" class="bg-white/10 border border-white/20 text-white text-sm rounded-lg focus:ring-teal-500 focus:border-teal-500 block p-2 backdrop-blur-sm [&>option]:text-gray-900">
                    <option value="">Todos los años</option>
                    @foreach($this->aniosDisponibles as $anio) <option value="{{ $anio }}">{{ $anio }}</option> @endforeach
                </select>
                
                <select wire:model.live="filtroNivelRank" class="bg-white/10 border border-white/20 text-white text-sm rounded-lg focus:ring-teal-500 focus:border-teal-500 block p-2 backdrop-blur-sm [&>option]:text-gray-900">
                    <option value="">Todos los niveles</option>
                    @foreach($this->niveles as $nivel) <option value="{{ $nivel->id }}">{{ $nivel->nombre }}</option> @endforeach
                </select>
                
                <select wire:model.live="filtroPosicionRank" class="bg-white/10 border border-white/20 text-white text-sm rounded-lg focus:ring-teal-500 focus:border-teal-500 block p-2 backdrop-blur-sm [&>option]:text-gray-900">
                    <option value="">Todas las posiciones</option>
                    @foreach($this->posiciones as $posicion) <option value="{{ $posicion->id }}">{{ $posicion->nombre }}</option> @endforeach
                </select>
            </div>
        </div>

        <!-- TABS REACTIVOS -->
        <div class="bg-slate-50 border-b border-gray-200 px-6 pt-3 flex gap-6 overflow-x-auto whitespace-nowrap">
            <button wire:click="$set('tipoRanking', 'atletas')" class="font-bold pb-2 border-b-2 transition-colors flex items-center {{ $tipoRanking === 'atletas' ? 'border-teal-600 text-teal-700' : 'border-transparent text-gray-500 hover:text-gray-700' }}">
                <i class='bx bx-run mr-1 text-lg'></i> Top Atletas
            </button>
            <button wire:click="$set('tipoRanking', 'entrenadores')" class="font-bold pb-2 border-b-2 transition-colors flex items-center {{ $tipoRanking === 'entrenadores' ? 'border-blue-600 text-blue-700' : 'border-transparent text-gray-500 hover:text-gray-700' }}">
                <i class='bx bx-user-pin mr-1 text-lg'></i> Estrategas (Entrenadores)
            </button>
            <button wire:click="$set('tipoRanking', 'clubes')" class="font-bold pb-2 border-b-2 transition-colors flex items-center {{ $tipoRanking === 'clubes' ? 'border-indigo-600 text-indigo-700' : 'border-transparent text-gray-500 hover:text-gray-700' }}">
                <i class='bx bx-shield-quarter mr-1 text-lg'></i> Mejores Organizaciones
            </button>
        </div>

        <!-- 1. TABLA DE ATLETAS -->
        @if($tipoRanking === 'atletas')
            <div class="bg-gray-50 md:bg-white p-3 md:p-0 animate-[fadeIn_0.3s_ease-in-out]">
                <table class="w-full text-sm text-left text-gray-500 block md:table">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b hidden md:table-header-group">
                        <tr>
                            <th scope="col" class="px-6 py-4 text-center w-16">Rank</th>
                            <th scope="col" class="px-6 py-4">Atleta Protagonista</th>
                            <th scope="col" class="px-6 py-4 text-center">Logros Computados</th>
                            <th scope="col" class="px-6 py-4 text-right">Puntuación Total</th>
                        </tr>
                    </thead>
                    <tbody class="block md:table-row-group md:divide-y md:divide-gray-100">
                        @forelse($this->rankingAtletas as $index => $atleta)
                            @php $rank = $this->rankingAtletas->firstItem() + $index; @endphp
                            <tr class="block md:table-row bg-white hover:bg-slate-50 transition-colors {{ $rank <= 3 ? 'md:bg-amber-50/10 border-amber-200' : 'border-gray-200' }} mb-4 md:mb-0 rounded-xl border md:border-none shadow-sm md:shadow-none overflow-hidden">
                                <td class="px-4 py-3 md:px-6 md:py-4 text-center flex md:table-cell justify-between items-center border-b border-gray-100 md:border-none bg-gray-50/50 md:bg-transparent">
                                    <span class="md:hidden font-bold text-xs text-gray-500 uppercase tracking-wider">Ranking</span>
                                    <div>
                                        @if($rank === 1) <i class='bx bxs-medal text-3xl text-yellow-400 drop-shadow-sm'></i>
                                        @elseif($rank === 2) <i class='bx bxs-medal text-3xl text-slate-400 drop-shadow-sm'></i>
                                        @elseif($rank === 3) <i class='bx bxs-medal text-3xl text-amber-700 drop-shadow-sm'></i>
                                        @else <span class="text-lg font-black text-slate-400">#{{ $rank }}</span> @endif
                                    </div>
                                </td>
                                <td class="px-4 py-4 md:px-6 md:py-4 font-medium text-gray-900 block md:table-cell">
                                    <div class="flex items-center gap-3">
                                        <div class="h-10 w-10 shrink-0 rounded-full flex items-center justify-center font-bold shadow-sm border {{ $rank === 1 ? 'bg-yellow-100 text-yellow-700 border-yellow-200' : ($rank === 2 ? 'bg-slate-100 text-slate-700 border-slate-200' : ($rank === 3 ? 'bg-amber-100 text-amber-800 border-amber-200' : 'bg-gray-100 text-gray-600 border-gray-200')) }}">
                                            {{ substr($atleta->persona->nombre, 0, 1) }}{{ substr($atleta->persona->apellido, 0, 1) }}
                                        </div>
                                        <div class="min-w-0">
                                            <div class="flex items-center gap-2">
                                                <p class="text-base truncate">{{ $atleta->persona->nombre }} {{ $atleta->persona->apellido }}</p>
                                                @if($atleta->trashed())
                                                    <span class="text-[10px] text-red-500 font-bold flex items-center bg-red-50 px-1.5 py-0.5 rounded border border-red-100"><i class='bx bx-error-circle mr-1'></i> Baja</span>
                                                @endif
                                            </div>
                                            <p class="text-xs text-gray-500 font-normal truncate mb-1">C.I: {{ strtoupper($atleta->persona->nacionalidad->nombre_nacionalidad ?? 'V') }}-{{ $atleta->persona->cedula }}</p>
                                            
                                            <div class="flex flex-wrap gap-2 mt-1">
                                                <button wire:click="verLogrosDelAtleta({{ $atleta->id }}, '{{ addslashes($atleta->persona->nombre) }}', '{{ addslashes($atleta->persona->apellido) }}')" class="text-[11px] font-bold text-teal-600 hover:text-teal-800 flex items-center transition-colors bg-teal-50 hover:bg-teal-100 px-2 py-0.5 rounded border border-teal-100 w-fit">
                                                    <i class='bx bx-medal mr-1'></i> Ver logros
                                                </button>
                                                @if(!$atleta->trashed())
                                                    <a href="{{ route('personas.atletas.show', $atleta->persona->id) }}" wire:navigate class="text-[11px] font-bold text-slate-600 hover:text-slate-800 flex items-center transition-colors bg-slate-50 hover:bg-slate-200 px-2 py-0.5 rounded border border-slate-200 w-fit">
                                                        <i class='bx bx-user-circle mr-1'></i> Expediente
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 md:px-6 md:py-4 text-center flex md:table-cell justify-between items-center border-t border-gray-50 md:border-none">
                                    <span class="md:hidden font-bold text-xs text-gray-500 uppercase tracking-wider">Logros</span>
                                    <span class="bg-teal-50 text-teal-700 font-bold px-3 py-1 rounded-full text-xs border border-teal-200">{{ $atleta->total_logros }} éxitos</span>
                                </td>
                                <td class="px-4 py-3 md:px-6 md:py-4 text-right flex md:table-cell justify-between items-center border-t border-gray-100 md:border-none bg-gray-50/50 md:bg-transparent">
                                    <span class="md:hidden font-bold text-xs text-gray-500 uppercase tracking-wider">Puntuación</span>
                                    <span class="text-xl font-black {{ $rank === 1 ? 'text-yellow-600' : 'text-slate-700' }}">{{ $atleta->puntos_totales }} <span class="text-xs text-gray-400 font-normal">pts</span></span>
                                </td>
                            </tr>
                        @empty
                            <tr class="block md:table-row"><td colspan="4" class="px-6 py-12 text-center"><div class="flex flex-col items-center"><i class='bx bx-bar-chart-alt-2 text-5xl mb-3 text-gray-300'></i><p class="text-lg font-medium text-gray-600">No hay datos</p></div></td></tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">{{ $this->rankingAtletas->links() }}</div>
            </div>
        @endif

        <!-- 2. TABLA DE ENTRENADORES -->
        @if($tipoRanking === 'entrenadores')
            <div class="bg-gray-50 md:bg-white p-3 md:p-0 animate-[fadeIn_0.3s_ease-in-out]">
                <table class="w-full text-sm text-left text-gray-500 block md:table">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b hidden md:table-header-group">
                        <tr>
                            <th scope="col" class="px-6 py-4 text-center w-16">Rank</th>
                            <th scope="col" class="px-6 py-4">Entrenador (Estratega)</th>
                            <th scope="col" class="px-6 py-4 text-center">Logros Dirigidos</th>
                            <th scope="col" class="px-6 py-4 text-right">Efectividad Total</th>
                        </tr>
                    </thead>
                    <tbody class="block md:table-row-group md:divide-y md:divide-gray-100">
                        @forelse($this->rankingEntrenadores as $index => $entrenador)
                            @php $rank = $this->rankingEntrenadores->firstItem() + $index; @endphp
                            <tr class="block md:table-row bg-white hover:bg-slate-50 transition-colors {{ $rank <= 3 ? 'md:bg-sky-50/10 border-sky-200' : 'border-gray-200' }} mb-4 md:mb-0 rounded-xl border md:border-none shadow-sm md:shadow-none overflow-hidden">
                                <td class="px-4 py-3 md:px-6 md:py-4 text-center flex md:table-cell justify-between items-center border-b border-gray-100 md:border-none bg-gray-50/50 md:bg-transparent">
                                    <span class="md:hidden font-bold text-xs text-gray-500 uppercase tracking-wider">Ranking</span>
                                    <div>
                                        @if($rank === 1) <i class='bx bxs-medal text-3xl text-yellow-400'></i>
                                        @elseif($rank === 2) <i class='bx bxs-medal text-3xl text-slate-400'></i>
                                        @elseif($rank === 3) <i class='bx bxs-medal text-3xl text-amber-700'></i>
                                        @else <span class="text-lg font-black text-slate-400">#{{ $rank }}</span> @endif
                                    </div>
                                </td>
                                <td class="px-4 py-4 md:px-6 md:py-4 font-medium text-gray-900 block md:table-cell">
                                    <div class="flex items-center gap-3">
                                        <div class="h-10 w-10 shrink-0 rounded-full flex items-center justify-center font-bold shadow-sm border {{ $rank === 1 ? 'bg-blue-100 text-blue-700 border-blue-200' : ($rank === 2 ? 'bg-slate-100 text-slate-700 border-slate-200' : ($rank === 3 ? 'bg-sky-100 text-sky-800 border-sky-200' : 'bg-gray-100 text-gray-600 border-gray-200')) }}">
                                            {{ substr($entrenador->persona->nombre, 0, 1) }}{{ substr($entrenador->persona->apellido, 0, 1) }}
                                        </div>
                                        <div class="min-w-0">
                                            <div class="flex items-center gap-2">
                                                <p class="text-base truncate">{{ $entrenador->persona->nombre }} {{ $entrenador->persona->apellido }}</p>
                                                @if($entrenador->trashed())
                                                    <span class="text-[10px] text-red-500 font-bold flex items-center bg-red-50 px-1.5 py-0.5 rounded border border-red-100"><i class='bx bx-error-circle mr-1'></i> Baja</span>
                                                @endif
                                            </div>
                                            <p class="text-xs text-gray-500 font-normal truncate mb-1"><i class='bx bx-line-chart text-blue-400'></i> Estratega Deportivo</p>
                                            
                                            <div class="flex flex-wrap gap-2 mt-1">
                                                <button wire:click="verAtletasDelEntrenador({{ $entrenador->id }}, '{{ addslashes($entrenador->persona->nombre) }}', '{{ addslashes($entrenador->persona->apellido) }}')" class="text-[11px] font-bold text-blue-600 hover:text-blue-800 flex items-center transition-colors bg-blue-50 hover:bg-blue-100 px-2 py-0.5 rounded border border-blue-100 w-fit">
                                                    <i class='bx bx-list-ul mr-1'></i> Ver logros
                                                </button>
                                                @if(!$entrenador->trashed())
                                                    <a href="{{ route('personas.entrenadores.show', $entrenador->persona->id) }}" wire:navigate class="text-[11px] font-bold text-slate-600 hover:text-slate-800 flex items-center transition-colors bg-slate-50 hover:bg-slate-200 px-2 py-0.5 rounded border border-slate-200 w-fit">
                                                        <i class='bx bx-user-pin mr-1'></i> Ver perfil
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 md:px-6 md:py-4 text-center flex md:table-cell justify-between items-center border-t border-gray-50 md:border-none">
                                    <span class="md:hidden font-bold text-xs text-gray-500 uppercase tracking-wider">Logros Dirigidos</span>
                                    <span class="bg-blue-50 text-blue-700 font-bold px-3 py-1 rounded-full text-xs border border-blue-200">{{ $entrenador->total_logros }} éxitos</span>
                                </td>
                                <td class="px-4 py-3 md:px-6 md:py-4 text-right flex md:table-cell justify-between items-center border-t border-gray-100 md:border-none bg-gray-50/50 md:bg-transparent">
                                    <span class="md:hidden font-bold text-xs text-gray-500 uppercase tracking-wider">Efectividad Total</span>
                                    <span class="text-xl font-black {{ $rank === 1 ? 'text-yellow-600' : 'text-blue-700' }}">{{ $entrenador->puntos_totales }} <span class="text-xs text-gray-400 font-normal">pts</span></span>
                                </td>
                            </tr>
                        @empty
                            <tr class="block md:table-row"><td colspan="4" class="px-6 py-12 text-center"><div class="flex flex-col items-center"><i class='bx bx-user-pin text-5xl mb-3 text-gray-300'></i><p class="text-lg font-medium text-gray-600">No hay datos de efectividad</p></div></td></tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">{{ $this->rankingEntrenadores->links() }}</div>
            </div>
        @endif

        <!-- 3. TABLA DE ORGANIZACIONES (CLUBES/ESCUELAS) -->
        @if($tipoRanking === 'clubes')
            <div class="bg-gray-50 md:bg-white p-3 md:p-0 animate-[fadeIn_0.3s_ease-in-out]">
                <table class="w-full text-sm text-left text-gray-500 block md:table">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b hidden md:table-header-group">
                        <tr>
                            <th scope="col" class="px-6 py-4 text-center w-16">Rank</th>
                            <th scope="col" class="px-6 py-4">Organización Deportiva</th>
                            <th scope="col" class="px-6 py-4 text-center">Éxitos Institucionales</th>
                            <th scope="col" class="px-6 py-4 text-right">Puntuación Total</th>
                        </tr>
                    </thead>
                    <tbody class="block md:table-row-group md:divide-y md:divide-gray-100">
                        @forelse($this->rankingClubes as $index => $club)
                            @php $rank = $this->rankingClubes->firstItem() + $index; @endphp
                            
                            <tr class="block md:table-row bg-white hover:bg-slate-50 transition-colors {{ $rank <= 3 ? 'md:bg-indigo-50/10 border-indigo-200' : 'border-gray-200' }} mb-4 md:mb-0 rounded-xl border md:border-none shadow-sm md:shadow-none overflow-hidden">
                                <td class="px-4 py-3 md:px-6 md:py-4 text-center flex md:table-cell justify-between items-center border-b border-gray-100 md:border-none bg-gray-50/50 md:bg-transparent">
                                    <span class="md:hidden font-bold text-xs text-gray-500 uppercase tracking-wider">Ranking</span>
                                    <div>
                                        @if($rank === 1) <i class='bx bxs-medal text-3xl text-yellow-400'></i>
                                        @elseif($rank === 2) <i class='bx bxs-medal text-3xl text-slate-400'></i>
                                        @elseif($rank === 3) <i class='bx bxs-medal text-3xl text-amber-700'></i>
                                        @else <span class="text-lg font-black text-slate-400">#{{ $rank }}</span> @endif
                                    </div>
                                </td>
                                
                                <td class="px-4 py-4 md:px-6 md:py-4 font-medium text-gray-900 block md:table-cell">
                                    <div class="flex items-center gap-3">
                                        <div class="h-10 w-10 shrink-0 rounded-lg flex items-center justify-center font-bold shadow-sm border {{ $rank === 1 ? 'bg-indigo-100 text-indigo-700 border-indigo-200' : 'bg-gray-100 text-gray-600 border-gray-200' }}">
                                            <i class='bx bx-shield-quarter text-xl'></i>
                                        </div>
                                        <div class="min-w-0">
                                            <div class="flex items-center gap-2">
                                                <p class="text-base truncate font-bold">{{ $club->nombre_escuela }}</p>
                                                @if($club->trashed())
                                                    <span class="text-[10px] text-red-500 font-bold flex items-center bg-red-50 px-1.5 py-0.5 rounded border border-red-100"><i class='bx bx-error-circle mr-1'></i> Inactiva</span>
                                                @endif
                                            </div>
                                            <p class="text-xs text-gray-500 font-normal truncate mb-1">
                                                ID: {{ strtoupper($club->identificador_legal ?? 'N/A') }}
                                            </p>
                                            
                                            <div class="flex flex-wrap gap-2 mt-1">
                                                <button wire:click="verLogrosDelClub({{ $club->id }}, '{{ addslashes($club->nombre_escuela) }}')" class="text-[11px] font-bold text-indigo-600 hover:text-indigo-800 flex items-center transition-colors bg-indigo-50 hover:bg-indigo-100 px-2 py-0.5 rounded border border-indigo-100 w-fit">
                                                    <i class='bx bx-trophy mr-1'></i> Ver logros del club
                                                </button>

                                                @if(!$club->trashed())
                                                    <!-- Ruta que solicitaste para la Escuela/Club -->
                                                    <a href="{{ route('actividades.escuelas.show', $club->id) }}" wire:navigate class="text-[11px] font-bold text-slate-600 hover:text-slate-800 flex items-center transition-colors bg-slate-50 hover:bg-slate-200 px-2 py-0.5 rounded border border-slate-200 w-fit group">
                                                        <i class='bx bx-buildings mr-1 text-sm'></i> Visitar organización
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                
                                <td class="px-4 py-3 md:px-6 md:py-4 text-center flex md:table-cell justify-between items-center border-t border-gray-50 md:border-none">
                                    <span class="md:hidden font-bold text-xs text-gray-500 uppercase tracking-wider">Éxitos</span>
                                    <span class="bg-indigo-50 text-indigo-700 font-bold px-3 py-1 rounded-full text-xs border border-indigo-200">{{ $club->total_logros }} éxitos</span>
                                </td>
                                
                                <td class="px-4 py-3 md:px-6 md:py-4 text-right flex md:table-cell justify-between items-center border-t border-gray-100 md:border-none bg-gray-50/50 md:bg-transparent">
                                    <span class="md:hidden font-bold text-xs text-gray-500 uppercase tracking-wider">Puntuación</span>
                                    <span class="text-xl font-black {{ $rank === 1 ? 'text-yellow-600' : 'text-indigo-700' }}">{{ $club->puntos_totales }} <span class="text-xs text-gray-400 font-normal">pts</span></span>
                                </td>
                            </tr>
                        @empty
                            <tr class="block md:table-row"><td colspan="4" class="px-6 py-12 text-center text-gray-500 block md:table-cell"><div class="flex flex-col items-center justify-center"><i class='bx bx-shield-quarter text-5xl mb-3 text-gray-300'></i><p class="text-lg font-medium text-gray-600">No hay organizaciones en el ranking</p></div></td></tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">{{ $this->rankingClubes->links() }}</div>
            </div>
        @endif
    </div>

<!-- MODAL: ATLETAS Y LOGROS DEL ENTRENADOR -->
    <div x-data="{ open: @entangle('modalAtletasEntrenador') }" @keydown.escape.window="open = false" x-show="open" class="relative z-[60]" style="display: none;">
        <div class="fixed inset-0 bg-slate-900/10 backdrop-blur-sm transition-opacity"></div>
        <div class="fixed inset-0 z-10 flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <div x-show="open" @click.outside="$wire.modalAtletasEntrenador = false" class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-3xl flex flex-col max-h-[85vh]">
                
                <!-- HEADER DEL MODAL -->
                <div class="bg-gradient-to-r from-blue-800 to-blue-900 px-6 py-4 border-b border-blue-900 flex justify-between items-center shrink-0">
                    <div>
                        <h3 class="text-lg font-bold text-white flex items-center">
                            <i class='bx bx-list-ul mr-2 text-blue-300'></i> Éxitos dirigidos por {{ $entrenadorSeleccionadoNombre }}
                        </h3>
                        @if($filtroAnio || $filtroNivelRank || $filtroPosicionRank)
                            <p class="text-xs text-blue-200 mt-1 flex items-center gap-2">
                                <i class='bx bx-filter-alt'></i> Filtros aplicados al ranking actual
                            </p>
                        @endif
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="hidden sm:inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-bold text-slate-600 bg-white border border-slate-300 rounded shadow-sm cursor-default">
                            ESC
                        </span>
                        <button @click="open = false" class="text-blue-200 hover:text-white transition-colors bg-blue-800/50 hover:bg-blue-700 p-1 rounded-lg">
                            <i class='bx bx-x text-2xl'></i>
                        </button>
                    </div>
                </div>
                
                <!-- CUERPO DEL MODAL (Listas de Clubes y Atletas) -->
                <div class="px-6 py-6 overflow-y-auto flex-1 bg-slate-50">
                    
                    @if($this->detallesClubesEntrenador->count() === 0 && $this->detallesAtletasEntrenador->count() === 0)
                        <div class="text-center py-12">
                            <div class="bg-gray-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-3">
                                <i class='bx bx-info-circle text-3xl text-gray-400'></i>
                            </div>
                            <p class="text-gray-600 font-medium">No se encontraron registros</p>
                            <p class="text-gray-400 text-sm mt-1">Este entrenador no tiene logros individuales ni grupales bajo los filtros actuales.</p>
                        </div>
                    @else
                        <!-- SECCIÓN 1: LOGROS DE CLUBES (Si existen) -->
                        @if($this->detallesClubesEntrenador->count() > 0)
                            <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3 px-1">Logros Institucionales (Clubes / Equipos)</h4>
                            
                            @foreach($this->detallesClubesEntrenador as $club)
                                <div class="bg-white rounded-xl border border-indigo-100 shadow-sm mb-5 overflow-hidden">
                                    <div class="bg-indigo-50/50 px-4 py-3 border-b border-indigo-100 flex justify-between items-center flex-wrap gap-2">
                                        <div class="flex items-center gap-3">
                                            <div class="h-8 w-8 rounded-lg bg-indigo-100 text-indigo-700 border border-indigo-200 flex items-center justify-center font-bold text-xs shadow-sm">
                                                <i class='bx bx-shield-quarter text-lg'></i>
                                            </div>
                                            <div>
                                                <p class="font-bold text-slate-800 text-sm">{{ $club->nombre_escuela }}</p>
                                                <p class="text-[10px] text-gray-500 font-medium">ID: {{ strtoupper($club->identificador_legal ?? 'N/A') }}</p>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <span class="bg-indigo-100 text-indigo-700 text-[10px] font-bold px-2 py-1 rounded-full border border-indigo-200">
                                                {{ $club->logros->count() }} éxitos
                                            </span>
                                        </div>
                                    </div>
                                    
                                    <div class="p-4">
                                        <ul class="space-y-4">
                                            @foreach($club->logros as $logro)
                                                <li class="flex items-start gap-3 text-sm">
                                                    <div class="bg-yellow-50 p-1.5 rounded-lg border border-yellow-100 mt-0.5">
                                                        <i class='bx bxs-medal text-yellow-500 text-xl'></i>
                                                    </div>
                                                    <div class="flex-1">
                                                        <p class="font-bold text-gray-800">{{ $logro->titulo }}</p>
                                                        @if($logro->actividad)
                                                            <p class="text-[10px] text-indigo-600 font-medium mt-0.5 flex items-center">
                                                                <i class='bx bx-calendar-event mr-1'></i> {{ $logro->actividad->titulo }}
                                                            </p>
                                                        @endif
                                                        <div class="flex flex-wrap gap-2 mt-2 items-center">
                                                            <span class="text-[10px] font-bold px-2 py-0.5 bg-yellow-50 text-yellow-700 border border-yellow-200 rounded">{{ $logro->posicion->nombre ?? 'N/A' }}</span>
                                                            <span class="text-[10px] font-bold px-2 py-0.5 bg-slate-100 text-slate-700 border border-slate-200 rounded" style="border-color: {{ $logro->nivel->color_hex ?? '#e2e8f0' }}">{{ $logro->nivel->nombre ?? 'N/A' }}</span>
                                                            <span class="text-[10px] text-gray-500 flex items-center ml-auto font-medium">
                                                                <i class='bx bx-calendar mr-1 text-gray-400'></i> {{ $logro->fecha_obtencion->format('d/m/Y') }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            @endforeach
                        @endif

                        <!-- SECCIÓN 2: LOGROS INDIVIDUALES (Si existen) -->
                        @if($this->detallesAtletasEntrenador->count() > 0)
                            <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3 px-1 {{ $this->detallesClubesEntrenador->count() > 0 ? 'mt-6 border-t border-gray-200 pt-5' : '' }}">Logros Individuales (Atletas)</h4>
                            
                            @foreach($this->detallesAtletasEntrenador as $atleta)
                                <div class="bg-white rounded-xl border border-gray-200 shadow-sm mb-5 overflow-hidden">
                                    <div class="bg-gray-50 px-4 py-3 border-b border-gray-200 flex justify-between items-center flex-wrap gap-2">
                                        <div class="flex items-center gap-3">
                                            <div class="h-8 w-8 rounded-full bg-teal-100 text-teal-700 border border-teal-200 flex items-center justify-center font-bold text-xs shadow-sm">
                                                {{ substr($atleta->persona->nombre, 0, 1) }}{{ substr($atleta->persona->apellido, 0, 1) }}
                                            </div>
                                            <div>
                                                <p class="font-bold text-slate-800 text-sm">{{ $atleta->persona->nombre }} {{ $atleta->persona->apellido }}</p>
                                                <p class="text-[10px] text-gray-500 font-medium">C.I: {{ strtoupper($atleta->persona->nacionalidad->nombre_nacionalidad ?? 'V') }}-{{ $atleta->persona->cedula }}</p>
                                            </div>
                                        </div>
                                        
                                        <div class="flex items-center gap-3">
                                            <span class="bg-teal-50 text-teal-700 text-[10px] font-bold px-2 py-1 rounded-full border border-teal-200">
                                                {{ $atleta->logros->count() }} éxitos
                                            </span>
                                            
                                            @if(!$atleta->trashed())
                                                <a href="{{ route('personas.atletas.show', $atleta->persona->id) }}" wire:navigate class="text-[11px] font-bold text-white bg-teal-600 hover:bg-teal-700 px-2.5 py-1.5 rounded-lg flex items-center transition-colors shadow-sm group">
                                                    Expediente <i class='bx bx-right-arrow-alt ml-1 text-sm group-hover:translate-x-0.5 transition-transform'></i>
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                    
                                    <div class="p-4">
                                        <ul class="space-y-4">
                                            @foreach($atleta->logros as $logro)
                                                <li class="flex items-start gap-3 text-sm">
                                                    <div class="bg-yellow-50 p-1.5 rounded-lg border border-yellow-100 mt-0.5">
                                                        <i class='bx bxs-medal text-yellow-500 text-xl'></i>
                                                    </div>
                                                    <div class="flex-1">
                                                        <p class="font-bold text-gray-800">{{ $logro->titulo }}</p>
                                                        @if($logro->actividad)
                                                            <p class="text-[10px] text-teal-600 font-medium mt-0.5 flex items-center">
                                                                <i class='bx bx-calendar-event mr-1'></i> {{ $logro->actividad->titulo }}
                                                            </p>
                                                        @endif
                                                        <div class="flex flex-wrap gap-2 mt-2 items-center">
                                                            <span class="text-[10px] font-bold px-2 py-0.5 bg-yellow-50 text-yellow-700 border border-yellow-200 rounded">{{ $logro->posicion->nombre ?? 'N/A' }}</span>
                                                            <span class="text-[10px] font-bold px-2 py-0.5 bg-slate-100 text-slate-700 border border-slate-200 rounded" style="border-color: {{ $logro->nivel->color_hex ?? '#e2e8f0' }}">{{ $logro->nivel->nombre ?? 'N/A' }}</span>
                                                            <span class="text-[10px] text-gray-500 flex items-center ml-auto font-medium">
                                                                <i class='bx bx-calendar mr-1 text-gray-400'></i> {{ $logro->fecha_obtencion->format('d/m/Y') }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    @endif
                </div>
                
                <!-- FOOTER DEL MODAL -->
                <div class="bg-white px-6 py-4 border-t border-gray-200 flex justify-end shrink-0">
                    <button @click="open = false" type="button" class="px-5 py-2 bg-gray-100 hover:bg-gray-200 text-gray-800 rounded-lg text-sm font-bold transition-colors shadow-sm">
                        Cerrar panel
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL: LOGROS ESPECÍFICOS DEL ATLETA -->
    <div x-data="{ open: @entangle('modalLogrosAtleta') }" @keydown.escape.window="open = false" x-show="open" class="relative z-[60]" style="display: none;">
        <div class="fixed inset-0 bg-slate-900/10 backdrop-blur-sm transition-opacity"></div>
        <div class="fixed inset-0 z-10 flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <div x-show="open" @click.outside="$wire.modalLogrosAtleta = false" class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-2xl flex flex-col max-h-[85vh]">
                
                <!-- HEADER DEL MODAL -->
                <div class="bg-gradient-to-r from-teal-700 to-teal-800 px-6 py-4 border-b border-teal-900 flex justify-between items-center shrink-0">
                    <div>
                        <h3 class="text-lg font-bold text-white flex items-center">
                            <i class='bx bx-trophy mr-2 text-teal-300'></i> Logros de {{ $atletaSeleccionadoNombre }}
                        </h3>
                        @if($filtroAnio || $filtroNivelRank || $filtroPosicionRank)
                            <p class="text-xs text-teal-200 mt-1 flex items-center gap-2">
                                <i class='bx bx-filter-alt'></i> Filtros aplicados al ranking actual
                            </p>
                        @endif
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="hidden sm:inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-bold text-slate-600 bg-white border border-slate-300 rounded shadow-sm cursor-default">
                            ESC
                        </span>
                        <button @click="open = false" class="text-teal-200 hover:text-white transition-colors bg-teal-800/50 hover:bg-teal-700 p-1 rounded-lg">
                            <i class='bx bx-x text-2xl'></i>
                        </button>
                    </div>
                </div>
                
                <!-- CUERPO DEL MODAL (Lista de Logros) -->
                <div class="px-6 py-6 overflow-y-auto flex-1 bg-slate-50">
                    <ul class="space-y-4">
                        @forelse($this->detallesLogrosAtleta as $logro)
                            <li class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm flex flex-col sm:flex-row gap-4 sm:items-center">
                                <!-- Icono de Medalla y Puntuación -->
                                <div class="flex flex-col items-center justify-center bg-amber-50 border border-amber-200 rounded-lg p-3 shrink-0">
                                    <i class='bx bxs-medal text-amber-500 text-3xl'></i>
                                    <span class="text-[10px] font-black text-amber-700 mt-1">+{{ $logro->posicion->peso_estadistico ?? 0 }} pts</span>
                                </div>
                                
                                <!-- Detalles del Logro -->
                                <div class="flex-1">
                                    <h4 class="font-bold text-gray-800 text-base">{{ $logro->titulo }}</h4>
                                    
                                    @if($logro->actividad)
                                        <a href="{{ route('agenda-deportiva.agenda-anual.calendario', $logro->actividad->agenda_anual_id) }}" wire:navigate class="text-xs text-teal-600 hover:text-teal-800 font-bold mt-0.5 flex items-center transition-colors w-fit group">
                                            <i class='bx bx-calendar-event mr-1 group-hover:scale-110 transition-transform'></i> 
                                            <span class="group-hover:underline">{{ $logro->actividad->titulo }}</span>
                                            <i class='bx bx-link-external ml-1 opacity-0 group-hover:opacity-100 transition-opacity text-[10px]'></i>
                                        </a>
                                    @endif
                                    
                                    <p class="text-[11px] text-gray-500 font-medium mt-1 flex items-center">
                                        <i class='bx bx-user-pin mr-1'></i> Entrenador: 
                                        @if($logro->entrenador)
                                            <span class="ml-1 text-slate-700 font-bold">{{ $logro->entrenador->persona->nombre }} {{ $logro->entrenador->persona->apellido }}</span>
                                            @if($logro->entrenador->trashed()) <span class="text-red-500 ml-1">(Baja)</span> @endif
                                        @else
                                            N/A
                                        @endif
                                    </p>

                                    <div class="flex flex-wrap gap-2 mt-3 items-center">
                                        <span class="text-[10px] font-bold px-2 py-0.5 bg-yellow-50 text-yellow-700 border border-yellow-200 rounded">{{ $logro->posicion->nombre ?? 'N/A' }}</span>
                                        <span class="text-[10px] font-bold px-2 py-0.5 bg-slate-100 text-slate-700 border border-slate-200 rounded" style="border-color: {{ $logro->nivel->color_hex ?? '#e2e8f0' }}">{{ $logro->nivel->nombre ?? 'N/A' }}</span>
                                        <span class="text-[10px] text-gray-500 flex items-center sm:ml-auto font-medium bg-gray-100 px-2 py-0.5 rounded">
                                            <i class='bx bx-calendar mr-1 text-gray-400'></i> {{ $logro->fecha_obtencion->format('d/m/Y') }}
                                        </span>
                                    </div>
                                </div>
                            </li>
                        @empty
                            <div class="text-center py-12">
                                <div class="bg-gray-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-3">
                                    <i class='bx bx-info-circle text-3xl text-gray-400'></i>
                                </div>
                                <p class="text-gray-600 font-medium">No se encontraron logros</p>
                                <p class="text-gray-400 text-sm mt-1">Este atleta no tiene registros bajo los filtros actuales.</p>
                            </div>
                        @endforelse
                    </ul>
                </div>
                
                <!-- FOOTER DEL MODAL -->
                <div class="bg-white px-6 py-4 border-t border-gray-200 flex justify-end shrink-0">
                    <button @click="open = false" type="button" class="px-5 py-2 bg-gray-100 hover:bg-gray-200 text-gray-800 rounded-lg text-sm font-bold transition-colors shadow-sm">
                        Cerrar panel
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- NUEVO MODAL: LOGROS ESPECÍFICOS DEL CLUB -->
    <div x-data="{ open: @entangle('modalLogrosClub') }" @keydown.escape.window="open = false" x-show="open" class="relative z-[60]" style="display: none;">
        <div class="fixed inset-0 bg-slate-900/10 backdrop-blur-sm transition-opacity"></div>
        <div class="fixed inset-0 z-10 flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <div x-show="open" @click.outside="$wire.modalLogrosClub = false" class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-2xl flex flex-col max-h-[85vh]">
                
                <!-- HEADER DEL MODAL -->
                <div class="bg-gradient-to-r from-indigo-700 to-indigo-800 px-6 py-4 border-b border-indigo-900 flex justify-between items-center shrink-0">
                    <div>
                        <h3 class="text-lg font-bold text-white flex items-center">
                            <i class='bx bx-shield-quarter mr-2 text-indigo-300'></i> Éxitos Institucionales: {{ $clubSeleccionadoNombre }}
                        </h3>
                        @if($filtroAnio || $filtroNivelRank || $filtroPosicionRank)
                            <p class="text-xs text-indigo-200 mt-1 flex items-center gap-2">
                                <i class='bx bx-filter-alt'></i> Filtros aplicados al ranking actual
                            </p>
                        @endif
                    </div>
                    <div class="flex items-center gap-3">
                        <button @click="open = false" class="text-indigo-200 hover:text-white transition-colors bg-indigo-800/50 hover:bg-indigo-700 p-1 rounded-lg">
                            <i class='bx bx-x text-2xl'></i>
                        </button>
                    </div>
                </div>
                
                <!-- CUERPO DEL MODAL (Lista de Logros) -->
                <div class="px-6 py-6 overflow-y-auto flex-1 bg-slate-50">
                    <ul class="space-y-4">
                        @forelse($this->detallesLogrosClub as $logro)
                            <li class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm flex flex-col sm:flex-row gap-4 sm:items-center">
                                <!-- Icono de Medalla y Puntuación -->
                                <div class="flex flex-col items-center justify-center bg-amber-50 border border-amber-200 rounded-lg p-3 shrink-0">
                                    <i class='bx bxs-medal text-amber-500 text-3xl'></i>
                                    <span class="text-[10px] font-black text-amber-700 mt-1">+{{ $logro->posicion->peso_estadistico ?? 0 }} pts</span>
                                </div>
                                
                                <!-- Detalles del Logro -->
                                <div class="flex-1">
                                    <h4 class="font-bold text-gray-800 text-base">{{ $logro->titulo }}</h4>
                                    
                                    @if($logro->actividad)
                                        <p class="text-[11px] text-teal-600 font-bold mt-0.5 flex items-center">
                                            <i class='bx bx-calendar-event mr-1'></i> {{ $logro->actividad->titulo }}
                                        </p>
                                    @endif

                                    <div class="flex flex-wrap gap-2 mt-3 items-center">
                                        <span class="text-[10px] font-bold px-2 py-0.5 bg-yellow-50 text-yellow-700 border border-yellow-200 rounded">{{ $logro->posicion->nombre ?? 'N/A' }}</span>
                                        <span class="text-[10px] font-bold px-2 py-0.5 bg-slate-100 text-slate-700 border border-slate-200 rounded" style="border-color: {{ $logro->nivel->color_hex ?? '#e2e8f0' }}">{{ $logro->nivel->nombre ?? 'N/A' }}</span>
                                        <span class="text-[10px] text-gray-500 flex items-center sm:ml-auto font-medium bg-gray-100 px-2 py-0.5 rounded">
                                            <i class='bx bx-calendar mr-1 text-gray-400'></i> {{ $logro->fecha_obtencion->format('d/m/Y') }}
                                        </span>
                                    </div>
                                </div>
                            </li>
                        @empty
                            <div class="text-center py-12">
                                <div class="bg-gray-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-3">
                                    <i class='bx bx-info-circle text-3xl text-gray-400'></i>
                                </div>
                                <p class="text-gray-600 font-medium">No se encontraron logros de club</p>
                                <p class="text-gray-400 text-sm mt-1">Este club no tiene registros bajo los filtros actuales.</p>
                            </div>
                        @endforelse
                    </ul>
                </div>
                
                <div class="bg-white px-6 py-4 border-t border-gray-200 flex justify-end shrink-0">
                    <button @click="open = false" type="button" class="px-5 py-2 bg-gray-100 hover:bg-gray-200 text-gray-800 rounded-lg text-sm font-bold transition-colors shadow-sm">
                        Cerrar panel
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL DE AYUDA DE RANKING -->
    <div x-show="open" @keydown.escape.window="open = false"
         class="relative z-[70]" 
         aria-labelledby="modal-title" role="dialog" aria-modal="true" 
         style="display: none;">
        
        <div x-show="open" 
             x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" 
             x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" 
             @click="open = false"
             class="fixed inset-0 bg-slate-900/10 backdrop-blur-sm transition-opacity"></div>

        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                
                <div x-show="open" 
                     x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                     x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                     class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-2xl border border-gray-100">
                    
                    <div class="bg-white px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                        <div class="flex items-center gap-3">
                            <div class="bg-teal-100 p-2 rounded-lg">
                                <i class='bx bx-bar-chart-alt-2 text-2xl text-teal-600'></i>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900">Guía de Puntuación y Ranking</h3>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="hidden sm:inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-bold text-slate-400 bg-white border border-slate-300 rounded shadow-sm cursor-default">
                                ESC
                            </span>
                            <button @click="open = false" class="text-gray-400 hover:text-gray-600 transition-colors">
                                <i class='bx bx-x text-3xl'></i>
                            </button>
                        </div>
                    </div>

                    <div class="bg-white px-6 py-6 max-h-[70vh] overflow-y-auto">
                        <div class="space-y-6">
                            <section>
                                <h4 class="font-bold text-slate-800 flex items-center gap-2 mb-2">
                                    <i class='bx bx-math text-teal-500'></i> Lógica General
                                </h4>
                                <p class="text-sm text-gray-600 leading-relaxed">
                                    Esta tabla genera posiciones de manera dinámica basándose en la sumatoria matemática del <strong>Peso Estadístico</strong> de cada logro obtenido. No requiere de manipulación manual.
                                </p>
                            </section>

                            <section class="bg-slate-50 p-4 rounded-xl border border-slate-100">
                                <h4 class="font-bold text-slate-800 mb-3">Clasificación por Categoría</h4>
                                <div class="grid gap-3">
                                    <div class="flex gap-3">
                                        <div class="shrink-0"><span class="px-2 py-1 text-[10px] font-bold rounded-md bg-teal-100 text-teal-800 uppercase">Top Atletas</span></div>
                                        <p class="text-xs text-gray-600">Suma los puntos de todas las medallas y reconocimientos que un atleta ha ganado a lo largo de su carrera en la institución.</p>
                                    </div>
                                    <div class="flex gap-3">
                                        <div class="shrink-0"><span class="px-2 py-1 text-[10px] font-bold rounded-md bg-blue-100 text-blue-800 uppercase">Entrenadores</span></div>
                                        <p class="text-xs text-gray-600">Suma los puntos de todas las medallas ganadas por los atletas <strong>únicamente</strong> mientras estaban bajo la tutela técnica de dicho entrenador en la fecha de la competencia.</p>
                                    </div>
                                </div>
                            </section>

                            <div class="flex gap-3 p-3 bg-indigo-50 border border-indigo-100 rounded-lg">
                                <i class='bx bx-filter-alt text-xl text-indigo-600'></i>
                                <p class="text-xs text-indigo-800 leading-tight">
                                    <strong>Filtros Reactivos:</strong> Utiliza los selectores superiores para filtrar por Año, Nivel o Posición. Los puntajes se recalcularán automáticamente para revelar quién es el líder bajo condiciones específicas (Ej: Mejor Atleta Nacional 2026).
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-gray-50 px-6 py-4 flex justify-end border-t border-gray-100">
                        <button @click="open = false" type="button" class="px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white text-sm font-bold rounded-lg transition-colors shadow-sm">
                            Entendido
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>

</div>
