<div class="max-w-7xl mx-auto">
    {{-- AVISO CRÍTICO DE SEGURIDAD --}}
    @if($faltaSeguridad)
        <div class="mb-8 bg-amber-50 border-l-4 border-amber-500 rounded-r-xl p-5 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between animate-pulse">
            <div class="flex items-start sm:items-center mb-4 sm:mb-0">
                <i class='bx bx-error-triangle text-amber-500 text-3xl mr-4'></i>
                <div>
                    <h3 class="text-sm font-bold text-amber-900 uppercase tracking-wider">Acción Requerida: Preguntas de Seguridad</h3>
                    <p class="text-sm text-amber-800 mt-1">
                        Aún no has configurado tus preguntas de recuperación. Esto es vital para no perder acceso a tu cuenta.
                    </p>
                </div>
            </div>
            <a href="{{ route('ajustes.preguntas') }}" wire:navigate class="shrink-0 bg-amber-500 hover:bg-amber-600 text-white px-5 py-2 rounded-lg text-sm font-bold transition flex items-center justify-center shadow-sm">
                <i class='bx bx-shield-plus mr-2'></i> Configurar Ahora
            </a>
        </div>
    @endif

    {{-- CABECERA DE BIENVENIDA --}}
    <div class="mb-8 flex flex-col md:flex-row md:items-end justify-between">
        <div>
            <h2 class="text-3xl font-bold text-slate-800">Bienvenido, {{ Auth::user()->persona->nombre }} {{ Auth::user()->persona->apellido }}</h2>
            <p class="text-sm text-gray-500 mt-1">Este es el resumen general de tu gestión en IMDEBRUZ.</p>
        </div>
        <div class="mt-4 md:mt-0 text-sm font-medium text-gray-500 flex items-center">
            <i class='bx bx-calendar mr-2'></i> {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
        </div>
    </div>

    {{-- TARJETAS DE INDICADORES (KPIs) --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        
        {{-- Atletas (Pastel Azul) --}}
        <div class="bg-blue-400 rounded-2xl shadow-sm border border-blue-400 p-6 relative overflow-hidden group hover:border-blue-500 transition-colors">
            <div class="absolute -right-4 -top-4 text-gray-100 opacity-15 transition-transform group-hover:scale-110">
                <i class='bx bx-run text-9xl'></i>
            </div>
            <div class="flex items-center justify-between relative z-10">
                <div>
                    <p class="text-sm font-bold text-gray-100 uppercase tracking-wider">Atletas</p>
                    <h3 class="text-4xl font-black text-gray-100 mt-1">{{ $totalAtletas }}</h3>
                </div>
                <div class="h-14 w-14 rounded-full flex items-center justify-center shadow-inner transition-colors duration-300 bg-gray-900 bg-opacity-10 text-white">
                    <i class='bx bx-run text-3xl'></i>
                </div>
            </div>
            <div class="mt-4 relative z-10">
                <a href="{{ route('personas.atletas.index') }}" wire:navigate class="text-sm font-medium hover:underline flex items-center transition-colors duration-300">
                    Ver todos <i class='bx bx-right-arrow-alt ml-1'></i>
                </a>
            </div>
        </div>

        {{-- Entrenadores (Pastel Verde) --}}
        <div class="bg-emerald-400 rounded-2xl shadow-sm border border-emerald-400 p-6 relative overflow-hidden group hover:border-emerald-500 transition-colors">
            <div class="absolute -right-4 -top-4 text-gray-100 opacity-15 transition-transform group-hover:scale-110">
                <i class='bx bx-medal text-9xl'></i>
            </div>
            <div class="flex items-center justify-between relative z-10">
                <div>
                    <p class="text-sm font-bold text-gray-100 uppercase tracking-wider">Entrenadores</p>
                    <h3 class="text-4xl font-black text-gray-100 mt-1">{{ $totalEntrenadores }}</h3>
                </div>
                <div class="h-14 w-14 rounded-full flex items-center justify-center shadow-inner transition-colors duration-300 bg-gray-900 bg-opacity-10 text-white">
                    <i class='bx bx-medal text-3xl'></i>
                </div>
            </div>
            <div class="mt-4 relative z-10">
                <a href="{{ route('personas.entrenadores.index') }}" wire:navigate class="text-sm font-medium hover:underline flex items-center transition-colors duration-300">
                    Ver todos <i class='bx bx-right-arrow-alt ml-1'></i>
                </a>
            </div>
        </div>

        {{-- Trabajadores (Pastel Morado) --}}
        <div class="bg-purple-400 rounded-2xl shadow-sm border border-purple-400 p-6 relative overflow-hidden group hover:border-purple-500 transition-colors">
            <div class="absolute -right-4 -top-4 text-gray-100 opacity-15 transition-transform group-hover:scale-110">
                <i class='bx bx-briefcase-alt text-9xl'></i>
            </div>
            <div class="flex items-center justify-between relative z-10">
                <div>
                    <p class="text-sm font-bold text-gray-100 uppercase tracking-wider">Trabajadores</p>
                    <h3 class="text-4xl font-black text-gray-100 mt-1">{{ $totalTrabajadores }}</h3>
                </div>
                <div class="h-14 w-14 rounded-full flex items-center justify-center shadow-inner transition-colors duration-300 bg-gray-900 bg-opacity-10 text-white">
                    <i class='bx bx-briefcase-alt text-3xl'></i>
                </div>
            </div>
            <div class="mt-4 relative z-10">
                <a href="{{ route('personas.trabajadores.index') }}" wire:navigate class="text-sm font-medium hover:underline flex items-center transition-colors duration-300">
                    Ver todos <i class='bx bx-right-arrow-alt ml-1'></i>
                </a>
            </div>
        </div>

        {{-- Disciplinas (Pastel Naranja) --}}
        <div class="bg-orange-400 rounded-2xl shadow-sm border border-orange-400 p-6 relative overflow-hidden group hover:border-orange-500 transition-colors">
            <div class="absolute -right-4 -top-4 text-gray-100 opacity-15 transition-transform group-hover:scale-110">
                <i class='bx bx-football text-9xl'></i>
            </div>
            <div class="flex items-center justify-between relative z-10">
                <div>
                    <p class="text-sm font-bold text-gray-100 uppercase tracking-wider">Disciplinas</p>
                    <h3 class="text-4xl font-black text-gray-100 mt-1">{{ $totalDisciplinas }}</h3>
                </div>
                <div class="h-14 w-14 rounded-full flex items-center justify-center shadow-inner transition-colors duration-300 bg-gray-900 bg-opacity-10 text-white">
                    <i class='bx bx-football text-3xl'></i>
                </div>
            </div>
            <div class="mt-4 relative z-10">
                <a href="{{ route('actividades.disciplinas.index')}}" class="text-sm font-medium hover:underline flex items-center transition-colors duration-300">
                    Ver catálogo <i class='bx bx-right-arrow-alt ml-1'></i>
                </a>
            </div>
        </div>

    </div>

    {{-- SECCIÓN INFERIOR: ACCESOS DIRECTOS Y TABLA DE RECIENTES --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        {{-- Panel de Acciones Rápidas --}}
        <div class="col-span-1">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 h-full">
                <h3 class="text-lg font-bold text-gray-800 border-b border-gray-100 pb-3 mb-4">Acciones Rápidas</h3>
                
                <div class="space-y-3">
                    <a href="{{ route('personas.atletas.create') }}" wire:navigate class="block w-full text-left px-4 py-3 bg-gray-50 hover:bg-gray-100 border border-gray-200 rounded-xl font-medium text-gray-700 transition flex items-center">
                        <div class="h-8 w-8 rounded bg-white border border-gray-200 flex items-center justify-center mr-3 shadow-sm transition-colors duration-300" :class="temas[tema].text">
                            <i class='bx bx-plus text-xl'></i>
                        </div>
                        Registrar Nuevo Atleta
                    </a>

                    <a href="{{ route('personas.entrenadores.create') }}" wire:navigate class="block w-full text-left px-4 py-3 bg-gray-50 hover:bg-gray-100 border border-gray-200 rounded-xl font-medium text-gray-700 transition flex items-center">
                        <div class="h-8 w-8 rounded bg-white border border-gray-200 flex items-center justify-center mr-3 shadow-sm transition-colors duration-300" :class="temas[tema].text">
                            <i class='bx bx-user-plus text-xl'></i>
                        </div>
                        Registrar Entrenador
                    </a>

                    <a href="{{ route('ajustes.perfil') }}" wire:navigate class="block w-full text-left px-4 py-3 bg-gray-50 hover:bg-gray-100 border border-gray-200 rounded-xl font-medium text-gray-700 transition flex items-center">
                        <div class="h-8 w-8 rounded bg-white border border-gray-200 flex items-center justify-center mr-3 shadow-sm transition-colors duration-300" :class="temas[tema].text">
                            <i class='bx bx-cog text-xl'></i>
                        </div>
                        Configurar mi Perfil
                    </a>
                </div>
            </div>
        </div>

        {{-- Tabla de Atletas Recientes --}}
        <div class="col-span-1 lg:col-span-2">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden h-full flex flex-col">
                <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between">
                    <h3 class="text-lg font-bold text-gray-800">Últimos Atletas Inscritos</h3>
                    <div class="p-1 rounded-full bg-blue-50 text-blue-600 transition-colors duration-300" :class="temas[tema].bg + ' bg-opacity-10 ' + temas[tema].text">
                        <i class='bx bx-time text-xl'></i>
                    </div>
                </div>
                
                <div class="overflow-x-auto flex-1">
                    <table class="w-full text-sm text-left text-gray-600">
                        <thead class="text-xs text-gray-500 uppercase bg-gray-50/50">
                            <tr>
                                <th scope="col" class="px-6 py-3 font-bold tracking-wider">Atleta</th>
                                <th scope="col" class="px-6 py-3 font-bold tracking-wider">Disciplina</th>
                                <th scope="col" class="px-6 py-3 font-bold tracking-wider">Registro</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($ultimosAtletas as $atleta)
                                <tr class="hover:bg-gray-50/50 transition">
                                    <td class="px-6 py-3">
                                        <div class="flex items-center">
                                            @if($atleta->persona->foto_perfil)
                                                <img class="h-8 w-8 rounded-full object-cover mr-3 border border-gray-200" src="{{ asset('storage/' . $atleta->persona->foto_perfil) }}" alt="">
                                            @else
                                                <div class="h-8 w-8 rounded-full bg-gray-100 flex items-center justify-center mr-3 border border-gray-200 text-gray-400">
                                                    <i class='bx bx-user'></i>
                                                </div>
                                            @endif
                                            <div>
                                                <div class="font-bold text-gray-800">{{ $atleta->persona->nombre }} {{ $atleta->persona->apellido }}</div>
                                                <div class="text-[11px] text-gray-500">CI: {{ $atleta->persona->cedula ?? 'N/A' }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-3">
                                        @if($atleta->disciplinas->count() > 0)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold bg-gray-100 text-gray-700 border border-gray-200 uppercase tracking-wider">
                                                {{ $atleta->disciplinas->first()->nombre_disciplina }}
                                            </span>
                                        @else
                                            <span class="text-gray-400 italic text-xs">-</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-3 whitespace-nowrap text-xs font-medium text-gray-500">
                                        {{ $atleta->created_at->diffForHumans() }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-8 text-center text-gray-500 italic">
                                        <i class='bx bx-ghost text-4xl text-gray-300 mb-2'></i><br>
                                        No hay atletas registrados aún.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>
