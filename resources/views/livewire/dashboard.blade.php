<div class="max-w-7xl mx-auto">
    <style>
        /* Ocultar barra de desplazamiento manteniendo funcionalidad */
        .hide-scrollbar::-webkit-scrollbar { display: none; }
        .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

        /* ==========================================
           ESTILOS PERSONALIZADOS PARA LA GUÍA INTERACTIVA (Driver.js)
           ========================================== */
        
        /* Contenedor principal de la tarjeta */
        .driver-popover {
            border-radius: 1.25rem !important;
            border: 1px solid #f3f4f6 !important;
            box-shadow: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1) !important;
            padding: 1rem !important; /* Un poco más de aire por dentro */
            min-width: 300px !important; /* <--- Hacemos la carta más ancha */
            max-width: 330px !important;
        }

        /* Contenedor del pie (donde están los botones y el texto de progreso) */
        .driver-popover-footer {
            margin-top: 1rem !important;
        }

        /* Contenedor específico de los botones (Atrás y Siguiente) */
        .driver-popover-navigation-btns {
            display: flex !important;
            gap: 0.5rem !important; /* <--- Separación perfecta entre ambos botones */
            align-items: center !important;
        }

        /* Botón de Siguiente y Entendido (Primario) */
        .driver-popover-next-btn {
            margin: 0 !important; /* Limpiamos los márgenes por defecto de la librería */
            background-color: #2563eb !important; /* bg-blue-600 */
            color: #ffffff !important;
            border: none !important;
            border-radius: 0.5rem !important;
            padding: 0.5rem 1rem !important;
            font-weight: 600 !important;
            font-size: 0.875rem !important;
            transition: all 0.2s ease-in-out !important;
            text-shadow: none !important;
            flex: 1 !important; /* Hace que el botón tome buen espacio */
            text-align: center !important;
        }
        
        .driver-popover-next-btn:hover {
            background-color: #1d4ed8 !important; /* hover:bg-blue-700 */
            transform: translateY(-2px) !important;
            box-shadow: 0 4px 6px -1px rgb(59 130 246 / 0.5) !important;
        }

        /* Botón de Atrás (Secundario) */
        .driver-popover-prev-btn {
            margin: 0 !important; /* Limpiamos márgenes */
            background-color: #f9fafb !important; /* bg-gray-50 */
            color: #4b5563 !important; /* text-gray-600 */
            border: 1px solid #e5e7eb !important; /* border-gray-200 */
            border-radius: 0.5rem !important;
            padding: 0.5rem 1rem !important;
            font-weight: 600 !important;
            font-size: 0.875rem !important;
            transition: all 0.2s ease-in-out !important;
            text-shadow: none !important;
        }
        
        .driver-popover-prev-btn:hover {
            background-color: #f3f4f6 !important; /* hover:bg-gray-100 */
            color: #1f2937 !important; /* text-gray-800 */
            transform: translateY(-2px) !important;
        }

        /* Texto indicador de progreso (Paso 1 de 5) */
        .driver-popover-progress-text {
            color: #9ca3af !important;
            font-weight: 700 !important;
            font-size: 0.75rem !important;
            letter-spacing: 0.05em !important;
            text-transform: uppercase !important;
            margin-right: 0.5rem !important;
        }
    </style>
{{-- ==========================================
         BANDA CORREDIZA DE FRASES (ALPINE.JS)
         ========================================== --}}
    @if($frases->isNotEmpty())
        <div x-data="{ 
                position: 0,
                speed: 1, /* Ajusta este número para cambiar la velocidad (ej: 0.5 o 1.5) */
                contentWidth: 0,
                animating: true,
                start() {
                    this.$nextTick(() => {
                        // Calcula el ancho exacto del primer bloque
                        this.contentWidth = this.$refs.content.offsetWidth;
                        this.animate();
                    });
                },
                animate() {
                    if (this.animating) {
                        this.position -= this.speed;
                        // Si ya se desplazó todo el ancho del primer bloque, reinicia a 0
                        if (Math.abs(this.position) >= this.contentWidth) {
                            this.position = 0;
                        }
                    }
                    requestAnimationFrame(() => this.animate());
                }
             }" 
             x-init="start()"
             @mouseenter="animating = false"
             @mouseleave="animating = true"
             @touchstart="animating = false"
             @touchend="animating = true"
             @touchcancel="animating = true"
             class="relative flex overflow-hidden mb-2 w-full select-none"
             style="-webkit-touch-callout: none;">
            
            <!-- Contenedor que se desplaza -->
            <div class="flex whitespace-nowrap will-change-transform" :style="`transform: translateX(${position}px)`">
                
                <!-- Primer bloque (Original) -->
                <div x-ref="content" class="flex items-center gap-12 px-6 py-2.5">
                    @foreach($frases as $frase)
                        <span wire:key="marquee-1-{{ $frase->id }}" class="text-sm font-medium tracking-wide flex items-center gap-2">
                            <i class='bx bxs-quote-alt-left text-blue-400'></i>
                            {{ $frase->frase }} 
                            <span class="text-blue-300 italic font-bold"> - {{ $frase->autor }}</span>
                        </span>
                    @endforeach
                </div>

                <!-- Segundo bloque (Clon exacto para evitar espacios en blanco) -->
                <div class="flex items-center gap-12 px-6 py-2.5">
                    @foreach($frases as $frase)
                        <span wire:key="marquee-2-{{ $frase->id }}" class="text-sm font-medium tracking-wide flex items-center gap-2">
                            <i class='bx bxs-quote-alt-left text-blue-400'></i>
                            {{ $frase->frase }} 
                            <span class="text-blue-300 italic font-bold"> - {{ $frase->autor }}</span>
                        </span>
                    @endforeach
                </div>
                
            </div>
        </div>
    @endif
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
<div id="tour-bienvenida" class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-6">
    
    {{-- Bloque Izquierdo: Textos --}}
    <div class="flex-1">
        <h2 class="text-2xl md:text-3xl font-bold text-slate-800 leading-tight break-words">
            Bienvenido, {{ Auth::user()->persona->nombre }} {{ Auth::user()->persona->apellido }}
        </h2>
        <p class="text-sm text-gray-500 mt-2">
            Este es el resumen general de tu gestión en IMDEBRUZ.
        </p>
    </div>

    {{-- Bloque Derecho (PC) / Inferior (Móvil): Fecha y Logo --}}
    <div class="flex flex-row md:flex-col items-center justify-between md:items-end shrink-0">
        {{-- Fecha --}}
        <div class="text-sm font-medium text-gray-500 flex items-center md:order-2">
            <i class='bx bx-calendar mr-2'></i> {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
        </div>
        {{-- Logo --}}
        <img src="{{ asset('img/olympus_logo_borde_blanco.png') }}" title="Olympus" alt="Logo Olympus" class="h-12 md:h-20 w-auto md:order-1 object-contain drop-shadow-sm">
        
    </div>
</div>

{{-- TARJETAS DE INDICADORES (KPIs) --}}
    <div id="tour-kpis" class="grid grid-cols-1 w-full">
        
        <div x-data="{ 
                isScrolling: false,
                getScrollAmount() {
                    return this.$refs.slider.firstElementChild.offsetWidth + 20;
                },
                smoothScroll(amount) {
                    if (this.isScrolling) return;
                    
                    const el = this.$refs.slider;
                    const start = el.scrollLeft;
                    const maxScroll = el.scrollWidth - el.clientWidth;
                    
                    let target = start + amount;
                    if (target < 0) target = 0;
                    if (target > maxScroll) target = maxScroll;

                    const actualAmount = target - start;

                    if (actualAmount === 0) return;

                    this.isScrolling = true;
                    const duration = 500;
                    let startTime = null;

                    // Apagar el snap temporalmente para que la animación fluya
                    el.classList.remove('snap-x', 'snap-mandatory');

                    const animate = (currentTime) => {
                        if (!startTime) startTime = currentTime;
                        const timeElapsed = currentTime - startTime;
                        const progress = Math.min(timeElapsed / duration, 1);
                        
                        const ease = 1 - Math.pow(1 - progress, 4);
                        
                        el.scrollLeft = start + (actualAmount * ease);
                        
                        if (timeElapsed < duration) {
                            requestAnimationFrame(animate);
                        } else {
                            // Forzar la posición final exacta antes de encender el snap
                            el.scrollLeft = target;
                            el.classList.add('snap-x', 'snap-mandatory');
                            this.isScrolling = false;
                        }
                    };
                    requestAnimationFrame(animate);
                },
                scrollLeft() {
                    this.smoothScroll(-this.getScrollAmount());
                },
                scrollRight() {
                    this.smoothScroll(this.getScrollAmount());
                }
             }" 
             class="relative group sm:px-4 w-full">
             
            <!-- Botón Desplazar a la Izquierda -->
            <button @click="scrollLeft()" 
                    class="absolute left-0 sm:-left-2 top-1/2 -translate-y-1/2 z-20 bg-white/90 backdrop-blur-sm shadow-md border border-gray-200 text-gray-600 rounded-full w-10 h-10 items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-300 hover:text-blue-600 hover:scale-110 focus:outline-none hidden sm:flex cursor-pointer">
                <i class='bx bx-chevron-left text-2xl'></i>
            </button>

            <!-- Slider Principal -->
            <div x-ref="slider" class="w-full flex gap-4 sm:gap-5 overflow-x-auto hide-scrollbar snap-x snap-mandatory py-4 px-4 sm:px-1">
                
                {{-- Atletas --}}
                <a href="{{ route('personas.atletas.index') }}" wire:navigate class="shrink-0 w-[80vw] sm:w-[280px] snap-center sm:snap-start bg-white rounded-xl border border-gray-200 shadow-sm p-6 relative overflow-hidden group/card hover:border-blue-300 hover:shadow-lg hover:-translate-y-2 transition-all duration-300 block cursor-pointer">
                    <div class="absolute -right-6 -top-6 bg-slate-50 rounded-full h-24 w-24 border border-slate-100 transition-transform duration-500 group-hover/card:scale-150"></div>
                    <div class="relative z-10">
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Atletas</p>
                        <div class="flex items-end gap-3">
                            <h3 class="text-4xl font-black text-slate-800 leading-none">{{ $totalAtletas }}</h3>
                            <p class="text-sm text-gray-400 font-medium pb-0.5">inscritos</p>
                        </div>
                    </div>
                    <i class='bx bx-run absolute right-4 top-4 text-3xl text-slate-200 transition-colors duration-300 group-hover/card:text-blue-500'></i>
                </a>

                {{-- Clubes / Organizaciones --}}
                <a href="{{ route('actividades.escuelas.index') }}" wire:navigate class="shrink-0 w-[80vw] sm:w-[280px] snap-center sm:snap-start bg-white rounded-xl border border-gray-200 shadow-sm p-6 relative overflow-hidden group/card hover:border-indigo-300 hover:shadow-lg hover:-translate-y-2 transition-all duration-300 block cursor-pointer">
                    <div class="absolute -right-6 -top-6 bg-slate-50 rounded-full h-24 w-24 border border-slate-100 transition-transform duration-500 group-hover/card:scale-150"></div>
                    <div class="relative z-10">
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Organizaciones</p>
                        <div class="flex items-end gap-3">
                            <h3 class="text-4xl font-black text-slate-800 leading-none">{{ $totalClubes ?? 0 }}</h3>
                            <p class="text-sm text-gray-400 font-medium pb-0.5">clubes</p>
                        </div>
                    </div>
                    <i class='bx bx-shield-quarter absolute right-4 top-4 text-3xl text-slate-200 transition-colors duration-300 group-hover/card:text-indigo-500'></i>
                </a>

                {{-- Entrenadores --}}
                <a href="{{ route('personas.entrenadores.index') }}" wire:navigate class="shrink-0 w-[80vw] sm:w-[280px] snap-center sm:snap-start bg-white rounded-xl border border-gray-200 shadow-sm p-6 relative overflow-hidden group/card hover:border-emerald-300 hover:shadow-lg hover:-translate-y-2 transition-all duration-300 block cursor-pointer">
                    <div class="absolute -right-6 -top-6 bg-slate-50 rounded-full h-24 w-24 border border-slate-100 transition-transform duration-500 group-hover/card:scale-150"></div>
                    <div class="relative z-10">
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Entrenadores</p>
                        <div class="flex items-end gap-3">
                            <h3 class="text-4xl font-black text-slate-800 leading-none">{{ $totalEntrenadores }}</h3>
                            <p class="text-sm text-gray-400 font-medium pb-0.5">activos</p>
                        </div>
                    </div>
                    <i class='bx bx-medal absolute right-4 top-4 text-3xl text-slate-200 transition-colors duration-300 group-hover/card:text-emerald-500'></i>
                </a>

                {{-- Trabajadores --}}
                <a href="{{ route('personas.trabajadores.index') }}" wire:navigate class="shrink-0 w-[80vw] sm:w-[280px] snap-center sm:snap-start bg-white rounded-xl border border-gray-200 shadow-sm p-6 relative overflow-hidden group/card hover:border-purple-300 hover:shadow-lg hover:-translate-y-2 transition-all duration-300 block cursor-pointer">
                    <div class="absolute -right-6 -top-6 bg-slate-50 rounded-full h-24 w-24 border border-slate-100 transition-transform duration-500 group-hover/card:scale-150"></div>
                    <div class="relative z-10">
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Trabajadores</p>
                        <div class="flex items-end gap-3">
                            <h3 class="text-4xl font-black text-slate-800 leading-none">{{ $totalTrabajadores }}</h3>
                            <p class="text-sm text-gray-400 font-medium pb-0.5">en nómina</p>
                        </div>
                    </div>
                    <i class='bx bx-briefcase-alt absolute right-4 top-4 text-3xl text-slate-200 transition-colors duration-300 group-hover/card:text-purple-500'></i>
                </a>

                {{-- Disciplinas --}}
                <a href="{{ route('actividades.disciplinas.index') }}" wire:navigate class="shrink-0 w-[80vw] sm:w-[280px] snap-center sm:snap-start bg-white rounded-xl border border-gray-200 shadow-sm p-6 relative overflow-hidden group/card hover:border-orange-300 hover:shadow-lg hover:-translate-y-2 transition-all duration-300 block cursor-pointer">
                    <div class="absolute -right-6 -top-6 bg-slate-50 rounded-full h-24 w-24 border border-slate-100 transition-transform duration-500 group-hover/card:scale-150"></div>
                    <div class="relative z-10">
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Disciplinas</p>
                        <div class="flex items-end gap-3">
                            <h3 class="text-4xl font-black text-slate-800 leading-none">{{ $totalDisciplinas }}</h3>
                            <p class="text-sm text-gray-400 font-medium pb-0.5">deportes</p>
                        </div>
                    </div>
                    <i class='bx bx-football absolute right-4 top-4 text-3xl text-slate-200 transition-colors duration-300 group-hover/card:text-orange-500'></i>
                </a>

                {{-- Agendas publicadas --}}
                <a href="{{ route('agenda-deportiva.agenda-anual.index') }}" wire:navigate class="shrink-0 w-[80vw] sm:w-[280px] snap-center sm:snap-start bg-white rounded-xl border border-gray-200 shadow-sm p-6 relative overflow-hidden group/card hover:border-fuchsia-300 hover:shadow-lg hover:-translate-y-2 transition-all duration-300 block cursor-pointer">
                    <div class="absolute -right-6 -top-6 bg-slate-50 rounded-full h-24 w-24 border border-slate-100 transition-transform duration-500 group-hover/card:scale-150"></div>
                    <div class="relative z-10">
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Agendas</p>
                        <div class="flex items-end gap-3">
                            <h3 class="text-4xl font-black text-slate-800 leading-none">{{ $totalAgendasPublicadas }}</h3>
                            <p class="text-sm text-gray-400 font-medium pb-0.5">publicadas</p>
                        </div>
                    </div>
                    <i class='bx bx-calendar-check absolute right-4 top-4 text-3xl text-slate-200 transition-colors duration-300 group-hover/card:text-fuchsia-500'></i>
                </a>

                {{-- Planes físicos activos --}}
                <a href="{{ route('planes-fisicos.index') }}" wire:navigate class="shrink-0 w-[80vw] sm:w-[280px] snap-center sm:snap-start bg-white rounded-xl border border-gray-200 shadow-sm p-6 relative overflow-hidden group/card hover:border-emerald-300 hover:shadow-lg hover:-translate-y-2 transition-all duration-300 block cursor-pointer">
                    <div class="absolute -right-6 -top-6 bg-slate-50 rounded-full h-24 w-24 border border-slate-100 transition-transform duration-500 group-hover/card:scale-150"></div>
                    <div class="relative z-10">
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Planes Físicos</p>
                        <div class="flex items-end gap-3">
                            <h3 class="text-4xl font-black text-slate-800 leading-none">{{ $totalPlanesFisicosActivos }}</h3>
                            <p class="text-sm text-gray-400 font-medium pb-0.5">activos</p>
                        </div>
                    </div>
                    <i class='bx bx-dumbbell absolute right-4 top-4 text-3xl text-slate-200 transition-colors duration-300 group-hover/card:text-emerald-500'></i>
                </a>

                {{-- Núcleos nutricionales activos --}}
                <a href="{{ route('nucleo-nutricional.index') }}" wire:navigate class="shrink-0 w-[80vw] sm:w-[280px] snap-center sm:snap-start bg-white rounded-xl border border-gray-200 shadow-sm p-6 relative overflow-hidden group/card hover:border-teal-300 hover:shadow-lg hover:-translate-y-2 transition-all duration-300 block cursor-pointer">
                    <div class="absolute -right-6 -top-6 bg-slate-50 rounded-full h-24 w-24 border border-slate-100 transition-transform duration-500 group-hover/card:scale-150"></div>
                    <div class="relative z-10">
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Nutrición</p>
                        <div class="flex items-end gap-3">
                            <h3 class="text-4xl font-black text-slate-800 leading-none">{{ $totalNucleosNutricionalesActivos }}</h3>
                            <p class="text-sm text-gray-400 font-medium pb-0.5">activos</p>
                        </div>
                    </div>
                    <i class='bx bx-restaurant absolute right-4 top-4 text-3xl text-slate-200 transition-colors duration-300 group-hover/card:text-teal-500'></i>
                </a>
                
            </div>

            <!-- Botón Desplazar a la Derecha -->
            <button @click="scrollRight()" 
                    class="absolute right-0 sm:-right-2 top-1/2 -translate-y-1/2 z-20 bg-white/90 backdrop-blur-sm shadow-md border border-gray-200 text-gray-600 rounded-full w-10 h-10 items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-300 hover:text-blue-600 hover:scale-110 focus:outline-none hidden sm:flex cursor-pointer">
                <i class='bx bx-chevron-right text-2xl'></i>
            </button>
            
        </div>
    </div>

    {{-- ==========================================
         PRÓXIMOS EVENTOS DEPORTIVOS
         ========================================== --}}
    <div id="tour-eventos" class="md:bg-white md:rounded-3xl md:border md:border-gray-200 md:shadow-sm md:p-6 mb-8">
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

    {{-- ALERTAS Y RESUMEN ADMINISTRATIVO --}}
    <div id="tour-alertas" class="mb-8 grid grid-cols-1 xl:grid-cols-2 gap-4">

        <div class="bg-white rounded-3xl border border-gray-200 shadow-sm p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-slate-800">Resumen mensual</h3>
                <span class="text-xs uppercase tracking-widest text-slate-400">Este mes</span>
            </div>
            <div class="grid grid-cols-1 gap-3">
                <div class="rounded-2xl border border-slate-100 bg-slate-50 p-4">
                    <p class="text-sm text-slate-600">Atletas nuevos</p>
                    <p class="mt-2 text-3xl font-bold text-slate-800">{{ $atletasNuevosMes }}</p>
                </div>
                <div class="rounded-2xl border border-slate-100 bg-slate-50 p-4">
                    <p class="text-sm text-slate-600">Clubes nuevos</p>
                    <p class="mt-2 text-3xl font-bold text-slate-800">{{ $clubesNuevosMes }}</p>
                </div>
                <div class="rounded-2xl border border-slate-100 bg-slate-50 p-4">
                    <p class="text-sm text-slate-600">Planes físicos activos</p>
                    <p class="mt-2 text-3xl font-bold text-slate-800">{{ $totalPlanesFisicosActivos }}</p>
                </div>
                <div class="rounded-2xl border border-slate-100 bg-slate-50 p-4">
                    <p class="text-sm text-slate-600">Núcleos nutricionales activos</p>
                    <p class="mt-2 text-3xl font-bold text-slate-800">{{ $totalNucleosNutricionalesActivos }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-3xl border border-gray-200 shadow-sm p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-slate-800">Últimas verificaciones</h3>
                <span class="text-xs uppercase tracking-widest text-slate-400">Registro</span>
            </div>
            <div class="space-y-3">
                @forelse($ultimasVerificaciones as $verificacion)
                    <div class="rounded-2xl border border-slate-100 bg-slate-50 p-4">
                        <p class="text-sm font-semibold text-slate-800">{{ $verificacion->escuelaClub?->nombre_escuela ?? 'Club desconocido' }}</p>
                        <p class="text-xs text-slate-500 mt-1">{{ $verificacion->disciplina?->nombre_disciplina ?? 'Disciplina sin definir' }}</p>
                        <p class="mt-2 text-xs uppercase tracking-wider text-slate-400">{{ $verificacion->fecha_visita?->format('d/m/Y') }}</p>
                    </div>
                @empty
                    <div class="rounded-2xl border border-dashed border-slate-200 bg-slate-50 p-6 text-center text-sm text-slate-500">
                        No hay verificaciones recientes.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- SECCIÓN INFERIOR: ACCESOS DIRECTOS Y TABLA DE RECIENTES --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        {{-- Panel de Acciones Rápidas --}}
        <div id="tour-acciones" class="col-span-1">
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

                    <a href="{{ route('actividades.escuelas.index') }}" wire:navigate class="block w-full text-left px-4 py-3 bg-gray-50 hover:bg-gray-100 border border-gray-200 rounded-xl font-medium text-gray-700 transition flex items-center">
                        <div class="h-8 w-8 rounded bg-white border border-gray-200 flex items-center justify-center mr-3 shadow-sm transition-colors duration-300" :class="temas[tema].text">
                            <i class='bx bx-group text-xl'></i>
                        </div>
                        Registrar Escuela/Club
                    </a>

                    <a href="{{ route('actividades.verificaciones.create') }}" wire:navigate class="block w-full text-left px-4 py-3 bg-gray-50 hover:bg-gray-100 border border-gray-200 rounded-xl font-medium text-gray-700 transition flex items-center">
                        <div class="h-8 w-8 rounded bg-white border border-gray-200 flex items-center justify-center mr-3 shadow-sm transition-colors duration-300" :class="temas[tema].text">
                            <i class='bx bx-check-shield text-xl'></i>
                        </div>
                        Registrar Verificación de Club
                    </a>

                    <a href="{{ route('planes-fisicos.index') }}" wire:navigate class="block w-full text-left px-4 py-3 bg-gray-50 hover:bg-gray-100 border border-gray-200 rounded-xl font-medium text-gray-700 transition flex items-center">
                        <div class="h-8 w-8 rounded bg-white border border-gray-200 flex items-center justify-center mr-3 shadow-sm transition-colors duration-300" :class="temas[tema].text">
                            <i class='bx bx-line-chart text-xl'></i>
                        </div>
                        Ver Planes Físicos
                    </a>

                    <a href="{{ route('motivacion.logros.create') }}" wire:navigate class="block w-full text-left px-4 py-3 bg-gray-50 hover:bg-gray-100 border border-gray-200 rounded-xl font-medium text-gray-700 transition flex items-center group">
                        <div class="h-8 w-8 rounded bg-white border border-gray-200 flex items-center justify-center mr-3 shadow-sm transition-colors duration-300  group-hover:bg-teal-50" :class="temas[tema].text">
                            <i class='bx bx-trophy text-xl'></i>
                        </div>
                        Registrar Éxito Deportivo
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

    @if($mostrarTour)
        @script
        <script>
            const rutaMascota = "{{ asset('img/olympus_logo_borde_blanco.png') }}";

            const tituloConMascota = (texto) => {
                return `
                    <div class="flex items-center gap-3 pb-1 border-b border-gray-100 mb-2">
                        <div class="shrink-0 bg-blue-50 rounded-full p-1 border border-blue-100 shadow-sm relative">
                            <img src="${rutaMascota}" alt="Logo Olympus" class="w-24 h-24 object-contain drop-shadow-sm">
                        </div>
                        <span class="text-gray-800 font-extrabold text-[1.1rem] leading-tight">${texto}</span>
                    </div>
                `;
            };

            const driverObj = window.driver({
                showProgress: true,
                nextBtnText: 'Siguiente',
                prevBtnText: 'Anterior',
                doneBtnText: '¡Entendido!',
                progressText: 'Paso @{{current}} de @{{total}}',
                allowClose: false,
                onDestroyed: () => {
                    $wire.completarTour();
                },
                steps: [
                    { 
                        element: '#tour-bienvenida', 
                        popover: { 
                            title: tituloConMascota('¡Bienvenido a tu panel!'), 
                            description: 'Este es tu centro de control principal. Vamos a dar un paseo rápido para que te familiarices con el sistema.', 
                            side: "bottom", 
                            align: 'start' 
                        }
                    },
                    { 
                        element: '#tour-menu-lateral', 
                        popover: { 
                            title: tituloConMascota('Menú de Navegación'), 
                            description: 'Desde aquí puedes acceder a todos los módulos del sistema: la Gestión Deportiva, estadísticas, reportes y la administración general.', 
                            side: "right", 
                            align: 'start' 
                        },
                        onHighlightStarted: (element) => {
                            if (window.innerWidth < 768) {
                                window.dispatchEvent(new CustomEvent('tour-sidebar', { detail: true }));
                                setTimeout(() => { driverObj.refresh(); }, 350);
                            }
                        },
                        onDeselected: (element) => {
                            if (window.innerWidth < 768) {
                                window.dispatchEvent(new CustomEvent('tour-sidebar', { detail: false }));
                            }
                        }
                    },
                    { 
                        element: '#tour-kpis', 
                        popover: { 
                            title: tituloConMascota('Indicadores Globales'), 
                            description: 'Aquí tienes el resumen estadístico. Si estás en móvil o tablet, puedes deslizar hacia los lados para ver todas las tarjetas.', 
                            side: "bottom", 
                            align: 'start' 
                        }
                    },
                    { 
                        element: '#tour-eventos', 
                        popover: { 
                            title: tituloConMascota('Agenda Deportiva'), 
                            description: 'Mantente al día. Aquí aparecerán cronológicamente las actividades y fases más próximas.', 
                            side: "top", 
                            align: 'start' 
                        }
                    },
                    { 
                        element: '#tour-alertas', 
                        popover: { 
                            title: tituloConMascota('Alertas Administrativas'), 
                            description: 'Aquí verás alertas y pendientes críticos: verificaciones y planes próximos a vencer. Prioriza estas acciones para mantener el sistema al día.', 
                            side: "top", 
                            align: 'start' 
                        }
                    },
                    { 
                        element: '#tour-acciones', 
                        popover: { 
                            title: tituloConMascota('Atajos Rápidos'), 
                            description: 'Desde este panel puedes registrar rápidamente atletas, entrenadores, escuelas o configurar tu perfil sin navegar por el menú.', 
                            side: "right", 
                            align: 'start' 
                        }
                    },
                    {
                        popover: {
                            title: tituloConMascota('¡Guía Completada! 🎉'),
                            description: 'Has recorrido los puntos clave del panel principal. Ya estás listo para registrar, auditar y gestionar todo el entorno deportivo de IMDEBRUZ. ¡Mucho éxito!',
                            side: "center",
                            align: "center"
                        },
                        onHighlightStarted: (element) => {
                            const contenedor = document.getElementById('contenedor-principal');
                            if (contenedor) {
                                contenedor.scrollTo({
                                    top: 0,
                                    behavior: 'smooth'
                                });
                            } else {
                                window.scrollTo({ top: 0, behavior: 'smooth' });
                            }
                        }
                    }
                ]
            });

            const iniciarGuia = () => {
                driverObj.drive();
            };

            @if(session('mostrar_bienvenida'))
                setTimeout(iniciarGuia, 3400);
            @else
                setTimeout(iniciarGuia, 500);
            @endif

        </script>
        @endscript
    @endif
</div>
