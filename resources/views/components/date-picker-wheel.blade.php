@props(['wireModel' => null, 'name' => '', 'label' => null, 'yearStart' => now()->subYears(50)->year, 'yearEnd' => now()->year])

<div 
    x-data="nativeWheelPicker({
        value: @entangle($wireModel),
        yearStart: {{ $yearStart }},
        yearEnd: {{ $yearEnd }}
    })"
    class="w-full max-w-sm"
>
    <style>
        /* Ocultar barras de scroll en TODOS los navegadores */
        .wheel-col {
            height: 150px;
            overflow-y: scroll;
            scroll-snap-type: y mandatory;
            scroll-behavior: smooth;
            /* Firefox */
            scrollbar-width: none; 
            /* IE y Edge */
            -ms-overflow-style: none; 
            /* Cursor para indicar que se puede agarrar en PC */
            cursor: grab;
        }
        /* Chrome, Safari y Opera */
        .wheel-col::-webkit-scrollbar {
            display: none; 
        }
        .wheel-col:active {
            cursor: grabbing;
        }
        
        .wheel-item {
            height: 50px;
            scroll-snap-align: center;
        }
        
        .fade-overlay {
            background: linear-gradient(180deg, 
                var(--tw-gradient-from) 0%, 
                transparent 40%, 
                transparent 60%, 
                var(--tw-gradient-to) 100%);
            pointer-events: none;
        }
    </style>

    @if($label)
        <label class="block text-sm font-bold text-slate-700 mb-2">{{ $label }}</label>
    @endif

    <div class="relative flex items-center justify-center bg-gray-50 border border-gray-300 rounded-xl overflow-hidden h-[150px] shadow-inner select-none" style="--tw-gradient-from: #f9fafb; --tw-gradient-to: #f9fafb;">
        
        <div class="absolute inset-0 fade-overlay z-10"></div>
        <div class="absolute inset-x-0 top-1/2 -translate-y-1/2 h-[50px] border-y border-teal-500/30 bg-teal-500/5 pointer-events-none z-0"></div>

        <!-- Columna de Días -->
        <div x-ref="colDays" 
             @scroll.debounce.100ms="updateSelection()" 
             @mousedown="startDrag($event, $el)" 
             @mousemove="doDrag($event, $el)" 
             @mouseup="stopDrag($el)" 
             @mouseleave="stopDrag($el)"
             class="wheel-col w-1/3 text-center relative z-20">
            <div class="h-[50px]"></div>
            <template x-for="day in days" :key="day">
                <div class="wheel-item flex items-center justify-center text-lg font-bold text-gray-800" x-text="day"></div>
            </template>
            <div class="h-[50px]"></div>
        </div>

        <!-- Columna de Meses -->
        <div x-ref="colMonths" 
             @scroll.debounce.100ms="updateSelection()" 
             @mousedown="startDrag($event, $el)" 
             @mousemove="doDrag($event, $el)" 
             @mouseup="stopDrag($el)" 
             @mouseleave="stopDrag($el)"
             class="wheel-col w-1/3 text-center relative z-20">
            <div class="h-[50px]"></div>
            <template x-for="(month, index) in months" :key="index">
                <div class="wheel-item flex items-center justify-center text-lg font-bold text-gray-800" x-text="month.label"></div>
            </template>
            <div class="h-[50px]"></div>
        </div>

        <!-- Columna de Años -->
        <div x-ref="colYears" 
             @scroll.debounce.100ms="updateSelection()" 
             @mousedown="startDrag($event, $el)" 
             @mousemove="doDrag($event, $el)" 
             @mouseup="stopDrag($el)" 
             @mouseleave="stopDrag($el)"
             class="wheel-col w-1/3 text-center relative z-20">
            <div class="h-[50px]"></div>
            <template x-for="year in years" :key="year">
                <div class="wheel-item flex items-center justify-center text-lg font-bold text-gray-800" x-text="year"></div>
            </template>
            <div class="h-[50px]"></div>
        </div>
    </div>
</div>

<script>
document.addEventListener('alpine:init', () => {
    if(Alpine.data('nativeWheelPicker')) return;

    Alpine.data('nativeWheelPicker', ({ value, yearStart, yearEnd }) => ({
        internalValue: value,
        days: Array.from({ length: 31 }, (_, i) => i + 1),
        months: [
            { val: 1, label: 'Ene' }, { val: 2, label: 'Feb' }, { val: 3, label: 'Mar' },
            { val: 4, label: 'Abr' }, { val: 5, label: 'May' }, { val: 6, label: 'Jun' },
            { val: 7, label: 'Jul' }, { val: 8, label: 'Ago' }, { val: 9, label: 'Sep' },
            { val: 10, label: 'Oct' }, { val: 11, label: 'Nov' }, { val: 12, label: 'Dic' }
        ],
        years: Array.from({ length: yearEnd - yearStart + 1 }, (_, i) => yearStart + i),
        
        itemHeight: 50, 
        
        // Variables para la física del arrastre en PC
        isDragging: false,
        startY: 0,
        startScrollTop: 0,

        init() {
            this.$nextTick(() => {
                this.setInitialScroll();
            });
        },

        // --- LÓGICA DE ARRASTRE PARA PC ---
        startDrag(e, el) {
            this.isDragging = true;
            this.startY = e.pageY - el.offsetTop;
            this.startScrollTop = el.scrollTop;
            // Desactivamos el frenado (snap) y la suavidad para que el arrastre sea instantáneo
            el.style.scrollSnapType = 'none';
            el.style.scrollBehavior = 'auto';
        },
        
        doDrag(e, el) {
            if (!this.isDragging) return;
            e.preventDefault(); // Evita que se seleccione el texto
            const y = e.pageY - el.offsetTop;
            const walk = (y - this.startY) * 1.5; // Multiplicador de velocidad del arrastre
            el.scrollTop = this.startScrollTop - walk;
        },
        
        stopDrag(el) {
            if (!this.isDragging) return;
            this.isDragging = false;
            // Volvemos a activar el frenado para que la rueda se ajuste al centro automáticamente
            el.style.scrollSnapType = 'y mandatory';
            el.style.scrollBehavior = 'smooth';
            // Al reactivar el snap, el navegador lanza un evento scroll que actualiza el valor
        },
        // ----------------------------------

        setInitialScroll() {
            let defaultDate = this.internalValue ? new Date(this.internalValue + 'T00:00:00') : new Date();
            if (isNaN(defaultDate.getTime())) defaultDate = new Date();

            const d = defaultDate.getDate();
            const m = defaultDate.getMonth() + 1;
            const y = defaultDate.getFullYear();

            this.$refs.colDays.scrollTop = (this.days.indexOf(d)) * this.itemHeight;
            this.$refs.colMonths.scrollTop = (this.months.findIndex(month => month.val === m)) * this.itemHeight;
            this.$refs.colYears.scrollTop = (this.years.indexOf(y)) * this.itemHeight;
        },

        updateSelection() {
            // Si está arrastrando con el ratón, no guardamos el valor aún para no saturar Livewire
            if(this.isDragging) return;

            const dayIdx = Math.round(this.$refs.colDays.scrollTop / this.itemHeight);
            const monthIdx = Math.round(this.$refs.colMonths.scrollTop / this.itemHeight);
            const yearIdx = Math.round(this.$refs.colYears.scrollTop / this.itemHeight);

            const safeDayIdx = Math.max(0, Math.min(dayIdx, this.days.length - 1));
            const safeMonthIdx = Math.max(0, Math.min(monthIdx, this.months.length - 1));
            const safeYearIdx = Math.max(0, Math.min(yearIdx, this.years.length - 1));

            const selectedDay = this.days[safeDayIdx];
            const selectedMonth = this.months[safeMonthIdx].val;
            const selectedYear = this.years[safeYearIdx];

            const maxDays = new Date(selectedYear, selectedMonth, 0).getDate();
            if (selectedDay > maxDays) {
                this.$refs.colDays.scrollTop = (this.days.indexOf(maxDays)) * this.itemHeight;
                return; 
            }

            const m = String(selectedMonth).padStart(2, '0');
            const d = String(selectedDay).padStart(2, '0');
            
            this.internalValue = `${selectedYear}-${m}-${d}`;
        }
    }));
});
</script>