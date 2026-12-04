import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

const vitePort = Number(process.env.VITE_PORT || 5173);
const appUrl = process.env.APP_URL || `http://localhost:${process.env.APP_PORT || 8000}`;
const appUrlObject = new URL(appUrl);
const appOrigin = appUrlObject.origin;
const allowedAppOrigins = [appOrigin];

if (appUrlObject.hostname === 'localhost' || appUrlObject.hostname === '127.0.0.1') {
    const localAlias = new URL(appOrigin);
    localAlias.hostname = appUrlObject.hostname === 'localhost' ? '127.0.0.1' : 'localhost';
    allowedAppOrigins.push(localAlias.origin);
}

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
        tailwindcss(),
    ],
    server: {
        host: '0.0.0.0',
        port: 5173,
        strictPort: true,
        origin: `http://localhost:${vitePort}`,
        cors: {
            origin: allowedAppOrigins,
        },
        hmr: {
            host: 'localhost',
            clientPort: vitePort,
        },
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
