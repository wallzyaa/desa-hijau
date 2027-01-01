import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
            fonts: [
                bunny('Roboto', {
                    alias: 'roboto',
                    weights: [300, 400, 500, 700],
                    styles: ['normal'],
                    fallbacks: ['Arial', 'sans-serif'],
                    optimizedFallbacks: false,
                }),
                bunny('Roboto', {
                    alias: 'roboto-italic',
                    weights: [300, 400],
                    styles: ['italic'],
                    fallbacks: ['Arial', 'sans-serif'],
                    optimizedFallbacks: false,
                }),
            ],
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
