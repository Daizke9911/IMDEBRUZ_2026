import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
/*     server: {
        host: true, // Equivale a escribir --host en la terminal (0.0.0.0)
        cors: true,
        hmr: {
            host: '192.168.2.3', // REEMPLAZA ESTO: Pon aquí la IP local de tu computadora
        },
    }, */
});
