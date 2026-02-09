import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/styles.css', // Referencia a tu archivo CSS
                'resources/js/app.js',     // Referencia a tu archivo JS (si lo tienes)
            ],
            refresh: true,
        }),
    ],
});