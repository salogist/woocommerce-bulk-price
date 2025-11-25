<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Get products by category IDs.
 *
 * @param array $category_ids Category term IDs.
 *
 * @return array List of product IDs.
 */
function bpmw_get_products_by_categories( $category_ids ) {
    $args = array(
        'status'         => array( 'publish', 'private' ),
        'limit'          => -1,
        'type'           => array( 'simple', 'variable' ),
        'return'         => 'ids',
        'category'       => $category_ids,
    );

    $query = new WC_Product_Query( $args );

    return (array) $query->get_products();
}

/**
 * Get products for select field (simple variable autocomplete).
 * Basic MVP: we load limited number of products.
 *
 * @return array
 */
function bpmw_get_product_options() {
    $args = array(
        'status' => array( 'publish', 'private' ),
        'limit'  => 50,
        'return' => 'objects',
    );

    $query    = new WC_Product_Query( $args );
    $products = $query->get_products();

    $options = array();

    foreach ( $products as $product ) {
        $options[ $product->get_id() ] = $product->get_formatted_name();
    }

    return $options;
}

/**
 * Get product categories options.
 *
 * @return array
 */
function bpmw_get_category_options() {
    $terms = get_terms(
        array(
            'taxonomy'   => 'product_cat',
            'hide_empty' => false,
        )
    );

    $options = array();

    if ( ! is_wp_error( $terms ) ) {
        foreach ( $terms as $term ) {
            $options[ $term->term_id ] = $term->name;
        }
    }

    return $options;
}
