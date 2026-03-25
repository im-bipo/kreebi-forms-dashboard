<?php

if (! defined('ABSPATH')) {
    exit;
}

class KREFRMDASH_Admin_Menu
{
    public function __construct()
    {
        add_action('admin_menu', array($this, 'register_submenu'));
    }

    public function register_submenu()
    {
        // This submenu will appear under Kreebi Forms main menu.
        add_submenu_page(
            'krefrm_forms',
            __('Dashboard', 'kreebi-forms-dashboard'),
            __('Dashboard', 'kreebi-forms-dashboard'),
            'manage_options',
            'kreebi-forms-dashboard',
            array($this, 'render_dash_page')
        );

        // Ensure Dashboard appears first in submenu.
        global $submenu;
        if (! empty($submenu['krefrm_forms'])) {
            foreach ($submenu['krefrm_forms'] as $index => $item) {
                if (isset($item[2]) && $item[2] === 'kreebi-forms-dashboard') {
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
        echo '<div class="wrap">';
        echo '<h1>' . esc_html__('Dashboard', 'kreebi-forms-dashboard') . '</h1>';
        echo '<p>' . esc_html__('Kreebi Forms Dashboard addon is active.', 'kreebi-forms-dashboard') . '</p>';
        echo '</div>';
    }
}
