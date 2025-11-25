<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Handles price calculations and updates.
 */
class BPMW_Price_Processor {

    /**
     * Process a list of products.
     *
     * @param array  $product_ids Product IDs.
     * @param string $operation   Operation type.
     * @param float  $amount      Amount.
     *
     * @return array
     */
    public function process_products( $product_ids, $operation, $amount ) {
        $updated_count = 0;

        foreach ( $product_ids as $product_id ) {
            $product = wc_get_product( $product_id );

            if ( ! $product ) {
                continue;
            }

            if ( $product->is_type( 'variable' ) ) {
                $updated_count += $this->process_variable_product( $product, $operation, $amount );
            } else {
                $updated = $this->process_simple_or_other_product( $product, $operation, $amount );
                if ( $updated ) {
                    $updated_count++;
                }
            }
        }

        return array(
            'success'       => true,
            'updated_count' => $updated_count,
            'message'       => sprintf(
                /* translators: %d: number of updated products */
                __( 'Updated %d products/variations.', 'bulk-price-modifier-woocommerce' ),
                $updated_count
            ),
        );
    }

    /**
     * Process variable product and its variations.
     *
     * @param WC_Product_Variable $product   Variable product.
     * @param string              $operation Operation type.
     * @param float               $amount    Amount.
     *
     * @return int Number of updated variations.
     */
    protected function process_variable_product( $product, $operation, $amount ) {
        $updated_count = 0;

        $variation_ids = $product->get_children();

        foreach ( $variation_ids as $variation_id ) {
            $variation = wc_get_product( $variation_id );

            if ( ! $variation ) {
                continue;
            }

            $updated = $this->process_simple_or_other_product( $variation, $operation, $amount );
            if ( $updated ) {
                $updated_count++;
            }
        }

        // Sync variable product price range.
        WC_Product_Variable::sync( $product->get_id() );

        return $updated_count;
    }

    /**
     * Process simple or variation product.
     *
     * @param WC_Product $product   Product object.
     * @param string     $operation Operation type.
     * @param float      $amount    Amount.
     *
     * @return bool Whether product was updated.
     */
    protected function process_simple_or_other_product( $product, $operation, $amount ) {
        $regular_price = $product->get_regular_price();
        $sale_price    = $product->get_sale_price();

        if ( '' === $regular_price || ! is_numeric( $regular_price ) ) {
            return false; // No valid numeric price.
        }

        $regular_price = (float) $regular_price;

        $new_regular = $this->calculate_new_price( $regular_price, $operation, $amount );

        if ( $new_regular <= 0 ) {
            return false; // Do not allow zero or negative prices.
        }

        $product->set_regular_price( wc_format_decimal( $new_regular, wc_get_price_decimals() ) );

        // Optionally also update sale price if present and numeric.
        if ( '' !== $sale_price && is_numeric( $sale_price ) ) {
            $sale_price = (float) $sale_price;
            $new_sale   = $this->calculate_new_price( $sale_price, $operation, $amount );

            if ( $new_sale > 0 ) {
                $product->set_sale_price( wc_format_decimal( $new_sale, wc_get_price_decimals() ) );
            }
        }

        $product->save();

        return true;
    }

    /**
     * Calculate new price based on operation.
     *
     * @param float  $price     Original price.
     * @param string $operation Operation type.
     * @param float  $amount    Amount.
     *
     * @return float New price.
     */
    protected function calculate_new_price( $price, $operation, $amount ) {
        switch ( $operation ) {
            case 'increase_percent':
                $price = $price + ( $price * $amount / 100 );
                break;
            case 'decrease_percent':
                $price = $price - ( $price * $amount / 100 );
                break;
            case 'increase_fixed':
                $price = $price + $amount;
                break;
            case 'decrease_fixed':
                $price = $price - $amount;
                break;
        }

        return max( 0, $price );
    }
}
