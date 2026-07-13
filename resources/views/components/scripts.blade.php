<script>
    document.addEventListener('livewire:initialized', () => {
        Livewire.hook('morph.updated', () => {
            // Esperar un breve momento para que los errores se rendericen
            setTimeout(() => {
                // Buscar el primer span con clase de error (los que genera x-input-error)
                const firstErrorSpan = document.querySelector('.text-sm.text-red-600');
                if (firstErrorSpan) {
                    // Intentar encontrar el campo de entrada asociado (input, select, textarea) dentro del mismo contenedor cercano
                    const fieldContainer = firstErrorSpan.closest('.grid, .col-span-1, .col-span-2, div');
                    const input = fieldContainer ? fieldContainer.querySelector('input, select, textarea') : null;
                    
                    if (input) {
                        input.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        input.focus();
                    } else {
                        firstErrorSpan.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                }
            }, 100);
        });
    });

    //SCRIPT PARA EL NUEVO FORMATO DE SELECCIONAR FECHA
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
            
            // Banderas de control
            isDragging: false,
            isProgrammatic: false, // <--- NUEVO: Bloquea el guardado accidental al autodesplazar
            startY: 0,
            startScrollTop: 0,

            init() {
                // 1. Carga inicial
                this.$nextTick(() => {
                    this.setInitialScroll();
                });

                // 2. Vigilar cuando Livewire inyecta datos (Ej: al abrir modal de Editar)
                this.$watch('internalValue', (newValue) => {
                    // Solo auto-desplazar si NO lo estamos moviendo nosotros manualmente
                    if (newValue && !this.isDragging && !this.isProgrammatic) {
                        this.setInitialScroll(newValue);
                    }
                });
            },

            // --- LÓGICA DE ARRASTRE PARA PC ---
            startDrag(e, el) {
                this.isDragging = true;
                this.startY = e.pageY - el.offsetTop;
                this.startScrollTop = el.scrollTop;
                el.style.scrollSnapType = 'none';
                el.style.scrollBehavior = 'auto';
            },
            
            doDrag(e, el) {
                if (!this.isDragging) return;
                e.preventDefault(); 
                const y = e.pageY - el.offsetTop;
                const walk = (y - this.startY) * 1.5; 
                el.scrollTop = this.startScrollTop - walk;
            },
            
            stopDrag(el) {
                if (!this.isDragging) return;
                this.isDragging = false;
                el.style.scrollSnapType = 'y mandatory';
                el.style.scrollBehavior = 'smooth';
            },
            // ----------------------------------

            setInitialScroll(targetValue = null) {
                // Levantamos la bandera: ¡Nadie guarde datos mientras me muevo!
                this.isProgrammatic = true; 

                let dateToUse = targetValue || this.internalValue;
                let defaultDate = dateToUse ? new Date(dateToUse + 'T00:00:00') : new Date();
                if (isNaN(defaultDate.getTime())) defaultDate = new Date();

                const d = defaultDate.getDate();
                const m = defaultDate.getMonth() + 1;
                const y = defaultDate.getFullYear();

                const cols = [this.$refs.colDays, this.$refs.colMonths, this.$refs.colYears];

                // APAGAMOS el CSS snap temporalmente para que el navegador no se resista al salto
                cols.forEach(col => { 
                    if(col) {
                        col.style.scrollSnapType = 'none'; 
                        col.style.scrollBehavior = 'auto'; 
                    }
                });

                // Mover el scroll a la posición exacta
                if (this.$refs.colDays) this.$refs.colDays.scrollTop = (this.days.indexOf(d)) * this.itemHeight;
                if (this.$refs.colMonths) this.$refs.colMonths.scrollTop = (this.months.findIndex(month => month.val === m)) * this.itemHeight;
                if (this.$refs.colYears) this.$refs.colYears.scrollTop = (this.years.indexOf(y)) * this.itemHeight;

                // VOLVEMOS A ENCENDER el CSS snap tras una milésima de segundo
                setTimeout(() => {
                    cols.forEach(col => { 
                        if(col) {
                            col.style.scrollSnapType = 'y mandatory'; 
                            col.style.scrollBehavior = 'smooth'; 
                        }
                    });

                    // Bajamos la bandera un poquito después (150ms) para que el evento @scroll 
                    // que causó este salto se evapore sin ejecutar updateSelection()
                    setTimeout(() => {
                        this.isProgrammatic = false;
                    }, 150);
                }, 50);
            },

            updateSelection() {
                // Si el usuario arrastra en PC o si el sistema está autodesplazando la rueda -> ABORTAR
                if(this.isDragging || this.isProgrammatic) return;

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
                    // Si la corrección ocurre, levantamos la bandera también
                    this.isProgrammatic = true;
                    this.$refs.colDays.scrollTop = (this.days.indexOf(maxDays)) * this.itemHeight;
                    setTimeout(() => { this.isProgrammatic = false; }, 150);
                    return; 
                }

                const m = String(selectedMonth).padStart(2, '0');
                const d = String(selectedDay).padStart(2, '0');
                
                this.internalValue = `${selectedYear}-${m}-${d}`;
            }
        }));
    });
</script>