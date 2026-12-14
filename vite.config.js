// DEFAULT
import { defineConfig, loadEnv } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';
import path from 'node:path';

// LIBS
import tailwindcss from '@tailwindcss/vite';

const env = loadEnv("all", process.cwd());

export default defineConfig({
    resolve: {
        alias: {
            '@':            path.resolve('resources'),
            '@js':          path.resolve('resources/js'),
            '@storage':     path.resolve('resources/js/storage'),
            '@views':       path.resolve('resources/views'),
            '@layouts':     path.resolve('resources/views/layouts'),
            '@includes':    path.resolve('resources/views/includes'),
            '@components':  path.resolve('resources/views/components'),
        },
    },

    plugins: [
        laravel({
            input: [
                'resources/js/app.js'
            ],
            refresh: true,
        }),
        vue(),
        tailwindcss(),
    ],
    css: {
        preprocessorOptions: {
            sass: {
                additionalData: `@use "${path.resolve('resources/sass/abstracts')}" as *\n`,
            },
        },
    },
    server: {
        host: true,
        port: env.VITE_ASSET_PORT,
        strictPort: true,
        hmr: {
            host: env.VITE_ASSET_HOST,
            port: env.VITE_ASSET_PORT,
        },
        watch: {
            ignored: [
                '**/vendor/**',
                '**/node_modules/**',
                './storage/**',
                '**/tests/**',
            ],
        },
    },
});
