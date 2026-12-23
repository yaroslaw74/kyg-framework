<?php

/**
 * Returns the importmap for this application.
 *
 * - "path" is a path inside the asset mapper system. Use the
 *     "debug:asset-map" command to see the full list of paths.
 *
 * - "entrypoint" (JavaScript only) set to true for any module that will
 *     be used as an "entrypoint" (and passed to the importmap() Twig function).
 *
 * The "importmap:require" command can be used to add new entries to this file.
 *
 * @return array<string, array{    // Import name as key, description of the imported file as value
 *     path: string,               // Logical, relative or absolute path to the file
 *     type?: 'js'|'css'|'json',   // Type of the file, defaults to 'js'
 *     entrypoint?: bool,          // Whether the file is an entrypoint, for 'js' only
 * }|array{
 *     version: string,            // Version of the remote package
 *     package_specifier?: string, // Remote "package-name/path" specifier, defaults to the import name
 *     type?: 'js'|'css'|'json',
 *     entrypoint?: bool,
 *     esm?: bool,                 // Whether jsDelivr's ESM build is used, defaults to true
 * }>
 */
return [
    '@fortawesome/fontawesome-free/css/all.min.css' => ['version' => '7.3.1', 'type' => 'css'],
    '@hotwired/stimulus' => ['version' => '3.2.2'],
    '@hotwired/turbo' => ['version' => '8.0.23'],
    '@icon/feather/feather.css' => ['version' => '4.28.0-alpha.0', 'type' => 'css'],
    '@icon/themify-icons/themify-icons.css' => ['version' => '1.0.1-alpha.3', 'type' => 'css'],
    '@mdi/font/css/materialdesignicons.min.css' => ['version' => '7.4.47', 'type' => 'css'],
    '@popperjs/core' => ['version' => '2.11.8'],
    '@simonwep/pickr' => ['version' => '1.9.0'],
    '@simonwep/pickr/dist/themes/nano.min.css' => ['version' => '1.10.3', 'type' => 'css'],
    '@spomky-labs/pwa/helpers' => ['path' => './vendor/spomky-labs/pwa-bundle/assets/src/helpers.js'],
    '@stimulus-components/color-picker' => ['version' => '2.0.0'],
    '@swup/debug-plugin' => ['version' => '4.1.0'],
    '@swup/fade-theme' => ['version' => '2.0.2'],
    '@swup/forms-plugin' => ['version' => '3.6.0'],
    '@swup/plugin' => ['version' => '4.0.0'],
    '@swup/slide-theme' => ['version' => '2.0.2'],
    '@swup/theme' => ['version' => '2.1.0'],
    '@symfony/stimulus-bundle' => ['path' => './vendor/symfony/stimulus-bundle/assets/dist/loader.js'],
    '@symfony/ux-live-component' => ['path' => './vendor/symfony/ux-live-component/assets/dist/live_controller.js'],
    '@tabler/icons-webfont/dist/tabler-icons.min.css' => ['version' => '3.60.0', 'type' => 'css'],
    'app' => ['path' => './assets/app.js', 'entrypoint' => true],
    'bootstrap' => ['version' => '5.3.9'],
    'bootstrap-icons/font/bootstrap-icons.min.css' => ['version' => '1.13.2', 'type' => 'css'],
    'bootstrap/dist/css/bootstrap.min.css' => ['version' => '5.3.9', 'type' => 'css'],
    'bootstrap/dist/css/bootstrap.rtl.min.css' => ['version' => '5.3.9', 'type' => 'css'],
    'boxicons/css/boxicons.min.css' => ['version' => '2.1.4', 'type' => 'css'],
    'choices.js' => ['version' => '11.2.4'],
    'choices.js/public/assets/styles/choices.min.css' => ['version' => '11.2.4', 'type' => 'css'],
    'delegate-it' => ['version' => '6.4.0'],
    'es-module-shims' => ['version' => '2.8.4'],
    'frankenphp-hot-reload' => ['version' => '1.0.2'],
    'icons' => ['path' => './assets/icons-fonts.js', 'entrypoint' => true],
    'idb' => ['version' => '8.0.4'],
    'idb-keyval' => ['version' => '6.3.0'],
    'idiomorph/dist/idiomorph.min.js' => ['version' => '0.8.0'],
    'ionicons/dist/css/ionicons.min.css' => ['version' => '4.6.4-1', 'type' => 'css'],
    'line-awesome/dist/line-awesome/css/line-awesome.min.css' => ['version' => '2.1.0', 'type' => 'css'],
    'lodash-es/debounce.js' => ['version' => '4.17.21'],
    'lodash-es/throttle.js' => ['version' => '4.17.21'],
    'ltr' => ['path' => './assets/ltr.js', 'entrypoint' => true],
    'node-waves' => ['version' => '0.7.6'],
    'node-waves/dist/waves.min.css' => ['version' => '0.7.6', 'type' => 'css'],
    'path-to-regexp' => ['version' => '6.3.0'],
    'pixeden-stroke-7-icon/pe-icon-7-stroke/dist/pe-icon-7-stroke.min.css' => ['version' => '1.2.3', 'type' => 'css'],
    'remixicon/fonts/remixicon.css' => ['version' => '4.9.1', 'type' => 'css'],
    'resize-observer-polyfill' => ['version' => '1.5.1'],
    'rtl' => ['path' => './assets/rtl.js', 'entrypoint' => true],
    'simple-line-icons/css/simple-line-icons.css' => ['version' => '2.5.5', 'type' => 'css'],
    'simplebar' => ['version' => '6.3.3'],
    'simplebar-core' => ['version' => '1.3.2'],
    'simplebar/dist/simplebar.min.css' => ['version' => '6.3.3', 'type' => 'css'],
    'swup' => ['version' => '4.10.0'],
    'typicons.font/src/font/typicons.css' => ['version' => '2.1.2', 'type' => 'css'],
    'valex' => ['path' => './assets/valex.js', 'entrypoint' => true],
    'valex-plugins' => ['path' => './assets/valex-plugins.js', 'entrypoint' => true],
    'weather-icons/css/weather-icons.min.css' => ['version' => '1.3.2', 'type' => 'css'],
    'workbox-window' => ['version' => '7.4.1'],
];
