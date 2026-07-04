<div>
    <div class="flex flex-col lg:flex-row justify-end lg:items-center mb-6 gap-4">

        <div class="flex items-center gap-2 bg-white px-3 py-2 rounded-lg border border-gray-200 shadow-sm">
            <i class='bx bx-calendar text-gray-400'></i>
            <span class="text-sm font-bold text-gray-600">Periodo de Estudio:</span>
            <select wire:model.live="anioSeleccionado" class="text-sm border-none bg-gray-50 font-bold text-indigo-700 focus:ring-0 rounded cursor-pointer py-1">
                <option value="">Todos los años</option>
                @foreach($this->aniosDisponibles as $anio)
                    <option value="{{ $anio }}">{{ $anio }}</option>
                @endforeach
            </select>
        </div>

    </div>

    <!-- BLOQUE 1: KPIs GLOBALES -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 relative overflow-hidden group">
            <div class="absolute -right-6 -top-6 bg-slate-50 rounded-full h-24 w-24 border border-slate-100 transition-transform group-hover:scale-110"></div>
            <div class="relative z-10">
                <p class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-1">Total Histórico</p>
                <div class="flex items-end gap-3"><h3 class="text-4xl font-black text-slate-800">{{ $this->totalLogrosHistoricos }}</h3><p class="text-sm text-gray-400 mb-1 font-medium">éxitos totales</p></div>
            </div>
            <i class='bx bx-trophy absolute right-4 top-4 text-3xl text-slate-200'></i>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 relative overflow-hidden group">
            <div class="absolute -right-6 -top-6 bg-teal-50 rounded-full h-24 w-24 border border-teal-100 transition-transform group-hover:scale-110"></div>
            <div class="relative z-10">
                <p class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-1">{{ $anioSeleccionado ? 'Logros Año ' . $anioSeleccionado : 'Comparativa Anual' }}</p>
                <div class="flex items-end gap-3"><h3 class="text-4xl font-black text-slate-800">{{ $this->kpiCrecimiento['actual'] }}</h3>
                    <p class="text-xs font-bold {{ $this->kpiCrecimiento['color'] }} mb-1.5 flex items-center bg-white/50 px-2 py-0.5 rounded border border-gray-100"><i class='bx {{ $this->kpiCrecimiento['icono'] }} mr-1 text-sm'></i> {{ $this->kpiCrecimiento['texto'] }}</p>
                </div>
            </div>
            <i class='bx bx-line-chart absolute right-4 top-4 text-3xl text-teal-200'></i>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 relative overflow-hidden group">
            <div class="absolute -right-6 -top-6 bg-indigo-50 rounded-full h-24 w-24 border border-indigo-100 transition-transform group-hover:scale-110"></div>
            <div class="relative z-10">
                <p class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-1">Eficacia Planificada</p>
                <div class="flex items-end gap-3"><h3 class="text-4xl font-black text-slate-800">{{ $this->kpiPlanificacion }}%</h3><p class="text-sm text-gray-400 mb-1 font-medium">fueron de la Agenda Anual</p></div>
            </div>
            <i class='bx bx-target-lock absolute right-4 top-4 text-3xl text-indigo-200'></i>
        </div>
    </div>

    <!-- BLOQUE 2: GRÁFICOS CIRCULARES (4 Columnas) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
        
        <!-- Naturaleza (NUEVO) -->
        <div class="bg-white rounded-xl border border-gray-200 border-t-4 border-t-indigo-500 shadow-sm p-6">
            <h3 class="font-bold text-slate-700 mb-4 flex items-center tracking-wide uppercase text-[10px]"><i class='bx bx-sitemap text-indigo-500 text-lg mr-1.5'></i> Naturaleza del Éxito</h3>
            <div class="relative h-44 w-full" wire:ignore x-data="{ initChart() { const i = setInterval(() => { if (typeof Chart !== 'undefined') { clearInterval(i); new Chart(this.$refs.canvas, { type: 'doughnut', data: { labels: @js($this->dataNaturaleza['labels']), datasets: [{ data: @js($this->dataNaturaleza['data']), backgroundColor: @js($this->dataNaturaleza['colors']), borderWidth: 2 }] }, options: { responsive: true, maintainAspectRatio: false, cutout: '60%', plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 9 } } } } } }); this.chartInstance = Chart.getChart(this.$refs.canvas); } }, 50); } }" x-init="initChart()" @actualizar-graficos.window="if(chartInstance){ chartInstance.data.labels = $event.detail.naturaleza.labels; chartInstance.data.datasets[0].data = $event.detail.naturaleza.data; chartInstance.data.datasets[0].backgroundColor = $event.detail.naturaleza.colors; chartInstance.update(); }"><canvas x-ref="canvas"></canvas></div>
        </div>

        <!-- Niveles -->
        <div class="bg-white rounded-xl border border-gray-200 border-t-4 border-t-teal-500 shadow-sm p-6">
            <h3 class="font-bold text-slate-700 mb-4 flex items-center tracking-wide uppercase text-[10px]"><i class='bx bx-layer text-teal-500 text-lg mr-1.5'></i> Nivel Competitivo</h3>
            <div class="relative h-44 w-full" wire:ignore x-data="{ initChart() { const i = setInterval(() => { if (typeof Chart !== 'undefined') { clearInterval(i); new Chart(this.$refs.canvas, { type: 'pie', data: { labels: @js($this->dataNiveles['labels']), datasets: [{ data: @js($this->dataNiveles['data']), backgroundColor: @js($this->dataNiveles['colors']), borderWidth: 2 }] }, options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } } }); this.chartInstance = Chart.getChart(this.$refs.canvas); } }, 50); } }" x-init="initChart()" @actualizar-graficos.window="if(chartInstance){ chartInstance.data.labels = $event.detail.niveles.labels; chartInstance.data.datasets[0].data = $event.detail.niveles.data; chartInstance.data.datasets[0].backgroundColor = $event.detail.niveles.colors; chartInstance.update(); }"><canvas x-ref="canvas"></canvas></div>
        </div>

        <!-- Posiciones -->
        <div class="bg-white rounded-xl border border-gray-200 border-t-4 border-t-amber-500 shadow-sm p-6">
            <h3 class="font-bold text-slate-700 mb-4 flex items-center tracking-wide uppercase text-[10px]"><i class='bx bx-medal text-amber-500 text-lg mr-1.5'></i> Medallería Obtenida</h3>
            <div class="relative h-44 w-full" wire:ignore x-data="{ initChart() { const i = setInterval(() => { if (typeof Chart !== 'undefined') { clearInterval(i); new Chart(this.$refs.canvas, { type: 'doughnut', data: { labels: @js($this->dataPosiciones['labels']), datasets: [{ data: @js($this->dataPosiciones['data']), backgroundColor: @js($this->dataPosiciones['colors']), borderWidth: 2 }] }, options: { responsive: true, maintainAspectRatio: false, cutout: '60%', plugins: { legend: { display: false } } } }); this.chartInstance = Chart.getChart(this.$refs.canvas); } }, 50); } }" x-init="initChart()" @actualizar-graficos.window="if(chartInstance){ chartInstance.data.labels = $event.detail.posiciones.labels; chartInstance.data.datasets[0].data = $event.detail.posiciones.data; chartInstance.data.datasets[0].backgroundColor = $event.detail.posiciones.colors; chartInstance.update(); }"><canvas x-ref="canvas"></canvas></div>
        </div>

        <!-- Género -->
        <div class="bg-white rounded-xl border border-gray-200 border-t-4 border-t-purple-500 shadow-sm p-6">
            <h3 class="font-bold text-slate-700 mb-4 flex items-center tracking-wide uppercase text-[10px]"><i class='bx bx-male-female text-purple-500 text-lg mr-1.5'></i> Equidad Deportiva</h3>
            <div class="relative h-44 w-full" wire:ignore x-data="{ initChart() { const i = setInterval(() => { if (typeof Chart !== 'undefined') { clearInterval(i); new Chart(this.$refs.canvas, { type: 'pie', data: { labels: @js($this->dataGenero['labels']), datasets: [{ data: @js($this->dataGenero['data']), backgroundColor: @js($this->dataGenero['colors']), borderWidth: 2 }] }, options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 9 } } } } } }); this.chartInstance = Chart.getChart(this.$refs.canvas); } }, 50); } }" x-init="initChart()" @actualizar-graficos.window="if(chartInstance){ chartInstance.data.labels = $event.detail.genero.labels; chartInstance.data.datasets[0].data = $event.detail.genero.data; chartInstance.data.datasets[0].backgroundColor = $event.detail.genero.colors; chartInstance.update(); }"><canvas x-ref="canvas"></canvas></div>
        </div>

    </div>

    <!-- BLOQUE 3: TENDENCIA MENSUAL -->
    <div class="bg-white rounded-xl border border-gray-200 border-t-4 border-t-sky-500 shadow-sm p-6 mb-6">
        <h3 class="font-bold text-slate-700 mb-6 flex items-center tracking-wide uppercase text-sm"><i class='bx bx-trending-up text-sky-500 text-xl mr-2'></i> Evolución Mensual {{ $anioSeleccionado ? '('.$anioSeleccionado.')' : '(Histórico)' }}</h3>
        <div class="relative h-72 w-full" wire:ignore x-data="{ initChart() { const i = setInterval(() => { if (typeof Chart !== 'undefined') { clearInterval(i); const ctx = this.$refs.canvas.getContext('2d'); const gradient = ctx.createLinearGradient(0, 0, 0, 300); gradient.addColorStop(0, 'rgba(14, 165, 233, 0.4)'); gradient.addColorStop(1, 'rgba(14, 165, 233, 0.0)'); new Chart(ctx, { type: 'line', data: { labels: @js($this->dataMensual['labels']), datasets: [{ label: 'Logros', data: @js($this->dataMensual['data']), borderColor: '#0ea5e9', backgroundColor: gradient, borderWidth: 3, pointBackgroundColor: '#ffffff', pointBorderColor: '#0ea5e9', pointBorderWidth: 2, pointHoverRadius: 6, fill: true, tension: 0.4 }] }, options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, border: { display: false }, ticks: { precision: 0 }, grid: { borderDash: [5, 5] } }, x: { grid: { display: false }, border: { display: false } } } } }); this.chartInstance = Chart.getChart(this.$refs.canvas); } }, 50); } }" x-init="initChart()" @actualizar-graficos.window="if(chartInstance){ chartInstance.data.datasets[0].data = $event.detail.mensual.data; chartInstance.update(); }"><canvas x-ref="canvas"></canvas></div>
    </div>

    <!-- BLOQUE 4: GRÁFICOS DE BARRAS (Edades y Disciplinas) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        
        <!-- Edades -->
        <div class="bg-white rounded-xl border border-gray-200 border-t-4 border-t-emerald-500 shadow-sm p-6">
            <h3 class="font-bold text-slate-700 mb-6 flex items-center tracking-wide uppercase text-sm"><i class='bx bx-group text-emerald-500 text-xl mr-2'></i> Éxito por Grupos de Edad</h3>
            <div class="relative h-64 w-full" wire:ignore x-data="{ initChart() { const i = setInterval(() => { if (typeof Chart !== 'undefined') { clearInterval(i); new Chart(this.$refs.canvas, { type: 'bar', data: { labels: @js($this->dataEdades['labels']), datasets: [{ label: 'Logros Obtenidos', data: @js($this->dataEdades['data']), backgroundColor: '#10b981', borderRadius: 4, barPercentage: 0.6 }] }, options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, border: { display: false }, ticks: { precision: 0 } }, x: { grid: { display: false }, border: { display: false } } } } }); this.chartInstance = Chart.getChart(this.$refs.canvas); } }, 50); } }" x-init="initChart()" @actualizar-graficos.window="if(chartInstance){ chartInstance.data.labels = $event.detail.edades.labels; chartInstance.data.datasets[0].data = $event.detail.edades.data; chartInstance.update(); }"><canvas x-ref="canvas"></canvas></div>
        </div>

        <!-- Disciplinas -->
        <div class="bg-white rounded-xl border border-gray-200 border-t-4 border-t-rose-500 shadow-sm p-6">
            <h3 class="font-bold text-slate-700 mb-6 flex items-center tracking-wide uppercase text-sm"><i class='bx bx-basketball text-rose-500 text-xl mr-2'></i> Top 5 Deportes Exitosos</h3>
            <div class="relative h-64 w-full" wire:ignore x-data="{ initChart() { const i = setInterval(() => { if (typeof Chart !== 'undefined') { clearInterval(i); new Chart(this.$refs.canvas, { type: 'bar', data: { labels: @js($this->dataDisciplinas['labels']), datasets: [{ label: 'Medallas / Reconocimientos', data: @js($this->dataDisciplinas['data']), backgroundColor: '#f43f5e', borderRadius: 4, barPercentage: 0.7 }] }, options: { indexAxis: 'y', responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { x: { beginAtZero: true, border: { display: false }, ticks: { precision: 0 } }, y: { grid: { display: false }, border: { display: false } } } } }); this.chartInstance = Chart.getChart(this.$refs.canvas); } }, 50); } }" x-init="initChart()" @actualizar-graficos.window="if(chartInstance){ chartInstance.data.labels = $event.detail.disciplinas.labels; chartInstance.data.datasets[0].data = $event.detail.disciplinas.data; chartInstance.update(); }"><canvas x-ref="canvas"></canvas></div>
        </div>

    </div>

    <!-- BLOQUE 5: CUADROS DE HONOR (3 Columnas) -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        
        <!-- Top Atletas -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 border-t-4 border-t-yellow-500 p-6">
            <div class="flex items-center gap-2 mb-6">
                <i class='bx bx-star text-yellow-500 text-xl'></i>
                <h3 class="text-xs font-bold text-gray-800 tracking-wide uppercase">Top Atletas</h3>
            </div>
            <div class="space-y-5">
                @forelse($this->topAtletas as $index => $atleta)
                    @php 
                        $maxPtsAtleta = $this->topAtletas->first()->puntos_totales ?? 1; 
                        $pctAtleta = ($atleta->puntos_totales / $maxPtsAtleta) * 100; 
                    @endphp
                    <div class="group flex flex-col gap-1.5">
                        <div class="flex justify-between items-start text-sm">
                            <div class="flex items-center gap-2 min-w-0">
                                <span class="text-xs font-black text-gray-300 w-3 shrink-0">{{ $index + 1 }}</span>
                                <div class="flex items-center gap-2 min-w-0">
                                    <div class="w-7 h-7 rounded-full bg-gray-100 border border-gray-200 flex items-center justify-center font-bold text-gray-500 text-[10px] shrink-0">
                                        {{ substr($atleta->persona->nombre, 0, 1) }}{{ substr($atleta->persona->apellido, 0, 1) }}
                                    </div>
                                    <div class="min-w-0">
                                        <h4 class="text-[11px] font-semibold text-gray-800 leading-tight truncate" title="{{ $atleta->persona->nombre }} {{ $atleta->persona->apellido }}">
                                            {{ $atleta->persona->nombre }} {{ $atleta->persona->apellido }}
                                        </h4>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="flex flex-col items-end gap-1 shrink-0 ml-2">
                                <span class="text-[10px] font-bold text-yellow-700 bg-yellow-50 px-1.5 py-0.5 rounded-md border border-yellow-100 whitespace-nowrap">{{ $atleta->puntos_totales }} pts</span>
                            </div>
                        </div>
                        <div class="w-[calc(100%-1.5rem)] bg-gray-50 h-1.5 rounded-full overflow-hidden mt-0.5 ml-5">
                            <div class="bg-yellow-400 h-full rounded-full transition-all duration-1000 ease-out" style="width: {{ $pctAtleta }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-[11px] text-gray-400 mt-4 italic">No hay atletas clasificados aún.</p>
                @endforelse
            </div>
        </div>

        <!-- Top Entrenadores -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 border-t-4 border-t-blue-500 p-6">
            <div class="flex items-center gap-2 mb-6">
                <i class='bx bx-user-pin text-blue-500 text-xl'></i>
                <h3 class="text-xs font-bold text-gray-800 tracking-wide uppercase">Mejores Estrategas</h3>
            </div>
            <div class="space-y-5">
                @forelse($this->topEntrenadores as $index => $entrenador)
                    @php 
                        $maxPtsEnt = $this->topEntrenadores->first()->puntos_totales ?? 1; 
                        $pctEnt = ($entrenador->puntos_totales / $maxPtsEnt) * 100; 
                    @endphp
                    <div class="group flex flex-col gap-1.5">
                        <div class="flex justify-between items-start text-sm">
                            <div class="flex items-center gap-2 min-w-0">
                                <span class="text-xs font-black text-gray-300 w-3 shrink-0">{{ $index + 1 }}</span>
                                <div class="flex items-center gap-2 min-w-0">
                                    <div class="w-7 h-7 rounded-full bg-gray-100 border border-gray-200 flex items-center justify-center font-bold text-gray-500 text-[10px] shrink-0">
                                        {{ substr($entrenador->persona->nombre, 0, 1) }}{{ substr($entrenador->persona->apellido, 0, 1) }}
                                    </div>
                                    <div class="min-w-0">
                                        <h4 class="text-[11px] font-semibold text-gray-800 leading-tight truncate" title="{{ $entrenador->persona->nombre }} {{ $entrenador->persona->apellido }}">
                                            {{ $entrenador->persona->nombre }} {{ $entrenador->persona->apellido }}
                                        </h4>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="flex flex-col items-end gap-1 shrink-0 ml-2">
                                <span class="text-[10px] font-bold text-blue-700 bg-blue-50 px-1.5 py-0.5 rounded-md border border-blue-100 whitespace-nowrap">{{ $entrenador->puntos_totales }} pts</span>
                            </div>
                        </div>
                        <div class="w-[calc(100%-1.5rem)] bg-gray-50 h-1.5 rounded-full overflow-hidden mt-0.5 ml-5">
                            <div class="bg-blue-400 h-full rounded-full transition-all duration-1000 ease-out" style="width: {{ $pctEnt }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-[11px] text-gray-400 mt-4 italic">No hay entrenadores clasificados aún.</p>
                @endforelse
            </div>
        </div>

        <!-- Top Clubes (NUEVO) -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 border-t-4 border-t-indigo-500 p-6">
            <div class="flex items-center gap-2 mb-6">
                <i class='bx bx-shield-quarter text-indigo-500 text-xl'></i>
                <h3 class="text-xs font-bold text-gray-800 tracking-wide uppercase">Top Organizaciones</h3>
            </div>
            <div class="space-y-5">
                @forelse($this->topClubes as $index => $club)
                    @php 
                        $maxPtsClub = $this->topClubes->first()->puntos_totales ?? 1; 
                        $pctClub = ($club->puntos_totales / $maxPtsClub) * 100; 
                    @endphp
                    <div class="group flex flex-col gap-1.5">
                        <div class="flex justify-between items-start text-sm">
                            <div class="flex items-center gap-2 min-w-0">
                                <span class="text-xs font-black text-gray-300 w-3 shrink-0">{{ $index + 1 }}</span>
                                <div class="flex items-center gap-2 min-w-0">
                                    <div class="w-7 h-7 rounded-lg bg-indigo-50 border border-indigo-100 flex items-center justify-center font-bold text-indigo-500 text-xs shrink-0">
                                        <i class='bx bx-buildings'></i>
                                    </div>
                                    <div class="min-w-0">
                                        <h4 class="text-[11px] font-semibold text-gray-800 leading-tight truncate" title="{{ $club->nombre_escuela }}">
                                            {{ $club->nombre_escuela }}
                                        </h4>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="flex flex-col items-end gap-1 shrink-0 ml-2">
                                <span class="text-[10px] font-bold text-indigo-700 bg-indigo-50 px-1.5 py-0.5 rounded-md border border-indigo-100 whitespace-nowrap">{{ $club->puntos_totales }} pts</span>
                            </div>
                        </div>
                        <div class="w-[calc(100%-1.5rem)] bg-gray-50 h-1.5 rounded-full overflow-hidden mt-0.5 ml-5">
                            <div class="bg-indigo-400 h-full rounded-full transition-all duration-1000 ease-out" style="width: {{ $pctClub }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-[11px] text-gray-400 mt-4 italic">No hay organizaciones clasificadas aún.</p>
                @endforelse
            </div>
        </div>

    </div>
</div>