<div>
    <div class="grid grid-cols-1 {{ $context === 'global' ? 'md:grid-cols-2' : 'grid-cols-1' }} gap-6 mb-6">
        
        {{--DISTRIBUCION POR CARGOS--}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 border-t-4 border-t-indigo-500 p-6 mb-6 {{ $context === 'modulo' ? 'w-full' : 'col-span-1 md:col-span-2 md:row-span-2' }}">
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-indigo-500"></span>
                    <h3 class="text-sm font-bold text-gray-800 tracking-wide uppercase">Distribución por Cargo</h3>
                </div>
            </div>
            
            <div class="relative h-64 w-full" wire:ignore
                x-data="{
                    initChart() {
                        new Chart(this.$refs.miCanvas, {
                            type: 'bar',
                            data: {
                                labels: @js($this->chartDataCargos['labels']),
                                datasets: [{
                                    label: 'Trabajadores',
                                    data: @js($this->chartDataCargos['data']),
                                    backgroundColor: [
                                        'rgba(59, 130, 246, 0.85)', // Blue
                                        'rgba(16, 185, 129, 0.85)', // Green
                                        'rgba(139, 92, 246, 0.85)', // Purple
                                        'rgba(245, 158, 11, 0.85)', // Amber
                                        'rgba(239, 68, 68, 0.85)',  // Red
                                    ],
                                    borderWidth: 0,
                                    borderRadius: 6,
                                    barPercentage: 0.6
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                plugins: {
                                    legend: { display: false },
                                    tooltip: {
                                        backgroundColor: 'rgba(15, 23, 42, 0.9)',
                                        padding: 12,
                                        cornerRadius: 8,
                                    }
                                },
                                scales: {
                                    x: {
                                        grid: { display: false },
                                        border: { display: false },
                                        ticks: { color: '#64748b' }
                                    },
                                    y: {
                                        beginAtZero: true,
                                        border: { display: false },
                                        grid: { color: '#f1f5f9' },
                                        ticks: { stepSize: 1, color: '#94a3b8' }
                                    }
                                }
                            }
                        });
                    }
                }"
                x-init="initChart()"
            >
                <canvas x-ref="miCanvas"></canvas>
            </div>
        </div> 

        {{--LINEA DE TIEMPO--}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 border-t-4 border-t-sky-500 p-6">
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-sky-500"></span>
                    <h3 class="text-sm font-bold text-gray-800 tracking-wide uppercase">Histórico de Registros</h3>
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
                    
                    initChart() {
                        // Inicializamos leyendo el array computado por primera vez
                        this.renderChart(@js($this->chartDataTimeline));
                    },

                    renderChart(chartData) {
                        const ctx = this.$refs.canvasLinea.getContext('2d');
                        
                        // Degradado solo útil para el gráfico de línea
                        const gradient = ctx.createLinearGradient(0, 0, 0, 250);
                        gradient.addColorStop(0, 'rgba(14, 165, 233, 0.25)');
                        gradient.addColorStop(1, 'rgba(14, 165, 233, 0.0)');

                        this.chartInstance = new Chart(ctx, {
                            type: chartData.type, // 'line' o 'bar' dinámico
                            data: {
                                labels: chartData.labels,
                                datasets: [{
                                    label: 'Nuevos Ingresos',
                                    data: chartData.data,
                                    borderColor: '#0ea5e9',
                                    // Si es barra lo rellenamos sólido, si es línea usamos el degradado
                                    backgroundColor: chartData.type === 'bar' ? '#0ea5e9' : gradient,
                                    // Si es barra quitamos el borde externo
                                    borderWidth: chartData.type === 'bar' ? 0 : 3,
                                    borderRadius: chartData.type === 'bar' ? 4 : 0,
                                    pointBackgroundColor: '#0ea5e9',
                                    pointHoverRadius: 6,
                                    tension: 0.35,
                                    fill: true,
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                plugins: { 
                                    legend: { display: false },
                                    tooltip: { backgroundColor: 'rgba(15, 23, 42, 0.9)', padding: 12, cornerRadius: 8 }
                                },
                                scales: {
                                    x: { grid: { display: false }, border: { display: false }, ticks: { font: { size: 11 } } },
                                    y: { beginAtZero: true, border: { display: false }, grid: { color: '#f1f5f9' }, ticks: { stepSize: 1 } }
                                }
                            }
                        });
                    },

                    updateChart(newData) {
                        if (this.chartInstance) {
                            this.chartInstance.destroy();
                        }
                        
                        this.renderChart(newData);
                    }
                }"
                x-init="initChart()"
                @actualizar-linea.window="updateChart($event.detail.data)" 
            >
                <canvas x-ref="canvasLinea"></canvas>
            </div>
        </div>
        
        {{--MAYOR ACTIVIDAD DE USUARIOS--}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 border-t-4 border-t-amber-500 p-6 {{ $context === 'modulo' ? 'flex-1 min-w-[250px]' : '' }}">
            <div class="flex items-center gap-2 mb-6">
                <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                <h3 class="text-sm font-bold text-gray-800 tracking-wide uppercase">Mayor Actividad</h3>
            </div>

            <div class="space-y-5">
                @forelse($this->topTrabajadoresActivos as $index => $auditoria)
                    {{-- Verificamos que el usuario tenga un trabajador asociado para no romper la vista --}}
                    @if($auditoria->user?->persona?->trabajador)
                        @php
                            $persona = $auditoria->user->persona;
                            $trabajador = $persona->trabajador;
                            
                            // Calculamos el porcentaje basado en el usuario más activo (el primero del array)
                            $maxAcciones = $this->topTrabajadoresActivos->first()->total_acciones ?? 1;
                            $porcentaje = ($auditoria->total_acciones / $maxAcciones) * 100;
                        @endphp

                        <div class="group flex flex-col gap-1.5">
                            <div class="flex justify-between items-start text-sm">
                                <div class="flex items-center gap-3">
                                    <span class="text-sm font-black text-gray-300 w-4">{{ $index + 1 }}</span>
                                    
                                    <div class="flex items-center gap-2">
                                        <div class="w-8 h-8 rounded-full bg-gray-100 border border-gray-200 flex items-center justify-center text-gray-500">
                                            <i class='bx bx-user'></i>
                                        </div>
                                        <div>
                                            <h4 class="font-semibold text-gray-800 group-hover:text-amber-600 transition-colors leading-tight">
                                                {{ $persona->nombre }} {{ $persona->apellido }}
                                            </h4>
                                            <p class="text-xs text-gray-500 mt-0.5">
                                                {{ $trabajador->cargo?->nombre_cargo ?? 'Sin cargo asignado' }}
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
                        <i class='bx bx-history text-4xl mb-2'></i>
                        <p class="text-sm text-center">No hay registros de actividad aún.</p>
                    </div>
                @endforelse
            </div>
        </div>

    </div>

    <div class="{{ $context === 'global' ? 'grid grid-cols-1 md:grid-cols-3 gap-6' : 'flex flex-wrap gap-4 mb-6' }}">
        
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 border-t-4 border-t-blue-500 p-6 flex flex-col justify-center {{ $context === 'modulo' ? 'flex-1 min-w-[200px]' : '' }}">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm font-semibold text-gray-500 mb-1">Total Trabajadores</p>
                    <h4 class="text-4xl font-bold text-gray-900">{{ $this->totalTrabajadores }}</h4>
                </div>
                <div class="p-3 bg-blue-50 border border-blue-100 rounded-xl">
                    <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 border-t-4 border-t-emerald-500 p-6 {{ $context === 'modulo' ? 'flex-1 min-w-[200px]' : '' }}">
            <div class="flex items-center gap-2 mb-4">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                <h3 class="text-sm font-bold text-gray-800 tracking-wide uppercase">Por Cargo</h3>
            </div>
            <ul class="space-y-3">
                @foreach($this->porCargo as $cargo)
                    <li class="flex justify-between items-center group">
                        <span class="text-sm font-medium text-gray-600 group-hover:text-emerald-600 transition-colors">{{ $cargo->nombre_cargo }}</span>
                        <span class="text-xs font-bold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-md border border-emerald-100">{{ $cargo->trabajadores_count }}</span>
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