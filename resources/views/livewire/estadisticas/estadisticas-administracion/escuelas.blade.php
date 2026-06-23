<div x-data="{ showHelp: false }">

    {{-- BLOQUE 1: DISTRIBUCIÓN Y SUPERVISIÓN --}}
    <div class="grid grid-cols-1 {{ $context === 'global' ? 'md:grid-cols-2' : 'grid-cols-1' }} gap-6 mb-6">
        
        {{--DISTRIBUCION POR TIPO DE ORGANIZACIÓN--}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 border-t-4 border-t-fuchsia-500 p-6 {{ $context === 'modulo' ? 'w-full' : 'col-span-1 md:col-span-2 md:row-span-2' }}">
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-fuchsia-500"></span>
                    <h3 class="text-sm font-bold text-gray-800 tracking-wide uppercase">Distribución por Tipo de Organización</h3>
                </div>
            </div>
            
            <div class="relative h-64 w-full" wire:ignore
                x-data="{
                    initChart() {
                        new Chart(this.$refs.miCanvas, {
                            type: 'bar',
                            data: {
                                labels: @js($this->chartDataTipos['labels']),
                                datasets: [{
                                    label: 'Organizaciones', data: @js($this->chartDataTipos['data']),
                                    backgroundColor: ['rgba(217, 70, 239, 0.85)', 'rgba(168, 85, 247, 0.85)', 'rgba(139, 92, 246, 0.85)', 'rgba(99, 102, 241, 0.85)', 'rgba(59, 130, 246, 0.85)'],
                                    borderWidth: 0, borderRadius: 6, barPercentage: 0.6
                                }]
                            },
                            options: {
                                responsive: true, maintainAspectRatio: false,
                                plugins: { legend: { display: false }, tooltip: { backgroundColor: 'rgba(15, 23, 42, 0.9)', padding: 12, cornerRadius: 8 } },
                                scales: { x: { grid: { display: false }, border: { display: false } }, y: { beginAtZero: true, border: { display: false }, grid: { color: '#f1f5f9' }, ticks: { stepSize: 1 } } }
                            }
                        });
                    }
                }" x-init="initChart()">
                <canvas x-ref="miCanvas"></canvas>
            </div>
        </div> 

        {{--LINEA DE TIEMPO DE SUPERVISIONES--}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 border-t-4 border-t-cyan-500 p-6">
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-cyan-500"></span>
                    <h3 class="text-sm font-bold text-gray-800 tracking-wide uppercase">Histórico de Supervisiones</h3>
                </div>
                <select wire:model.live="rangoTiempo" class="text-xs font-medium border-gray-200 rounded-lg text-gray-600 focus:ring-cyan-500 focus:border-cyan-500 bg-gray-50 cursor-pointer px-3 py-1.5 shadow-sm outline-none">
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
                    initChart() { this.renderChart(@js($this->chartDataVerificaciones)); },
                    renderChart(chartData) {
                        const ctx = this.$refs.canvasLinea.getContext('2d');
                        const gradient = ctx.createLinearGradient(0, 0, 0, 250);
                        gradient.addColorStop(0, 'rgba(6, 182, 212, 0.25)'); gradient.addColorStop(1, 'rgba(6, 182, 212, 0.0)');
                        this.chartInstance = new Chart(ctx, {
                            type: chartData.type,
                            data: {
                                labels: chartData.labels,
                                datasets: [{
                                    label: 'Visitas Realizadas', data: chartData.data, borderColor: '#06b6d4',
                                    backgroundColor: chartData.type === 'bar' ? '#06b6d4' : gradient,
                                    borderWidth: chartData.type === 'bar' ? 0 : 3, borderRadius: chartData.type === 'bar' ? 4 : 0,
                                    pointBackgroundColor: '#06b6d4', pointHoverRadius: 6, tension: 0.35, fill: true,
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
                }" x-init="initChart()" @actualizar-linea.window="updateChart($event.detail.data)">
                <canvas x-ref="canvasLinea"></canvas>
            </div>
        </div>
    </div>

    {{-- BLOQUE 2: ESTRATEGIA Y GEOGRAFÍA --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        
        {{-- Indicador de Cumplimiento Legal --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 border-t-4 border-t-emerald-500 p-6">
            <h3 class="text-sm font-bold text-gray-800 uppercase mb-4">Constitución Legal</h3>
            <div class="flex items-end gap-3 mb-2">
                <span class="text-4xl font-black text-emerald-600">{{ $this->statsLegalidad['porcentaje'] }}%</span>
                <span class="text-sm text-gray-500 mb-1">registrados</span>
            </div>
            <div class="w-full bg-gray-100 rounded-full h-2">
                <div class="bg-emerald-500 h-2 rounded-full" style="width: {{ $this->statsLegalidad['porcentaje'] }}%"></div>
            </div>
            <p class="text-xs text-gray-400 mt-3"><i class='bx bx-check-shield text-emerald-500 mr-1'></i> {{ $this->statsLegalidad['legales'] }} de {{ $this->statsLegalidad['total'] }} organizaciones cumplen con la formalidad legal exigida.</p>
        </div>

        {{-- Top Comunidades --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 border-t-4 border-t-orange-500 p-6 col-span-1 md:col-span-2">
            <div class="flex items-center gap-2 mb-6">
                <span class="w-2 h-2 rounded-full bg-orange-500"></span>
                <h3 class="text-sm font-bold text-gray-800 tracking-wide uppercase">Presencia por Comunidades (Top 5)</h3>
            </div>
            <div class="space-y-4">
                @forelse($this->topComunidades as $index => $comunidad)
                    @php
                        $maxClubes = $this->topComunidades->first()->total ?? 1;
                        $porcentaje = ($comunidad->total / $maxClubes) * 100;
                    @endphp
                    <div class="group flex flex-col gap-1.5">
                        <div class="flex justify-between items-start text-sm">
                            <div class="flex items-center gap-3">
                                <span class="text-sm font-black text-gray-300 w-4">{{ $index + 1 }}</span>
                                <div class="flex items-center gap-2">
                                    <div class="w-7 h-7 rounded-full bg-gray-100 border border-gray-200 flex items-center justify-center text-gray-500"><i class='bx bx-map-alt'></i></div>
                                    <h4 class="font-semibold text-gray-800 group-hover:text-orange-600 transition-colors">{{ $comunidad->nombre }}</h4>
                                </div>
                            </div>
                            <span class="text-xs font-bold text-orange-700 bg-orange-50 px-2 py-1 rounded-md border border-orange-100">{{ $comunidad->total }} sedes</span>
                        </div>
                        <div class="w-[calc(100%-2rem)] bg-gray-50 h-1.5 rounded-full overflow-hidden mt-1 ml-7">
                            <div class="bg-orange-400 h-full rounded-full transition-all duration-1000 ease-out" style="width: {{ $porcentaje }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-center py-4 text-gray-500">No hay información geográfica disponible.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- BLOQUE 3: TARJETAS INFERIORES --}}
    <div class="{{ $context === 'global' ? 'grid grid-cols-1 md:grid-cols-3 gap-6' : 'flex flex-wrap gap-4 mb-6' }}">
        
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 border-t-4 border-t-blue-500 p-6 flex flex-col justify-center {{ $context === 'modulo' ? 'flex-1 min-w-[200px]' : '' }}">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm font-semibold text-gray-500 mb-1">Total Organizaciones</p>
                    <h4 class="text-4xl font-bold text-gray-900">{{ $this->totalClubes }}</h4>
                </div>
                <div class="p-3 bg-blue-50 border border-blue-100 rounded-xl">
                    <i class='bx bx-buildings text-2xl text-blue-600'></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 border-t-4 border-t-rose-500 p-6 {{ $context === 'modulo' ? 'flex-1 min-w-[200px]' : '' }}">
            <div class="flex items-center gap-2 mb-4">
                <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                <h3 class="text-sm font-bold text-gray-800 tracking-wide uppercase">Estatus Operativo</h3>
            </div>
            <ul class="space-y-3">
                @foreach($this->porEstatus as $estatus)
                    <li class="flex justify-between items-center group">
                        <span class="text-sm font-medium text-gray-600 uppercase group-hover:text-rose-600 transition-colors">{{ $estatus->estatus }}</span>
                        <span class="text-xs font-bold text-rose-700 bg-rose-50 px-2.5 py-1 rounded-md border border-rose-100">{{ $estatus->total }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    {{-- BLOQUE 3: INFRAESTRUCTURA Y DIVERSIDAD DEPORTIVA --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        
        {{-- Ocupación de Instalaciones (Saturación) --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 border-t-4 border-t-red-500 p-6">
            <div class="flex items-center gap-2 mb-6">
                <span class="w-2 h-2 rounded-full bg-red-500"></span>
                <h3 class="text-sm font-bold text-gray-800 tracking-wide uppercase">Saturación de Instalaciones (Top 5)</h3>
            </div>
            <div class="space-y-5">
                @forelse($this->topInstalacionesOcupadas as $index => $instalacion)
                    @php
                        $maxOcupacion = $this->topInstalacionesOcupadas->first()->escuelas_clubes_count ?? 1;
                        $porcentaje = ($instalacion->escuelas_clubes_count / $maxOcupacion) * 100;
                    @endphp
                    <div class="group flex flex-col gap-1.5">
                        <div class="flex justify-between items-start text-sm">
                            <div class="flex items-center gap-3">
                                <span class="text-sm font-black text-gray-300 w-4">{{ $loop->iteration }}</span>
                                <div class="flex items-center gap-2">
                                    <div class="w-8 h-8 rounded-full bg-gray-100 border border-gray-200 flex items-center justify-center text-gray-500"><i class='bx bx-map-pin'></i></div>
                                    <div>
                                        <h4 class="font-semibold text-gray-800 group-hover:text-red-600 transition-colors leading-tight">{{ $instalacion->nombre_instalacion }}</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center justify-end gap-2">
                                <span class="text-xs font-bold text-red-700 bg-red-50 px-2 py-1 rounded-md border border-red-100 whitespace-nowrap">{{ $instalacion->escuelas_clubes_count }} clubes</span>
                            </div>
                        </div>
                        <div class="w-[calc(100%-2rem)] bg-gray-50 h-1.5 rounded-full overflow-hidden mt-1 ml-7">
                            <div class="bg-red-400 h-full rounded-full transition-all duration-1000 ease-out" style="width: {{ $porcentaje }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-center py-4 text-gray-500">No hay clubes asignados a instalaciones.</p>
                @endforelse
            </div>
        </div>

        {{-- Diversidad Deportiva --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 border-t-4 border-t-indigo-500 p-6">
            <div class="flex items-center gap-2 mb-6">
                <span class="w-2 h-2 rounded-full bg-indigo-500"></span>
                <h3 class="text-sm font-bold text-gray-800 tracking-wide uppercase">Diversidad Deportiva</h3>
            </div>
            <div class="relative h-64 w-full flex justify-center" wire:ignore
                x-data="{
                    initChart() {
                        new Chart(this.$refs.canvasDiversidad, {
                            type: 'doughnut',
                            data: {
                                labels: @js($this->chartDataDiversidad['labels']),
                                datasets: [{
                                    data: @js($this->chartDataDiversidad['data']),
                                    backgroundColor: ['#6366f1', '#a855f7', '#cbd5e1'],
                                    borderWidth: 0, hoverOffset: 4
                                }]
                            },
                            options: {
                                responsive: true, maintainAspectRatio: false, cutout: '70%',
                                plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8, font: { size: 12 } } }, tooltip: { backgroundColor: 'rgba(15, 23, 42, 0.9)', padding: 12, cornerRadius: 8 } }
                            }
                        });
                    }
                }" x-init="initChart()">
                <canvas x-ref="canvasDiversidad"></canvas>
            </div>
        </div>
    </div>

    {{-- BLOQUE 4: CALIDAD Y COBERTURA ADMINISTRATIVA --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        
        {{-- Semáforo de Auditorías --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 border-t-4 border-t-amber-500 p-6">
            <h3 class="text-sm font-bold text-gray-800 uppercase mb-4">Cobertura de Auditorías</h3>
            <div class="flex items-end gap-3 mb-2">
                <span class="text-4xl font-black text-amber-500">{{ $this->statsAuditorias['porcentaje'] }}%</span>
                <span class="text-sm text-gray-500 mb-1">inspeccionados</span>
            </div>
            <div class="w-full bg-gray-100 rounded-full h-2">
                <div class="bg-amber-400 h-2 rounded-full" style="width: {{ $this->statsAuditorias['porcentaje'] }}%"></div>
            </div>
            <p class="text-xs text-gray-400 mt-3">
                <i class='bx bx-error-circle text-amber-500 mr-1'></i> Faltan <strong>{{ $this->statsAuditorias['pendientes'] }}</strong> clubes activos por recibir visitas de supervisión este año.
            </p>
        </div>

        {{-- Madurez Institucional --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 border-t-4 border-t-blue-500 p-6 col-span-1 md:col-span-2">
            <div class="flex items-center gap-2 mb-6">
                <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                <h3 class="text-sm font-bold text-gray-800 tracking-wide uppercase">Madurez Institucional (Antigüedad)</h3>
            </div>
            <div class="relative h-32 w-full flex justify-center" wire:ignore
                x-data="{
                    initChart() {
                        new Chart(this.$refs.canvasMadurez, {
                            type: 'bar',
                            data: {
                                labels: @js($this->chartDataMadurez['labels']),
                                datasets: [{
                                    label: 'Clubes',
                                    data: @js($this->chartDataMadurez['data']),
                                    backgroundColor: ['#93c5fd', '#3b82f6', '#1e3a8a'],
                                    borderWidth: 0, borderRadius: 6, barPercentage: 0.5
                                }]
                            },
                            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, indexAxis: 'y', scales: { x: { grid: { display: false } }, y: { grid: { display: false } } } }
                        });
                    }
                }" x-init="initChart()">
                <canvas x-ref="canvasMadurez"></canvas>
            </div>
        </div>
    </div>

    {{-- BLOQUE 5: RENDIMIENTO Y CAPACIDAD --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        
        {{-- Densidad Poblacional Deportiva --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 border-t-4 border-t-teal-500 p-6">
            <div class="flex items-center gap-2 mb-6">
                <span class="w-2 h-2 rounded-full bg-teal-500"></span>
                <h3 class="text-sm font-bold text-gray-800 tracking-wide uppercase">Mayor Densidad Deportiva</h3>
            </div>
            <div class="space-y-5">
                @forelse($this->topClubesPoblacion as $index => $club)
                    @php
                        $maxPoblacion = $this->topClubesPoblacion->first()->atletas_count ?? 1;
                        $porcentaje = ($club->atletas_count / $maxPoblacion) * 100;
                    @endphp
                    <div class="group flex flex-col gap-1.5">
                        <div class="flex justify-between items-start text-sm">
                            <div class="flex items-center gap-3">
                                <span class="text-sm font-black text-gray-300 w-4">{{ $loop->iteration }}</span>
                                <div class="flex items-center gap-2">
                                    <div class="w-8 h-8 rounded-full bg-gray-100 border border-gray-200 flex items-center justify-center text-gray-500"><i class='bx bx-group'></i></div>
                                    <h4 class="font-semibold text-gray-800 group-hover:text-teal-600 transition-colors">{{ $club->nombre_escuela }}</h4>
                                </div>
                            </div>
                            <span class="text-xs font-bold text-teal-700 bg-teal-50 px-2 py-1 rounded-md border border-teal-100 whitespace-nowrap">{{ $club->atletas_count }} atletas</span>
                        </div>
                        <div class="w-[calc(100%-2rem)] bg-gray-50 h-1.5 rounded-full overflow-hidden mt-1 ml-7">
                            <div class="bg-teal-400 h-full rounded-full transition-all duration-1000 ease-out" style="width: {{ $porcentaje }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-center py-4 text-gray-500">No hay atletas asignados a los clubes.</p>
                @endforelse
            </div>
        </div>

        {{-- Ratio de Calidad de Atención (Alerta) --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 border-t-4 border-t-rose-500 p-6">
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                    <h3 class="text-sm font-bold text-gray-800 tracking-wide uppercase">Riesgo: Ratio Atleta/Entrenador</h3>
                </div>
                <i class='bx bx-shield-quarter text-rose-500 text-xl' title="Evaluación de saturación técnica"></i>
            </div>
            <div class="space-y-4">
                @forelse($this->ratiosCalidad as $index => $item)
                    <div class="flex items-center justify-between p-3 rounded-lg bg-gray-50 border border-gray-100 hover:border-{{ $item->color }}-200 transition-all">
                        <div class="flex flex-col">
                            <h4 class="font-semibold text-gray-800 text-sm">{{ $item->nombre }}</h4>
                            <p class="text-xs text-gray-500">{{ $item->entrenadores }} entrenadores para {{ $item->atletas }} atletas</p>
                        </div>
                        <div class="flex flex-col items-end gap-1">
                            <span class="text-xs font-bold text-{{ $item->color }}-700 bg-{{ $item->color }}-100 px-2.5 py-1 rounded-md">
                                Ratio {{ $item->ratio }}:1
                            </span>
                            <span class="text-[10px] uppercase font-bold text-{{ $item->color }}-500">{{ $item->riesgo }}</span>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-center py-4 text-gray-500">No hay datos suficientes para calcular ratios.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- BLOQUE 6: RIESGO LEGAL Y GESTIÓN OPERATIVA --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        
        {{-- Matriz de Riesgo Legal-Operativo --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 border-t-4 border-t-slate-800 p-6">
            <div class="flex items-center gap-2 mb-6">
                <span class="w-2 h-2 rounded-full bg-slate-800"></span>
                <h3 class="text-sm font-bold text-gray-800 tracking-wide uppercase">Matriz de Riesgo Institucional</h3>
            </div>
            
            <div class="grid grid-cols-2 gap-4 h-56">
                {{-- Cuadrante Verde (Óptimo) --}}
                <div class="bg-emerald-50 rounded-lg p-4 flex flex-col justify-center items-center border border-emerald-100 relative group overflow-hidden">
                    <div class="absolute inset-0 bg-emerald-500 translate-y-full group-hover:translate-y-0 transition-transform duration-300 ease-in-out opacity-10"></div>
                    <span class="text-3xl font-black text-emerald-600">{{ $this->matrizRiesgo['optimo'] }}</span>
                    <span class="text-xs font-bold text-emerald-800 uppercase mt-1 text-center">Activos y Legales</span>
                    <span class="text-[10px] text-emerald-600 mt-1">Escenario Ideal</span>
                </div>
                
                {{-- Cuadrante Rojo (Riesgo Crítico) --}}
                <div class="bg-red-50 rounded-lg p-4 flex flex-col justify-center items-center border border-red-100 relative group overflow-hidden">
                    <div class="absolute inset-0 bg-red-500 translate-y-full group-hover:translate-y-0 transition-transform duration-300 ease-in-out opacity-10"></div>
                    <span class="text-3xl font-black text-red-600">{{ $this->matrizRiesgo['riesgo'] }}</span>
                    <span class="text-xs font-bold text-red-800 uppercase mt-1 text-center">Activos No Legales</span>
                    <span class="text-[10px] text-red-600 mt-1">Prioridad Legal</span>
                </div>

                {{-- Cuadrante Amarillo (Oportunidad / Rescate) --}}
                <div class="bg-amber-50 rounded-lg p-4 flex flex-col justify-center items-center border border-amber-100 relative group overflow-hidden">
                    <div class="absolute inset-0 bg-amber-500 translate-y-full group-hover:translate-y-0 transition-transform duration-300 ease-in-out opacity-10"></div>
                    <span class="text-3xl font-black text-amber-600">{{ $this->matrizRiesgo['rescate'] }}</span>
                    <span class="text-xs font-bold text-amber-800 uppercase mt-1 text-center">Inactivos Legales</span>
                    <span class="text-[10px] text-amber-600 mt-1">Requieren Rescate</span>
                </div>

                {{-- Cuadrante Gris (Proyectos Caídos) --}}
                <div class="bg-slate-50 rounded-lg p-4 flex flex-col justify-center items-center border border-slate-200 relative group overflow-hidden">
                    <div class="absolute inset-0 bg-slate-500 translate-y-full group-hover:translate-y-0 transition-transform duration-300 ease-in-out opacity-10"></div>
                    <span class="text-3xl font-black text-slate-600">{{ $this->matrizRiesgo['inactivo'] }}</span>
                    <span class="text-xs font-bold text-slate-700 uppercase mt-1 text-center">Inactivos No Legales</span>
                    <span class="text-[10px] text-slate-500 mt-1">Abandonados</span>
                </div>
            </div>
        </div>

        {{-- Rendimiento de Supervisión (Top Visitadores) --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 border-t-4 border-t-cyan-600 p-6">
            <div class="flex items-center gap-2 mb-6">
                <span class="w-2 h-2 rounded-full bg-cyan-600"></span>
                <h3 class="text-sm font-bold text-gray-800 tracking-wide uppercase">Top Visitadores (Este Año)</h3>
            </div>
            <div class="space-y-4">
                @forelse($this->topVisitadores as $index => $visitador)
                    @php
                        $maxVisitas = $this->topVisitadores->first()->total ?? 1;
                        $porcentaje = ($visitador->total / $maxVisitas) * 100;
                    @endphp
                    <div class="group flex flex-col gap-1.5">
                        <div class="flex justify-between items-start text-sm">
                            <div class="flex items-center gap-3">
                                <span class="text-sm font-black text-gray-300 w-4">{{ $loop->iteration }}</span>
                                <div class="flex items-center gap-2">
                                    <div class="w-8 h-8 rounded-full bg-gray-100 border border-gray-200 flex items-center justify-center text-gray-500"><i class='bx bx-walk'></i></div>
                                    <h4 class="font-semibold text-gray-800 group-hover:text-cyan-600 transition-colors">{{ $visitador->visitador_nombre ?? 'No especificado' }}</h4>
                                </div>
                            </div>
                            <span class="text-xs font-bold text-cyan-700 bg-cyan-50 px-2 py-1 rounded-md border border-cyan-100">{{ $visitador->total }} auditorías</span>
                        </div>
                        <div class="w-[calc(100%-2rem)] bg-gray-50 h-1.5 rounded-full overflow-hidden mt-1 ml-7">
                            <div class="bg-cyan-500 h-full rounded-full transition-all duration-1000 ease-out" style="width: {{ $porcentaje }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-center py-4 text-gray-500">No hay registros de visitas este año.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- BLOQUE 7: DEMOGRAFÍA Y EQUIDAD DE GÉNERO --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        
        {{-- Equidad de Género (Clubes Top) --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 border-t-4 border-t-fuchsia-400 p-6">
            <div class="flex items-center gap-2 mb-6">
                <span class="w-2 h-2 rounded-full bg-fuchsia-400"></span>
                <h3 class="text-sm font-bold text-gray-800 tracking-wide uppercase">Equidad de Género (Top 5 Clubes)</h3>
            </div>
            <div class="relative h-64 w-full" wire:ignore
                x-data="{
                    initChart() {
                        new Chart(this.$refs.canvasEquidad, {
                            type: 'bar',
                            data: {
                                labels: @js($this->chartDataEquidad['labels']),
                                datasets: [
                                    {
                                        label: 'Masculino',
                                        data: @js($this->chartDataEquidad['masculinos']),
                                        backgroundColor: '#60a5fa', // Blue-400
                                        borderRadius: 4
                                    },
                                    {
                                        label: 'Femenino',
                                        data: @js($this->chartDataEquidad['femeninos']),
                                        backgroundColor: '#f472b6', // Pink-400
                                        borderRadius: 4
                                    }
                                ]
                            },
                            options: {
                                responsive: true, maintainAspectRatio: false,
                                plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8 } }, tooltip: { backgroundColor: 'rgba(15, 23, 42, 0.9)' } },
                                scales: { x: { stacked: true, grid: { display: false } }, y: { stacked: true, border: { display: false } } }
                            }
                        });
                    }
                }" x-init="initChart()">
                <canvas x-ref="canvasEquidad"></canvas>
            </div>
        </div>

        {{-- Generación de Dirigentes --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 border-t-4 border-t-amber-600 p-6">
            <div class="flex items-center gap-2 mb-6">
                <span class="w-2 h-2 rounded-full bg-amber-600"></span>
                <h3 class="text-sm font-bold text-gray-800 tracking-wide uppercase">Generación Dirigente (Presidentes)</h3>
            </div>
            <div class="relative h-64 w-full flex justify-center" wire:ignore
                x-data="{
                    initChart() {
                        new Chart(this.$refs.canvasDirigencia, {
                            type: 'pie',
                            data: {
                                labels: @js($this->chartDataDirigencia['labels']),
                                datasets: [{
                                    data: @js($this->chartDataDirigencia['data']),
                                    backgroundColor: ['#fbbf24', '#f59e0b', '#b45309'],
                                    borderWidth: 0, hoverOffset: 4
                                }]
                            },
                            options: {
                                responsive: true, maintainAspectRatio: false,
                                plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8, font: { size: 12 } } }, tooltip: { backgroundColor: 'rgba(15, 23, 42, 0.9)', padding: 12, cornerRadius: 8 } }
                            }
                        });
                    }
                }" x-init="initChart()">
                <canvas x-ref="canvasDirigencia"></canvas>
            </div>
        </div>
    </div>
</div>