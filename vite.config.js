import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            // Blade asks for these pictures by name.
            assets: ['resources/images/*.webp'],
            refresh: true,
        }),
        tailwindcss(),
    ],
});
