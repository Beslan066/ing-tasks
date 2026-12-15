import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/css/pages/welcome.page.css',
                'resources/js/app.js',
                'resources/js/components/sidebar.js',
                'resources/js/pages/welcome.page.js',
                'resources/js/pages/main-admin.page.js',
                'resources/js/pages/all-tasks.page.js',
                'resources/js/pages/all-team-tasks.page.js',
                'resources/js/pages/team.page.js',
                'resources/js/pages/department.page.js'
            ],
            refresh: true,
        })
    ],
     server: {
        host: '127.0.0.1', // Принудительный запуск на IPv4
    },
});
