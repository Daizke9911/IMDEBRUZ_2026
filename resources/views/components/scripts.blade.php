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
</script>