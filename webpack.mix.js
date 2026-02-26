const mix = require('laravel-mix');
const path = require('path');
mix.js('resources/js/app.js', 'public/js')
    .vue()
    .postCss('resources/css/app.css', 'public/css', [
        require('tailwindcss')
    ])
    .version();
mix.ts('resources/js/utils/functions.ts', 'public/js');
mix.webpackConfig({
    resolve: {
        extensions: [".*", ".wasm", ".mjs", ".js", ".jsx", ".json", ".ts", ".tsx", ".vue", ".*"],
        alias: {
            '@': path.resolve(__dirname, 'resources/js'),
        },
    }
});
if (!mix.inProduction()) {
    mix.webpackConfig({devtool: 'source-map'})
        .sourceMaps();
}

if (mix.inProduction()) {
    mix.version();
}
