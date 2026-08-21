import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',

                'resources/css/dashboard.css',
                'resources/css/employees.css',
                'resources/css/reports.css',
                'resources/css/settings.css',
                'resources/css/landing.css',
                'resources/css/login.css',

                'resources/js/dashboard.js',
                'resources/js/employees.js',
                'resources/js/reports.js',
                'resources/js/settings.js',
                'resources/js/landing.js',
                'resources/js/login.js',
            ],

            refresh: true,
        }),
    ],
});