import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/admin-ltr.css',
                'resources/css/admin-rtl.css',
                'resources/js/admin.js',
                'resources/css/public-ltr.css',
                'resources/css/public-rtl.css',
                'resources/js/public-faculty.js',
            ],
            refresh: true,
        }),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
    build: {
        chunkSizeWarningLimit: 1800,
    },
});
