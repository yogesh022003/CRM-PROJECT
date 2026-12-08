import { readdirSync } from 'node:fs';
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

const entries = ['css', 'js'].flatMap(directory => {
    const root = `resources/${directory}`;

    return readdirSync(root, { recursive: true })
        .filter(file => /\.(css|js)$/.test(file))
        .map(file => `${root}/${file.replaceAll('\\', '/')}`);
}).sort();

export default defineConfig({
    plugins: [
        laravel({
            input: entries,
            refresh: true,
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
