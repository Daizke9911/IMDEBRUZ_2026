<div x-data="{
        alertas: [],
        agregarAlerta(tipo, mensaje) {
            const id = Date.now(); // ID único para cada alerta
            this.alertas.push({ id, tipo, mensaje });
            
            // Auto-eliminar después de 4 segundos
            setTimeout(() => { this.eliminarAlerta(id) }, 8000);
        },
        eliminarAlerta(id) {
            this.alertas = this.alertas.filter(a => a.id !== id);
        }
    }"
    @mostrar-alerta.window="agregarAlerta($event.detail.tipo, $event.detail.mensaje)"
    class="fixed bottom-4 right-4 z-[9999] flex flex-col gap-3 pointer-events-none">

    @if(session('status') || session('success'))
        <div x-init="agregarAlerta('success', '{{ session('status') ?? session('success') }}')"></div>
    @endif
    @if(session('error'))
        <div x-init="agregarAlerta('error', '{{ session('error') }}')"></div>
    @endif

    <template x-for="alerta in alertas" :key="alerta.id">
        <div x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-4"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-90"
             :class="{
                'bg-emerald-500': alerta.tipo === 'success',
                'bg-rose-500': alerta.tipo === 'error',
                'bg-amber-500': alerta.tipo === 'warning',
                'bg-sky-500': alerta.tipo === 'info'
             }"
             class="text-white px-6 py-3 rounded-lg shadow-lg flex items-center space-x-3 pointer-events-auto min-w-[300px]">

            <i class='bx text-2xl' :class="{
                'bx-check-circle': alerta.tipo === 'success',
                'bx-error-circle': alerta.tipo === 'error',
                'bx-error': alerta.tipo === 'warning',
                'bx-info-circle': alerta.tipo === 'info'
            }"></i>

            <span class="flex-1 font-medium" x-text="alerta.mensaje"></span>

            <button @click="eliminarAlerta(alerta.id)" class="text-white/80 hover:text-white transition-colors">
                <i class='bx bx-x text-xl'></i>
            </button>
        </div>
    </template>
</div>