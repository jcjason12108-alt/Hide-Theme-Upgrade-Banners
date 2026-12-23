<?php
require_once '/wordpress/wp-load.php';

global $wp_version;
if (version_compare($wp_version, '7.2', '<')) {
    throw new RuntimeException('Expected WordPress 7.2 or newer; got ' . $wp_version);
}

if (HTU_VERSION !== '1.1.1' || !function_exists('htu_hide_theme_upgrade_banner_css')) {
    throw new RuntimeException('Plugin did not activate at the expected version.');
}

if (!has_action('admin_head', 'htu_hide_theme_upgrade_banner_css')) {
    throw new RuntimeException('Admin banner CSS hook is missing.');
}
ob_start();
htu_hide_theme_upgrade_banner_css();
$banner_css = ob_get_clean();
if (strpos($banner_css, 'ovationthemes.com/products/wordpress-bundle') === false) {
    throw new RuntimeException('Admin banner CSS was not rendered.');
}
if (strpos($banner_css, '.update-plugins') !== false || strpos($banner_css, '.awaiting-mod') !== false) {
    throw new RuntimeException('Admin menu notification badges are hidden.');
}
if (strpos($banner_css, '#wpadminbar a[href*="ovationthemes.com') === false) {
    throw new RuntimeException('Admin bar banner CSS was not rendered.');
}

echo 'WordPress ' . $wp_version . ' smoke test passed.' . PHP_EOL;
