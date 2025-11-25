<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Handles admin menu and page rendering.
 */
class BPMW_Admin_Menu {

    /**
     * Constructor.
     */
    public function __construct() {
        add_action( 'admin_menu', array( $this, 'register_menu' ) );
        add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );
    }

    /**
     * Register submenu under WooCommerce.
     */
    public function register_menu() {
        add_submenu_page(
            'woocommerce',
            __( 'Bulk Price Modifier', 'bulk-price-modifier-woocommerce' ),
            __( 'Bulk Price Modifier', 'bulk-price-modifier-woocommerce' ),
            'manage_woocommerce',
            'bpmw-bulk-price-modifier',
            array( $this, 'render_page' )
        );
    }

    /**
     * Enqueue admin assets on our page only.
     *
     * @param string $hook Current admin page hook.
     */
    public function enqueue_assets( $hook ) {
        if ( 'woocommerce_page_bpmw-bulk-price-modifier' !== $hook ) {
            return;
        }

        wp_enqueue_style(
            'bpmw-admin',
            BPMW_PLUGIN_URL . 'assets/css/admin.css',
            array(),
            '1.0.0'
        );

        wp_enqueue_script(
            'bpmw-admin',
            BPMW_PLUGIN_URL . 'assets/js/admin.js',
            array( 'jquery', 'select2' ),
            '1.0.0',
            true
        );

        wp_localize_script(
            'bpmw-admin',
            'BPMW_Settings',
            array(
                'ajax_url'   => admin_url( 'admin-ajax.php' ),
                'nonce'      => wp_create_nonce( 'bpmw_update_prices' ),
                'i18n'       => array(
                    'processing' => __( 'Processing price updates...', 'bulk-price-modifier-woocommerce' ),
                    'done'       => __( 'Update complete.', 'bulk-price-modifier-woocommerce' ),
                    'error'      => __( 'An error occurred. Please try again.', 'bulk-price-modifier-woocommerce' ),
                ),
            )
        );
    }

    /**
     * Render admin page.
     */
    public function render_page() {
        if ( ! current_user_can( 'manage_woocommerce' ) ) {
            wp_die( esc_html__( 'You do not have permission to access this page.', 'bulk-price-modifier-woocommerce' ) );
        }

        include BPMW_PLUGIN_DIR . 'views/admin-page.php';
    }
}
