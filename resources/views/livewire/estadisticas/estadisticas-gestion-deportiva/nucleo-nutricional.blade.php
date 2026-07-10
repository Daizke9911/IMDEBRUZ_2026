<div>
{{-- TARJETAS KPI --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm flex items-center gap-4">
            <div class="bg-blue-50 text-blue-600 p-3 rounded-lg border border-blue-100"><i class='bx bx-run text-2xl'></i></div>
            <div><p class="text-xs font-bold text-gray-500 uppercase tracking-wider">Atletas en Sistema</p><h3 class="text-2xl font-black text-slate-800">{{ $totalAtletas }}</h3></div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm flex items-center gap-4">
            <div class="bg-teal-50 text-teal-600 p-3 rounded-lg border border-teal-100"><i class='bx bx-notepad text-2xl'></i></div>
            <div><p class="text-xs font-bold text-gray-500 uppercase tracking-wider">Planes Activos</p><h3 class="text-2xl font-black text-slate-800">{{ $planesActivos }}</h3></div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm flex items-center gap-4">
            <div class="bg-amber-50 text-amber-600 p-3 rounded-lg border border-amber-100"><i class='bx bx-target-lock text-2xl'></i></div>
            <div><p class="text-xs font-bold text-gray-500 uppercase tracking-wider">Cobertura Actual</p><h3 class="text-2xl font-black text-slate-800">{{ $cobertura }}%</h3></div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm flex items-center gap-4">
            <div class="bg-purple-50 text-purple-600 p-3 rounded-lg border border-purple-100"><i class='bx bx-ruler text-2xl'></i></div>
            <div><p class="text-xs font-bold text-gray-500 uppercase tracking-wider">Evaluaciones Totales</p><h3 class="text-2xl font-black text-slate-800">{{ $totalEvaluaciones }}</h3></div>
        </div>
    </div>

    {{-- LOS 4 PANELES DE GRÁFICAS (Alpine + Chart.js) --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6"
         x-data="{
            init() {
                // Le damos 100 milisegundos al DOM para que termine de renderizar los <canvas>
                setTimeout(() => {
                    this.dibujarGraficas();
                }, 100);
            },
            dibujarGraficas() {
                // 1. Gráfica: Índice de Adherencia Global (Línea de Tendencia)
                new Chart(document.getElementById('chartAdherencia'), {
                    type: 'line',
                    data: {
                        labels: @js($labelsAdherencia),
                        datasets: [{
                            label: 'Adherencia Promedio (%)',
                            data: @js($dataAdherencia),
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
                        scales: { y: { suggestedMin: 0, suggestedMax: 100 } }
                    }
                });

                // 2. Gráfica: Top 5 Alimentos (Barras Horizontales)
                new Chart(document.getElementById('chartTopAlimentos'), {
                    type: 'bar',
                    data: {
                        labels: @js($dataTopAlimentos['labels']),
                        datasets: [{
                            label: 'Veces Consumido',
                            data: @js($dataTopAlimentos['data']),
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

                // 3. Gráfica: Cobertura por Objetivo (Área Polar)
                new Chart(document.getElementById('chartDietas'), {
                    type: 'polarArea',
                    data: {
                        labels: @js($dataDietasPolar['labels']),
                        datasets: [{
                            data: @js($dataDietasPolar['data']),
                            backgroundColor: [
                                'rgba(20, 184, 166, 0.7)',
                                'rgba(245, 158, 11, 0.7)',
                                'rgba(59, 130, 246, 0.7)',
                                'rgba(139, 92, 246, 0.7)'
                            ],
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true, maintainAspectRatio: false,
                        plugins: { legend: { position: 'right' } }
                    }
                });

                // 4. Gráfica: Evolución Promedio Grasa Corporal (Línea con Relleno)
                new Chart(document.getElementById('chartGrasa'), {
                    type: 'line',
                    data: {
                        labels: @js($dataGrasa['labels']),
                        datasets: [{
                            label: 'Grasa Corporal Promedio (%)',
                            data: @js($dataGrasa['data']),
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
                        scales: { y: { suggestedMin: 0 } }
                    }
                });
            }
         }">
        
        {{-- Panel 1: Adherencia (Protegido con wire:ignore) --}}
        <div wire:ignore class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm">
            <h4 class="text-sm font-bold text-slate-800 flex items-center gap-2 mb-1">
                <i class='bx bx-trending-up text-teal-600 text-lg'></i> Índice de Adherencia Global
            </h4>
            <p class="text-[11px] text-gray-500 mb-4">Porcentaje de cumplimiento de toda la institución (Últimos 7 días).</p>
            <div class="relative h-64 w-full"><canvas id="chartAdherencia"></canvas></div>
        </div>

        {{-- Panel 2: Top Alimentos (Protegido con wire:ignore) --}}
        <div wire:ignore class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm">
            <h4 class="text-sm font-bold text-slate-800 flex items-center gap-2 mb-1">
                <i class='bx bx-bar-chart text-amber-500 text-lg'></i> Top 5: Alimentos Más Consumidos
            </h4>
            <p class="text-[11px] text-gray-500 mb-4">Ingredientes más registrados por los atletas en el sistema.</p>
            <div class="relative h-64 w-full"><canvas id="chartTopAlimentos"></canvas></div>
        </div>

        {{-- Panel 3: Objetivos Dietéticos (Protegido con wire:ignore) --}}
        <div wire:ignore class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm">
            <h4 class="text-sm font-bold text-slate-800 flex items-center gap-2 mb-1">
                <i class='bx bx-target-lock text-indigo-500 text-lg'></i> Cobertura por Objetivo
            </h4>
            <p class="text-[11px] text-gray-500 mb-4">Distribución de los planes nutricionales activos actualmente.</p>
            <div class="relative h-64 w-full flex justify-center"><canvas id="chartDietas"></canvas></div>
        </div>

        {{-- Panel 4: Grasa Corporal (Protegido con wire:ignore) --}}
        <div wire:ignore class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm">
            <h4 class="text-sm font-bold text-slate-800 flex items-center gap-2 mb-1">
                <i class='bx bx-area text-blue-500 text-lg'></i> Evolución: Grasa Corporal
            </h4>
            <p class="text-[11px] text-gray-500 mb-4">Promedio institucional del porcentaje de grasa (Últimos 6 meses).</p>
            <div class="relative h-64 w-full"><canvas id="chartGrasa"></canvas></div>
        </div>

    </div>
</div>
