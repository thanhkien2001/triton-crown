let mix = require('laravel-mix')
const purgeCss = require('@fullhuman/postcss-purgecss')

mix.options({
    manifest: false,
    processCssUrls: false,
})

const path = require('path')
let directory = path.basename(path.resolve(__dirname))

const source = 'platform/themes/' + directory
const dist = 'public/themes/' + directory

mix
    .js(source + '/assets/js/landing-page.js', dist + '/js')
    .sass(source + '/assets/sass/landing-page.scss', dist + '/css')

if (process.env.BUILD_THEME) {
    mix
        .sass(source + '/assets/sass/style.scss', dist + '/css', {}, [
            purgeCss({
                content: [
                    source + '/layouts/*.blade.php',
                    source + '/partials/*.blade.php',
                    source + '/partials/**/*.blade.php',
                    source + '/views/*.blade.php',
                    source + '/views/**/*.blade.php',
                    source + '/widgets/**/templates/frontend.blade.php',
                    'platform/plugins/contact/resources/views/forms/contact.blade.php',
                ],
                defaultExtractor: (content) => content.match(/[\w-/.:]+(?<!:)/g) || [],
                safelist: [
                    /^navigation-/,
                    /^language-/,
                    /language_bar_list/,
                    /show-admin-bar/,
                    /^fa-/,
                    /breadcrumb/,
                    /active/,
                    /disabled/,
                    /pagination/,
                    /page-item/,
                    /page-link/,
                    /show/,
                    /ck-content/,
                ],
            }),
        ])
        .js(source + '/assets/js/ripple.js', dist + '/js')
        .js(source + '/assets/js/icons-field.js', dist + '/js')
}

const fs = require('fs')
if (fs.existsSync(source + '/assets/fonts')) {
    mix.copyDirectory(source + '/assets/fonts', dist + '/fonts')
}
if (fs.existsSync(source + '/assets/images')) {
    mix.copyDirectory(source + '/assets/images', dist + '/images')
}

if (mix.inProduction()) {
    mix.copy(dist + '/css/style.css', source + '/public/css')
        .copy(dist + '/css/landing-page.css', source + '/public/css')
        .copy(dist + '/js/ripple.js', source + '/public/js')
        .copy(dist + '/js/icons-field.js', source + '/public/js')
        .copy(dist + '/js/landing-page.js', source + '/public/js')
}
