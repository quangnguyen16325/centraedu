import { defineConfig, transformWithEsbuild } from 'vite';
import laravel from 'laravel-vite-plugin';
import react from '@vitejs/plugin-react';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const __dirname = path.dirname(fileURLToPath(import.meta.url));

function treatDrlJsAsJsx() {
    return {
        name: 'treat-drl-js-as-jsx',
        enforce: 'pre',
        async transform(code, id) {
            const cleanId = id.split('?')[0].replace(/\\/g, '/');
            if (!cleanId.includes('/resources/drl/') || !cleanId.endsWith('.js')) {
                return null;
            }

            return transformWithEsbuild(code, cleanId, {
                loader: 'jsx',
                jsx: 'transform',
            });
        },
    };
}

export default defineConfig({
    plugins: [
        treatDrlJsAsJsx(),
        laravel({
            input: ['resources/drl/app.less', 'resources/drl/app.js'],
            refresh: true,
        }),
        react({
            jsxRuntime: 'classic',
        }),
    ],
    css: {
        preprocessorOptions: {
            less: {
                javascriptEnabled: true,
            },
        },
    },
    optimizeDeps: {
        esbuildOptions: {
            loader: {
                '.js': 'jsx',
            },
        },
    },
    resolve: {
        alias: [
            { find: /^~/, replacement: '' },
            { find: '@components', replacement: path.resolve(__dirname, 'resources/drl/components') },
            { find: '@store', replacement: path.resolve(__dirname, 'resources/drl/store') },
            { find: '@context', replacement: path.resolve(__dirname, 'resources/drl/context') },
            { find: '@', replacement: path.resolve(__dirname, 'resources/drl') },
        ],
    },
});
