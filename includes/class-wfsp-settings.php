<?php

if (! defined('ABSPATH')) {
    exit;
}

class WFSP_Settings
{
    public function __construct()
    {
        add_action('admin_menu', array($this, 'add_submenu_page'));
        add_action('admin_init', array($this, 'register_settings'));
    }

    public function add_submenu_page()
    {
        add_submenu_page(
            'woocommerce',
            __('Free Shipping Progress Bar', 'woo-free-shipping-progress-bar'),
            __('Free Shipping Progress', 'woo-free-shipping-progress-bar'),
            'manage_woocommerce',
            'wfsp-settings',
            array($this, 'render_page')
        );
    }

    public function register_settings()
    {
        register_setting(
            'wfsp_settings_group',
            'wfsp_settings',
            array($this, 'sanitize_settings')
        );

        add_settings_section(
            'wfsp_main_section',
            __('Progress Bar Settings', 'woo-free-shipping-progress-bar'),
            '__return_false',
            'wfsp-settings'
        );

        add_settings_field(
            'wfsp_free_shipping_threshold',
            __('Free shipping threshold', 'woo-free-shipping-progress-bar'),
            array($this, 'render_threshold_field'),
            'wfsp-settings',
            'wfsp_main_section'
        );

        add_settings_field(
            'wfsp_message_not_reached',
            __('Message before threshold', 'woo-free-shipping-progress-bar'),
            array($this, 'render_message_not_reached_field'),
            'wfsp-settings',
            'wfsp_main_section'
        );

        add_settings_field(
            'wfsp_message_reached',
            __('Message after threshold', 'woo-free-shipping-progress-bar'),
            array($this, 'render_message_reached_field'),
            'wfsp-settings',
            'wfsp_main_section'
        );
    }

    public function sanitize_settings($input)
    {
        $input = is_array($input) ? $input : array();

        return array(
            'free_shipping_threshold' => isset($input['free_shipping_threshold']) ? (float) $input['free_shipping_threshold'] : 200,
            'message_not_reached' => isset($input['message_not_reached'])
                ? sanitize_text_field($input['message_not_reached'])
                : __('Add %amount% more to get free shipping.', 'woo-free-shipping-progress-bar'),
            'message_reached' => isset($input['message_reached'])
                ? sanitize_text_field($input['message_reached'])
                : __('You have free shipping!', 'woo-free-shipping-progress-bar'),
        );
    }

    public function render_threshold_field()
    {
        $options = get_option('wfsp_settings', array());
        $value = isset($options['free_shipping_threshold']) ? (float) $options['free_shipping_threshold'] : 200;

        echo '<input type="number" min="0" step="0.01" class="regular-text" name="wfsp_settings[free_shipping_threshold]" value="' . esc_attr($value) . '" />';
    }

    public function render_message_not_reached_field()
    {
        $options = get_option('wfsp_settings', array());
        $value = isset($options['message_not_reached']) ? $options['message_not_reached'] : __('Add %amount% more to get free shipping.', 'woo-free-shipping-progress-bar');

        echo '<input type="text" class="regular-text" name="wfsp_settings[message_not_reached]" value="' . esc_attr($value) . '" />';
        echo '<p class="description">' . esc_html__('Use %amount% placeholder for remaining amount.', 'woo-free-shipping-progress-bar') . '</p>';
    }

    public function render_message_reached_field()
    {
        $options = get_option('wfsp_settings', array());
        $value = isset($options['message_reached']) ? $options['message_reached'] : __('You have free shipping!', 'woo-free-shipping-progress-bar');

        echo '<input type="text" class="regular-text" name="wfsp_settings[message_reached]" value="' . esc_attr($value) . '" />';
    }

    public function render_page()
    {
        if (! current_user_can('manage_woocommerce')) {
            return;
        }

        echo '<div class="wrap">';
        echo '<h1>' . esc_html__('Free Shipping Progress Bar', 'woo-free-shipping-progress-bar') . '</h1>';
        echo '<form method="post" action="options.php">';
        settings_fields('wfsp_settings_group');
        do_settings_sections('wfsp-settings');
        submit_button();
        echo '</form>';
        echo '</div>';
    }
}
