import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';
import { existsSync, readdirSync } from 'node:fs';

// Récupère tous les fichiers de resources/css/pages et resources/js/pages
function pageFiles(type, extension) {
    const dir = `resources/${type}/pages`;

    if (!existsSync(dir)) {
        return [];
    }

    return readdirSync(dir)
        .filter((file) => file.endsWith(extension))
        .map((file) => `${dir}/${file}`);
}

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                ...pageFiles('css', '.css'),
                ...pageFiles('js', '.js'),
            ],
            refresh: true,
            fonts: [
                bunny('Instrument Sans', {
                    weights: [400, 500, 600],
                }),
            ],
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
