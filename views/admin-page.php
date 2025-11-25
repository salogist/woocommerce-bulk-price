<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$product_options  = bpmw_get_product_options();
$category_options = bpmw_get_category_options();
?>
<div class="wrap bpmw-wrap">
    <h1><?php esc_html_e( 'Bulk Price Modifier for WooCommerce', 'bulk-price-modifier-woocommerce' ); ?></h1>

    <form id="bpmw-form" method="post" action="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>">
        <input type="hidden" name="action" value="bpm_update_prices" />
        <input type="hidden" name="nonce" value="<?php echo esc_attr( wp_create_nonce( 'bpmw_update_prices' ) ); ?>" />

        <table class="form-table">
            <tbody>
                <tr>
                    <th scope="row">
                        <label for="bpmw-product-ids"><?php esc_html_e( 'Select Products', 'bulk-price-modifier-woocommerce' ); ?></label>
                    </th>
                    <td>
                        <select id="bpmw-product-ids" name="product_ids[]" multiple="multiple" class="bpmw-select2" style="width: 400px;">
                            <?php foreach ( $product_options as $id => $label ) : ?>
                                <option value="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $label ); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <p class="description"><?php esc_html_e( 'Manually select products to update.', 'bulk-price-modifier-woocommerce' ); ?></p>
                    </td>
                </tr>

                <tr>
                    <th scope="row">
                        <label for="bpmw-category-ids"><?php esc_html_e( 'Select Categories (Pro Feature)', 'bulk-price-modifier-woocommerce' ); ?></label>
                    </th>
                    <td>
                        <select id="bpmw-category-ids" name="category_ids[]" multiple="multiple" class="bpmw-select2" style="width: 400px;">
                            <?php foreach ( $category_options as $id => $label ) : ?>
                                <option value="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $label ); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <p class="description"><?php esc_html_e( 'Optionally select product categories to include all their simple and variable products.', 'bulk-price-modifier-woocommerce' ); ?></p>
                    </td>
                </tr>

                <tr>
                    <th scope="row">
                        <label for="bpmw-operation"><?php esc_html_e( 'Operation', 'bulk-price-modifier-woocommerce' ); ?></label>
                    </th>
                    <td>
                        <select id="bpmw-operation" name="operation" required>
                            <option value="">
                                <?php esc_html_e( 'Select operation', 'bulk-price-modifier-woocommerce' ); ?>
                            </option>
                            <option value="increase_percent"><?php esc_html_e( 'Increase by %', 'bulk-price-modifier-woocommerce' ); ?></option>
                            <option value="decrease_percent"><?php esc_html_e( 'Decrease by %', 'bulk-price-modifier-woocommerce' ); ?></option>
                            <option value="increase_fixed"><?php esc_html_e( 'Increase by fixed amount', 'bulk-price-modifier-woocommerce' ); ?></option>
                            <option value="decrease_fixed"><?php esc_html_e( 'Decrease by fixed amount', 'bulk-price-modifier-woocommerce' ); ?></option>
                        </select>
                    </td>
                </tr>

                <tr>
                    <th scope="row">
                        <label for="bpmw-amount"><?php esc_html_e( 'Amount', 'bulk-price-modifier-woocommerce' ); ?></label>
                    </th>
                    <td>
                        <input type="number" step="0.01" min="0" id="bpmw-amount" name="amount" required />
                        <p class="description"><?php esc_html_e( 'For percentage operations, enter the percent value. For fixed operations, enter the currency amount.', 'bulk-price-modifier-woocommerce' ); ?></p>
                    </td>
                </tr>
            </tbody>
        </table>

        <p class="submit">
            <button type="submit" class="button button-primary" id="bpmw-submit">
                <?php esc_html_e( 'Run Bulk Price Update', 'bulk-price-modifier-woocommerce' ); ?>
            </button>
        </p>

        <div id="bpmw-messages" class="bpmw-messages" style="display:none;"></div>
    </form>
</div>
