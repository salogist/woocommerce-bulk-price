<?php
/**
 * Plugin Name: Bulk Price Modifier for WooCommerce
 * Description: Bulk-edit WooCommerce product prices (including variations) by percentage or fixed amount, with product and category selection.
 * Version: 1.0.0
 * Author: Your Name
 * Text Domain: bulk-price-modifier-woocommerce
 * Domain Path: /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

if ( ! in_array( 'woocommerce/woocommerce.php', apply_filters( 'active_plugins', get_option( 'active_plugins', array() ) ), true ) ) {
    return;
}

// Plugin constants.
if ( ! defined( 'BPMW_PLUGIN_FILE' ) ) {
    define( 'BPMW_PLUGIN_FILE', __FILE__ );
}

if ( ! defined( 'BPMW_PLUGIN_DIR' ) ) {
    define( 'BPMW_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
}

if ( ! defined( 'BPMW_PLUGIN_URL' ) ) {
    define( 'BPMW_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
}

// Includes.
require_once BPMW_PLUGIN_DIR . 'includes/class-admin-menu.php';
require_once BPMW_PLUGIN_DIR . 'includes/class-ajax-handler.php';
require_once BPMW_PLUGIN_DIR . 'includes/class-price-processor.php';
require_once BPMW_PLUGIN_DIR . 'includes/helpers.php';

/**
 * Initialize plugin.
 */
function bpmw_init() {
    // Admin menu & assets.
    if ( is_admin() ) {
        new BPMW_Admin_Menu();
    }

    // AJAX handler.
    new BPMW_Ajax_Handler();
}
add_action( 'plugins_loaded', 'bpmw_init' );
