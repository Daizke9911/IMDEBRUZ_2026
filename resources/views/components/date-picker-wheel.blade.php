@props(['wireModel' => null, 'name' => '', 'label' => null, 'yearStart' => null, 'yearEnd' => null])

<div 
    {{ $attributes }} 
    x-data="nativeWheelPicker({
        value: @entangle($wireModel),
        yearStart: {{ $yearStart ?: 'new Date().getFullYear()' }},
        yearEnd: {{ $yearEnd ?: 'new Date().getFullYear()' }}
    })"
    class="w-full max-w-sm"
>

    @if($label)
        <label class="block text-sm font-bold text-slate-700 mb-2">{{ $label }}</label>
    @endif

    <div class="relative flex items-center justify-center bg-gray-50 border border-gray-300 rounded-xl overflow-hidden h-[150px] shadow-inner select-none" style="--tw-gradient-from: #f9fafb; --tw-gradient-to: #f9fafb;">
        
        <div class="absolute inset-0 fade-overlay z-30 pointer-events-none"></div>
        <div class="absolute inset-x-0 top-1/2 -translate-y-1/2 h-[50px] border-y border-teal-500/30 bg-teal-500/5 pointer-events-none z-0"></div>

        <!-- Columna de Días -->
        <div x-ref="colDays" 
             @scroll.debounce.100ms="updateSelection()" 
             @mousedown="startDrag($event, $el)" 
             @mousemove="doDrag($event, $el)" 
             @mouseup="stopDrag($el)" 
             @mouseleave="stopDrag($el)"
             class="wheel-col w-1/3 text-center relative z-10">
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
             class="wheel-col w-1/3 text-center relative z-10">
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
             class="wheel-col w-1/3 text-center relative z-10">
            <div class="h-[50px]"></div>
            <template x-for="year in years" :key="year">
                <div class="wheel-item flex items-center justify-center text-lg font-bold text-gray-800" x-text="year"></div>
            </template>
            <div class="h-[50px]"></div>
        </div>
    </div>
</div>