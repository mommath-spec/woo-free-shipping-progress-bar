<?php
/**
 * Plugin Name: Free Shipping Progress Bar for WooCommerce
 * Plugin URI: https://github.com/krzysztofslonina/woo-free-shipping-progress-bar
 * Description: Shows a cart and checkout progress bar to free shipping threshold.
 * Version: 1.0.0
 * Author: Krzysztof Slonina
 * Author URI: https://github.com/krzysztofslonina
 * Text Domain: woo-free-shipping-progress-bar
 * Domain Path: /languages
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * WC requires at least: 7.0
 * WC tested up to: 9.0
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */

if (! defined('ABSPATH')) {
    exit;
}

define('WFSP_FILE', __FILE__);
define('WFSP_VERSION', '1.0.0');
define('WFSP_PLUGIN_BASENAME', plugin_basename(__FILE__));
define('WFSP_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('WFSP_PLUGIN_URL', plugin_dir_url(__FILE__));

require_once WFSP_PLUGIN_DIR . 'includes/class-wfsp-plugin.php';
require_once WFSP_PLUGIN_DIR . 'includes/class-wfsp-renderer.php';
require_once WFSP_PLUGIN_DIR . 'includes/class-wfsp-settings.php';

WFSP_Plugin::instance();
