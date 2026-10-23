import { defineConfig } from 'astro/config';
import tailwindcss from '@tailwindcss/vite';
import pagefind from 'astro-pagefind';

export default defineConfig({
    base: '/docs',
    output: 'static',

    build: {
        format: 'directory',
        assets: '_mucrm',
    },

    integrations: [
        pagefind()
    ],

    vite: {
        plugins: [tailwindcss()]
    },

    markdown: {
        shikiConfig: {
            theme: 'github-dark',
            wrap: true
        }
    }
});
