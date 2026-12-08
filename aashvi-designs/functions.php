<?php
/**
 * Aashvi Designs child theme functions.
 *
 * This file only adds to Twenty Twenty-Five and WooCommerce through hooks.
 * It never edits WordPress core, WooCommerce or the parent theme.
 *
 * @package Aashvi_Designs
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'AASHVI_VERSION', '1.1.1' );
define( 'AASHVI_DIR', get_stylesheet_directory() );
define( 'AASHVI_URI', get_stylesheet_directory_uri() );

require_once AASHVI_DIR . '/inc/settings.php';
require_once AASHVI_DIR . '/inc/whatsapp.php';
require_once AASHVI_DIR . '/inc/product-fields.php';
require_once AASHVI_DIR . '/inc/admin-panel.php';

/**
 * Front-end and editor styles.
 */
function aashvi_enqueue_styles() {
	wp_enqueue_style(
		'aashvi-designs',
		AASHVI_URI . '/assets/css/aashvi.css',
		array(),
		AASHVI_VERSION
	);
}
add_action( 'wp_enqueue_scripts', 'aashvi_enqueue_styles', 20 );

/**
 * Theme setup: editor styles so the block editor looks like the live site.
 */
function aashvi_setup() {
	add_editor_style( 'assets/css/aashvi.css' );
	load_child_theme_textdomain( 'aashvi-designs', AASHVI_DIR . '/languages' );
}
add_action( 'after_setup_theme', 'aashvi_setup' );

/**
 * Pattern category so all Aashvi sections are grouped in the inserter.
 */
function aashvi_register_pattern_category() {
	register_block_pattern_category(
		'aashvi',
		array(
			'label'       => __( 'Aashvi Designs', 'aashvi-designs' ),
			'description' => __( 'Brand sections for the Aashvi Designs store.', 'aashvi-designs' ),
		)
	);
}
add_action( 'init', 'aashvi_register_pattern_category' );

/**
 * Brand block styles, picked from the Styles panel of a block.
 */
function aashvi_register_block_styles() {
	register_block_style(
		'core/paragraph',
		array(
			'name'  => 'aashvi-eyebrow',
			'label' => __( 'Eyebrow (small gold caps)', 'aashvi-designs' ),
		)
	);
	register_block_style(
		'core/separator',
		array(
			'name'  => 'aashvi-ornament',
			'label' => __( 'Gold ornament', 'aashvi-designs' ),
		)
	);
	register_block_style(
		'core/separator',
		array(
			'name'  => 'aashvi-kasavu-border',
			'label' => __( 'Kasavu border', 'aashvi-designs' ),
		)
	);
	register_block_style(
		'core/paragraph',
		array(
			'name'  => 'aashvi-malayalam',
			'label' => __( 'Malayalam accent', 'aashvi-designs' ),
		)
	);
	register_block_style(
		'core/group',
		array(
			'name'  => 'aashvi-kasavu',
			'label' => __( 'Kasavu gold border', 'aashvi-designs' ),
		)
	);
	register_block_style(
		'core/image',
		array(
			'name'  => 'aashvi-framed',
			'label' => __( 'Gold frame', 'aashvi-designs' ),
		)
	);
}
add_action( 'init', 'aashvi_register_block_styles' );

/**
 * Preload the two fonts used above the fold, so headings do not flash.
 */
function aashvi_preload_fonts() {
	$fonts = array(
		'cormorant-garamond-latin-600-normal.woff2',
		'mulish-latin-400-normal.woff2',
	);
	foreach ( $fonts as $font ) {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( AASHVI_URI . '/assets/fonts/' . $font )
		);
	}
}
add_action( 'wp_head', 'aashvi_preload_fonts', 1 );

/**
 * WooCommerce auto-inserts ("hooks") an account icon and mini-cart after
 * every Navigation block in a header. Our header pattern already places both
 * beside the logo, so stop the duplicates appearing inside the menu.
 *
 * @param string[] $hooked_blocks Block types hooked at this position.
 * @param string   $position      before, after, first_child or last_child.
 * @param string   $anchor_block  Block type the hooks attach to.
 * @return string[]
 */
function aashvi_remove_hooked_nav_blocks( $hooked_blocks, $position, $anchor_block ) {
	if ( 'core/navigation' !== $anchor_block ) {
		return $hooked_blocks;
	}
	return array_values(
		array_diff( $hooked_blocks, array( 'woocommerce/customer-account', 'woocommerce/mini-cart' ) )
	);
}
add_filter( 'hooked_block_types', 'aashvi_remove_hooked_nav_blocks', 20, 3 );
