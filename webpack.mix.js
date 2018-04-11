let mix = require('laravel-mix');

if (mix.inProduction()) {
    mix.version();
}

/*
 |--------------------------------------------------------------------------
 | Frontend
 |--------------------------------------------------------------------------
 */

mix
    .js('resources/assets/frontend/js/app.js', 'public/frontend/js')
    .sass('resources/assets/frontend/sass/styles.scss', 'public/frontend/css');


/*
 |--------------------------------------------------------------------------
 | Backend
 |--------------------------------------------------------------------------
 */

mix
    .js('resources/assets/backend/js/app.js', 'public/backend/js')
    .sass('resources/assets/backend/sass/app.scss', 'public/backend/css')
    .sass('resources/assets/backend/sass/error.scss', 'public/backend/css')
    .styles([
        'node_modules/bootstrap-tagsinput/dist/bootstrap-tagsinput.css',
        'node_modules/datatables.net-bs/css/dataTables.bootstrap.css'
    ], 'public/backend/css/plugins.css');
    // .copyDirectory('node_modules/tinymce', 'public/backend/tinymce')
    // .copyDirectory('resources/assets/backend/vendor/tinymce/langs', 'public/backend/tinymce/langs');


