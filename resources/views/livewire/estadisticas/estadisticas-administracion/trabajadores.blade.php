<div>
    <div class="bg-white rounded-lg shadow p-5 mb-5 border-l-4 border-indigo-500 {{ $context === 'modulo' ? 'w-full' : 'col-span-1 md:col-span-2 md:row-span-2' }}">
        <h3 class="text-sm font-medium text-gray-500 mb-4">Gráfica de Distribución por Cargo</h3>
        
        <div class="relative h-64 w-full"
            x-data="{
                initChart() {
                    new Chart(this.$refs.miCanvas, {
                        type: 'bar', // Puedes cambiarlo a 'doughnut' o 'pie'
                        data: {
                            labels: @js($this->chartDataCargos['labels']),
                            datasets: [{
                                label: 'Cantidad de Trabajadores',
                                data: @js($this->chartDataCargos['data']),
                                backgroundColor: [
                                    'rgba(59, 130, 246, 0.8)', // Blue
                                    'rgba(16, 185, 129, 0.8)', // Green
                                    'rgba(139, 92, 246, 0.8)', // Purple
                                    'rgba(245, 158, 11, 0.8)', // Amber
                                    'rgba(239, 68, 68, 0.8)',  // Red
                                ],
                                borderWidth: 0,
                                borderRadius: 4 // Bordes redondeados para las barras
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    display: false // Ocultamos la leyenda en gráficos de barras para ahorrar espacio
                                }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    ticks: {
                                        stepSize: 1 // Para que el eje Y muestre números enteros
                                    }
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

    <div class="{{ $context === 'global' ? 'grid grid-cols-1 md:grid-cols-3 gap-6' : 'flex flex-wrap gap-4 mb-6' }}">
        
        <div class="bg-white rounded-lg shadow p-5 border-l-4 border-blue-500 {{ $context === 'modulo' ? 'flex-1 min-w-[200px]' : '' }}">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <svg class="h-8 w-8 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
                <div class="ml-4 w-0 flex-1">
                    <dt class="text-sm font-medium text-gray-500 truncate">Total Trabajadores</dt>
                    <dd class="text-2xl font-semibold text-gray-900">{{ $this->totalTrabajadores }}</dd>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-5 border-l-4 border-green-500 {{ $context === 'modulo' ? 'flex-1 min-w-[200px]' : '' }}">
            <h3 class="text-sm font-medium text-gray-500 mb-2">Distribución por Cargo</h3>
            <ul class="space-y-2">
                @foreach($this->porCargo as $cargo)
                    <li class="flex justify-between items-center text-sm">
                        <span class="text-gray-700">{{ $cargo->nombre_cargo }}</span>
                        <span class="bg-green-100 text-green-800 py-1 px-2 rounded-full text-xs font-bold">{{ $cargo->trabajadores_count }}</span>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="bg-white rounded-lg shadow p-5 border-l-4 border-purple-500 {{ $context === 'modulo' ? 'flex-1 min-w-[200px]' : '' }}">
            <h3 class="text-sm font-medium text-gray-500 mb-2">Distribución por Género</h3>
            <ul class="space-y-2">
                @foreach($this->porGenero as $genero)
                    <li class="flex justify-between items-center text-sm">
                        <span class="text-gray-700">{{ $genero->descripcion }}</span>
                        <span class="bg-purple-100 text-purple-800 py-1 px-2 rounded-full text-xs font-bold">{{ $genero->personas_count }}</span>
                    </li>
                @endforeach
            </ul>
        </div>

    </div>
</div>