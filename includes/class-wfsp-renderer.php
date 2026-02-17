<?php

if (! defined('ABSPATH')) {
    exit;
}

class WFSP_Renderer
{
    /**
     * Render free shipping progress block on cart/checkout.
     *
     * @return void
     */
    public function output()
    {
        if (! class_exists('WooCommerce') || ! function_exists('WC')) {
            return;
        }

        $cart = WC()->cart;

        if (! $cart || $cart->is_empty()) {
            return;
        }

        $options = get_option('wfsp_settings', array());
        $threshold = isset($options['free_shipping_threshold']) ? (float) $options['free_shipping_threshold'] : 200.0;

        if ($threshold <= 0) {
            return;
        }

        // Displayed subtotal reflects WooCommerce tax display mode on cart/checkout.
        $current_total = (float) $cart->get_displayed_subtotal();
        $is_reached = $current_total >= $threshold;

        if ($is_reached) {
            $message_template = isset($options['message_reached'])
                ? $options['message_reached']
                : __('You have free shipping!', 'woo-free-shipping-progress-bar');
            $message = $message_template;
            $progress = 100.0;
        } else {
            $remaining = max(0, $threshold - $current_total);
            $message_template = isset($options['message_not_reached'])
                ? $options['message_not_reached']
                : __('Add %amount% more to get free shipping.', 'woo-free-shipping-progress-bar');
            $message = str_replace('%amount%', wc_price($remaining), $message_template);
            $progress = min(100.0, max(0.0, ($current_total / $threshold) * 100));
        }

        $bar_class = $is_reached ? 'wfsp-bar wfsp-bar--reached' : 'wfsp-bar';

        echo '<div class="wfsp-wrap">';
        echo '<div class="' . esc_attr($bar_class) . '" aria-hidden="true">';
        echo '<div class="wfsp-bar__inner" style="width:' . esc_attr(number_format($progress, 2, '.', '')) . '%"></div>';
        echo '</div>';
        echo '<p class="wfsp-bar__text">' . wp_kses_post($message) . '</p>';
        echo '</div>';
    }
}
