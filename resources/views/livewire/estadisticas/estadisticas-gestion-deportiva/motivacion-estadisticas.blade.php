<div class="py-6" style="font-family: 'Nunito', sans-serif;">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        
        <!-- Contenedor Principal con Tailwind -->
        <div class="bg-slate-50 overflow-hidden shadow-xl sm:rounded-2xl p-6 border border-gray-100">
            
            <!-- Encabezado Principal con Botón de Regresar y Filtros de Tiempo -->
            <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center pb-5 mb-6 border-b border-slate-200 gap-4">
                <div>
                    <h2 class="text-2xl font-black text-slate-800 flex items-center gap-2">
                        <span></span> Rendimiento y Balance
                    </h2>
                    <p class="text-sm text-slate-500 mt-1">Control y análisis visual de los estados de ánimo de tus atletas.</p>
                </div>

                <!-- Botones de Filtro (Semana / Mes) + Botón Regresar -->
                <div class="flex flex-wrap items-center gap-3 w-full lg:w-auto justify-between lg:justify-end">
                    <!-- Selector de Periodo tipo App -->
                    <div class="bg-white p-1 rounded-xl border border-slate-200 shadow-sm flex items-center gap-1">
                        <button wire:click="cambiarFiltro('semana')" 
                            class="px-4 py-1.5 rounded-lg text-xs font-extrabold transition-all {{ ($filtroTemporal ?? 'semana') === 'semana' ? 'bg-amber-500 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">
                            Semana
                        </button>
                        <button wire:click="cambiarFiltro('mes')" 
                            class="px-4 py-1.5 rounded-lg text-xs font-extrabold transition-all {{ ($filtroTemporal ?? '') === 'mes' ? 'bg-amber-500 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">
                            Mes
                        </button>
                    </div>

                    <!-- Botón Inteligente para Volver a la Tabla -->
                    <a href="javascript:history.back()" 
                       class="inline-flex items-center gap-2 bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 px-4 py-2 rounded-xl text-sm font-bold shadow-sm transition-all duration-200">
                        <i class='bx bx-arrow-back text-lg'></i>
                        Regresar
                    </a>
                </div>
            </div>

            <!-- Filtro de Selección Rápida de Atleta -->
            <div class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                <div class="flex items-center gap-3">
                    <div class="bg-blue-50 p-2.5 rounded-xl text-blue-600">
                        <i class='bx bx-user text-xl'></i>
                    </div>
                    <div>
                        <span class="block text-xs text-slate-400 font-bold uppercase tracking-wider">Atleta Seleccionado</span>
                        <span class="text-slate-800 font-extrabold text-lg">{{ $atletaSeleccionadoNombre ?? 'Ninguno' }}</span>
                    </div>
                </div>

                <!-- Selector de Atleta Estilizado -->
                <div class="flex items-center gap-2">
                    <label for="atletaSelect" class="text-xs font-bold text-slate-500 uppercase">Cambiar Atleta:</label>
                    <select wire:model.live="atletaSeleccionado" id="atletaSelect" class="border-gray-300 rounded-xl shadow-sm text-sm focus:border-amber-500 focus:ring-amber-500">
                        @foreach($atletas as $atleta)
                            <option value="{{ $atleta->id }}">
                                {{ $atleta->nombre }} {{ $atleta->apellido }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Si no hay registros -->
            @if(empty($fechas))
                <div class="text-center py-16 bg-white rounded-2xl border-2 border-dashed border-slate-200">
                    <span class="text-5xl block mb-4">📭</span>
                    <h3 class="text-slate-700 font-extrabold text-lg mb-1">Sin registros activos para este periodo</h3>
                    <p class="text-slate-400 text-sm max-w-sm mx-auto">Este atleta no ha enviado métricas de energía ni reportes recientes.</p>
                </div>
            @else
                <!-- Grid de Visualización de Datos (Gráfico + KPIs y Racha) -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    
                    <!-- Tarjeta del Gráfico (Ocupa 2 de 3 columnas) -->
                    <div class="lg:col-span-2 bg-white border border-slate-100 p-5 rounded-2xl shadow-sm flex flex-col justify-between">
                        <div class="flex justify-between items-center mb-6">
                            <span class="text-slate-800 font-extrabold text-base flex items-center gap-1.5">
                                <span class="text-amber-500">⚡</span> Balance de Energía 
                            </span>
                            <span class="bg-amber-50 text-amber-700 font-bold text-xs px-3 py-1 rounded-full uppercase">
                                Vista por {{ $filtroTemporal ?? 'semana' }}
                            </span>
                        </div>

                        <!-- Contenedor del Canvas de Chart.js -->
                        <div wire:ignore class="relative h-80 w-full">
                            <canvas id="graficoEstiloApp"></canvas>
                        </div>
                    </div>

                    <!-- Tarjetas Lateral (Racha, Semicírculo y Leyenda) -->
                    <div class="flex flex-col gap-6">
                        
                        <!-- Tarjeta de Racha Actual (Estilo App Web) -->
                        <div class="bg-gradient-to-br from-amber-500 to-orange-600 p-5 rounded-2xl shadow-sm text-white flex items-center justify-between relative overflow-hidden">
                            <div class="absolute -right-4 -bottom-4 text-white/10 text-8xl font-black pointer-events-none">🔥</div>
                            <div class="z-10">
                                <span class="text-amber-100 font-extrabold text-xs uppercase tracking-wider block">Racha Activa</span>
                                <div class="flex items-baseline gap-2 mt-1">
                                    <span class="text-3xl font-black tracking-tight">{{ $rachaDias ?? 0 }}</span>
                                    <span class="text-sm font-bold text-amber-100">días consecutivos</span>
                                </div>
                            </div>
                            <div class="bg-white/20 p-3 rounded-2xl   text-2xl">
                                🔥
                            </div>
                        </div>

                      <!-- Tarjeta de Rendimiento Semicírculo Vitalidad -->
<div class="bg-white border border-slate-100 p-5 rounded-2xl shadow-sm flex flex-col items-center justify-between">
    
    @php
        // Usamos directamente el porcentaje y promedio que calcula el componente
        $porcentaje = $rendimientoPorcentaje ?? 0;
        $promedio = $promedioVitalidad ?? 0.0;
        $longitudArco = 110;
        $offsetCalculado = $longitudArco - ($porcentaje / 100) * $longitudArco;
    @endphp

    <!-- Título Superior -->
    <span class="text-slate-500 font-extrabold text-xs uppercase tracking-wider block text-center w-full mb-2">
        Rendimiento Promedio
    </span>

    <!-- Contenedor del Arco Organizado -->
    <div class="relative w-full max-w-[180px] h-24 flex items-end justify-center mb-2">
        <svg class="absolute top-0 left-0 w-full h-full" viewBox="0 0 100 90">
            <defs>
                <linearGradient id="gradienteVitalidadFijo" x1="0%" y1="0%" x2="100%" y2="0%">
                    <stop offset="0%" stop-color="#f97316" />
                    <stop offset="60%" stop-color="#eab308" />
                    <stop offset="100%" stop-color="#06d6a0" />
                </linearGradient>
            </defs>
            
            <!-- Fondo del Arco -->
            <path d="M 15,85 A 35,35 0 0,1 85,85" fill="none" stroke="#f1f5f9" stroke-width="9" stroke-linecap="round" />
            
            <!-- Progreso Activo -->
            <path d="M 15,85 A 35,35 0 0,1 85,85" fill="none" stroke="url(#gradienteVitalidadFijo)" stroke-width="9" stroke-linecap="round" 
                  stroke-dasharray="{{ $longitudArco }}" stroke-dashoffset="{{ $offsetCalculado }}"
                  style="transition: stroke-dashoffset 0.8s ease-out;" />
        </svg>
        
        <div class="absolute bottom-1 flex flex-col items-center justify-center z-10">
            <span class="text-2xl font-black text-slate-800 tracking-tight leading-none">
                {{ $porcentaje }}%
            </span>
            <br>
            <span class="text-[11px] font-bold text-slate-500 mt-1 bg-slate-50 px-2 py-0.5 rounded-full border border-slate-100">
                {{ number_format($promedio, 1) }} / 5.0
            </span>
        </div>
    </div>
</div>

                       

                    </div>
                </div>
            @endif

        </div>
    </div>
</div>

<script>
    document.addEventListener('livewire:init', () => {
        let chartInstance;

        // 1. Modificamos la función para que acepte los datos como parámetros
        function renderizarGraficoApp(dataFechas, dataEnergias) {
            const canvasElement = document.getElementById('graficoEstiloApp');
            if (!canvasElement) return;

            if (chartInstance) chartInstance.destroy();

            const coloresPastel = [
                '#ff4d6d', '#ffb703', '#ffd166', '#06d6a0', '#a2d2ff', '#4361ee', '#f72585',
                '#3a86ff', '#8338ec', '#fb5607', '#ff006e', '#ffbe0b', '#2ec4b6', '#e71d36'
            ];

            chartInstance = new Chart(canvasElement.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: dataFechas,
                    datasets: [{
                        data: dataEnergias,
                        backgroundColor: coloresPastel.slice(0, dataEnergias.length),
                        borderWidth: 0,
                        borderRadius: 20,
                        borderSkipped: false,
                        barThickness: dataEnergias.length > 10 ? 12 : 24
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
                                font: { size: 11, weight: '700' },
                                maxTicksLimit: 12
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
                                    const estados = {1: '😢', 2: '😕', 3: '😐', 4: '🙂', 5: '😃'};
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
                                    return ` Energía: ${context.raw} (${textos[context.raw] || 'N/A'})`;
                                }
                            }
                        }
                    }
                }
            });
        }

        // 2. Carga inicial utilizando los datos inyectados por Blade
        renderizarGraficoApp(@json($fechas), @json($energias));

        // 3. Al recibir el evento de Livewire, extraemos los datos y redibujamos
        Livewire.on('crearGrafico', (eventData) => {
            // Livewire 3 puede encapsular los datos en un array en la posición [0]
            let data = Array.isArray(eventData) ? eventData[0] : eventData;
            
            setTimeout(() => {
                renderizarGraficoApp(data.fechas, data.energias);
            }, 50);
        });
    });
</script>