import { fileURLToPath } from 'node:url';
import { defineConfig } from 'vite';
import tailwindcss from '@tailwindcss/vite';
import vue from '@vitejs/plugin-vue';

const frontendRoot = fileURLToPath(new URL('.', import.meta.url));

export default defineConfig({
    root: frontendRoot,
    plugins: [vue(), tailwindcss()],
    resolve: {
        alias: {
            '@inertiajs/vue3': fileURLToPath(new URL('./src/inertia-compat.js', import.meta.url)),
        },
    },
    build: {
        outDir: 'dist',
        emptyOutDir: true,
    },
});
