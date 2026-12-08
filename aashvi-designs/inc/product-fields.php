<?php
/**
 * Saree product fields that WooCommerce does not have out of the box.
 *
 * Material, colour, border type and saree length are WooCommerce product
 * attributes (Products > Attributes), so they can also power the shop filters.
 * Product code uses WooCommerce's own SKU field.
 * This file adds two free-text fields: blouse piece details and care instructions.
 *
 * @package Aashvi_Designs
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Text fields shown in Product data > General when editing a product.
 */
function aashvi_product_text_fields() {
	return array(
		'_aashvi_blouse_details' => array(
			'label'       => __( 'Blouse piece details', 'aashvi-designs' ),
			'description' => __( 'For example: whether a blouse piece is included, its length, fabric and whether it is stitched.', 'aashvi-designs' ),
		),
		'_aashvi_care'           => array(
			'label'       => __( 'Care instructions', 'aashvi-designs' ),
			'description' => __( 'How the customer should wash, dry, iron and store this saree.', 'aashvi-designs' ),
		),
	);
}

/**
 * Show the fields in the product editor.
 */
function aashvi_render_product_fields() {
	echo '<div class="options_group aashvi-saree-fields">';
	foreach ( aashvi_product_text_fields() as $key => $field ) {
		woocommerce_wp_textarea_input(
			array(
				'id'          => $key,
				'label'       => $field['label'],
				'description' => $field['description'],
				'desc_tip'    => true,
				'rows'        => 4,
			)
		);
	}
	echo '</div>';
}
add_action( 'woocommerce_product_options_general_product_data', 'aashvi_render_product_fields' );

/**
 * Save the fields.
 *
 * @param WC_Product $product Product being saved.
 */
function aashvi_save_product_fields( $product ) {
	// WooCommerce checks the nonce and capability before this hook runs.
	foreach ( array_keys( aashvi_product_text_fields() ) as $key ) {
		if ( isset( $_POST[ $key ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
			$product->update_meta_data( $key, sanitize_textarea_field( wp_unslash( $_POST[ $key ] ) ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
		}
	}
}
add_action( 'woocommerce_admin_process_product_object', 'aashvi_save_product_fields' );

/**
 * Add a "Saree details & care" tab on the product page when either field has text.
 *
 * @param array $tabs Product tabs.
 * @return array
 */
function aashvi_product_tabs( $tabs ) {
	global $product;
	if ( ! $product instanceof WC_Product ) {
		$product = wc_get_product( get_the_ID() );
	}
	if ( ! $product instanceof WC_Product ) {
		return $tabs;
	}
	$has_content = false;
	foreach ( array_keys( aashvi_product_text_fields() ) as $key ) {
		if ( '' !== trim( (string) $product->get_meta( $key ) ) ) {
			$has_content = true;
		}
	}
	if ( $has_content ) {
		$tabs['aashvi_details'] = array(
			'title'    => __( 'Saree details & care', 'aashvi-designs' ),
			'priority' => 15,
			'callback' => 'aashvi_render_product_tab',
		);
	}
	if ( isset( $tabs['additional_information'] ) ) {
		$tabs['additional_information']['title'] = __( 'Specifications', 'aashvi-designs' );
	}
	return $tabs;
}
add_filter( 'woocommerce_product_tabs', 'aashvi_product_tabs', 20 );

/**
 * Tab content.
 */
function aashvi_render_product_tab() {
	global $product;
	if ( ! $product instanceof WC_Product ) {
		$product = wc_get_product( get_the_ID() );
	}
	if ( ! $product instanceof WC_Product ) {
		return;
	}
	echo '<div class="aashvi-saree-details">';
	foreach ( aashvi_product_text_fields() as $key => $field ) {
		$value = trim( (string) $product->get_meta( $key ) );
		if ( '' === $value ) {
			continue;
		}
		printf(
			'<h3>%1$s</h3>%2$s',
			esc_html( $field['label'] ),
			wp_kses_post( wpautop( esc_html( $value ) ) )
		);
	}
	echo '</div>';
}

/**
 * Call the SKU "Product code" on the shop front end.
 *
 * @param string $translated Translated text.
 * @param string $text       Original text.
 * @param string $domain     Text domain.
 * @return string
 */
function aashvi_sku_label( $translated, $text, $domain ) {
	if ( 'woocommerce' === $domain && ! is_admin() ) {
		if ( 'SKU:' === $text ) {
			return __( 'Product code:', 'aashvi-designs' );
		}
		if ( 'SKU' === $text ) {
			return __( 'Product code', 'aashvi-designs' );
		}
	}
	return $translated;
}
add_filter( 'gettext', 'aashvi_sku_label', 10, 3 );
