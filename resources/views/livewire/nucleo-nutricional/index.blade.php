<div x-data="{ showHelp: false }">
    
    {{-- FILA SUPERIOR: TÍTULO Y BOTONES DE ACCIÓN --}}
    <div class="flex flex-col lg:flex-row justify-between lg:items-center mb-6 gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Gestión Nutricional</h2>
            <p class="text-sm text-gray-500 mt-1">Control de dietas y antropometría de <strong>IMDEBRUZ</strong></p>
        </div>
        
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
            <div class="flex items-center gap-2">
                {{-- BOTÓN REPORTE PDF (Deshabilitado si no hay atleta) --}}
                <button wire:click="generarReporte" wire:loading.attr="disabled" 
                    class="bg-red-600 hover:bg-red-700 disabled:bg-red-400 text-white px-4 py-2 rounded-lg flex justify-center items-center transition-colors shadow-sm w-full sm:w-auto font-medium"
                    @if(empty($atleta_id)) disabled title="Seleccione un atleta primero" @endif>
                    <span wire:loading.remove wire:target="generarReporte" class="flex items-center">
                        <i class='bx bxs-file-pdf text-xl md:mr-2'></i>
                        <span class="whitespace-nowrap max-md:hidden">Reporte</span>
                    </span>
                    <span wire:loading wire:target="generarReporte" class="flex items-center">
                        <i class='bx bx-loader-alt animate-spin text-xl md:mr-2'></i>
                        <span class="whitespace-nowrap max-md:hidden">Generando...</span>
                    </span>
                </button>

                {{-- BOTÓN NUEVO PLAN --}}
                <a href="{{ route('nucleo-nutricional.create') }}" wire:navigate 
                    class="bg-teal-600 hover:bg-teal-700 text-white px-4 py-2 rounded-lg flex justify-center items-center transition-colors shadow-sm w-full sm:w-auto font-medium">
                    <i class='bx bx-plus text-xl md:mr-2'></i>
                    <span class="whitespace-nowrap max-md:hidden">Nuevo Plan</span>
                </a>

                {{-- BOTÓN DE FUNDAMENTOS CIENTÍFICOS --}}
                <button @click="$dispatch('abrir-fundamentos')" 
                    class="flex items-center justify-center h-9 px-3 bg-blue-50 border border-blue-200 rounded-lg text-blue-700 hover:bg-blue-100 hover:border-blue-300 shadow-sm transition-all focus:outline-none gap-2 font-bold text-sm" 
                    title="Bases Científicas del Módulo">
                    <i class='bx bxs-book-bookmark text-lg'></i>
                    <span class="hidden sm:inline">Fundamentos</span>
                </button>

                {{-- BOTÓN DE AYUDA --}}
                <button @click="showHelp = true" class="flex items-center justify-center h-9 w-9 bg-white border border-gray-300 rounded-lg text-slate-500 hover:text-teal-600 hover:border-teal-400 shadow-sm transition-all focus:outline-none" title="¿Cómo funciona este módulo?">
                    <i class='bx bx-info-circle text-xl p-1'></i>
                </button>
            </div>
        </div>
    </div>

    <div wire:ignore>
        <x-tabs.index>
            <x-tabs.link route="nucleo-nutricional.index" icon="bx bx-leaf">
                Núcleo Nutricional
            </x-tabs.link>

            <x-tabs.link route="nucleo-nutricional.diccionario" icon="bx bx-book-bookmark">
                Diccionario de Alimentos
            </x-tabs.link>

            <x-tabs.link route="nucleo-nutricional.estadisticas" icon="bx bx-pie-chart">
                Estadísticas
            </x-tabs.link>
        </x-tabs.index>
    </div>

    {{-- PANEL DE FILTROS Y BÚSQUEDA --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 mb-6">
        
        {{-- BUSCADOR GENERAL --}}
        <div class="mb-5 border-b border-gray-100 pb-5">
            <label for="search" class="block text-sm font-bold text-slate-700 mb-2 flex items-center gap-2">
                <i class='bx bx-search text-teal-500 text-lg'></i> Búsqueda Rápida
            </label>
            <div class="relative w-full md:w-1/2">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class='bx bx-search text-gray-400 text-lg'></i>
                </div>
                <input wire:model.live.debounce.300ms="search" type="text" id="search" 
                    class="block w-full pl-10 pr-10 py-2.5 border border-gray-300 rounded-lg leading-5 bg-gray-50 placeholder-gray-400 focus:outline-none focus:bg-white focus:ring-2 focus:ring-teal-500 focus:border-teal-500 sm:text-sm transition-colors" 
                    placeholder="Buscar por nombre, apellido o cédula...">
                
                @if($search)
                    <button wire:click="$set('search', '')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-red-500 transition-colors">
                        <i class='bx bx-x text-xl'></i>
                    </button>
                @endif
            </div>
        </div>

        {{-- SELECTORES EN CASCADA --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            
            {{-- SELECTOR DE ENTRENADOR (Diseño Híbrido) --}}
            <div class="relative">
                <label for="entrenador_id" class="block text-sm font-bold text-slate-700 mb-2 flex items-center gap-2">
                    <i class='bx bx-group text-teal-500 text-lg'></i> Entrenador Responsable
                </label>
                
                <div class="border border-gray-300 rounded-lg bg-white shadow-sm focus-within:border-teal-500 focus-within:ring-1 focus-within:ring-teal-500 overflow-hidden transition-all">
                    {{-- Buscador Interno --}}
                    <div class="flex items-center px-3 border-b border-gray-200 bg-gray-50">
                        <i class='bx bx-search text-gray-400 text-lg'></i>
                        <input wire:model.live.debounce.300ms="searchEntrenador" type="text" 
                            class="w-full border-0 bg-transparent focus:ring-0 text-sm py-2.5 placeholder:text-gray-400" 
                            placeholder="Filtrar entrenador..." />
                    </div>
                    
                    {{-- Select Nativo --}}
                    <select wire:model.live="entrenador_id" id="entrenador_id" 
                        class="block w-full border-0 bg-transparent focus:ring-0 text-sm py-3 font-semibold tracking-wide text-slate-700 cursor-pointer hover:bg-gray-50 transition-colors">
                        <option value="">-- Todos los entrenadores --</option>
                        @foreach($this->entrenadores as $entrenador)
                            <option value="{{ $entrenador->id }}" wire:key="entrenador-{{ $entrenador->id }}">
                                {{ $entrenador->persona->nombre }} {{ $entrenador->persona->apellido }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- SELECTOR DE ATLETA (Diseño Híbrido) --}}
            <div class="relative">
                <label for="atleta_id" class="block text-sm font-bold text-slate-700 mb-2 flex items-center gap-2">
                    <i class='bx bx-run text-teal-500 text-lg'></i> Atleta a Gestionar
                </label>
                
                <div class="border border-gray-300 rounded-lg bg-white shadow-sm focus-within:border-teal-500 focus-within:ring-1 focus-within:ring-teal-500 overflow-hidden transition-all">
                    {{-- Buscador Interno --}}
                    <div class="flex items-center px-3 border-b border-gray-200 bg-gray-50">
                        <i class='bx bx-search text-gray-400 text-lg'></i>
                        <input wire:model.live.debounce.300ms="searchAtleta" type="text" 
                            class="w-full border-0 bg-transparent focus:ring-0 text-sm py-2.5 placeholder:text-gray-400" 
                            placeholder="Filtrar atleta..." />
                    </div>
                    
                    {{-- Select Nativo --}}
                    <select wire:model.live="atleta_id" id="atleta_id" 
                        class="block w-full border-0 bg-transparent focus:ring-0 text-sm py-3 font-semibold tracking-wide text-slate-700 cursor-pointer hover:bg-gray-50 transition-colors">
                        <option value="">-- Seleccione un atleta --</option>
                        @foreach($this->atletas as $atleta)
                            <option value="{{ $atleta->id }}" wire:key="atleta-{{ $atleta->id }}">
                                {{ $atleta->persona->nombre }} {{ $atleta->persona->apellido }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

        </div>
    </div>

    {{-- ÁREA DE TRABAJO (DASHBOARD O EMPTY STATE) --}}
    @if($atleta_id)
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 animate-fade-in-up">
            
            {{-- Cabecera temporal del Dashboard --}}
            <div class="flex flex-col sm:flex-row items-center justify-between border-b border-gray-100 pb-4 mb-6 gap-4">
                <div class="flex items-center gap-3">
                    <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-teal-50 border border-teal-100">
                        <i class='bx bx-check-shield text-2xl text-teal-600'></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Dashboard del Atleta</h3>
                        <p class="text-sm text-gray-500">Historial nutricional y medidas corporales</p>
                    </div>
                </div>
                
                {{-- Botón para abrir el Modal --}}
                <button type="button" wire:click="abrirModalEvaluacion"
                    class="bg-teal-600 hover:bg-teal-700 text-white px-4 py-2 rounded-lg font-bold transition-colors flex items-center shadow-sm w-full sm:w-auto justify-center">
                    <i class='bx bx-body mr-2 text-xl'></i> Nueva Evaluación Física
                </button>
            </div>

            {{-- DASHBOARD CONTENT --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                
                {{-- COLUMNA IZQUIERDA: PLAN NUTRICIONAL ACTIVO --}}
                <div class="lg:col-span-1">
                    <div class="flex items-center justify-between mb-3">
                        <h4 class="text-sm font-bold text-slate-800 uppercase tracking-wider flex items-center gap-2">
                            <i class='bx bx-bowl-hot text-teal-500 text-lg'></i> Meta Diaria
                        </h4>
                        
                        {{-- Botón que dispara el evento hacia el componente hijo --}}
                        <button type="button" wire:click="$dispatch('abrir-historial-planes', { id: {{ $atleta_id }} })" 
                            class="text-xs font-bold text-slate-600 bg-white border border-slate-200 px-3 py-1.5 rounded-md shadow-sm hover:bg-teal-50 hover:text-teal-700 hover:border-teal-200 flex items-center gap-1.5 transition-all focus:outline-none active:scale-95">
                            <i class='bx bx-history text-base'></i> Historial
                        </button>
                    </div>
                    
                    @if($this->planActivo)
                        @php
                            $plan = $this->planActivo;
                            $totalKcal = $plan->calorias_objetivo;
                            // Cálculos porcentuales para las barras visuales
                            $pctProteina = round(($plan->proteinas_g * 4 / $totalKcal) * 100);
                            $pctGrasa = round(($plan->grasas_g * 9 / $totalKcal) * 100);
                            $pctCarbs = round(($plan->carbohidratos_g * 4 / $totalKcal) * 100);
                        @endphp

                        <div class="bg-gray-50 rounded-xl p-5 border border-gray-100 shadow-sm relative overflow-hidden">
                            {{-- Decoración de fondo --}}
                            <div class="absolute -right-4 -top-4 opacity-5">
                                <i class='bx bx-target-lock text-9xl text-teal-900'></i>
                            </div>

                            <div class="relative z-10">
                                <div class="flex flex-col mb-1">
                                    <div class="flex items-center justify-between gap-2">
                                        @if(\Carbon\Carbon::parse($plan->fecha_inicio)->isFuture())
                                            <span class="text-xs font-bold text-amber-600 bg-amber-100 px-2 py-0.5 rounded-md uppercase" title="Plan programado para el futuro">
                                                <i class='bx bx-time-five'></i> En Cola: {{ $plan->tipo_dieta }}
                                            </span>
                                        @else
                                            <span class="text-xs font-bold text-teal-600 bg-teal-100 px-2 py-0.5 rounded-md uppercase">
                                                <i class='bx bx-play-circle'></i> Activo: {{ $plan->tipo_dieta }}
                                            </span>
                                        @endif
                                        <div class="flex gap-2">
                                            {{-- BOTÓN CLONAR PLAN ACTIVO (Seguro dentro del if) --}}
                                            <a href="{{ route('nucleo-nutricional.create', ['atleta' => $this->atleta_id, 'clone' => $plan->id]) }}" wire:navigate
                                                class="text-slate-400 hover:text-teal-600 bg-white hover:bg-teal-50 px-1.5 py-0.5 border border-slate-200 hover:border-teal-200 rounded transition-colors focus:outline-none" title="Clonar este plan">
                                                <i class='bx bx-copy text-sm'></i>
                                            </a>

                                            {{-- BOTÓN ELIMINAR PLAN ACTIVO --}}
                                            <button type="button" wire:click="confirmarEliminacionPlan({{ $plan->id }})" 
                                                class="flex items-center justify-center p-1.5 rounded-lg bg-red-50 text-red-500 hover:bg-red-100 hover:text-red-700 transition-colors focus:outline-none border border-red-100 shadow-sm" 
                                                title="Eliminar este plan activo">
                                                <i class='bx bx-trash text-sm'></i>
                                            </button>
                                        </div>
                                    </div>
                                    <span class="text-xs text-gray-500 font-medium mt-2">Fin: {{ \Carbon\Carbon::parse($plan->fecha_fin)->format('d/m/Y') }}</span>
                                </div>
                                <h5 class="text-3xl font-black text-slate-800 mt-2">{{ number_format($totalKcal, 0, ',', '.') }} <span class="text-lg font-medium text-gray-500">kcal</span></h5>
                                <p class="text-xs text-gray-500 font-medium line-clamp-1 mb-5" title="{{ $plan->titulo_plan }}">{{ $plan->titulo_plan }}</p>

                                {{-- Desglose de Macros --}}
                                <div class="space-y-4">
                                    {{-- Proteínas --}}
                                    <div>
                                        <div class="flex justify-between text-sm font-bold mb-1">
                                            <span class="text-slate-700 flex items-center gap-1"><i class='bx bxs-circle text-[8px] text-red-400'></i> Proteínas</span>
                                            <span class="text-slate-900">{{ $plan->proteinas_g }}g <span class="text-gray-400 font-normal text-xs">({{ $pctProteina }}%)</span></span>
                                        </div>
                                        <div class="w-full bg-gray-200 rounded-full h-2">
                                            <div class="bg-red-400 h-2 rounded-full" style="width: {{ $pctProteina }}%"></div>
                                        </div>
                                    </div>
                                    
                                    {{-- Carbohidratos --}}
                                    <div>
                                        <div class="flex justify-between text-sm font-bold mb-1">
                                            <span class="text-slate-700 flex items-center gap-1"><i class='bx bxs-circle text-[8px] text-amber-400'></i> Carbohidratos</span>
                                            <span class="text-slate-900">{{ $plan->carbohidratos_g }}g <span class="text-gray-400 font-normal text-xs">({{ $pctCarbs }}%)</span></span>
                                        </div>
                                        <div class="w-full bg-gray-200 rounded-full h-2">
                                            <div class="bg-amber-400 h-2 rounded-full" style="width: {{ $pctCarbs }}%"></div>
                                        </div>
                                    </div>

                                    {{-- Grasas --}}
                                    <div>
                                        <div class="flex justify-between text-sm font-bold mb-1">
                                            <span class="text-slate-700 flex items-center gap-1"><i class='bx bxs-circle text-[8px] text-blue-400'></i> Grasas</span>
                                            <span class="text-slate-900">{{ $plan->grasas_g }}g <span class="text-gray-400 font-normal text-xs">({{ $pctGrasa }}%)</span></span>
                                        </div>
                                        <div class="w-full bg-gray-200 rounded-full h-2">
                                            <div class="bg-blue-400 h-2 rounded-full" style="width: {{ $pctGrasa }}%"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="bg-gray-50 rounded-xl p-6 border border-gray-100 border-dashed text-center h-full flex flex-col justify-center">
                            <i class='bx bx-calendar-x text-4xl text-gray-300 mb-2'></i>
                            <p class="text-sm font-bold text-gray-600">Sin plan activo</p>
                            <p class="text-xs text-gray-400 mt-1 mb-4">El atleta no tiene requerimientos asignados actualmente.</p>
                            <a href="{{ route('nucleo-nutricional.create') }}" wire:navigate class="text-teal-600 text-sm font-bold hover:underline">Crear nuevo plan &rarr;</a>
                        </div>
                    @endif
                </div>

                {{-- COLUMNA DERECHA: HISTORIAL ANTROPOMÉTRICO --}}
                <div class="lg:col-span-2">
                    <h4 class="text-sm font-bold text-slate-800 mb-3 uppercase tracking-wider flex items-center gap-2">
                        <i class='bx bx-line-chart text-teal-500 text-lg'></i> Evolución Física
                    </h4>

                    @if($this->historialMedidas->count() > 0)
                        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                            <div class="overflow-x-auto">
                                {{-- TABLA DE EVOLUCIÓN FÍSICA CON COMPONENTES --}}
                                <x-tabla>
                                    <x-slot name="head">
                                        <x-tabla.heading class="rounded-tl-xl text-left">Fecha</x-tabla.heading>
                                        <x-tabla.heading class="text-left">Peso</x-tabla.heading>
                                        <x-tabla.heading class="text-left">% Grasa</x-tabla.heading>
                                        <x-tabla.heading class="text-center rounded-tr-xl">Acciones</x-tabla.heading>
                                    </x-slot>

                                    @forelse($this->historialMedidas as $medida)
                                        <x-tabla.row>
                                            
                                            <x-tabla.cell mobileLabel="Fecha">
                                                <div class="text-sm font-medium text-slate-900">
                                                    {{ \Carbon\Carbon::parse($medida->fecha_evaluacion)->format('d/m/Y') }}
                                                    @if($loop->first)
                                                        <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium bg-teal-100 text-teal-800">
                                                            Última
                                                        </span>
                                                    @endif
                                                </div>
                                            </x-tabla.cell>

                                            <x-tabla.cell mobileLabel="Peso">
                                                <span class="text-sm text-slate-700 font-bold">{{ $medida->peso_kg }} kg</span>
                                            </x-tabla.cell>

                                            <x-tabla.cell mobileLabel="% Grasa">
                                                @if($medida->porcentaje_grasa)
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $medida->porcentaje_grasa > 15 ? 'bg-amber-100 text-amber-800' : 'bg-green-100 text-green-800' }}">
                                                        {{ $medida->porcentaje_grasa }}%
                                                    </span>
                                                @else
                                                    <span class="text-sm text-gray-400 italic">N/A</span>
                                                @endif
                                            </x-tabla.cell>

                                            <x-tabla.cell mobileLabel="Acciones" isActions>
                                                <div class="flex items-center justify-center space-x-3">
                                                    {{-- BOTÓN VER --}}
                                                    <button type="button" wire:click="verEvaluacion({{ $medida->id }})" 
                                                        class="text-slate-500 hover:text-slate-800 transition-colors p-1 bg-white lg:bg-transparent rounded-md shadow-sm lg:shadow-none border border-gray-200 lg:border-transparent focus:outline-none" 
                                                        title="Ver detalles completos">
                                                        <i class='bx bx-show text-xl'></i>
                                                    </button>
                                                    
                                                    {{-- BOTÓN ELIMINAR --}}
                                                    <button type="button" wire:click="confirmarEliminacionEvaluacion({{ $medida->id }})" 
                                                        class="text-red-500 hover:text-red-700 transition-colors p-1 bg-white lg:bg-transparent rounded-md shadow-sm lg:shadow-none border border-gray-200 lg:border-transparent focus:outline-none" 
                                                        title="Eliminar este registro">
                                                        <i class='bx bx-trash text-xl'></i>
                                                    </button>
                                                </div>
                                            </x-tabla.cell>
                                            
                                        </x-tabla.row>
                                    @empty
                                        <x-tabla.row>
                                            <td colspan="4" class="p-8 block lg:table-cell text-center text-gray-500 border-none">
                                                <div class="flex flex-col items-center justify-center w-full">
                                                    <i class='bx bx-line-chart text-5xl mb-3 text-teal-200'></i>
                                                    <p class="text-lg font-medium text-gray-700">Sin historial físico</p>
                                                    <p class="text-sm mt-1">El atleta aún no tiene evaluaciones registradas.</p>
                                                </div>
                                            </td>
                                        </x-tabla.row>
                                    @endforelse
                                </x-tabla>
                            </div>
                        </div>
                    @else
                        <div class="bg-gray-50 rounded-xl p-8 border border-gray-100 border-dashed text-center flex flex-col items-center justify-center h-full min-h-[200px]">
                            <i class='bx bx-ruler text-4xl text-gray-300 mb-2'></i>
                            <p class="text-sm font-bold text-gray-600">Sin historial de medidas</p>
                            <p class="text-xs text-gray-400 mt-1 max-w-sm">Presiona "Nueva Evaluación Física" en la parte superior para registrar el peso y los pliegues de este atleta.</p>
                        </div>
                    @endif
                </div>

                <div class="lg:col-span-3">
                    {{-- SECCIÓN INFERIOR: MONITOREO DE ADHERENCIA NUTRICIONAL (Datos Reales) --}}
                    <div class="mt-6 bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden relative">

                        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                            <div>
                                <h4 class="text-base font-bold text-slate-800 flex items-center gap-2">
                                    <i class='bx bx-radar text-teal-600 text-xl'></i> Monitoreo de Adherencia (Últimos 7 días)
                                </h4>
                                <p class="text-xs text-gray-500 mt-0.5">Control de calorías registradas vs. la meta del plan activo.</p>
                            </div>
                        </div>

                        <div class="p-6 bg-slate-50/50">
                            <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-7 gap-4">
                                @foreach($this->cumplimientoSemanal as $dia)
                                    @php
                                        // Asignación de colores basada en el rendimiento real de la BD
                                        $colorAnillo = match($dia['estado']) {
                                            'excelente' => 'text-green-500',
                                            'bueno' => 'text-teal-500',
                                            'alerta' => 'text-amber-500',
                                            'critico' => 'text-red-500',
                                            'sin_plan' => 'text-gray-300',
                                            default => 'text-blue-400'
                                        };
                                        $colorFondo = match($dia['estado']) {
                                            'excelente' => 'bg-green-50 text-green-700 border-green-200',
                                            'bueno' => 'bg-teal-50 text-teal-700 border-teal-200',
                                            'alerta' => 'bg-amber-50 text-amber-700 border-amber-200',
                                            'critico' => 'bg-red-50 text-red-700 border-red-200',
                                            'sin_plan' => 'bg-gray-100 text-gray-500 border-gray-200',
                                            default => 'bg-blue-50 text-blue-700 border-blue-200'
                                        };
                                        // Evitamos que la gráfica se desborde si el atleta comió más del 100%
                                        $dashArray = $dia['porcentaje_visual'] . ", 100";
                                    @endphp

                                    <div class="flex flex-col items-center bg-white p-4 rounded-xl border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
                                        <span class="text-sm font-bold text-slate-700 mb-1">{{ $dia['dia'] }}</span>
                                        <span class="text-[10px] text-gray-400 mb-3">{{ $dia['fecha'] }}</span>
                                        
                                        {{-- Gráfico Circular SVG --}}
                                        <div class="relative w-16 h-16 flex items-center justify-center mb-3">
                                            <svg class="w-full h-full transform -rotate-90" viewBox="0 0 36 36">
                                                <path class="text-gray-100" stroke-width="3" stroke="currentColor" fill="none"
                                                    d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                                                <path class="{{ $colorAnillo }} transition-all duration-1000 ease-out" stroke-dasharray="{{ $dashArray }}" stroke-width="3" stroke-linecap="round" stroke="currentColor" fill="none"
                                                    d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                                            </svg>
                                            <div class="absolute inset-0 flex items-center justify-center flex-col">
                                                <span class="text-sm font-black text-slate-800 {{ $dia['porcentaje'] > 100 ? 'text-red-600' : '' }}">
                                                    {{ $dia['porcentaje'] }}%
                                                </span>
                                            </div>
                                        </div>

                                        {{-- Etiqueta de Estado --}}
                                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-md border {{ $colorFondo }} uppercase tracking-wider text-center">
                                            @if($dia['estado'] == 'en_progreso')
                                                En curso
                                            @elseif($dia['estado'] == 'sin_plan')
                                                Sin Meta
                                            @else
                                                {{ $dia['estado'] }}
                                            @endif
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                {{-- SECCIÓN: PLANES EN COLA (PERIODIZACIÓN) --}}
                @if($this->planesEnCola->count() > 0)
                    <div class="mt-6">
                        <h4 class="text-xs font-bold text-slate-500 mb-3 uppercase tracking-wider flex items-center gap-1">
                            <i class='bx bx-list-ol text-teal-500'></i> Próximos en Cola ({{ $this->planesEnCola->count() }})
                        </h4>
                        
                        <div class="space-y-3">
                            @foreach($this->planesEnCola as $planCola)
                                <div class="bg-white rounded-lg p-3 border border-gray-200 shadow-sm hover:border-teal-300 transition-colors relative overflow-hidden group">
                                    {{-- Indicador de color lateral --}}
                                    <div class="absolute left-0 top-0 bottom-0 w-1 bg-amber-400 group-hover:bg-teal-400 transition-colors"></div>
                                    
                                    <div class="pl-2">
                                        <div class="flex justify-between items-start">
                                            <p class="text-sm font-bold text-slate-800 line-clamp-1 pr-2" title="{{ $planCola->titulo_plan }}">
                                                {{ $planCola->titulo_plan }}
                                            </p>
                                            
                                            {{-- Contenedor de Etiquetas y Botón Eliminar --}}
                                            <div class="flex items-center gap-2 shrink-0">
                                                <span class="text-[10px] font-bold bg-gray-100 text-gray-600 px-2 py-0.5 rounded whitespace-nowrap">
                                                    {{ $planCola->calorias_objetivo }} kcal
                                                </span>
                                                <button type="button" wire:click="confirmarEliminacionPlan({{ $planCola->id }})" 
                                                    class="text-gray-400 hover:text-red-500 hover:bg-red-50 p-1 rounded transition-colors focus:outline-none" 
                                                    title="Eliminar este plan de la cola">
                                                    <i class='bx bx-trash text-lg'></i>
                                                </button>
                                            </div>
                                        </div>
                                        
                                        <p class="text-xs text-teal-600 font-medium mt-1">
                                            <i class='bx bx-target-lock'></i> {{ $planCola->tipo_dieta }}
                                        </p>
                                        
                                        <div class="flex items-center text-[11px] text-gray-500 mt-2 font-medium bg-gray-50 rounded p-1.5 border border-gray-100">
                                            <i class='bx bx-calendar-event mr-1 text-gray-400'></i>
                                            Inicia el {{ \Carbon\Carbon::parse($planCola->fecha_inicio)->format('d/m/Y') }} 
                                            <span class="mx-1">-</span> 
                                            Termina el {{ \Carbon\Carbon::parse($planCola->fecha_fin)->format('d/m/Y') }}
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

            </div>
            
        </div>
    @else
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-12 text-center">
            <div class="flex flex-col items-center justify-center w-full">
                <i class='bx bx-bowl-rice text-5xl mb-3 text-teal-200'></i>
                <p class="text-lg font-bold text-gray-700">Espacio de trabajo vacío</p>
                <p class="text-sm mt-1 text-gray-500">Seleccione un atleta o utilice el buscador rápido para comenzar la gestión nutricional.</p>
            </div>
        </div>
    @endif

    {{-- MODAL DE AYUDA (ALPINE.JS) --}}
    <div x-show="showHelp" @keydown.escape.window="showHelp = false"
         class="relative z-[60]" 
         aria-labelledby="modal-title" role="dialog" aria-modal="true" 
         style="display: none;">
        
        <div x-show="showHelp" 
             x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" 
             x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" 
             @click="showHelp = false"
             class="fixed inset-0 bg-slate-900/10 backdrop-blur-sm transition-opacity"></div>

        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                
                <div x-show="showHelp" 
                     x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                     x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                     class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-2xl border border-gray-100">
                    
                    <div class="bg-white px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                        <div class="flex items-center gap-3">
                            <div class="bg-teal-100 p-2 rounded-lg">
                                <i class='bx bx-info-circle text-2xl text-teal-600'></i>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900">Guía del Módulo Nutricional</h3>
                        </div>

                        <div class="flex items-center gap-3">
                            <span class="hidden sm:inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-bold text-slate-400 bg-white border border-slate-300 rounded shadow-sm cursor-default">
                                ESC
                            </span>
                            <button @click="showHelp = false" class="text-gray-400 hover:text-gray-600 transition-colors">
                                <i class='bx bx-x text-3xl'></i>
                            </button>
                        </div>
                    </div>

                    <div class="bg-white px-6 py-6 max-h-[70vh] overflow-y-auto">
                        <div class="space-y-8">
                            
                            {{-- Introducción --}}
                            <section>
                                <p class="text-sm text-gray-600 leading-relaxed bg-teal-50/50 p-4 rounded-lg border border-teal-100">
                                    Este módulo te permite estructurar matemáticamente los planes nutricionales de <strong>IMDEBRUZ</strong>, registrar evaluaciones antropométricas y monitorear la adherencia real del atleta a su dieta.
                                </p>
                            </section>

                            {{-- Flujo de Trabajo --}}
                            <section>
                                <h4 class="font-bold text-slate-800 flex items-center gap-2 mb-4 border-b border-gray-100 pb-2">
                                    <i class='bx bx-git-branch text-teal-500'></i> Flujo de Trabajo Recomendado
                                </h4>
                                <div class="grid gap-4 relative">
                                    {{-- Línea conectora visual (Oculta en móviles muy pequeños) --}}
                                    <div class="hidden sm:block absolute left-4 top-4 bottom-4 w-0.5 bg-gray-100"></div>
                                    
                                    <div class="relative flex gap-4">
                                        <div class="shrink-0 w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold border-4 border-white z-10 shadow-sm">1</div>
                                        <div>
                                            <h5 class="text-sm font-bold text-slate-800">Evaluación Física</h5>
                                            <p class="text-xs text-gray-600 mt-1">Registra el peso y los pliegues cutáneos. Si ingresas los 4 pliegues, el sistema calculará el <strong>% de Grasa Corporal</strong> automáticamente usando la fórmula de Yuhasz.</p>
                                        </div>
                                    </div>
                                    
                                    <div class="relative flex gap-4">
                                        <div class="shrink-0 w-8 h-8 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center font-bold border-4 border-white z-10 shadow-sm">2</div>
                                        <div>
                                            <h5 class="text-sm font-bold text-slate-800">Plan Nutricional</h5>
                                            <p class="text-xs text-gray-600 mt-1">Crea una nueva dieta estableciendo las calorías y el rango de fechas. El sistema calculará la distribución óptima de <strong>macronutrientes (Pro: 25%, Carbs: 50%, Gra: 25%)</strong>.</p>
                                        </div>
                                    </div>

                                    <div class="relative flex gap-4">
                                        <div class="shrink-0 w-8 h-8 rounded-full bg-green-100 text-green-600 flex items-center justify-center font-bold border-4 border-white z-10 shadow-sm">3</div>
                                        <div>
                                            <h5 class="text-sm font-bold text-slate-800">Monitoreo de Adherencia</h5>
                                            <p class="text-xs text-gray-600 mt-1">Revisa el gráfico de los últimos 7 días en la parte inferior del Dashboard. Aquí verás si el atleta está cumpliendo o fallando su dieta desde su aplicación móvil.</p>
                                        </div>
                                    </div>
                                </div>
                            </section>

                            {{-- Herramientas Avanzadas --}}
                            <section class="bg-slate-50 p-5 rounded-xl border border-slate-200">
                                <h4 class="font-bold text-slate-800 mb-4 flex items-center gap-2">
                                    <i class='bx bx-wrench text-slate-500'></i> Herramientas Avanzadas
                                </h4>
                                <div class="grid sm:grid-cols-2 gap-4">
                                    <div class="bg-white p-3 rounded-lg border border-slate-100 shadow-sm hover:border-teal-300 transition-colors">
                                        <h5 class="text-xs font-bold text-slate-800 flex items-center gap-1.5"><i class='bx bx-list-ol text-teal-500'></i> Periodización (Cola)</h5>
                                        <p class="text-[11px] text-gray-500 mt-1">Puedes programar planes futuros. El sistema los guardará en cola y los activará automáticamente en la fecha correspondiente.</p>
                                    </div>
                                    <div class="bg-white p-3 rounded-lg border border-slate-100 shadow-sm hover:border-teal-300 transition-colors">
                                        <h5 class="text-xs font-bold text-slate-800 flex items-center gap-1.5"><i class='bx bx-copy text-teal-500'></i> Clonar Planes</h5>
                                        <p class="text-[11px] text-gray-500 mt-1">Evita empezar de cero. Usa el icono de clonar en el Plan Activo o en el Historial para copiar una dieta exitosa.</p>
                                    </div>
                                    <div class="bg-white p-3 rounded-lg border border-slate-100 shadow-sm hover:border-red-300 transition-colors">
                                        <h5 class="text-xs font-bold text-slate-800 flex items-center gap-1.5"><i class='bx bxs-file-pdf text-red-500'></i> Reportes PDF</h5>
                                        <p class="text-[11px] text-gray-500 mt-1">Haz clic en "Reporte" en la esquina superior derecha para generar un documento institucional listo para imprimir.</p>
                                    </div>
                                    <div class="bg-white p-3 rounded-lg border border-slate-100 shadow-sm hover:border-blue-300 transition-colors">
                                        <h5 class="text-xs font-bold text-slate-800 flex items-center gap-1.5"><i class='bx bx-book-bookmark text-blue-500'></i> Diccionario</h5>
                                        <p class="text-[11px] text-gray-500 mt-1">Gestiona los alimentos locales y sus macros en la vista separada "Diccionario de Alimentos".</p>
                                    </div>
                                </div>
                            </section>

                        </div>
                    </div>
                    
                    <div class="bg-gray-50 px-6 py-4 flex justify-end border-t border-gray-100">
                        <button @click="showHelp = false" type="button" class="px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white text-sm font-bold rounded-lg transition-colors shadow-sm">
                            Entendido
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- MODAL: NUEVA EVALUACIÓN ANTROPOMÉTRICA (Alpine.js) --}}
    <div x-data="{ show: @entangle('modalEvaluacion') }" x-show="show" x-cloak
        class="fixed inset-0 z-[70] flex items-center justify-center p-4" style="display:none;"
        aria-labelledby="modal-title-eval" role="dialog" aria-modal="true">

        {{-- Backdrop --}}
        <div class="fixed inset-0 bg-slate-900/10 backdrop-blur-sm transition-opacity" 
             @click="show = false" x-show="show"
             x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
        </div>

        {{-- Contenedor del Modal --}}
        <div x-show="show" 
            x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            class="relative bg-white rounded-2xl shadow-2xl w-full max-w-2xl border border-gray-100 overflow-hidden flex flex-col max-h-[90vh]">
            
            {{-- Cabecera --}}
            <div class="bg-slate-50 px-6 py-4 border-b border-gray-100 flex items-center justify-between shrink-0">
                <div>
                    <h3 class="text-lg font-bold text-slate-900 flex items-center gap-2" id="modal-title-eval">
                        <i class='bx bx-ruler text-teal-600 text-xl'></i> Registro Antropométrico
                    </h3>
                    <p class="text-xs text-gray-500 mt-1">Ingrese las medidas físicas actuales del atleta.</p>
                </div>
                <button type="button" @click="show = false" class="text-gray-400 hover:text-red-500 transition-colors focus:outline-none">
                    <i class='bx bx-x text-3xl'></i>
                </button>
            </div>

            {{-- Cuerpo (Con scroll si es muy alto) --}}
            <div class="p-6 overflow-y-auto space-y-6">
                
                {{-- Medidas Generales --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1.5">Fecha <span class="text-red-500">*</span></label>
                        <input type="date" wire:model="fecha_evaluacion" class="block w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500 sm:text-sm py-2 shadow-sm">
                        @error('fecha_evaluacion') <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1.5">Peso (kg) <span class="text-red-500">*</span></label>
                        <input type="number" step="0.1" wire:model="peso_kg" placeholder="Ej: 75.5" class="block w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500 sm:text-sm py-2 shadow-sm">
                        @error('peso_kg') <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1.5">Estatura (cm) <span class="text-red-500">*</span></label>
                        <input type="number" step="0.1" wire:model="estatura_cm" placeholder="Ej: 178" class="block w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500 sm:text-sm py-2 shadow-sm">
                        @error('estatura_cm') <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="border-t border-gray-100 pt-4">
                    <h4 class="text-sm font-bold text-slate-800 mb-1 flex items-center gap-1"><i class='bx bx-target-lock text-teal-500'></i> Pliegues Cutáneos (Opcional)</h4>
                    <p class="text-xs text-gray-500 mb-4">Si ingresa los 4 pliegues, el sistema calculará automáticamente el <strong>% de Grasa Corporal</strong> usando el método Yuhasz.</p>
                    
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 bg-gray-50 p-4 rounded-xl border border-gray-200">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Tricipital (mm)</label>
                            <input type="number" step="0.1" wire:model="pliegue_tricipital" class="block w-full rounded-md border-gray-300 focus:border-teal-500 focus:ring-teal-500 sm:text-sm py-1.5">
                            @error('pliegue_tricipital') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Subescapular (mm)</label>
                            <input type="number" step="0.1" wire:model="pliegue_subescapular" class="block w-full rounded-md border-gray-300 focus:border-teal-500 focus:ring-teal-500 sm:text-sm py-1.5">
                            @error('pliegue_subescapular') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Supraespinal (mm)</label>
                            <input type="number" step="0.1" wire:model="pliegue_supraespinal" class="block w-full rounded-md border-gray-300 focus:border-teal-500 focus:ring-teal-500 sm:text-sm py-1.5">
                            @error('pliegue_supraespinal') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Abdominal (mm)</label>
                            <input type="number" step="0.1" wire:model="pliegue_abdominal" class="block w-full rounded-md border-gray-300 focus:border-teal-500 focus:ring-teal-500 sm:text-sm py-1.5">
                            @error('pliegue_abdominal') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Pie --}}
            <div class="bg-gray-50 px-6 py-4 border-t border-gray-100 flex justify-end gap-3 shrink-0">
                <button type="button" @click="show = false"
                    class="px-5 py-2.5 rounded-lg border border-gray-300 bg-white text-sm font-bold text-slate-700 hover:bg-gray-50 transition-colors shadow-sm focus:outline-none">
                    Cancelar
                </button>
                <button type="button" wire:click="guardarEvaluacion" wire:loading.attr="disabled"
                    class="px-5 py-2.5 rounded-lg bg-teal-600 hover:bg-teal-700 text-sm font-bold text-white shadow-sm transition-colors focus:outline-none">
                    <span wire:loading.remove wire:target="guardarEvaluacion" class="flex items-center">
                        <i class='bx bx-save mr-2 text-lg'></i> Guardar Medidas
                    </span>
                    <span wire:loading wire:target="guardarEvaluacion" class="flex items-center">
                        <i class='bx bx-loader-alt animate-spin mr-2 text-lg'></i> Procesando...
                    </span>
                </button>
            </div>
        </div>
    </div>

    {{-- MODAL: CONFIRMAR ELIMINACIÓN DE PLAN (Alpine.js) --}}
    <div x-data="{ show: @entangle('modalEliminarPlan') }" x-show="show" x-cloak
        class="fixed inset-0 z-[80] flex items-center justify-center p-4" style="display:none;"
        aria-labelledby="modal-title-eliminar" role="dialog" aria-modal="true">

        {{-- Backdrop --}}
        <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm transition-opacity" 
             @click="show = false" x-show="show"
             x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
        </div>

        {{-- Contenedor del Modal --}}
        <div x-show="show" 
            x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            class="relative bg-white rounded-2xl shadow-2xl w-full max-w-md border border-gray-100 overflow-hidden">
            
            <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                <div class="sm:flex sm:items-start">
                    <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                        <i class='bx bx-trash text-2xl text-red-600'></i>
                    </div>
                    
                    <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                        <h3 class="text-lg font-bold leading-6 text-gray-900" id="modal-title-eliminar">
                            Eliminar Plan Nutricional
                        </h3>
                        <div class="mt-2">
                            <p class="text-sm text-gray-500">
                                ¿Estás seguro de que deseas eliminar este plan programado de la cola? <br><br> 
                                <span class="font-bold text-red-600">El atleta ya no tendrá esta planificación en las fechas indicadas.</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6 border-t border-gray-100">
                <button type="button" wire:click="eliminarPlan" wire:loading.attr="disabled"
                    class="inline-flex w-full justify-center rounded-lg bg-red-600 px-4 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-red-700 sm:ml-3 sm:w-auto transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                    <span wire:loading.remove wire:target="eliminarPlan">Eliminar Plan</span>
                    <span wire:loading wire:target="eliminarPlan"><i class='bx bx-loader-alt animate-spin mr-2'></i> Eliminando...</span>
                </button>
                <button type="button" @click="show = false"
                    class="mt-3 inline-flex w-full justify-center rounded-lg bg-white px-4 py-2.5 text-sm font-bold text-slate-700 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto transition-colors focus:outline-none">
                    Cancelar
                </button>
            </div>
        </div>
    </div>

    {{-- MODAL: VER DETALLES DE LA EVALUACIÓN (Alpine.js) --}}
    <div x-data="{ show: @entangle('modalMostrarEvaluacion') }" @keydown.escape.window="show = false" x-show="show" x-cloak
        class="fixed inset-0 z-[80] flex items-center justify-center p-4" style="display:none;"
        aria-labelledby="modal-title-detalles" role="dialog" aria-modal="true">

        <div class="fixed inset-0 bg-slate-900/10 backdrop-blur-sm transition-opacity" 
             @click="show = false" x-show="show"
             x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
        </div>

        <div x-show="show" 
            x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            class="relative bg-white rounded-2xl shadow-2xl w-full max-w-lg border border-gray-100 overflow-hidden">
            
            <div class="bg-slate-50 px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-bold text-slate-900 flex items-center gap-2" id="modal-title-detalles">
                        <i class='bx bx-id-card text-blue-600 text-xl'></i> Perfil Antropométrico
                    </h3>
                    @if($evaluacion_seleccionada)
                        <p class="text-xs text-gray-500 mt-1">Realizado el {{ \Carbon\Carbon::parse($evaluacion_seleccionada->fecha_evaluacion)->format('d \d\e F, Y') }}</p>
                    @endif
                </div>
                <div class="flex items-center gap-3">
                    <span class="hidden sm:inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-bold text-slate-400 bg-white border border-slate-300 rounded shadow-sm cursor-default">
                        ESC
                    </span>
                    <button type="button" @click="show = false" class="text-gray-400 hover:text-red-500 transition-colors focus:outline-none">
                        <i class='bx bx-x text-3xl'></i>
                    </button>
                </div>
            </div>
            
            @if($evaluacion_seleccionada)
            <div class="p-6">
                {{-- Sección Principal: Peso y Estatura --}}
                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div class="bg-gray-50 rounded-xl p-4 border border-gray-100 text-center">
                        <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Peso Total</p>
                        <p class="text-2xl font-black text-slate-800">{{ $evaluacion_seleccionada->peso_kg }} <span class="text-sm font-medium text-gray-500">kg</span></p>
                    </div>
                    <div class="bg-gray-50 rounded-xl p-4 border border-gray-100 text-center">
                        <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Estatura</p>
                        <p class="text-2xl font-black text-slate-800">{{ $evaluacion_seleccionada->estatura_cm }} <span class="text-sm font-medium text-gray-500">cm</span></p>
                    </div>
                </div>

                {{-- Sección: Composición Corporal --}}
                <div class="mb-6">
                    <h4 class="text-sm font-bold text-slate-800 mb-3 border-b border-gray-100 pb-2">Composición Corporal</h4>
                    <div class="flex items-center justify-between bg-{{ $evaluacion_seleccionada->porcentaje_grasa && $evaluacion_seleccionada->porcentaje_grasa > 15 ? 'amber' : 'green' }}-50 p-4 rounded-lg border border-{{ $evaluacion_seleccionada->porcentaje_grasa && $evaluacion_seleccionada->porcentaje_grasa > 15 ? 'amber' : 'green' }}-100">
                        <div class="flex items-center gap-3">
                            <i class='bx bx-droplet text-2xl text-{{ $evaluacion_seleccionada->porcentaje_grasa && $evaluacion_seleccionada->porcentaje_grasa > 15 ? 'amber' : 'green' }}-600'></i>
                            <span class="font-bold text-slate-700">Porcentaje de Grasa</span>
                        </div>
                        <span class="text-xl font-black text-slate-900">
                            {{ $evaluacion_seleccionada->porcentaje_grasa ? $evaluacion_seleccionada->porcentaje_grasa . '%' : 'N/A' }}
                        </span>
                    </div>
                </div>

                {{-- Sección: Pliegues Cutáneos --}}
                <div>
                    <h4 class="text-sm font-bold text-slate-800 mb-3 border-b border-gray-100 pb-2">Pliegues Cutáneos (mm)</h4>
                    <div class="grid grid-cols-2 gap-y-3 gap-x-6 text-sm">
                        <div class="flex justify-between items-center bg-gray-50 px-3 py-2 rounded-md">
                            <span class="text-gray-600 font-medium">Tricipital</span>
                            <span class="font-bold text-slate-800">{{ $evaluacion_seleccionada->pliegue_tricipital ?? '--' }}</span>
                        </div>
                        <div class="flex justify-between items-center bg-gray-50 px-3 py-2 rounded-md">
                            <span class="text-gray-600 font-medium">Subescapular</span>
                            <span class="font-bold text-slate-800">{{ $evaluacion_seleccionada->pliegue_subescapular ?? '--' }}</span>
                        </div>
                        <div class="flex justify-between items-center bg-gray-50 px-3 py-2 rounded-md">
                            <span class="text-gray-600 font-medium">Supraespinal</span>
                            <span class="font-bold text-slate-800">{{ $evaluacion_seleccionada->pliegue_supraespinal ?? '--' }}</span>
                        </div>
                        <div class="flex justify-between items-center bg-gray-50 px-3 py-2 rounded-md">
                            <span class="text-gray-600 font-medium">Abdominal</span>
                            <span class="font-bold text-slate-800">{{ $evaluacion_seleccionada->pliegue_abdominal ?? '--' }}</span>
                        </div>
                    </div>
                </div>
            </div>
            @endif
            
            <div class="bg-gray-50 px-6 py-4 border-t border-gray-100 flex justify-end">
                <button type="button" @click="show = false"
                    class="px-5 py-2.5 rounded-lg bg-slate-800 hover:bg-slate-900 text-sm font-bold text-white shadow-sm transition-colors focus:outline-none">
                    Cerrar Detalles
                </button>
            </div>
        </div>
    </div>

    {{-- MODAL: CONFIRMAR ELIMINACIÓN DE EVALUACIÓN (Alpine.js) --}}
    <div x-data="{ show: @entangle('modalEliminarEvaluacion') }" x-show="show" x-cloak
        class="fixed inset-0 z-[90] flex items-center justify-center p-4" style="display:none;"
        aria-labelledby="modal-title-eliminar-eval" role="dialog" aria-modal="true">

        <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm transition-opacity" 
             @click="show = false" x-show="show"
             x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
        </div>

        <div x-show="show" 
            x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            class="relative bg-white rounded-2xl shadow-2xl w-full max-w-md border border-gray-100 overflow-hidden">
            
            <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                <div class="sm:flex sm:items-start">
                    <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                        <i class='bx bx-trash text-2xl text-red-600'></i>
                    </div>
                    
                    <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                        <h3 class="text-lg font-bold leading-6 text-gray-900" id="modal-title-eliminar-eval">
                            Eliminar Registro Antropométrico
                        </h3>
                        <div class="mt-2">
                            <p class="text-sm text-gray-500">
                                ¿Estás seguro de que deseas eliminar este registro físico? <br><br> 
                                <span class="font-bold text-red-600">Esto afectará la gráfica del progreso físico del atleta.</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6 border-t border-gray-100">
                <button type="button" wire:click="eliminarEvaluacion" wire:loading.attr="disabled"
                    class="inline-flex w-full justify-center rounded-lg bg-red-600 px-4 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-red-700 sm:ml-3 sm:w-auto transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                    <span wire:loading.remove wire:target="eliminarEvaluacion">Eliminar Registro</span>
                    <span wire:loading wire:target="eliminarEvaluacion"><i class='bx bx-loader-alt animate-spin mr-2'></i> Eliminando...</span>
                </button>
                <button type="button" @click="show = false"
                    class="mt-3 inline-flex w-full justify-center rounded-lg bg-white px-4 py-2.5 text-sm font-bold text-slate-700 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto transition-colors focus:outline-none">
                    Cancelar
                </button>
            </div>
        </div>
    </div>

    <livewire:nucleo-nutricional.historial-planes />
    <livewire:nucleo-nutricional.fundamentos/>
</div>