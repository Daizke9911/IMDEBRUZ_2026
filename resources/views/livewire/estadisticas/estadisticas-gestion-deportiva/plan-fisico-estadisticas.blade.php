<div>
    {{-- MÉTRICAS DE RENDIMIENTO --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
        
        {{-- Tarjeta 1: Total de Planes --}}
        <div class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-1">Total de Planes</p>
                <p class="text-3xl font-bold text-slate-800">{{ $totalPlanes }}</p>
            </div>
            <div class="h-14 w-14 rounded-full bg-blue-50 text-blue-500 flex items-center justify-center text-3xl">
                <i class='bx bx-clipboard'></i>
            </div>
        </div>

        {{-- Tarjeta 2: Planes Activos --}}
        <div class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-1">Planes Activos</p>
                <p class="text-3xl font-bold text-green-600">{{ $planesActivos }}</p>
            </div>
            <div class="h-14 w-14 rounded-full bg-green-50 text-green-500 flex items-center justify-center text-3xl">
                <i class='bx bx-run'></i>
            </div>
        </div>

        {{-- Tarjeta 3: Planes Completados --}}
        <div class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-1">Planes Finalizados</p>
                <p class="text-3xl font-bold text-slate-800">{{ $planesCompletados }}</p>
            </div>
            <div class="h-14 w-14 rounded-full bg-slate-100 text-slate-500 flex items-center justify-center text-3xl">
                <i class='bx bx-check-shield'></i>
            </div>
        </div>

        {{-- Tarjeta 4: Evaluaciones Totales --}}
        <div class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-1">Pruebas Evaluadas</p>
                <p class="text-3xl font-bold text-purple-600">{{ $totalPruebasEvaluadas }}</p>
            </div>
            <div class="h-14 w-14 rounded-full bg-purple-50 text-purple-500 flex items-center justify-center text-3xl">
                <i class='bx bx-stopwatch'></i>
            </div>
        </div>
        
    </div>

    {{-- LOS 4 PANELES DE GRÁFICAS (Alpine + Chart.js) --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6"
         x-data="{
            init() {
                // Pequeño retardo para asegurar que el DOM esté listo
                setTimeout(() => {
                    this.dibujarGraficas();
                }, 100);
            },
            dibujarGraficas() {
                // 1. Gráfica: Evolución de Planes Creados (Línea de Tendencia)
                new Chart(document.getElementById('chartPlanes'), {
                    type: 'line',
                    data: {
                        labels: @js($dataPlanesMes['labels']),
                        datasets: [{
                            label: 'Planes Creados',
                            data: @js($dataPlanesMes['data']),
                            borderColor: '#0d9488',
                            backgroundColor: '#0d9488',
                            tension: 0.4,
                            borderWidth: 3,
                            pointRadius: 4,
                            pointHoverRadius: 6
                        }]
                    },
                    options: {
                        responsive: true, maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: { y: { suggestedMin: 0, ticks: { stepSize: 1 } } }
                    }
                });

                // 2. Gráfica: Top 5 Pruebas Más Frecuentes (Barras Horizontales)
                new Chart(document.getElementById('chartTopPruebas'), {
                    type: 'bar',
                    data: {
                        labels: @js($dataTopPruebas['labels']),
                        datasets: [{
                            label: 'Veces Evaluada',
                            data: @js($dataTopPruebas['data']),
                            backgroundColor: '#f59e0b',
                            borderRadius: 4,
                        }]
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: true, maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: { x: { beginAtZero: true, ticks: { stepSize: 1 } } }
                    }
                });

                // 3. Gráfica: Estado Global de los Planes (Área Polar)
                new Chart(document.getElementById('chartEstados'), {
                    type: 'polarArea',
                    data: {
                        labels: @js($dataEstadosPolar['labels']),
                        datasets: [{
                            data: @js($dataEstadosPolar['data']),
                            backgroundColor: [
                                'rgba(20, 184, 166, 0.7)', // Teal (Activo)
                                'rgba(59, 130, 246, 0.7)', // Blue (Completado)
                                'rgba(139, 92, 246, 0.7)', // Purple (Finalizado)
                                'rgba(245, 158, 11, 0.7)'  // Amber (Inactivo)
                            ],
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true, maintainAspectRatio: false,
                        plugins: { legend: { position: 'right' } }
                    }
                });

                // 4. Gráfica: Evolución de Resultados/Evaluaciones (Área Rellena)
                new Chart(document.getElementById('chartResultados'), {
                    type: 'line',
                    data: {
                        labels: @js($dataEvaluacionesMes['labels']),
                        datasets: [{
                            label: 'Marcas Registradas',
                            data: @js($dataEvaluacionesMes['data']),
                            borderColor: '#3b82f6',
                            backgroundColor: 'rgba(59, 130, 246, 0.15)',
                            fill: true,
                            tension: 0.4,
                            borderWidth: 3
                        }]
                    },
                    options: {
                        responsive: true, maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: { y: { suggestedMin: 0, ticks: { stepSize: 1 } } }
                    }
                });
            }
         }">
        
        {{-- Panel 1: Planes Creados --}}
        <div wire:ignore class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm">
            <h4 class="text-sm font-bold text-slate-800 flex items-center gap-2 mb-1">
                <i class='bx bx-trending-up text-teal-600 text-lg'></i> Evolución de Planes Físicos
            </h4>
            <p class="text-[11px] text-gray-500 mb-4">Tendencia de nuevos planes asignados a atletas (Últimos 6 meses).</p>
            <div class="relative h-64 w-full"><canvas id="chartPlanes"></canvas></div>
        </div>

        {{-- Panel 2: Top Pruebas --}}
        <div wire:ignore class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm">
            <h4 class="text-sm font-bold text-slate-800 flex items-center gap-2 mb-1">
                <i class='bx bx-bar-chart text-amber-500 text-lg'></i> Pruebas Más Frecuentes
            </h4>
            <p class="text-[11px] text-gray-500 mb-4">Las evaluaciones más solicitadas por los entrenadores en los planes.</p>
            <div class="relative h-64 w-full"><canvas id="chartTopPruebas"></canvas></div>
        </div>

        {{-- Panel 3: Estados de Planes --}}
        <div wire:ignore class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm">
            <h4 class="text-sm font-bold text-slate-800 flex items-center gap-2 mb-1">
                <i class='bx bx-target-lock text-indigo-500 text-lg'></i> Distribución de Estados
            </h4>
            <p class="text-[11px] text-gray-500 mb-4">Proporción de planes activos frente a finalizados e inactivos.</p>
            <div class="relative h-64 w-full flex justify-center"><canvas id="chartEstados"></canvas></div>
        </div>

        {{-- Panel 4: Volumen de Evaluaciones --}}
        <div wire:ignore class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm">
            <h4 class="text-sm font-bold text-slate-800 flex items-center gap-2 mb-1">
                <i class='bx bx-area text-blue-500 text-lg'></i> Rendimiento de Evaluaciones
            </h4>
            <p class="text-[11px] text-gray-500 mb-4">Volumen total de marcas y resultados registrados mes a mes.</p>
            <div class="relative h-64 w-full"><canvas id="chartResultados"></canvas></div>
        </div>

    </div>
</div>
