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
                <a href="{{ route('personas.atletas.index') }}" wire:navigate class="text-white text-sm font-extrabold hover:underline flex items-center transition-colors duration-300">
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
                <a href="{{ route('personas.entrenadores.index') }}" wire:navigate class="text-white text-sm font-extrabold hover:underline flex items-center transition-colors duration-300">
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
                <a href="{{ route('personas.trabajadores.index') }}" wire:navigate class="text-white text-sm font-extrabold hover:underline flex items-center transition-colors duration-300">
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
                <a href="{{ route('actividades.disciplinas.index')}}" class="text-white text-sm font-extrabold hover:underline flex items-center transition-colors duration-300">
                    Ver catálogo <i class='bx bx-right-arrow-alt ml-1'></i>
                </a>
            </div>
        </div>

    </div>

     {{-- ==========================================
         CARRUSEL DE ANUNCIOS
         ========================================== --}}
    @if($anunciosActivos->count() > 0)
        <div x-data="{ 
                mostrarCarrusel: true, 
                activo: 0, 
                total: {{ $anunciosActivos->count() }}, 
                temporizador: null 
             }"
             x-show="mostrarCarrusel"
             x-init="if(total > 1) { temporizador = setInterval(() => { activo = (activo + 1) % total }, 10000) }"
             @mouseenter="clearInterval(temporizador)"
             @mouseleave="if(total > 1) { temporizador = setInterval(() => { activo = (activo + 1) % total }, 10000) }"
             class="mb-8 w-full h-[350px] sm:h-[400px] relative rounded-3xl overflow-hidden shadow-2xl group">
             
            <button @click="mostrarCarrusel = false" class="absolute top-4 right-4 z-50 bg-black/20 hover:bg-black/50 text-white rounded-full p-2 backdrop-blur-md transition-colors" title="Ocultar anuncios">
                <i class='bx bx-x text-2xl'></i>
            </button>

            @foreach($anunciosActivos as $index => $anuncio)
                <div x-show="activo === {{ $index }}"
                     x-transition:enter="transition ease-out duration-1000 transform"
                     x-transition:enter-start="opacity-0 scale-105"
                     x-transition:enter-end="opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-700 absolute inset-0"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="absolute inset-0 w-full h-full text-white">

                    @if($anuncio->ruta_imagen)
                        <img src="{{ Storage::url($anuncio->ruta_imagen) }}" alt="Fondo del anuncio" class="absolute inset-0 w-full h-full object-cover z-0">
                        <div class="absolute inset-0 bg-black/60 z-0"></div>
                    @else
                        @php
                            $colorFondo = match($anuncio->tipo) {
                                'info' => 'bg-gradient-to-br from-blue-700 to-blue-900',
                                'advertencia' => 'bg-gradient-to-br from-amber-500 to-orange-700',
                                'exito' => 'bg-gradient-to-br from-emerald-600 to-teal-900',
                                default => 'bg-gray-800'
                            };
                        @endphp
                        <div class="absolute inset-0 {{ $colorFondo }} z-0"></div>
                        <div class="absolute inset-0 bg-black/10 z-0 bg-[radial-gradient(#fff_1px,transparent_1px)] [background-size:20px_20px] opacity-20"></div>
                    @endif

                    <div class="relative z-10 w-full h-full flex flex-col items-center justify-center p-6 text-center sm:px-16">
                        
                        <div class="mb-4 transform transition-all duration-700 delay-100" x-show="activo === {{ $index }}" x-transition:enter-start="-translate-y-4 opacity-0" x-transition:enter-end="translate-y-0 opacity-100">
                            @if($anuncio->tipo === 'info')
                                <span class="bg-blue-500/80 backdrop-blur-md px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-widest border border-blue-400/50 shadow-lg">
                                    <i class='bx bx-info-circle mr-1'></i> Información
                                </span>
                            @elseif($anuncio->tipo === 'advertencia')
                                <span class="bg-amber-500/80 backdrop-blur-md px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-widest border border-amber-400/50 shadow-lg">
                                    <i class='bx bx-error mr-1'></i> Advertencia
                                </span>
                            @elseif($anuncio->tipo === 'exito')
                                <span class="bg-emerald-500/80 backdrop-blur-md px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-widest border border-emerald-400/50 shadow-lg">
                                    <i class='bx bx-check-shield mr-1'></i> Éxito
                                </span>
                            @endif
                        </div>

                        <h3 class="text-3xl sm:text-5xl font-extrabold mb-4 drop-shadow-xl max-w-4xl line-clamp-2 transform transition-all duration-700 delay-200" x-show="activo === {{ $index }}" x-transition:enter-start="translate-y-4 opacity-0" x-transition:enter-end="translate-y-0 opacity-100">
                            {{ $anuncio->titulo }}
                        </h3>
                        
                        <p class="text-sm sm:text-lg font-medium max-w-3xl drop-shadow-md line-clamp-3 text-gray-200 mb-8 transform transition-all duration-700 delay-300" x-show="activo === {{ $index }}" x-transition:enter-start="translate-y-4 opacity-0" x-transition:enter-end="translate-y-0 opacity-100">
                            {{ $anuncio->descripcion }}
                        </p>

                        @if($anuncio->url_accion)
                            <div class="transform transition-all duration-700 delay-500" x-show="activo === {{ $index }}" x-transition:enter-start="scale-95 opacity-0" x-transition:enter-end="scale-100 opacity-100">
                                <a href="{{ $anuncio->url_accion }}" target="_blank" class="bg-white text-gray-900 hover:bg-gray-100 px-8 py-3 rounded-xl font-bold transition-transform duration-300 hover:scale-105 shadow-xl flex items-center">
                                    Conocer más detalles <i class='bx bx-right-arrow-alt ml-2 text-2xl'></i>
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach

            <div x-show="total > 1" class="absolute bottom-5 left-0 right-0 z-30 flex justify-center space-x-3">
                @foreach($anunciosActivos as $index => $anuncio)
                    <button @click="activo = {{ $index }}; clearInterval(temporizador); temporizador = setInterval(() => { activo = (activo + 1) % total }, 5000)"
                            class="w-2.5 h-2.5 rounded-full transition-all duration-300 shadow-sm"
                            :class="activo === {{ $index }} ? 'bg-white scale-150' : 'bg-white/40 hover:bg-white/70'">
                    </button>
                @endforeach
            </div>

            <button x-show="total > 1" @click="activo = (activo === 0) ? total - 1 : activo - 1; clearInterval(temporizador); temporizador = setInterval(() => { activo = (activo + 1) % total }, 5000)" 
                    class="absolute left-4 top-1/2 -translate-y-1/2 z-30 bg-black/20 hover:bg-black/40 text-white rounded-full p-2 backdrop-blur-md transition-all hidden sm:block opacity-0 group-hover:opacity-100">
                <i class='bx bx-chevron-left text-4xl'></i>
            </button>
            
            <button x-show="total > 1" @click="activo = (activo + 1) % total; clearInterval(temporizador); temporizador = setInterval(() => { activo = (activo + 1) % total }, 5000)" 
                    class="absolute right-4 top-1/2 -translate-y-1/2 z-30 bg-black/20 hover:bg-black/40 text-white rounded-full p-2 backdrop-blur-md transition-all hidden sm:block opacity-0 group-hover:opacity-100">
                <i class='bx bx-chevron-right text-4xl'></i>
            </button>
        </div>
    @endif

    {{-- ==========================================
         PRÓXIMOS EVENTOS DEPORTIVOS
         ========================================== --}}
    <div class="mb-8">
        <div class="flex items-center justify-between mb-5 px-1">
            <h3 class="text-xl font-bold text-slate-800 flex items-center gap-2">
                <i class='bx bx-calendar-star text-blue-600'></i> Próximos Eventos Deportivos
            </h3>
            <a href="{{ route('agenda-deportiva.agenda-anual.index') }}" wire:navigate class="text-sm text-blue-600 hover:text-blue-800 font-semibold flex items-center gap-1 transition-colors">
                Ver Agendas <i class='bx bx-right-arrow-alt'></i>
            </a>
        </div>

        @if($proximasActividades->isEmpty())
            <div class="bg-gray-50 border-2 border-dashed border-gray-200 rounded-2xl p-8 text-center">
                <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center mx-auto mb-3 shadow-sm">
                    <i class='bx bx-calendar-x text-4xl text-gray-300'></i>
                </div>
                <h4 class="text-lg font-bold text-gray-700">No hay eventos próximos</h4>
                <p class="text-sm text-gray-500 mt-1">Actualmente no hay actividades planificadas para los próximos días.</p>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-4">
                @foreach($proximasActividades as $actividad)
                    <div class="bg-white border {{ $actividad->padre ? 'border-sky-100 hover:border-sky-300' : 'border-gray-200 hover:border-blue-300' }} rounded-2xl p-4 shadow-sm hover:shadow-md transition-all relative overflow-hidden flex flex-col h-full group cursor-default">
                        
                        <!-- Línea decorativa superior -->
                        <div class="absolute top-0 left-0 w-full h-1 {{ $actividad->padre ? 'bg-sky-400' : 'bg-blue-600' }}"></div>

                        <div class="flex items-start justify-between mb-3 mt-1">
                            <!-- Cajita de Fecha -->
                            <div class="bg-gray-50 border border-gray-100 rounded-lg px-3 py-1.5 text-center shadow-inner">
                                <span class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest leading-none mb-1">
                                    {{ $actividad->fecha_inicio->translatedFormat('M') }}
                                </span>
                                <span class="block text-2xl font-black {{ $actividad->padre ? 'text-sky-600' : 'text-blue-600' }} leading-none">
                                    {{ $actividad->fecha_inicio->format('d') }}
                                </span>
                            </div>
                            
                            <!-- Nomenclatura -->
                            @if($actividad->nomenclatura)
                                <span class="text-[9px] font-bold uppercase tracking-wider px-2 py-1 rounded border shadow-sm"
                                      style="background-color: {{ $actividad->nomenclatura->color_hex }}15; border-color: {{ $actividad->nomenclatura->color_hex }}40; color: {{ $actividad->nomenclatura->color_hex }};">
                                    {{ $actividad->nomenclatura->codigo }}
                                </span>
                            @endif
                        </div>

                        <!-- Contenido -->
                        <div class="flex-grow mb-2">
                            @if($actividad->padre)
                                <p class="text-[10px] font-bold text-sky-500 uppercase flex items-center gap-1 mb-1 tracking-wider">
                                    <i class='bx bx-subdirectory-right text-sm'></i> Fase
                                </p>
                            @else
                                <p class="text-[10px] font-bold text-blue-500 uppercase flex items-center gap-1 mb-1 tracking-wider">
                                    <i class='bx bx-star text-sm'></i> Evento
                                </p>
                            @endif
                            <h4 class="font-bold text-gray-800 text-sm leading-tight line-clamp-2 group-hover:text-blue-700 transition-colors" title="{{ $actividad->titulo }}">
                                {{ $actividad->titulo }}
                            </h4>
                        </div>

                        <!-- Pie de la tarjeta -->
                        <div class="mt-auto pt-3 border-t border-gray-100 flex items-center justify-between">
                            <span class="text-[11px] font-semibold text-gray-500 flex items-center gap-1">
                                <i class='bx bx-time text-gray-400'></i> 
                                @if($actividad->fecha_inicio->isToday())
                                    <span class="text-emerald-600">¡Hoy!</span>
                                @else
                                    Falta {{ \Carbon\Carbon::today()->diffInDays($actividad->fecha_inicio) }} días
                                @endif
                            </span>
                            
                            <!-- ETIQUETA DE AGENDA A LA DERECHA -->
                            <span class="text-[10px] font-bold text-slate-400 bg-slate-50 px-2 py-0.5 rounded uppercase tracking-wider flex items-center gap-1 border border-slate-100">
                                <i class='bx bx-folder-open'></i> Plan {{ $actividad->agendaAnual->anio }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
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
                <div class="px-4 sm:px-6 py-4 sm:py-5 border-b border-gray-100 flex items-center justify-between bg-white">
                    <h3 class="text-lg font-bold text-gray-800">Últimos Atletas Inscritos</h3>
                    <div class="p-1.5 sm:p-1 rounded-full bg-blue-50 text-blue-600 transition-colors duration-300" :class="temas[tema].bg + ' bg-opacity-10 ' + temas[tema].text">
                        <i class='bx bx-time text-xl'></i>
                    </div>
                </div>
                
                <div class="overflow-x-auto flex-1">
                    
                    {{-- VISTA MÓVIL: Tarjetas (Solo visible en pantallas pequeñas) --}}
                    <div class="block sm:hidden divide-y divide-gray-100">
                        @forelse($ultimosAtletas as $atleta)
                            <div class="p-4 hover:bg-gray-50/50 transition-colors">
                                <div class="flex items-center mb-3">
                                    @if($atleta->persona->foto_perfil)
                                        <img class="h-10 w-10 rounded-full object-cover mr-3 border border-gray-200 shadow-sm" src="{{ asset('storage/' . $atleta->persona->foto_perfil) }}" alt="">
                                    @else
                                        <div class="h-10 w-10 rounded-full bg-gray-50 flex items-center justify-center mr-3 border border-gray-200 text-gray-400 shadow-sm">
                                            <i class='bx bx-user text-lg'></i>
                                        </div>
                                    @endif
                                    <div>
                                        <div class="font-bold text-gray-800 text-sm leading-tight">{{ $atleta->persona->nombre }} {{ $atleta->persona->apellido }}</div>
                                        <div class="text-[11px] text-gray-500 mt-0.5 font-medium flex items-center gap-1">
                                            <i class='bx bx-id-card'></i> CI: {{ $atleta->persona->cedula ?? 'N/A' }}
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="flex items-center justify-between mt-2 pt-2 border-t border-gray-50">
                                    <div>
                                        @if($atleta->disciplinas->count() > 0)
                                            <span class="inline-flex items-center px-2 py-1 rounded text-[10px] font-bold bg-gray-100 text-gray-700 border border-gray-200 uppercase tracking-wider">
                                                {{ $atleta->disciplinas->first()->nombre_disciplina }}
                                            </span>
                                        @else
                                            <span class="text-gray-400 italic text-[10px] bg-gray-50 px-2 py-1 rounded border border-gray-100">Sin disciplina</span>
                                        @endif
                                    </div>
                                    <div class="text-[10px] font-semibold text-gray-400 flex items-center gap-1 uppercase tracking-wider">
                                        <i class='bx bx-time-five text-sm'></i> {{ $atleta->created_at->diffForHumans() }}
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="p-8 text-center text-gray-500 italic">
                                <i class='bx bx-ghost text-4xl text-gray-300 mb-2'></i><br>
                                <span class="text-sm font-medium">No hay atletas registrados aún.</span>
                            </div>
                        @endforelse
                    </div>

                    {{-- VISTA ESCRITORIO: Tabla (Oculta en móviles, visible desde tablets en adelante) --}}
                    <table class="hidden sm:table w-full text-sm text-left text-gray-600">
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
                                    <td class="px-6 py-3 whitespace-nowrap text-xs font-medium text-gray-500 flex items-center gap-1.5 mt-2">
                                        <i class='bx bx-time text-gray-400'></i> {{ $atleta->created_at->diffForHumans() }}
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
