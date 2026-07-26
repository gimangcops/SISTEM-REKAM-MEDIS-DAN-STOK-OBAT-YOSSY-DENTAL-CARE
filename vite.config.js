import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/sass/style-login.scss', 'resources/sass/style-template.scss', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
});
