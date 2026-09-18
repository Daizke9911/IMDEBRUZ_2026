<div x-data="{ showHelp: false }">

    {{--BLOQUE 1--}}
    <div class="grid grid-cols-1 {{ $context === 'global' ? 'md:grid-cols-2' : 'grid-cols-1' }} gap-6 mb-6">
        
        {{--DISTRIBUCION POR DISCIPLINAS--}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 border-t-4 border-t-indigo-500 p-6 {{ $context === 'modulo' ? 'w-full' : 'col-span-1 md:col-span-2 md:row-span-2' }}">
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-indigo-500"></span>
                    <h3 class="text-sm font-bold text-gray-800 tracking-wide uppercase">Distribución por Disciplina</h3>
                </div>
            </div>
            
            <div class="relative h-64 w-full" wire:ignore
                x-data="{
                    initChart() {
                        new Chart(this.$refs.miCanvas, {
                            type: 'bar',
                            data: {
                                labels: @js($this->chartDataDisciplinas['labels']),
                                datasets: [{
                                    label: 'Entrenadores',
                                    data: @js($this->chartDataDisciplinas['data']),
                                    backgroundColor: ['rgba(59, 130, 246, 0.85)', 'rgba(16, 185, 129, 0.85)', 'rgba(139, 92, 246, 0.85)', 'rgba(245, 158, 11, 0.85)', 'rgba(239, 68, 68, 0.85)'],
                                    borderWidth: 0,
                                    borderRadius: 6,
                                    barPercentage: 0.6
                                }]
                            },
                            options: {
                                responsive: true, maintainAspectRatio: false,
                                plugins: { legend: { display: false }, tooltip: { backgroundColor: 'rgba(15, 23, 42, 0.9)', padding: 12, cornerRadius: 8 } },
                                scales: { x: { grid: { display: false }, border: { display: false } }, y: { beginAtZero: true, border: { display: false }, grid: { color: '#f1f5f9' }, ticks: { stepSize: 1 } } }
                            }
                        });
                    }
                }"
                x-init="initChart()">
                <canvas x-ref="miCanvas"></canvas>
            </div>
        </div> 

        {{--LINEA DE TIEMPO--}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 border-t-4 border-t-sky-500 p-6">
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-sky-500"></span>
                    <h3 class="text-sm font-bold text-gray-800 tracking-wide uppercase">Histórico de Ingresos</h3>
                </div>
                <select wire:model.live="rangoTiempo" class="text-xs font-medium border-gray-200 rounded-lg text-gray-600 focus:ring-sky-500 focus:border-sky-500 bg-gray-50 cursor-pointer px-3 py-1.5 shadow-sm outline-none">
                    <option value="hoy">Hoy</option>
                    <option value="esta_semana">Esta semana</option>
                    <option value="este_mes">Este mes</option>
                    <option value="ultimos_6_meses">Últimos 6 meses</option>
                    <option value="este_anio">Este año</option>
                    <option value="siempre">Siempre</option>
                </select>
            </div>
            
            <div class="relative h-64 w-full" wire:ignore
                x-data="{
                    chartInstance: null,
                    initChart() { this.renderChart(@js($this->chartDataTimeline)); },
                    renderChart(chartData) {
                        const ctx = this.$refs.canvasLinea.getContext('2d');
                        const gradient = ctx.createLinearGradient(0, 0, 0, 250);
                        gradient.addColorStop(0, 'rgba(14, 165, 233, 0.25)'); gradient.addColorStop(1, 'rgba(14, 165, 233, 0.0)');
                        this.chartInstance = new Chart(ctx, {
                            type: chartData.type,
                            data: {
                                labels: chartData.labels,
                                datasets: [{
                                    label: 'Nuevos Entrenadores', data: chartData.data, borderColor: '#0ea5e9',
                                    backgroundColor: chartData.type === 'bar' ? '#0ea5e9' : gradient,
                                    borderWidth: chartData.type === 'bar' ? 0 : 3, borderRadius: chartData.type === 'bar' ? 4 : 0,
                                    pointBackgroundColor: '#0ea5e9', pointHoverRadius: 6, tension: 0.35, fill: true,
                                }]
                            },
                            options: {
                                responsive: true, maintainAspectRatio: false,
                                plugins: { legend: { display: false }, tooltip: { backgroundColor: 'rgba(15, 23, 42, 0.9)', padding: 12, cornerRadius: 8 } },
                                scales: { x: { grid: { display: false }, border: { display: false } }, y: { beginAtZero: true, border: { display: false }, grid: { color: '#f1f5f9' }, ticks: { stepSize: 1 } } }
                            }
                        });
                    },
                    updateChart(newData) {
                        if (this.chartInstance) { this.chartInstance.destroy(); }
                        this.renderChart(newData);
                    }
                }"
                x-init="initChart()" @actualizar-linea.window="updateChart($event.detail.data)">
                <canvas x-ref="canvasLinea"></canvas>
            </div>
        </div>
        
        {{-- MAYOR ACTIVIDAD (APP MÓVIL) --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 border-t-4 border-t-amber-500 p-6 {{ $context === 'modulo' ? 'flex-1 min-w-[250px]' : '' }}">
            <div class="flex items-center gap-2 mb-6">
                <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                <h3 class="text-sm font-bold text-gray-800 tracking-wide uppercase">Top Actividad (App Móvil)</h3>
            </div>

            <div class="space-y-5">
                @forelse($this->topEntrenadoresActivos as $index => $auditoria)
                    @if($auditoria->user?->persona?->entrenador)
                        @php
                            $persona = $auditoria->user->persona;
                            $entrenador = $persona->entrenador;
                            $maxAcciones = $this->topEntrenadoresActivos->first()->total_acciones ?? 1;
                            $porcentaje = ($auditoria->total_acciones / $maxAcciones) * 100;
                        @endphp
                        <div class="group flex flex-col gap-1.5">
                            <div class="flex justify-between items-start text-sm">
                                <div class="flex items-center gap-3">
                                    <span class="text-sm font-black text-gray-300 w-4">{{ $index + 1 }}</span>
                                    <div class="flex items-center gap-2">
                                        {{-- Icono cambiado a dispositivo móvil --}}
                                        <div class="w-8 h-8 rounded-full bg-amber-50 border border-amber-200 flex items-center justify-center text-amber-600">
                                            <i class='bx bx-mobile-alt text-lg'></i>
                                        </div>
                                        <div>
                                            <h4 class="font-semibold text-gray-800 group-hover:text-amber-600 transition-colors leading-tight">
                                                {{ $persona->nombre }} {{ $persona->apellido }}
                                            </h4>
                                            <p class="text-xs text-gray-500 mt-0.5">
                                                {{ $entrenador->disciplina?->nombre_disciplina ?? 'Multidisciplinario' }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span class="text-xs font-bold text-amber-700 bg-amber-50 px-2 py-1 rounded-md border border-amber-100 whitespace-nowrap">
                                        {{ $auditoria->total_acciones }} acciones
                                    </span>
                                </div>
                            </div>
                            <div class="w-[calc(100%-2rem)] bg-gray-50 h-1.5 rounded-full overflow-hidden mt-1 ml-7">
                                <div class="bg-amber-400 h-full rounded-full transition-all duration-1000 ease-out" style="width: {{ $porcentaje }}%"></div>
                            </div>
                        </div>
                    @endif
                @empty
                    <div class="flex flex-col items-center justify-center py-6 text-gray-400">
                        <i class='bx bx-mobile-vibration text-4xl mb-2'></i>
                        <p class="text-sm text-center">No hay actividad registrada desde la app.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- BLOQUE 2 --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        
        {{-- Experiencia --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 border-t-4 border-t-emerald-500 p-6">
            <div class="flex items-center gap-2 mb-6">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                <h3 class="text-sm font-bold text-gray-800 tracking-wide uppercase">Nivel de Experiencia    </h3>
            </div>
            <div class="relative h-64 w-full flex justify-center" wire:ignore
                x-data="{
                    initChart() {
                        new Chart(this.$refs.canvasExp, {
                            type: 'doughnut',
                            data: {
                                labels: @js($this->chartDataExperiencia['labels']),
                                datasets: [{
                                    data: @js($this->chartDataExperiencia['data']),
                                    backgroundColor: ['#94a3b8', '#34d399', '#10b981', '#047857'],
                                    borderWidth: 0,
                                    hoverOffset: 4
                                }]
                            },
                            options: {
                                responsive: true, maintainAspectRatio: false, cutout: '70%',
                                plugins: { 
                                    legend: { position: 'right', labels: { usePointStyle: true, boxWidth: 8, font: { size: 12 } } },
                                    tooltip: { backgroundColor: 'rgba(15, 23, 42, 0.9)', padding: 12, cornerRadius: 8 }
                                }
                            }
                        });
                    }
                }" x-init="initChart()">
                <canvas x-ref="canvasExp"></canvas>
            </div>
        </div>

        {{-- Demografía (Edades) --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 border-t-4 border-t-rose-500 p-6">
            <div class="flex items-center gap-2 mb-6">
                <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                <h3 class="text-sm font-bold text-gray-800 tracking-wide uppercase">Demografía (Rango de Edades)</h3>
            </div>
            <div class="relative h-64 w-full flex justify-center" wire:ignore
                x-data="{
                    initChart() {
                        new Chart(this.$refs.canvasEdad, {
                            type: 'doughnut',
                            data: {
                                labels: @js($this->chartDataEdades['labels']),
                                datasets: [{
                                    data: @js($this->chartDataEdades['data']),
                                    backgroundColor: ['#fb7185', '#f43f5e', '#e11d48', '#9f1239'],
                                    borderWidth: 0,
                                    hoverOffset: 4
                                }]
                            },
                            options: {
                                responsive: true, maintainAspectRatio: false, cutout: '70%',
                                plugins: { 
                                    legend: { position: 'right', labels: { usePointStyle: true, boxWidth: 8, font: { size: 12 } } },
                                    tooltip: { backgroundColor: 'rgba(15, 23, 42, 0.9)', padding: 12, cornerRadius: 8 }
                                }
                            }
                        });
                    }
                }" x-init="initChart()">
                <canvas x-ref="canvasEdad"></canvas>
            </div>
        </div>
    </div>

{{-- BLOQUE 3 --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        
        {{-- Carga de Trabajo (Atletas asignados) --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 border-t-4 border-t-orange-500 p-6">
            <div class="flex items-center gap-2 mb-6">
                <span class="w-2 h-2 rounded-full bg-orange-500"></span>
                <h3 class="text-sm font-bold text-gray-800 tracking-wide uppercase">Mayor Carga de Trabajo (Atletas)</h3>
            </div>
            <div class="space-y-5">
                @forelse($this->topEntrenadoresCarga as $index => $entrenador)
                    @php
                        $maxAtletas = $this->topEntrenadoresCarga->first()->atletas_count ?? 1;
                        $porcentaje = ($entrenador->atletas_count / $maxAtletas) * 100;
                    @endphp
                    <div class="group flex flex-col gap-1.5">
                        <div class="flex justify-between items-start text-sm">
                            <div class="flex items-center gap-3">
                                <span class="text-sm font-black text-gray-300 w-4">{{ $index + 1 }}</span>
                                <div class="flex items-center gap-2">
                                    <div class="w-8 h-8 rounded-full bg-gray-100 border border-gray-200 flex items-center justify-center text-gray-500"><i class='bx bx-run'></i></div>
                                    <div>
                                        <h4 class="font-semibold text-gray-800 group-hover:text-orange-600 transition-colors leading-tight">{{ $entrenador->persona->nombre }} {{ $entrenador->persona->apellido }}</h4>
                                        <p class="text-xs text-gray-500 mt-0.5">{{ $entrenador->disciplina?->nombre_disciplina ?? 'N/A' }}</p>
                                    </div>
                                </div>
                            </div>
                            
                            {{-- Contenedor del Badge y el Botón de Redirección --}}
                            <div class="flex items-center justify-end gap-2">
                                <span class="text-xs font-bold text-orange-700 bg-orange-50 px-2 py-1 rounded-md border border-orange-100 whitespace-nowrap">
                                    {{ $entrenador->atletas_count }} atletas
                                </span>
                                <a href="{{ route('personas.entrenadores.show', $entrenador->persona_id) }}" wire:navigate 
                                   class="flex items-center justify-center p-1.5 text-gray-400 hover:text-orange-600 bg-white hover:bg-orange-50 border border-transparent hover:border-orange-200 rounded-md transition-all shadow-sm" 
                                   title="Ver perfil del entrenador">
                                    <i class='bx bx-link-external text-sm'></i>
                                </a>
                            </div>

                        </div>
                        <div class="w-[calc(100%-2rem)] bg-gray-50 h-1.5 rounded-full overflow-hidden mt-1 ml-7">
                            <div class="bg-orange-400 h-full rounded-full transition-all duration-1000 ease-out" style="width: {{ $porcentaje }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-center py-4 text-gray-500">No hay atletas asignados a los entrenadores.</p>
                @endforelse
            </div>
        </div>

        {{-- Cobertura Logística (Clubes/Escuelas) --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 border-t-4 border-t-teal-500 p-6">
            <div class="flex items-center gap-2 mb-6">
                <span class="w-2 h-2 rounded-full bg-teal-500"></span>
                <h3 class="text-sm font-bold text-gray-800 tracking-wide uppercase">Cobertura en Escuelas/Clubes</h3>
            </div>
            <div class="space-y-5">
                @forelse($this->topCoberturaEscuelas as $index => $escuela)
                    @php
                        $maxEntrenadores = $this->topCoberturaEscuelas->first()->entrenadores_count ?? 1;
                        $porcentaje = ($escuela->entrenadores_count / $maxEntrenadores) * 100;
                    @endphp
                    <div class="group flex flex-col gap-1.5">
                        <div class="flex justify-between items-start text-sm">
                            <div class="flex items-center gap-3">
                                <span class="text-sm font-black text-gray-300 w-4">{{ $index + 1 }}</span>
                                <div class="flex items-center gap-2">
                                    <div class="w-8 h-8 rounded-full bg-gray-100 border border-gray-200 flex items-center justify-center text-gray-500"><i class='bx bx-buildings'></i></div>
                                    <div>
                                        <h4 class="font-semibold text-gray-800 group-hover:text-teal-600 transition-colors leading-tight">{{ $escuela->nombre_escuela }}</h4>
                                        <p class="text-xs text-gray-500 mt-0.5">{{ $escuela->identificador_legal ?? 'Sin ID' }}</p>
                                    </div>
                                </div>
                            </div>

                            {{-- Contenedor del Badge y el Botón de Redirección --}}
                            <div class="flex items-center justify-end gap-2">
                                <span class="text-xs font-bold text-teal-700 bg-teal-50 px-2 py-1 rounded-md border border-teal-100 whitespace-nowrap">
                                    {{ $escuela->entrenadores_count }} entrenadores
                                </span>
                                <a href="{{ route('actividades.escuelas.show', $escuela->id) }}" wire:navigate 
                                   class="flex items-center justify-center p-1.5 text-gray-400 hover:text-teal-600 bg-white hover:bg-teal-50 border border-transparent hover:border-teal-200 rounded-md transition-all shadow-sm" 
                                   title="Ver detalle del club/escuela">
                                    <i class='bx bx-link-external text-sm'></i>
                                </a>
                            </div>

                        </div>
                        <div class="w-[calc(100%-2rem)] bg-gray-50 h-1.5 rounded-full overflow-hidden mt-1 ml-7">
                            <div class="bg-teal-400 h-full rounded-full transition-all duration-1000 ease-out" style="width: {{ $porcentaje }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-center py-4 text-gray-500">No hay entrenadores asignados a las escuelas o clubes.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- BLOQUE 4: TARJETAS INFERIORES --}}
    <div class="{{ $context === 'global' ? 'grid grid-cols-1 md:grid-cols-3 gap-6' : 'flex flex-wrap gap-4 mb-6' }}">
        
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 border-t-4 border-t-blue-500 p-6 flex flex-col justify-center {{ $context === 'modulo' ? 'flex-1 min-w-[200px]' : '' }}">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm font-semibold text-gray-500 mb-1">Total Entrenadores</p>
                    <h4 class="text-4xl font-bold text-gray-900">{{ $this->totalEntrenadores }}</h4>
                </div>
                <div class="p-3 bg-blue-50 border border-blue-100 rounded-xl">
                    <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 border-t-4 border-t-emerald-500 p-6 {{ $context === 'modulo' ? 'flex-1 min-w-[200px]' : '' }}">
            <div class="flex items-center gap-2 mb-4">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                <h3 class="text-sm font-bold text-gray-800 tracking-wide uppercase">Por Disciplina</h3>
            </div>
            <ul class="space-y-3">
                @foreach($this->porDisciplina as $disciplina)
                    <li class="flex justify-between items-center group">
                        <span class="text-sm font-medium text-gray-600 group-hover:text-emerald-600 transition-colors">{{ $disciplina->nombre_disciplina }}</span>
                        <span class="text-xs font-bold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-md border border-emerald-100">{{ $disciplina->entrenador_count }}</span>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 border-t-4 border-t-purple-500 p-6 {{ $context === 'modulo' ? 'flex-1 min-w-[200px]' : '' }}">
            <div class="flex items-center gap-2 mb-4">
                <span class="w-2 h-2 rounded-full bg-purple-500"></span>
                <h3 class="text-sm font-bold text-gray-800 tracking-wide uppercase">Por Género</h3>
            </div>
            <ul class="space-y-3">
                @foreach($this->porGenero as $genero)
                    <li class="flex justify-between items-center group">
                        <span class="text-sm font-medium text-gray-600 group-hover:text-purple-600 transition-colors">{{ $genero->descripcion }}</span>
                        <span class="text-xs font-bold text-purple-700 bg-purple-50 px-2.5 py-1 rounded-md border border-purple-100">{{ $genero->personas_count }}</span>
                    </li>
                @endforeach
            </ul>
        </div>

    </div>
</div>