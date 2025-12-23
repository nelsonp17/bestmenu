import prettier from 'eslint-config-prettier';
import vue from 'eslint-plugin-vue';

import { defineConfig, vueTsConfigs } from '@vue/eslint-config-typescript';

export default defineConfig(
    {
        files: ['*.vue'],
        plugins: {
            vue: vue,
        },
        extends: [
            'eslint:recommended',
            'plugin:vue/vue3-essential',
            'eslint-config-prettier',
        ],
        rules: {
            'vue/multi-word-component-names': 'off',
        },
        ignores: ['vendor', 'node_modules', 'public', 'bootstrap/ssr', 'tailwind.config.js', 'resources/js/components/ui/*'],
    },
    {
        files: ['*.ts', '*.tsx'],
        ...vueTsConfigs.recommended,
        ignores: ['vendor', 'node_modules', 'public', 'bootstrap/ssr', 'tailwind.config.js', 'resources/js/components/ui/*'],
    },
    prettier,
);
