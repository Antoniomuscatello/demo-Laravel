import { defineConfig, loadEnv } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig(({ mode }) => {
    const env = loadEnv(mode, process.cwd(), '');
    const appUrl = env.APP_URL ?? '';
    const devHost = env.VITE_DEV_SERVER_HOST ?? '';
    const devPort = Number.parseInt(env.VITE_DEV_SERVER_PORT ?? '', 10);
    let hmrHost;

    if (devHost) {
        hmrHost = devHost;
    } else {
        try {
            hmrHost = new URL(appUrl).hostname;
        } catch {
            hmrHost = undefined;
        }
    }

    return {
        plugins: [
            laravel({
                input: ['resources/css/app.css', 'resources/js/app.js'],
                refresh: true,
            }),
        ],
        server: {
            host: '0.0.0.0',
            hmr: hmrHost
                ? { host: hmrHost, port: Number.isNaN(devPort) ? undefined : devPort }
                : undefined,
            origin: hmrHost
                ? `http://${hmrHost}:${Number.isNaN(devPort) ? 5173 : devPort}`
                : undefined,
        },
    };
});
