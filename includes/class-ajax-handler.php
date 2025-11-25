<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Handles AJAX requests for bulk price update.
 */
class BPMW_Ajax_Handler {

    /**
     * Constructor.
     */
    public function __construct() {
        add_action( 'wp_ajax_bpm_update_prices', array( $this, 'handle_update_prices' ) );
    }

    /**
     * AJAX callback for updating prices.
     */
    public function handle_update_prices() {
        check_ajax_referer( 'bpmw_update_prices', 'nonce' );

        if ( ! current_user_can( 'manage_woocommerce' ) ) {
            wp_send_json_error(
                array(
                    'updated_count' => 0,
                    'message'       => __( 'Permission denied.', 'bulk-price-modifier-woocommerce' ),
                )
            );
        }

        $product_ids  = isset( $_POST['product_ids'] ) ? array_map( 'absint', (array) wp_unslash( $_POST['product_ids'] ) ) : array();
        $category_ids = isset( $_POST['category_ids'] ) ? array_map( 'absint', (array) wp_unslash( $_POST['category_ids'] ) ) : array();
        $operation    = isset( $_POST['operation'] ) ? sanitize_text_field( wp_unslash( $_POST['operation'] ) ) : '';
        $amount       = isset( $_POST['amount'] ) ? floatval( wp_unslash( $_POST['amount'] ) ) : 0;

        if ( $amount <= 0 ) {
            wp_send_json_error(
                array(
                    'updated_count' => 0,
                    'message'       => __( 'Amount must be greater than zero.', 'bulk-price-modifier-woocommerce' ),
                )
            );
        }

        if ( empty( $operation ) || ! in_array( $operation, array( 'increase_percent', 'decrease_percent', 'increase_fixed', 'decrease_fixed' ), true ) ) {
            wp_send_json_error(
                array(
                    'updated_count' => 0,
                    'message'       => __( 'Invalid operation.', 'bulk-price-modifier-woocommerce' ),
                )
            );
        }

        // Collect products by category if provided (Pro feature included in MVP).
        if ( ! empty( $category_ids ) ) {
            $category_products = bpmw_get_products_by_categories( $category_ids );
            $product_ids       = array_unique( array_merge( $product_ids, $category_products ) );
        }

        if ( empty( $product_ids ) ) {
            wp_send_json_error(
                array(
                    'updated_count' => 0,
                    'message'       => __( 'No products selected.', 'bulk-price-modifier-woocommerce' ),
                )
            );
        }

        $processor = new BPMW_Price_Processor();

        $result = $processor->process_products( $product_ids, $operation, $amount );

        if ( $result['success'] ) {
            wp_send_json_success( $result );
        } else {
            wp_send_json_error( $result );
        }
    }
}
