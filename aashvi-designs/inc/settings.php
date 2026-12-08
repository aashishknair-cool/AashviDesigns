<?php
/**
 * Appearance > Aashvi Settings: store details the owner can edit without code.
 *
 * @package Aashvi_Designs
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default values. Empty means "not set yet": nothing is shown on the site.
 */
function aashvi_setting_defaults() {
	return array(
		'whatsapp_number'   => '',
		'whatsapp_greeting' => __( 'Hello Aashvi Designs, I would like to know more about', 'aashvi-designs' ),
		'whatsapp_general'  => __( 'Hello Aashvi Designs, I would like some help choosing a saree.', 'aashvi-designs' ),
		'floating_button'   => '1',
		'aed_label'         => '1',
	);
}

/**
 * Read one setting.
 *
 * @param string $key Setting key.
 * @return string
 */
function aashvi_get_setting( $key ) {
	$options  = get_option( 'aashvi_settings', array() );
	$defaults = aashvi_setting_defaults();
	if ( is_array( $options ) && isset( $options[ $key ] ) ) {
		return (string) $options[ $key ];
	}
	return isset( $defaults[ $key ] ) ? (string) $defaults[ $key ] : '';
}

/**
 * Register the settings and fields.
 */
function aashvi_register_settings() {
	register_setting(
		'aashvi_settings_group',
		'aashvi_settings',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'aashvi_sanitize_settings',
			'default'           => aashvi_setting_defaults(),
		)
	);

	add_settings_section(
		'aashvi_whatsapp',
		__( 'WhatsApp enquiries', 'aashvi-designs' ),
		function () {
			echo '<p>' . esc_html__( 'Customers can message you about a saree from its product page, the homepage and a floating button. Leave the number empty to hide every WhatsApp button.', 'aashvi-designs' ) . '</p>';
		},
		'aashvi-settings'
	);

	add_settings_field(
		'whatsapp_number',
		__( 'WhatsApp number', 'aashvi-designs' ),
		function () {
			printf(
				'<input type="text" class="regular-text" name="aashvi_settings[whatsapp_number]" value="%s" placeholder="9715XXXXXXXX" inputmode="numeric" /><p class="description">%s</p>',
				esc_attr( aashvi_get_setting( 'whatsapp_number' ) ),
				esc_html__( 'Full international number, digits only, no + or spaces. Example format for a UAE mobile: 971 then the number without the leading 0.', 'aashvi-designs' )
			);
		},
		'aashvi-settings',
		'aashvi_whatsapp'
	);

	add_settings_field(
		'whatsapp_greeting',
		__( 'Product enquiry message', 'aashvi-designs' ),
		function () {
			printf(
				'<input type="text" class="large-text" name="aashvi_settings[whatsapp_greeting]" value="%s" /><p class="description">%s</p>',
				esc_attr( aashvi_get_setting( 'whatsapp_greeting' ) ),
				esc_html__( 'The product name, product code and link are added after this text automatically.', 'aashvi-designs' )
			);
		},
		'aashvi-settings',
		'aashvi_whatsapp'
	);

	add_settings_field(
		'whatsapp_general',
		__( 'General enquiry message', 'aashvi-designs' ),
		function () {
			printf(
				'<input type="text" class="large-text" name="aashvi_settings[whatsapp_general]" value="%s" /><p class="description">%s</p>',
				esc_attr( aashvi_get_setting( 'whatsapp_general' ) ),
				esc_html__( 'Used by the floating button and the homepage "Chat with us" button.', 'aashvi-designs' )
			);
		},
		'aashvi-settings',
		'aashvi_whatsapp'
	);

	add_settings_field(
		'floating_button',
		__( 'Floating WhatsApp button', 'aashvi-designs' ),
		function () {
			printf(
				'<label><input type="checkbox" name="aashvi_settings[floating_button]" value="1" %s /> %s</label>',
				checked( '1', aashvi_get_setting( 'floating_button' ), false ),
				esc_html__( 'Show a small WhatsApp button in the bottom corner of every page', 'aashvi-designs' )
			);
		},
		'aashvi-settings',
		'aashvi_whatsapp'
	);

	add_settings_section(
		'aashvi_shop',
		__( 'Shop display', 'aashvi-designs' ),
		'__return_false',
		'aashvi-settings'
	);

	add_settings_field(
		'aed_label',
		__( 'Currency label', 'aashvi-designs' ),
		function () {
			printf(
				'<label><input type="checkbox" name="aashvi_settings[aed_label]" value="1" %s /> %s</label><p class="description">%s</p>',
				checked( '1', aashvi_get_setting( 'aed_label' ), false ),
				esc_html__( 'Show prices as "AED 1,250.00" instead of the Arabic dirham sign', 'aashvi-designs' ),
				esc_html__( 'Only changes how the symbol looks. The store currency itself is set in WooCommerce > Settings > General.', 'aashvi-designs' )
			);
		},
		'aashvi-settings',
		'aashvi_shop'
	);
}
add_action( 'admin_init', 'aashvi_register_settings' );

/**
 * Show "AED" as the currency symbol for UAE dirham when the option is on.
 *
 * @param string $symbol   Currency symbol.
 * @param string $currency Currency code.
 * @return string
 */
function aashvi_aed_symbol( $symbol, $currency ) {
	if ( 'AED' === $currency && '1' === aashvi_get_setting( 'aed_label' ) ) {
		return 'AED';
	}
	return $symbol;
}
add_filter( 'woocommerce_currency_symbol', 'aashvi_aed_symbol', 10, 2 );

/**
 * Clean the submitted values.
 *
 * @param mixed $input Raw input.
 * @return array
 */
function aashvi_sanitize_settings( $input ) {
	$input = is_array( $input ) ? $input : array();
	return array(
		'whatsapp_number'   => isset( $input['whatsapp_number'] ) ? preg_replace( '/\D+/', '', (string) $input['whatsapp_number'] ) : '',
		'whatsapp_greeting' => isset( $input['whatsapp_greeting'] ) ? sanitize_text_field( $input['whatsapp_greeting'] ) : '',
		'whatsapp_general'  => isset( $input['whatsapp_general'] ) ? sanitize_text_field( $input['whatsapp_general'] ) : '',
		'floating_button'   => empty( $input['floating_button'] ) ? '0' : '1',
		'aed_label'         => empty( $input['aed_label'] ) ? '0' : '1',
	);
}

/**
 * Add the page under Appearance.
 */
function aashvi_add_settings_page() {
	add_theme_page(
		__( 'Aashvi Settings', 'aashvi-designs' ),
		__( 'Aashvi Settings', 'aashvi-designs' ),
		'manage_options',
		'aashvi-settings',
		'aashvi_render_settings_page'
	);
}
add_action( 'admin_menu', 'aashvi_add_settings_page' );

/**
 * Render the settings page.
 */
function aashvi_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Aashvi Settings', 'aashvi-designs' ); ?></h1>
		<form action="options.php" method="post">
			<?php
			settings_fields( 'aashvi_settings_group' );
			do_settings_sections( 'aashvi-settings' );
			submit_button();
			?>
		</form>
	</div>
	<?php
}
