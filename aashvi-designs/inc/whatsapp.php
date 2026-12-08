<?php
/**
 * WhatsApp enquiry: product page button, homepage button and floating button.
 *
 * Everything uses plain wa.me links, so no plugin or API key is needed.
 * The number is set in Appearance > Aashvi Settings.
 *
 * @package Aashvi_Designs
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Build a wa.me link, or an empty string when no number is set.
 *
 * @param string $message Pre-filled message.
 * @return string
 */
function aashvi_whatsapp_url( $message = '' ) {
	$number = aashvi_get_setting( 'whatsapp_number' );
	if ( '' === $number ) {
		return '';
	}
	$url = 'https://wa.me/' . rawurlencode( $number );
	if ( '' !== $message ) {
		$url .= '?text=' . rawurlencode( $message );
	}
	return $url;
}

/**
 * Small chat icon (decorative).
 *
 * @return string
 */
function aashvi_chat_icon() {
	return '<svg class="aashvi-wa-icon" width="20" height="20" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2Zm0 18.2a8.2 8.2 0 0 1-4.2-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2Zm4.5-6.1c-.2-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.3-.4.2-.4.6-1.3.1-.2 0-.3 0-.4l-.8-1.8c-.2-.5-.4-.4-.6-.4h-.5a1 1 0 0 0-.7.3 3 3 0 0 0-.9 2.2 5.2 5.2 0 0 0 1.1 2.7 11.9 11.9 0 0 0 4.6 4c1.7.7 2.4.8 3.2.6.5-.1 1.5-.6 1.7-1.2.2-.6.2-1.1.2-1.2-.1-.1-.3-.2-.5-.3Z"/></svg>';
}

/**
 * Markup of the product enquiry button for a product.
 *
 * @param WC_Product|null $product Product.
 * @return string
 */
function aashvi_product_enquiry_button( $product = null ) {
	if ( ! function_exists( 'wc_get_product' ) ) {
		return '';
	}
	if ( ! $product ) {
		$product = wc_get_product( get_the_ID() );
	}
	if ( ! $product instanceof WC_Product ) {
		return '';
	}

	$parts = array( aashvi_get_setting( 'whatsapp_greeting' ), $product->get_name() );
	if ( $product->get_sku() ) {
		/* translators: %s: product code (SKU). */
		$parts[] = sprintf( __( '(Product code: %s)', 'aashvi-designs' ), $product->get_sku() );
	}
	$parts[] = $product->get_permalink();
	$url     = aashvi_whatsapp_url( trim( implode( ' ', array_filter( $parts ) ) ) );

	if ( '' === $url ) {
		return '';
	}

	return sprintf(
		'<div class="aashvi-wa-enquiry"><a class="aashvi-wa-enquiry__button" href="%1$s" target="_blank" rel="noopener">%2$s<span>%3$s</span></a></div>',
		esc_url( $url ),
		aashvi_chat_icon(),
		esc_html__( 'Enquire on WhatsApp', 'aashvi-designs' )
	);
}

/**
 * Add the enquiry button after the add-to-cart area of single product pages.
 * Works with both the block template and classic templates, once per product.
 *
 * @param string $block_content Block HTML.
 * @param array  $block         Block data.
 * @return string
 */
function aashvi_append_enquiry_to_add_to_cart( $block_content, $block ) {
	static $done = array();

	$targets = array( 'woocommerce/add-to-cart-form', 'woocommerce/add-to-cart-with-options' );
	if ( empty( $block['blockName'] ) || ! in_array( $block['blockName'], $targets, true ) ) {
		return $block_content;
	}
	if ( ! is_singular( 'product' ) ) {
		return $block_content;
	}
	$id = get_the_ID();
	if ( isset( $done[ $id ] ) ) {
		return $block_content;
	}
	$done[ $id ] = true;

	return $block_content . aashvi_product_enquiry_button();
}
add_filter( 'render_block', 'aashvi_append_enquiry_to_add_to_cart', 10, 2 );

/**
 * Classic template fallback (used if a classic single product template is ever active).
 */
function aashvi_classic_enquiry_button() {
	if ( wp_is_block_theme() ) {
		return;
	}
	echo aashvi_product_enquiry_button(); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in the function.
}
add_action( 'woocommerce_after_add_to_cart_form', 'aashvi_classic_enquiry_button' );

/**
 * Shortcode [aashvi_whatsapp_enquiry] for placing the button anywhere by hand.
 *
 * @return string
 */
function aashvi_enquiry_shortcode() {
	if ( is_singular( 'product' ) ) {
		return aashvi_product_enquiry_button();
	}
	$url = aashvi_whatsapp_url( aashvi_get_setting( 'whatsapp_general' ) );
	if ( '' === $url ) {
		return '';
	}
	return sprintf(
		'<div class="aashvi-wa-enquiry"><a class="aashvi-wa-enquiry__button" href="%1$s" target="_blank" rel="noopener">%2$s<span>%3$s</span></a></div>',
		esc_url( $url ),
		aashvi_chat_icon(),
		esc_html__( 'Chat with us on WhatsApp', 'aashvi-designs' )
	);
}
add_shortcode( 'aashvi_whatsapp_enquiry', 'aashvi_enquiry_shortcode' );

/**
 * Any Button block whose link is exactly "#whatsapp" becomes a live WhatsApp link.
 * If no number is set yet, that button is hidden instead of showing a dead link.
 *
 * @param string $block_content Block HTML.
 * @param array  $block         Block data.
 * @return string
 */
function aashvi_live_whatsapp_buttons( $block_content, $block ) {
	if ( empty( $block['blockName'] ) || 'core/button' !== $block['blockName'] ) {
		return $block_content;
	}
	if ( false === strpos( $block_content, 'href="#whatsapp"' ) ) {
		return $block_content;
	}
	$url = aashvi_whatsapp_url( aashvi_get_setting( 'whatsapp_general' ) );
	if ( '' === $url ) {
		return '';
	}
	return str_replace(
		'href="#whatsapp"',
		'href="' . esc_url( $url ) . '" target="_blank" rel="noopener"',
		$block_content
	);
}
add_filter( 'render_block', 'aashvi_live_whatsapp_buttons', 10, 2 );

/**
 * Floating button on every front-end page (can be turned off in settings).
 */
function aashvi_floating_whatsapp() {
	if ( is_admin() || '1' !== aashvi_get_setting( 'floating_button' ) ) {
		return;
	}
	if ( function_exists( 'is_checkout' ) && ( is_checkout() || is_cart() ) ) {
		return; // Keep the payment steps free of distractions.
	}

	$message = aashvi_get_setting( 'whatsapp_general' );
	if ( function_exists( 'wc_get_product' ) && is_singular( 'product' ) ) {
		$product = wc_get_product( get_the_ID() );
		if ( $product ) {
			$message = trim( aashvi_get_setting( 'whatsapp_greeting' ) . ' ' . $product->get_name() . ( $product->get_sku() ? ' (' . $product->get_sku() . ')' : '' ) . ' ' . $product->get_permalink() );
		}
	}
	$url = aashvi_whatsapp_url( $message );
	if ( '' === $url ) {
		return;
	}
	printf(
		'<a class="aashvi-wa-float" href="%1$s" target="_blank" rel="noopener" aria-label="%2$s">%3$s</a>',
		esc_url( $url ),
		esc_attr__( 'Chat with Aashvi Designs on WhatsApp', 'aashvi-designs' ),
		aashvi_chat_icon() // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG.
	);
}
add_action( 'wp_footer', 'aashvi_floating_whatsapp' );
