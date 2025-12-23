import autoprefixer from 'autoprefixer';
import path from 'path';
import tailwindcss from 'tailwindcss';
import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";
import vue from '@vitejs/plugin-vue';

export default defineConfig({
    plugins: [
        laravel({
            // input: ['resources/js/app.ts'],
            // ssr: 'resources/js/ssr.ts',
            input: ["resources/css/app.css", "resources/js/app.js", "resources/js/central.ts"],
            refresh: false,
            // Incluir los directorios públicos para que Vite pueda procesar los assets correctamente
            publicDirectory: 'public',
        }),
        vue({
            template: {
                transformAssetUrls: {
                    base: null,
                    includeAbsolute: false,
                },

            },
        }),
    ],
    // resolve: {
    //     alias: {
    //         vue: 'vue/dist/vue.esm-bundler.js',
    //     },
    // },
    // resolve: {
    //     alias: {
    //         '@': path.resolve(__dirname, './resources/js'),
    //         'ziggy-js': resolve(__dirname, 'vendor/tightenco/ziggy'),
    //     },
    // },
    resolve: {
        alias: {
            '@': path.resolve(__dirname, './resources/js'),
            // Agregar alias para las fuentes si se necesita acceder a ellas mediante importación
            '@fonts': 'https://fonts.googleapis.com',
            // Agregar alias para las imágenes
            '@images': path.resolve(__dirname, './public/themes/default/images'),
        },
    },
    css: {
        postcss: {
            plugins: [tailwindcss, autoprefixer],
        },
    },
    server: {
        watch: {
            ignored: ['**/vendor/**'], // Excluir el directorio vendor
        },
        // host: '0.0.0.0',
        // hmr: {
        //     host: 'localhost',
        // },
    },
    build: {
        // Configuración para manejar assets estáticos
        assetsInlineLimit: 0, // No inlinear ningún asset como base64
        // Ignorar las advertencias de tamaño de chunks
        chunkSizeWarningLimit: 700,
        // Configuración para procesar correctamente las imágenes
        rollupOptions: {
            output: {
                manualChunks: {
                    // Definir chunks manualmente para optimizar el tamaño
                    'vendor': ['vue', 'vue-router', 'pinia'],
                    'primevue': ['primevue']
                },
                // Asegurarse de que las imágenes se copien correctamente
                assetFileNames: (assetInfo) => {
                    const info = assetInfo.name?.split('.') || [];
                    const ext = info[info.length - 1];
                    if (assetInfo.name && /\.(png|jpe?g|gif|svg|webp|ico)$/.test(assetInfo.name)) {
                        return `assets/images/[name]-[hash].[ext]`;
                    }
                    return `assets/[name]-[hash].[ext]`;
                },
            },
        },
    },
});
