<?php

if (! defined('ABSPATH')) {
    exit;
}

class WFSP_Plugin
{
    /**
     * @var self|null
     */
    private static $instance = null;

    /**
     * @var WFSP_Settings
     */
    private $settings;

    /**
     * @var WFSP_Renderer
     */
    private $renderer;

    /**
     * @return self
     */
    public static function instance()
    {
        if (null === self::$instance) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    private function __construct()
    {
        $this->settings = new WFSP_Settings();
        $this->renderer = new WFSP_Renderer();

        add_action('plugins_loaded', array($this, 'load_textdomain'));
        add_action('plugins_loaded', array($this, 'boot'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_frontend_assets'));
    }

    public function load_textdomain()
    {
        load_plugin_textdomain(
            'woo-free-shipping-progress-bar',
            false,
            dirname(WFSP_PLUGIN_BASENAME) . '/languages'
        );
    }

    public function boot()
    {
        if (! class_exists('WooCommerce')) {
            return;
        }

        add_action('woocommerce_before_cart', array($this->renderer, 'output'));
        add_action('woocommerce_before_checkout_form', array($this->renderer, 'output'));
    }

    public function enqueue_frontend_assets()
    {
        if (! function_exists('is_cart') || ! function_exists('is_checkout')) {
            return;
        }

        if (! is_cart() && ! is_checkout()) {
            return;
        }

        wp_enqueue_style(
            'wfsp-frontend',
            WFSP_PLUGIN_URL . 'assets/css/frontend.css',
            array(),
            WFSP_VERSION
        );
    }
}
