<div class="py-6" style="font-family: 'Nunito', sans-serif;">
    <div class="max-w-7xl mx-auto">
        
        <!-- Contenedor Principal con Tailwind -->
        <div class="bg-slate-50 overflow-hidden shadow-xl sm:rounded-2xl p-6 border border-gray-100">
            
            <!-- Encabezado Principal con Botón de Regresar -->
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center pb-5 mb-6 border-b border-slate-200 gap-4">
                <div>
                    <h2 class="text-2xl font-black text-slate-800 flex items-center gap-2">
                        <span></span> Rendimiento y Balance Semanal
                    </h2>
                    <p class="text-sm text-slate-500 mt-1">Control y análisis visual de los estados de ánimo de tus atletas.</p>
                </div>

                <!-- Botón Inteligente para Volver a la Tabla -->
                <a href="javascript:history.back()" 
                   class="inline-flex items-center gap-2 bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 px-4 py-2 rounded-xl text-sm font-bold shadow-sm transition-all duration-200">
                    <i class='bx bx-arrow-back text-lg'></i>
                    Regresar a la Tabla
                </a>
            </div>

            <!-- Filtro de Selección Rápida de Atleta -->
            <div class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                <div class="flex items-center gap-3">
                    <div class="bg-blue-50 p-2.5 rounded-xl text-blue-600">
                        <i class='bx bx-user text-xl'></i>
                    </div>
                    <div>
                        <span class="block text-xs text-slate-400 font-bold uppercase tracking-wider">Atleta Seleccionado</span>
                        <span class="text-slate-800 font-extrabold text-lg">{{ $atletaSeleccionado ?? 'Ninguno' }}</span>
                    </div>
                </div>

                <!-- Selector de Atleta Estilizado -->
                <div class="flex items-center gap-2">
                    <label for="atletaSelect" class="text-xs font-bold text-slate-500 uppercase">Cambiar Atleta:</label>
                    <select id="atletaSelect" wire:model.live="atletaSeleccionado" 
                            class="bg-slate-50 border border-slate-200 text-slate-700 font-bold text-sm rounded-xl focus:ring-blue-500 focus:border-blue-500 block p-2.5 cursor-pointer transition-all">
                        @forelse($atletas as $atleta)
                            <option value="{{ $atleta }}">{{ $atleta }}</option>
                        @empty
                            <option value="">Sin registros</option>
                        @endforelse
                    </select>
                </div>
            </div>

            <!-- Si no hay registros -->
            @if(empty($fechas))
                <div class="text-center py-16 bg-white rounded-2xl border-2 border-dashed border-slate-200">
                    <span class="text-5xl block mb-4">📈</span>
                    <h3 class="text-slate-700 font-extrabold text-lg mb-1">Sin registros activos esta semana</h3>
                    <p class="text-slate-400 text-sm max-w-sm mx-auto">Este atleta no ha enviado métricas de energía ni reportes de ánimo recientemente.</p>
                </div>
            @else
                <!-- Grid de Visualización de Datos (Gráfico + KPIs) -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    
                    <!-- Tarjeta del Gráfico (Ocupa 2 de 3 columnas) -->
                    <div class="lg:col-span-2 bg-white border border-slate-100 p-5 rounded-2xl shadow-sm">
                        <div class="flex justify-between items-center mb-6">
                            <span class="text-slate-800 font-extrabold text-base flex items-center gap-1.5">
                                <span class="text-amber-500"></span> Balance de Energía Diario
                            </span>
                            <span class="bg-amber-50 text-amber-700 font-bold text-xs px-3 py-1 rounded-full uppercase">Últimos 7 reportes</span>
                        </div>

                        <!-- Contenedor del Canvas de Chart.js -->
                        <div wire:ignore class="relative h-80 w-full">
                            <canvas id="graficoEstiloApp"></canvas>
                        </div>
                    </div>

                    <!-- Tarjetas Lateral de KPI y Guía Emocional -->
                    <div class="flex flex-col gap-6">
                        
                        <!-- Tarjeta de Rendimiento Semanal Estilo Semicírculo Vitalidad (CORREGIDA SIN SUPERPOSICIÓN) -->
<div class="bg-white border border-slate-100 p-5 rounded-2xl shadow-sm flex flex-col items-center justify-between min-h-[260px]">
    
    @php
                                $promedio = count($energias) > 0 ? array_sum($energias) / count($energias) : 0;
                                // Convertimos la escala de 1-5 a porcentaje (1 = 0%, 5 = 100%)
                                $porcentaje = count($energias) > 0 ? round((($promedio - 1) / 4) * 100) : 0;
                                
                                // Usamos '😃' para el nivel 5 para asegurar compatibilidad total
                                $emojisPromedio = [1 => '😢', 2 => '😕', 3 => '😐', 4 => '🙂', 5 => '😃'];
                                $emojiActual = $emojisPromedio[round($promedio)] ?? '😐';

                                $longitudArco = 110;
                                $offsetCalculado = $longitudArco - ($porcentaje / 100) * $longitudArco;
                            @endphp

    <!-- Título Superior -->
    <span class="text-slate-500 font-extrabold text-xs uppercase tracking-wider block text-center w-full mb-4">
        Rendimiento Semanal
    </span>

    <!-- Contenedor del Arco Organizado -->
    <div class="relative w-full max-w-[180px] h-24 flex items-end justify-center mb-4">
        <!-- SVG Nativo sin rotaciones extrañas que rompan el espacio -->
        <svg class="absolute top-0 left-0 w-full h-full" viewBox="0 0 100 90">
            <defs>
                <linearGradient id="gradienteVitalidadFijo" x1="0%" y1="0%" x2="100%" y2="0%">
                    <stop offset="0%" stop-color="#f97316" /> <!-- Naranja -->
                    <stop offset="60%" stop-color="#eab308" /> <!-- Amarillo -->
                    <stop offset="100%" stop-color="#06d6a0" /> <!-- Turquesa / Verde Vitalidad -->
                </linearGradient>
            </defs>
            
            <!-- Fondo del Arco (Gris Claro) -->
            <path d="M 15,85 A 35,35 0 0,1 85,85" 
                  fill="none" 
                  stroke="#f1f5f9" 
                  stroke-width="9" 
                  stroke-linecap="round" />
            
            <!-- Progreso Activo -->
            <path d="M 15,85 A 35,35 0 0,1 85,85" 
                  fill="none" 
                  stroke="url(#gradienteVitalidadFijo)" 
                  stroke-width="9" 
                  stroke-linecap="round" 
                  stroke-dasharray="{{ $longitudArco }}" 
                  stroke-dashoffset="{{ $offsetCalculado }}"
                  style="transition: stroke-dashoffset 0.8s ease-out;" />
        </svg>
        
        <!-- Textos en el centro del arco, perfectamente alineados en negro/gris oscuro -->
        <div class="absolute bottom-1 flex flex-col items-center justify-center z-10">
            <span class="text-3xl font-black text-slate-800 tracking-tight leading-none">
                {{ $porcentaje }}%
            </span>
            <br>
            <span class="text-[11px] font-bold text-slate-500 mt-2 bg-slate-50 px-2.5 py-0.5 rounded-full border border-slate-100 shadow-sm">
                {{ number_format($promedio, 1) }} / 5.0
            </span>
        </div>
    </div>

    <!-- Estado Inferior -->
    
</div>
                        <!-- Escala Emocional Explicativa -->
                        <div class="bg-white border border-slate-100 p-5 rounded-2xl shadow-sm">
                            <h4 class="text-slate-700 font-extrabold text-xs mb-4 uppercase tracking-wider">Leyenda Emocional</h4>
                            
                            <div class="grid grid-cols-5 gap-2 text-center">
                                <div class="p-2 bg-rose-50 rounded-xl hover:scale-105 transition-transform" title="Mal">
                                    <span class="text-2xl block">😞</span>
                                    <span class="text-[10px] font-bold text-rose-600 mt-1 block">1</span>
                                </div>
                                <div class="p-2 bg-purple-50 rounded-xl hover:scale-105 transition-transform" title="Regular">
                                    <span class="text-2xl block">😕</span>
                                    <span class="text-[10px] font-bold text-purple-600 mt-1 block">2</span>
                                </div>
                                <div class="p-2 bg-cyan-50 rounded-xl hover:scale-105 transition-transform" title="Bien">
                                    <span class="text-2xl block">😐</span>
                                    <span class="text-[10px] font-bold text-cyan-600 mt-1 block">3</span>
                                </div>
                                <div class="p-2 bg-blue-50 rounded-xl hover:scale-105 transition-transform" title="Muy Bien">
                                    <span class="text-2xl block">🙂</span>
                                    <span class="text-[10px] font-bold text-blue-600 mt-1 block">4</span>
                                </div>
                                <div class="p-2 bg-emerald-50 rounded-xl hover:scale-105 transition-transform" title="Excelente">
                                    <span class="text-2xl block">😃</span>
                                    <span class="text-[10px] font-bold text-emerald-600 mt-1 block">5</span>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            @endif

        </div>
    </div>
</div>

<!-- Scripts de Integración con Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('livewire:init', () => {
        let chartInstance;

        function renderizarGraficoApp() {
            const canvasElement = document.getElementById('graficoEstiloApp');
            if (!canvasElement) return;

            if (chartInstance) chartInstance.destroy();

            const dataFechas = @json($fechas);
            const dataEnergias = @json($energias);

            const coloresPastel = [
                '#ff4d6d', // Rojo/Rosa
                '#ffb703', // Naranja
                '#ffd166', // Amarillo
                '#06d6a0', // Verde Turquesa
                '#a2d2ff', // Azul Cielo
                '#4361ee', // Azul Eléctrico
                '#f72585'  // Fucsia
            ];

            chartInstance = new Chart(canvasElement.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: dataFechas,
                    datasets: [{
                        data: dataEnergias,
                        backgroundColor: coloresPastel.slice(0, dataEnergias.length),
                        borderWidth: 0,
                        borderRadius: 30,
                        borderSkipped: false,
                        barThickness: 24
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: {
                                color: '#94a3b8',
                                font: { size: 12, weight: '700' }
                            }
                        },
                        y: {
                            min: 1,
                            max: 5,
                            grid: { color: '#f1f5f9' },
                            ticks: {
                                stepSize: 1,
                                color: '#64748b',
                                font: { size: 11, weight: '700' },
                                callback: function(value) {
                                    const estados = {1: '😢', 2: '😕', 3: '😐', 4: '🙂', 5: '🤩'};
                                    return estados[value] || value;
                                }
                            }
                        }
                    },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#1e293b',
                            titleFont: { size: 12, weight: 'bold' },
                            bodyFont: { size: 11 },
                            padding: 10,
                            cornerRadius: 8,
                            callbacks: {
                                label: function(context) {
                                    const textos = {1: 'Mal', 2: 'Regular', 3: 'Bien', 4: 'Muy Bien', 5: 'Excelente'};
                                    return ` Energía: ${context.raw} (${textos[context.raw]})`;
                                }
                            }
                        }
                    }
                }
            });
        }

        renderizarGraficoApp();

        Livewire.on('crearGrafico', () => {
            renderizarGraficoApp();
        });
    });
</script>