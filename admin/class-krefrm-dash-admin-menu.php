<?php

if (! defined('ABSPATH')) {
    exit;
}

class KREFRMDASH_Admin_Menu
{
    public function __construct()
    {
        add_action('admin_menu', array($this, 'register_submenu'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_assets'));
    }

    public function register_submenu()
    {
        $dashboard_link = admin_url('admin.php?page=krefrm_forms#dashboard');

        // This submenu will appear under Kreebi Forms main menu.
        add_submenu_page(
            'krefrm_forms',
            __('Dashboard', 'kreebi-forms-dashboard'),
            __('Dashboard', 'kreebi-forms-dashboard'),
            'manage_options',
            $dashboard_link
        );

        // Ensure Dashboard appears first in submenu.
        global $submenu;
        if (! empty($submenu['krefrm_forms'])) {
            foreach ($submenu['krefrm_forms'] as $index => $item) {
                if (isset($item[2]) && $item[2] === $dashboard_link) {
                    $dash_item = $item;
                    unset($submenu['krefrm_forms'][$index]);
                    array_unshift($submenu['krefrm_forms'], $dash_item);
                    $submenu['krefrm_forms'] = array_values($submenu['krefrm_forms']);
                    break;
                }
            }
        }
    }

    public function render_dash_page()
    {
        echo '<div id="krefrm-dashboard-root"></div>';
    }

    public function enqueue_assets($hook)
    {
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only page slug check.
        $page = isset($_GET['page']) ? sanitize_key(wp_unslash($_GET['page'])) : '';
        if ($page !== 'krefrm_forms') {
            return;
        }

        if (wp_script_is('krefrm-admin', 'registered') || wp_script_is('krefrm-admin', 'enqueued')) {
            wp_add_inline_script('krefrm-admin', 'window.krefrmDashEnabled = true;', 'before');
        }

        $asset_file = KREFRMDASH_PLUGIN_DIR . 'build/index.asset.php';
        $asset = file_exists($asset_file)
            ? include $asset_file
            : array(
                'dependencies' => array('wp-element', 'wp-components', 'wp-i18n', 'wp-api-fetch'),
                'version'      => '1.0.0',
            );

        wp_register_script(
            'krefrmdash-admin',
            KREFRMDASH_PLUGIN_URL . 'build/index.js',
            $asset['dependencies'],
            $asset['version'],
            true
        );

        wp_register_style(
            'krefrmdash-admin',
            KREFRMDASH_PLUGIN_URL . 'build/style-index.css',
            array('wp-components'),
            $asset['version']
        );

        $main_plugin_url = defined('KREFRM_PLUGIN_URL') ? constant('KREFRM_PLUGIN_URL') : KREFRMDASH_PLUGIN_URL;

        wp_add_inline_script(
            'krefrmdash-admin',
            'window.krefrmDashAdmin = ' . wp_json_encode(array(
                'restUrl'   => esc_url_raw(rest_url('kreebi-forms/v1')),
                'nonce'     => wp_create_nonce('wp_rest'),
                'pluginUrl' => $main_plugin_url,
            )) . ';',
            'before'
        );

        wp_enqueue_script('krefrmdash-admin');
        wp_enqueue_style('krefrmdash-admin');
    }
}
