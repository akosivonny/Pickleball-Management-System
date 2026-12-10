import { fileURLToPath } from 'node:url';
import { defineConfig } from 'vite';
import vue from '@vitejs/plugin-vue';

const demoRoot = fileURLToPath(new URL('.', import.meta.url));

export default defineConfig({
    root: demoRoot,
    plugins: [vue()],
    build: {
        outDir: 'dist',
        emptyOutDir: true,
    },
});
