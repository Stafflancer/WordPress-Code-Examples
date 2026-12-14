<?php
/** Service Feature block registration. */
defined('ABSPATH') || exit;

add_action('init', function () {
    if (!function_exists('acf_register_block_type') ||
        !function_exists('acf_get_setting') ||
        version_compare((string) acf_get_setting('version'), '6.6', '<')) {
        return;
    }

    register_block_type(__DIR__);
}, 20);

add_filter('acf/settings/load_json', function ($paths) {
    $paths[] = __DIR__ . '/acf-json';
    return $paths;
});
