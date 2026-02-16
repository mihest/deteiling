import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';
import tailwindcss from '@tailwindcss/vite';
import { fileURLToPath } from 'url';
import path from 'path';

const __dirname = path.dirname(fileURLToPath(import.meta.url));

export default defineConfig({
    publicDir: 'public',
    plugins: [
        vue({
            template: {
                transformAssetUrls: false,
            },
        }),
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/css/spa.css',
                'resources/js/spa.js',
                'resources/css/profile/client.css',
                'resources/js/profile/client-index.js',
                'resources/js/profile/client-cars.js',
                'resources/js/profile/client-bonuses.js',
                'resources/js/profile/client-reviews.js',
                'resources/js/profile/client-documents.js',
                'resources/js/profile/client-settings.js',
                'resources/js/profile/client-bonus-program.js',
                'resources/js/profile/manager-orders.js',
                'resources/js/profile/master-overview.js',
                'resources/js/profile/master-orders.js'
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
    resolve: {
        alias: {
            '@': path.resolve(__dirname, 'resources/js/spa'),
        },
    },
    server: {
        fs: {
            allow: ['..']
        }
    },
});
