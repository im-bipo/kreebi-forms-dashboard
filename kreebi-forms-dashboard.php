<?php

/**
 * Plugin Name: Kreebi Forms Dashboard
 * Plugin URI: https://kreebiforms.com/
 * Description: Dashboard and drag-drop form board tools for Kreebi Forms.
 * Version: 1.0.0
 * Author: Bipin Khatri
 * Author URI: https://bipo.tech
 * Requires at least: 6.4
 * Requires PHP: 7.4
 * Requires Plugins: kreebi-forms
 * Text Domain: kreebi-forms-dashboard
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */

if (! defined('ABSPATH')) {
    exit;
}

if (! defined('KREFRMDASH_PLUGIN_DIR')) {
    define('KREFRMDASH_PLUGIN_DIR', plugin_dir_path(__FILE__));
}

if (! defined('KREFRMDASH_PLUGIN_URL')) {
    define('KREFRMDASH_PLUGIN_URL', plugin_dir_url(__FILE__));
}

require_once KREFRMDASH_PLUGIN_DIR . 'admin/class-krefrm-dash-admin-menu.php';

add_action('plugins_loaded', function () {
    if (! defined('KREFRM_PLUGIN_DIR') && ! class_exists('Krefrm_Plugin')) {
        return;
    }

    // Initialize dashboard addon menu integration with Kreebi Forms.
    new KREFRMDASH_Admin_Menu();
}, 20);
