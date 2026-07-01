<div class="p-2 sm:p-6" x-data="{ showHelp: false }">
    
    <div class="flex flex-col sm:flex-row justify-end items-start sm:items-center mb-6 gap-4">
        <div class="flex items-center gap-2 bg-white px-3 py-2 rounded-lg border border-gray-200 shadow-sm">
            <i class='bx bx-calendar text-gray-400'></i>
            <span class="text-sm font-bold text-gray-600">Año de Estudio:</span>
            <select wire:model.live="anioSeleccionado" class="text-sm border-none bg-gray-50 font-bold text-indigo-700 focus:ring-0 rounded cursor-pointer py-1">
                @foreach($aniosDisponibles as $anio)
                    <option value="{{ $anio }}">{{ $anio }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm flex items-center gap-4 border-l-4 border-l-blue-500">
            <div class="w-12 h-12 rounded-full bg-blue-50 flex items-center justify-center text-blue-600 text-2xl"><i class='bx bx-calendar-event'></i></div>
            <div>
                <span class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider">Eventos Planificados</span>
                <span class="text-2xl font-black text-gray-800">{{ $this->totales['eventos'] }}</span>
            </div>
        </div>
        <div class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm flex items-center gap-4 border-l-4 border-l-emerald-500">
            <div class="w-12 h-12 rounded-full bg-emerald-50 flex items-center justify-center text-emerald-600 text-2xl"><i class='bx bx-group'></i></div>
            <div>
                <span class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider">Impacto Social Global</span>
                <span class="text-2xl font-black text-gray-800">{{ $this->totales['impacto'] }} <span class="text-xs text-gray-500 font-medium">personas</span></span>
            </div>
        </div>
        <div class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm flex items-center gap-4 border-l-4 border-l-amber-500">
            <div class="w-12 h-12 rounded-full bg-amber-50 flex items-center justify-center text-amber-600 text-2xl"><i class='bx bx-run'></i></div>
            <div>
                <span class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider">Atletas Convocados</span>
                <span class="text-2xl font-black text-gray-800">{{ $this->totales['atletas'] }}</span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        
        <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm border-t-4 border-t-blue-500">
            <h3 class="text-sm font-bold text-gray-800 uppercase mb-4"><span class="w-2 h-2 inline-block rounded-full bg-blue-500 mr-2"></span>Densidad Mensual</h3>
            <div class="relative h-64 w-full" wire:ignore
                x-data="{
                    chartInstance: null, initChart() { this.renderChart(@js($this->chartDataMeses)); },
                    renderChart(data) {
                        const ctx = this.$refs.canvasMeses.getContext('2d');
                        const grad = ctx.createLinearGradient(0, 0, 0, 250); grad.addColorStop(0, 'rgba(59, 130, 246, 0.2)'); grad.addColorStop(1, 'rgba(59, 130, 246, 0)');
                        this.chartInstance = new Chart(ctx, {
                            type: data.type, data: { labels: data.labels, datasets: [{ data: data.data, borderColor: '#3b82f6', backgroundColor: grad, borderWidth: 3, fill: true }] },
                            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false }, datalabels: { align: 'top', color: '#3b82f6', font:{weight:'bold'}, formatter: v => v > 0 ? v : '' } }, scales: { x: { grid: { display: false } }, y: { beginAtZero: true, ticks:{stepSize:1} } } }
                        });
                    }, updateChart(data) { if(this.chartInstance) this.chartInstance.destroy(); this.renderChart(data); }
                }" x-init="initChart()" @actualizar-graficas-agenda.window="updateChart($event.detail.meses)">
                <canvas x-ref="canvasMeses"></canvas>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm border-t-4 border-t-blue-600">
            <h3 class="text-sm font-bold text-gray-800 uppercase mb-1"><span class="w-2 h-2 inline-block rounded-full bg-blue-600 mr-2"></span>Comparativa Interanual</h3>
            <p class="text-[10px] text-gray-500 mb-4 ml-4">Año actual vs. Año anterior.</p>
            <div class="relative h-64 w-full" wire:ignore x-data="{
                chartInstance: null, initChart() { this.renderChart(@js($this->chartDataInteranual)); },
                renderChart(data) {
                    this.chartInstance = new Chart(this.$refs.cYoY.getContext('2d'), {
                        type: data.type, 
                        data: { 
                            labels: data.labels, 
                            datasets: [
                                { label: data.label_actual, data: data.actual, borderColor: '#2563eb', backgroundColor: 'rgba(37, 99, 235, 0.1)', borderWidth: 3, fill: true, tension: 0.4 },
                                { label: data.label_anterior, data: data.anterior, borderColor: '#cbd5e1', backgroundColor: 'transparent', borderWidth: 2, borderDash: [5, 5], fill: false, tension: 0.4 }
                            ] 
                        },
                        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' }, datalabels: { display: false } }, scales: { y: { beginAtZero: true, ticks:{stepSize:1} } } }
                    });
                }, updateChart(data) { if(this.chartInstance) this.chartInstance.destroy(); this.renderChart(data); }
            }" x-init="initChart()" @actualizar-graficas-agenda.window="updateChart($event.detail.interanual)">
                <canvas x-ref="cYoY"></canvas>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        
        <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm border-t-4 border-t-fuchsia-500">
            <h3 class="text-sm font-bold text-gray-800 uppercase mb-1"><span class="w-2 h-2 inline-block rounded-full bg-fuchsia-500 mr-2"></span>Demanda por Disciplina</h3>
            <div class="relative h-48 w-full flex justify-center" wire:ignore x-data="{
                chartInstance: null, initChart() { this.renderChart(@js($this->chartDataDisciplinas)); },
                renderChart(data) {
                    this.chartInstance = new Chart(this.$refs.cDisc.getContext('2d'), {
                        type: data.type, data: { labels: data.labels, datasets: [{ data: data.data, backgroundColor: data.colors, borderWidth: 1, borderColor: '#fff' }] },
                        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 6, font:{size:10} } }, datalabels: { display: false } }, scales: { r: { ticks: { display: false } } } }
                    });
                }, updateChart(data) { if(this.chartInstance) this.chartInstance.destroy(); this.renderChart(data); }
            }" x-init="initChart()" @actualizar-graficas-agenda.window="updateChart($event.detail.disciplinas)">
                <canvas x-ref="cDisc"></canvas>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm border-t-4 border-t-indigo-500">
            <h3 class="text-sm font-bold text-gray-800 uppercase mb-1"><span class="w-2 h-2 inline-block rounded-full bg-indigo-500 mr-2"></span>Clasificación Técnica</h3>
            <div class="relative h-48 w-full flex justify-center" wire:ignore x-data="{
                chartInstance: null, initChart() { this.renderChart(@js($this->chartDataNomenclaturas)); },
                renderChart(data) {
                    this.chartInstance = new Chart(this.$refs.cNom.getContext('2d'), {
                        type: data.type, data: { labels: data.labels, datasets: [{ data: data.data, backgroundColor: data.colors, borderWidth: 0 }] },
                        options: { responsive: true, maintainAspectRatio: false, cutout: '70%', plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 6, font:{size:10} } }, datalabels: { color: '#fff', font:{weight:'bold'}, formatter: v => v > 0 ? v : '' } } }
                    });
                }, updateChart(data) { if(this.chartInstance) this.chartInstance.destroy(); this.renderChart(data); }
            }" x-init="initChart()" @actualizar-graficas-agenda.window="updateChart($event.detail.nomenclaturas)">
                <canvas x-ref="cNom"></canvas>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm border-t-4 border-t-violet-500">
            <h3 class="text-sm font-bold text-gray-800 uppercase mb-1"><span class="w-2 h-2 inline-block rounded-full bg-violet-500 mr-2"></span>Impacto por Día</h3>
            <div class="relative h-48 w-full flex justify-center" wire:ignore x-data="{
                chartInstance: null, initChart() { this.renderChart(@js($this->chartDataDiasSemana)); },
                renderChart(data) {
                    this.chartInstance = new Chart(this.$refs.cRadar.getContext('2d'), {
                        type: data.type, 
                        data: { labels: data.labels, datasets: [{ label: 'Impacto', data: data.data, borderColor: '#8b5cf6', backgroundColor: 'rgba(139, 92, 246, 0.4)', borderWidth: 2, pointBackgroundColor: '#8b5cf6' }] },
                        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false }, datalabels: { display: false } }, scales: { r: { beginAtZero: true, ticks: {display:false} } } }
                    });
                }, updateChart(data) { if(this.chartInstance) this.chartInstance.destroy(); this.renderChart(data); }
            }" x-init="initChart()" @actualizar-graficas-agenda.window="updateChart($event.detail.dias)">
                <canvas x-ref="cRadar"></canvas>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        
        <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm border-t-4 border-t-sky-500">
            <h3 class="text-sm font-bold text-gray-800 uppercase mb-1"><span class="w-2 h-2 inline-block rounded-full bg-sky-500 mr-2"></span>Fidelización Comunitaria</h3>
            <div class="relative h-48 w-full flex justify-center" wire:ignore x-data="{
                chartInstance: null, initChart() { this.renderChart(@js($this->chartDataFidelizacion)); },
                renderChart(data) {
                    this.chartInstance = new Chart(this.$refs.cFidel.getContext('2d'), {
                        type: data.type, data: { labels: data.labels, datasets: [{ data: data.data, backgroundColor: data.colors, borderWidth: 0 }] },
                        options: { responsive: true, maintainAspectRatio: false, cutout: '65%', plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 6, font:{size:10} } }, datalabels: { color: '#fff', font:{weight:'bold'}, formatter: v => v > 0 ? v : '' } } }
                    });
                }, updateChart(data) { if(this.chartInstance) this.chartInstance.destroy(); this.renderChart(data); }
            }" x-init="initChart()" @actualizar-graficas-agenda.window="updateChart($event.detail.fidelizacion)">
                <canvas x-ref="cFidel"></canvas>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm border-t-4 border-t-orange-500">
            <h3 class="text-sm font-bold text-gray-800 uppercase mb-1"><span class="w-2 h-2 inline-block rounded-full bg-orange-500 mr-2"></span>Cumplimiento Operativo</h3>
            <div class="relative h-48 w-full flex justify-center" wire:ignore x-data="{
                chartInstance: null, initChart() { this.renderChart(@js($this->chartDataEjecucion)); },
                renderChart(data) {
                    this.chartInstance = new Chart(this.$refs.cEjec.getContext('2d'), {
                        type: data.type, 
                        data: { labels: data.labels, datasets: [
                                { label: 'Ejecutado', data: data.ejecutados, backgroundColor: '#10b981', borderRadius: 2 },
                                { label: 'Pendiente', data: data.pendientes, backgroundColor: '#cbd5e1', borderRadius: 2 }
                        ] },
                        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 6, font:{size:10} } }, datalabels: { display: false } }, scales: { x: { stacked: true, grid:{display:false} }, y: { stacked: true, grid:{display:false}, border:{display:false}, ticks:{display:false} } } }
                    });
                }, updateChart(data) { if(this.chartInstance) this.chartInstance.destroy(); this.renderChart(data); }
            }" x-init="initChart()" @actualizar-graficas-agenda.window="updateChart($event.detail.ejecucion)">
                <canvas x-ref="cEjec"></canvas>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm border-t-4 border-t-cyan-500">
            <h3 class="text-sm font-bold text-gray-800 uppercase mb-1"><span class="w-2 h-2 inline-block rounded-full bg-cyan-500 mr-2"></span>Demografía Activa</h3>
            <div class="relative h-48 w-full flex justify-center" wire:ignore x-data="{
                chartInstance: null, initChart() { this.renderChart(@js($this->chartDataDemografia)); },
                renderChart(data) {
                    this.chartInstance = new Chart(this.$refs.cDemo.getContext('2d'), {
                        type: data.type, 
                        data: { 
                            labels: data.labels, 
                            datasets: [
                                { label: 'Masculino', data: data.masculino, backgroundColor: '#3b82f6', borderRadius: 4 },
                                { label: 'Femenino', data: data.femenino, backgroundColor: '#f43f5e', borderRadius: 4 }
                            ] 
                        },
                        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 6, font:{size:10} } }, datalabels: { display:false } }, scales: { x: { grid: {display:false}, ticks:{font:{size:9}} }, y: { grid:{display:false}, border:{display:false}, ticks:{display:false} } } }
                    });
                }, updateChart(data) { if(this.chartInstance) this.chartInstance.destroy(); this.renderChart(data); }
            }" x-init="initChart()" @actualizar-graficas-agenda.window="updateChart($event.detail.demografia)">
                <canvas x-ref="cDemo"></canvas>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm border-t-4 border-t-teal-500 flex items-center">
            <div class="w-1/2">
                <h3 class="text-sm font-bold text-gray-800 uppercase mb-1">Tasa de Alcance</h3>
                <p class="text-[10px] text-gray-500">Atletas Oficiales vs Público Externo</p>
            </div>
            <div class="relative h-28 w-1/2" wire:ignore x-data="{
                chartInstance: null, initChart() { this.renderChart(@js($this->chartDataAlcance)); },
                renderChart(data) {
                    this.chartInstance = new Chart(this.$refs.cAlc.getContext('2d'), {
                        type: data.type, data: { labels: data.labels, datasets: [{ data: data.data, backgroundColor: data.colors, borderWidth: 0 }] },
                        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false }, datalabels: { color: '#fff', font:{weight:'bold', size:10}, formatter: v => v > 0 ? v : '' } } }
                    });
                }, updateChart(data) { if(this.chartInstance) this.chartInstance.destroy(); this.renderChart(data); }
            }" x-init="initChart()" @actualizar-graficas-agenda.window="updateChart($event.detail.alcance)">
                <canvas x-ref="cAlc"></canvas>
            </div>
        </div>
        
        <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm border-t-4 border-t-rose-500 flex items-center">
            <div class="w-1/2">
                <h3 class="text-sm font-bold text-gray-800 uppercase mb-1">Ausentismo</h3>
                <p class="text-[10px] text-gray-500">Comportamiento de la Asistencia Técnica</p>
            </div>
            <div class="relative h-28 w-1/2" wire:ignore x-data="{
                chartInstance: null, initChart() { this.renderChart(@js($this->chartDataAusentismo)); },
                renderChart(data) {
                    this.chartInstance = new Chart(this.$refs.cAus.getContext('2d'), {
                        type: data.type, data: { labels: data.labels, datasets: [{ data: data.data, backgroundColor: data.colors, borderRadius: 4 }] },
                        options: { responsive: true, maintainAspectRatio: false, indexAxis: 'y', layout: {padding:{right:20}}, plugins: { legend: { display: false }, datalabels: { align: 'right', anchor: 'end', color: '#4b5563', font:{weight:'bold', size:10}, formatter: v => v > 0 ? v : '' } }, scales: { x:{display:false}, y:{grid:{display:false}, border:{display:false}} } }
                    });
                }, updateChart(data) { if(this.chartInstance) this.chartInstance.destroy(); this.renderChart(data); }
            }" x-init="initChart()" @actualizar-graficas-agenda.window="updateChart($event.detail.ausentismo)">
                <canvas x-ref="cAus"></canvas>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        
        <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm border-t-4 border-t-yellow-400">
            <h3 class="text-sm font-bold text-gray-800 uppercase mb-1"><i class='bx bx-star text-yellow-500 mr-1'></i> Top Entrenadores</h3>
            <p class="text-[10px] text-gray-500 mb-5 ml-5">Líderes en poder de convocatoria.</p>
            <div class="space-y-4">
                @forelse($this->topEntrenadores as $index => $ent)
                    @php $porcentaje = ($this->topEntrenadores->first()['total'] > 0) ? ($ent['total'] / $this->topEntrenadores->first()['total']) * 100 : 0; @endphp
                    <div class="group flex flex-col gap-1 text-sm">
                        <div class="flex justify-between items-center">
                            <span class="font-bold text-gray-700">{{ $index + 1 }}. {{ $ent['nombre'] }}</span>
                            <span class="text-xs font-bold text-yellow-700 bg-yellow-50 px-2 py-0.5 rounded border border-yellow-200">{{ $ent['total'] }} px</span>
                        </div>
                        <div class="w-full bg-gray-50 h-1.5 rounded-full overflow-hidden mt-0.5"><div class="bg-yellow-400 h-full rounded-full transition-all" style="width: {{ $porcentaje }}%"></div></div>
                    </div>
                @empty
                    <p class="text-xs text-gray-400 text-center py-4">Sin datos suficientes.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm border-t-4 border-t-emerald-500">
            <h3 class="text-sm font-bold text-gray-800 uppercase mb-1"><i class='bx bx-medal text-emerald-500 mr-1'></i> Atletas Élite</h3>
            <p class="text-[10px] text-gray-500 mb-5 ml-5">Mayor índice de disciplina técnica (Asistencia > 90%).</p>
            <div class="space-y-3">
                @forelse($this->atletasElite as $atleta)
                    <div class="flex items-center justify-between p-2 rounded-lg bg-emerald-50 border border-emerald-100">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-full bg-white flex items-center justify-center shadow-sm text-emerald-600"><i class='bx bx-user-check'></i></div>
                            <div class="flex flex-col">
                                <h4 class="font-bold text-gray-800 text-xs uppercase">{{ $atleta->nombre }}</h4>
                                <span class="text-[10px] text-gray-500 font-mono">{{ $atleta->cedula }}</span>
                            </div>
                        </div>
                        <span class="text-xs font-black text-emerald-700">{{ $atleta->porcentaje }}%</span>
                    </div>
                @empty
                    <p class="text-xs text-gray-400 text-center py-4">No hay atletas en el cuadro de honor este año.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm border-t-4 border-t-red-600">
            <h3 class="text-sm font-bold text-gray-800 uppercase mb-1"><i class='bx bx-error text-red-600 mr-1'></i> Alerta de Deserción</h3>
            <p class="text-[10px] text-gray-500 mb-5 ml-5">Atletas con 3 o más inasistencias consecutivas.</p>
            <div class="space-y-3">
                @forelse($this->alertasDesercion as $alerta)
                    <div class="flex items-center justify-between p-2 rounded-lg bg-red-50 border border-red-100 group hover:bg-red-100 transition">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-full bg-white flex items-center justify-center shadow-sm text-red-500"><i class='bx bx-user-x'></i></div>
                            <h4 class="font-bold text-gray-800 text-xs uppercase group-hover:text-red-700">{{ $alerta->nombre }}</h4>
                        </div>
                        <span class="text-[10px] font-black text-white bg-red-500 px-2 py-1 rounded">{{ $alerta->ausencias }} Faltas</span>
                    </div>
                @empty
                    <div class="text-center py-4 flex flex-col items-center">
                        <i class='bx bx-check-shield text-3xl text-emerald-400 mb-2'></i>
                        <p class="text-xs text-emerald-600 font-bold">¡Excelente! Cero riesgo de deserción.</p>
                    </div>
                @endforelse
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.2.0"></script>
<script>
    document.addEventListener('alpine:init', () => {
        if (typeof ChartDataLabels !== 'undefined') Chart.register(ChartDataLabels);
    });
</script>