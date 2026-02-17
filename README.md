# Free Shipping Progress Bar for WooCommerce

WordPress.org-ready WooCommerce plugin that shows free-shipping progress in cart and checkout.

## Scope (v1)

- Reads threshold from plugin settings.
- Uses WooCommerce displayed subtotal (`WC()->cart->get_displayed_subtotal()`).
- Renders progress bar in:
  - `woocommerce_before_cart`
  - `woocommerce_before_checkout_form`
- Supports i18n through text domain and `.pot` file.

## Settings

Path: **WooCommerce -> Free Shipping Progress**

- Free shipping threshold
- Message before threshold (`%amount%` placeholder)
- Message after threshold

## Notes for WordPress.org

- Main distribution readme is `readme.txt`.
- Add real screenshot files before publishing:
  - `assets/screenshot-1.png`
  - optional additional screenshots
