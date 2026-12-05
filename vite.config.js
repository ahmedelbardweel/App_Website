import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { google } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
            fonts: [
                google('IBM Plex Sans Arabic', {
                    weights: [400, 600, 700],
                    subsets: ['arabic', 'latin'],
                    optimizedFallbacks: false,
                }),
                google('Reem Kufi', {
                    weights: [400, 600, 700],
                    subsets: ['arabic', 'latin'],
                    optimizedFallbacks: false,
                }),
                google('Playfair Display', {
                    weights: [700],
                    subsets: ['latin'],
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
