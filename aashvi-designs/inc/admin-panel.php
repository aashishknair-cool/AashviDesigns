<?php
/**
 * "Aashvi Store" admin panel: one page in the dashboard with live counts and
 * shortcuts to the real WooCommerce and WordPress screens for every daily task.
 * It does not replace any WooCommerce screen; every tile opens the standard one.
 *
 * @package Aashvi_Designs
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Capability needed to see the panel (shop managers and administrators).
 *
 * @return string
 */
function aashvi_panel_capability() {
	return class_exists( 'WooCommerce' ) ? 'manage_woocommerce' : 'manage_options';
}

/**
 * Register the menu item near the top of the dashboard menu.
 */
function aashvi_add_store_panel() {
	add_menu_page(
		__( 'Aashvi Store', 'aashvi-designs' ),
		__( 'Aashvi Store', 'aashvi-designs' ),
		aashvi_panel_capability(),
		'aashvi-store',
		'aashvi_render_store_panel',
		'dashicons-store',
		3
	);
}
add_action( 'admin_menu', 'aashvi_add_store_panel' );

/**
 * Link to the orders screen (works with and without WooCommerce's new order storage).
 *
 * @param string $status Optional order status, such as processing.
 * @return string
 */
function aashvi_orders_url( $status = '' ) {
	$hpos = class_exists( '\Automattic\WooCommerce\Utilities\OrderUtil' )
		&& \Automattic\WooCommerce\Utilities\OrderUtil::custom_orders_table_usage_is_enabled();
	if ( $hpos ) {
		$url = admin_url( 'admin.php?page=wc-orders' );
		return $status ? add_query_arg( 'status', 'wc-' . $status, $url ) : $url;
	}
	$url = admin_url( 'edit.php?post_type=shop_order' );
	return $status ? add_query_arg( 'post_status', 'wc-' . $status, $url ) : $url;
}

/**
 * Live numbers for the top of the panel. Cached for five minutes.
 *
 * @return array
 */
function aashvi_store_counts() {
	$cached = get_transient( 'aashvi_store_counts' );
	if ( is_array( $cached ) ) {
		return $cached;
	}
	$counts = array(
		'processing' => 0,
		'on-hold'    => 0,
		'products'   => 0,
		'out'        => 0,
		'low'        => 0,
	);
	if ( function_exists( 'wc_orders_count' ) ) {
		$counts['processing'] = (int) wc_orders_count( 'processing' );
		$counts['on-hold']    = (int) wc_orders_count( 'on-hold' );
	}
	if ( function_exists( 'wc_get_products' ) ) {
		$published          = wp_count_posts( 'product' );
		$counts['products'] = isset( $published->publish ) ? (int) $published->publish : 0;
		$counts['out']      = count(
			wc_get_products(
				array(
					'status'       => 'publish',
					'stock_status' => 'outofstock',
					'limit'        => -1,
					'return'       => 'ids',
				)
			)
		);
		$low_amount = (int) get_option( 'woocommerce_notify_low_stock_amount', 2 );
		$managed    = wc_get_products(
			array(
				'status'       => 'publish',
				'manage_stock' => true,
				'stock_status' => 'instock',
				'limit'        => -1,
			)
		);
		foreach ( $managed as $product ) {
			$qty = $product->get_stock_quantity();
			if ( null !== $qty && $qty <= $low_amount ) {
				$counts['low']++;
			}
		}
	}
	set_transient( 'aashvi_store_counts', $counts, 5 * MINUTE_IN_SECONDS );
	return $counts;
}

/**
 * Refresh the numbers whenever an order or product changes.
 */
function aashvi_flush_store_counts() {
	delete_transient( 'aashvi_store_counts' );
}
add_action( 'woocommerce_new_order', 'aashvi_flush_store_counts' );
add_action( 'woocommerce_order_status_changed', 'aashvi_flush_store_counts' );
add_action( 'woocommerce_product_set_stock', 'aashvi_flush_store_counts' );
add_action( 'woocommerce_product_set_stock_status', 'aashvi_flush_store_counts' );
add_action( 'save_post_product', 'aashvi_flush_store_counts' );

/**
 * The groups of shortcuts shown on the panel.
 *
 * @return array
 */
function aashvi_panel_sections() {
	$theme   = get_stylesheet();
	$product = admin_url( 'edit.php?post_type=product' );

	return array(
		array(
			'title' => __( 'Products', 'aashvi-designs' ),
			'items' => array(
				array( __( 'Add a new saree', 'aashvi-designs' ), admin_url( 'post-new.php?post_type=product' ), __( 'Name, product code, price, sale price, photos, stock and saree details', 'aashvi-designs' ) ),
				array( __( 'All sarees', 'aashvi-designs' ), $product, __( 'Edit, duplicate, hide or delete products; quick-edit prices and stock', 'aashvi-designs' ) ),
				array( __( 'Collections (categories)', 'aashvi-designs' ), admin_url( 'edit-tags.php?taxonomy=product_cat&post_type=product' ), __( 'Traditional Kuthampully, Festive Collection and more', 'aashvi-designs' ) ),
				array( __( 'Saree attributes', 'aashvi-designs' ), admin_url( 'edit.php?post_type=product&page=product_attributes' ), __( 'Material, colour, border type, saree length, blouse piece', 'aashvi-designs' ) ),
			),
		),
		array(
			'title' => __( 'Stock', 'aashvi-designs' ),
			'items' => array(
				array( __( 'Out of stock', 'aashvi-designs' ), add_query_arg( 'stock_status', 'outofstock', $product ), __( 'Sarees customers cannot buy right now', 'aashvi-designs' ) ),
				array( __( 'In stock', 'aashvi-designs' ), add_query_arg( 'stock_status', 'instock', $product ), __( 'Everything available to buy', 'aashvi-designs' ) ),
				array( __( 'Stock alerts settings', 'aashvi-designs' ), admin_url( 'admin.php?page=wc-settings&tab=products&section=inventory' ), __( 'Low-stock email and threshold', 'aashvi-designs' ) ),
			),
		),
		array(
			'title' => __( 'Orders and customers', 'aashvi-designs' ),
			'items' => array(
				array( __( 'Orders to pack', 'aashvi-designs' ), aashvi_orders_url( 'processing' ), __( 'Paid orders waiting to be shipped', 'aashvi-designs' ) ),
				array( __( 'All orders', 'aashvi-designs' ), aashvi_orders_url(), __( 'Change status, add notes, refund, resend emails', 'aashvi-designs' ) ),
				array( __( 'Customers', 'aashvi-designs' ), admin_url( 'admin.php?page=wc-admin&path=/customers' ), __( 'Customer accounts and order history', 'aashvi-designs' ) ),
				array( __( 'Sales reports', 'aashvi-designs' ), admin_url( 'admin.php?page=wc-admin&path=/analytics/overview' ), __( 'Revenue, best sellers and orders over time', 'aashvi-designs' ) ),
			),
		),
		array(
			'title' => __( 'Discounts', 'aashvi-designs' ),
			'items' => array(
				array( __( 'Coupons', 'aashvi-designs' ), admin_url( 'edit.php?post_type=shop_coupon' ), __( 'Create percentage or fixed AED discount codes', 'aashvi-designs' ) ),
				array( __( 'Add a coupon', 'aashvi-designs' ), admin_url( 'post-new.php?post_type=shop_coupon' ), __( 'Set amount, expiry date and usage limits', 'aashvi-designs' ) ),
			),
		),
		array(
			'title' => __( 'Homepage and design', 'aashvi-designs' ),
			'items' => array(
				array( __( 'Edit homepage and banners', 'aashvi-designs' ), admin_url( 'site-editor.php?p=' . rawurlencode( '/wp_template/' . $theme . '//front-page' ) . '&canvas=edit' ), __( 'Hero banner, collection images, festive banner', 'aashvi-designs' ) ),
				array( __( 'Edit header', 'aashvi-designs' ), admin_url( 'site-editor.php?p=' . rawurlencode( '/wp_template_part/' . $theme . '//header' ) . '&canvas=edit' ), __( 'Logo, announcement bar and menu', 'aashvi-designs' ) ),
				array( __( 'Edit footer', 'aashvi-designs' ), admin_url( 'site-editor.php?p=' . rawurlencode( '/wp_template_part/' . $theme . '//footer' ) . '&canvas=edit' ), __( 'Footer links and contact details', 'aashvi-designs' ) ),
				array( __( 'Media library', 'aashvi-designs' ), admin_url( 'upload.php' ), __( 'Upload and replace photographs', 'aashvi-designs' ) ),
				array( __( 'Pages', 'aashvi-designs' ), admin_url( 'edit.php?post_type=page' ), __( 'About Us, Our Heritage, Contact, policies', 'aashvi-designs' ) ),
				array( __( 'Colours and fonts', 'aashvi-designs' ), admin_url( 'site-editor.php?p=' . rawurlencode( '/styles' ) ), __( 'Global styles for the whole site', 'aashvi-designs' ) ),
			),
		),
		array(
			'title' => __( 'Settings', 'aashvi-designs' ),
			'items' => array(
				array( __( 'WhatsApp enquiries', 'aashvi-designs' ), admin_url( 'themes.php?page=aashvi-settings' ), __( 'Your WhatsApp number and messages', 'aashvi-designs' ) ),
				array( __( 'Store and currency', 'aashvi-designs' ), admin_url( 'admin.php?page=wc-settings&tab=general' ), __( 'Address, selling countries, AED currency', 'aashvi-designs' ) ),
				array( __( 'Shipping', 'aashvi-designs' ), admin_url( 'admin.php?page=wc-settings&tab=shipping' ), __( 'UAE shipping zones and rates', 'aashvi-designs' ) ),
				array( __( 'Payments', 'aashvi-designs' ), admin_url( 'admin.php?page=wc-settings&tab=checkout' ), __( 'Card payments, cash on delivery', 'aashvi-designs' ) ),
				array( __( 'Order emails', 'aashvi-designs' ), admin_url( 'admin.php?page=wc-settings&tab=email' ), __( 'Confirmation and shipping emails', 'aashvi-designs' ) ),
			),
		),
	);
}

/**
 * Render the panel.
 */
function aashvi_render_store_panel() {
	if ( ! current_user_can( aashvi_panel_capability() ) ) {
		return;
	}
	$counts = aashvi_store_counts();
	$stats  = array(
		array( $counts['processing'], __( 'Orders to pack', 'aashvi-designs' ), aashvi_orders_url( 'processing' ) ),
		array( $counts['on-hold'], __( 'Orders on hold', 'aashvi-designs' ), aashvi_orders_url( 'on-hold' ) ),
		array( $counts['products'], __( 'Sarees in the shop', 'aashvi-designs' ), admin_url( 'edit.php?post_type=product' ) ),
		array( $counts['low'], __( 'Low in stock', 'aashvi-designs' ), admin_url( 'edit.php?post_type=product&stock_status=instock' ) ),
		array( $counts['out'], __( 'Out of stock', 'aashvi-designs' ), admin_url( 'edit.php?post_type=product&stock_status=outofstock' ) ),
	);
	?>
	<div class="wrap aashvi-panel">
		<h1><?php esc_html_e( 'Aashvi Store', 'aashvi-designs' ); ?></h1>
		<p class="aashvi-panel__intro"><?php esc_html_e( 'Everything you need to run the shop, in one place. Each tile opens the standard WooCommerce or WordPress screen.', 'aashvi-designs' ); ?></p>

		<?php if ( ! class_exists( 'WooCommerce' ) ) : ?>
			<div class="notice notice-warning inline"><p><?php esc_html_e( 'WooCommerce is not active yet. Install and activate it from Plugins > Add New Plugin to use the shop shortcuts.', 'aashvi-designs' ); ?></p></div>
		<?php endif; ?>

		<?php if ( '' === aashvi_get_setting( 'whatsapp_number' ) ) : ?>
			<div class="notice notice-info inline"><p>
				<?php esc_html_e( 'WhatsApp buttons are hidden until you add your number.', 'aashvi-designs' ); ?>
				<a href="<?php echo esc_url( admin_url( 'themes.php?page=aashvi-settings' ) ); ?>"><?php esc_html_e( 'Add it now', 'aashvi-designs' ); ?></a>
			</p></div>
		<?php endif; ?>

		<div class="aashvi-panel__stats">
			<?php foreach ( $stats as $stat ) : ?>
				<a class="aashvi-panel__stat" href="<?php echo esc_url( $stat[2] ); ?>">
					<strong><?php echo esc_html( number_format_i18n( $stat[0] ) ); ?></strong>
					<span><?php echo esc_html( $stat[1] ); ?></span>
				</a>
			<?php endforeach; ?>
		</div>

		<?php foreach ( aashvi_panel_sections() as $section ) : ?>
			<h2 class="aashvi-panel__heading"><?php echo esc_html( $section['title'] ); ?></h2>
			<div class="aashvi-panel__grid">
				<?php foreach ( $section['items'] as $item ) : ?>
					<a class="aashvi-panel__tile" href="<?php echo esc_url( $item[1] ); ?>">
						<strong><?php echo esc_html( $item[0] ); ?></strong>
						<span><?php echo esc_html( $item[2] ); ?></span>
					</a>
				<?php endforeach; ?>
			</div>
		<?php endforeach; ?>

		<p class="aashvi-panel__foot">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'View the shop', 'aashvi-designs' ); ?> &rarr;</a>
		</p>
	</div>
	<?php
}

/**
 * Panel styles, only on the panel page.
 *
 * @param string $hook Current admin page.
 */
function aashvi_panel_styles( $hook ) {
	if ( 'toplevel_page_aashvi-store' !== $hook ) {
		return;
	}
	$css = '
	.aashvi-panel{max-width:1200px}
	.aashvi-panel h1{font-family:Georgia,serif;font-size:2rem;color:#7A1F2B}
	.aashvi-panel__intro{color:#6B5D50;font-size:14px}
	.aashvi-panel__stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:12px;margin:20px 0 8px}
	.aashvi-panel__stat{display:block;background:#7A1F2B;color:#FAF6EE;padding:16px 18px;border-radius:4px;text-decoration:none}
	.aashvi-panel__stat:hover,.aashvi-panel__stat:focus{background:#5E1621;color:#fff}
	.aashvi-panel__stat strong{display:block;font-size:28px;line-height:1.1;color:#D9B45A}
	.aashvi-panel__stat span{font-size:13px;letter-spacing:.03em}
	.aashvi-panel__heading{margin-top:28px;padding-bottom:6px;border-bottom:1px solid #E3D6BE;font-family:Georgia,serif;color:#2A211B}
	.aashvi-panel__grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:12px}
	.aashvi-panel__tile{display:block;background:#fff;border:1px solid #E3D6BE;border-left:3px solid #B8902F;padding:14px 16px;border-radius:4px;text-decoration:none;color:#2A211B}
	.aashvi-panel__tile:hover,.aashvi-panel__tile:focus{border-color:#7A1F2B;box-shadow:0 2px 8px rgba(0,0,0,.06)}
	.aashvi-panel__tile strong{display:block;color:#7A1F2B;font-size:14px;margin-bottom:4px}
	.aashvi-panel__tile span{color:#6B5D50;font-size:13px}
	.aashvi-panel__foot{margin-top:28px}';
	wp_register_style( 'aashvi-panel', false, array(), AASHVI_VERSION );
	wp_enqueue_style( 'aashvi-panel' );
	wp_add_inline_style( 'aashvi-panel', $css );
}
add_action( 'admin_enqueue_scripts', 'aashvi_panel_styles' );

/**
 * Small dashboard widget pointing to the panel.
 */
function aashvi_dashboard_widget() {
	if ( ! current_user_can( aashvi_panel_capability() ) ) {
		return;
	}
	wp_add_dashboard_widget(
		'aashvi_store_widget',
		__( 'Aashvi Store', 'aashvi-designs' ),
		function () {
			$counts = aashvi_store_counts();
			printf(
				'<p>%1$s <strong>%2$s</strong> &middot; %3$s <strong>%4$s</strong> &middot; %5$s <strong>%6$s</strong></p><p><a class="button button-primary" href="%7$s">%8$s</a></p>',
				esc_html__( 'Orders to pack:', 'aashvi-designs' ),
				esc_html( number_format_i18n( $counts['processing'] ) ),
				esc_html__( 'Low stock:', 'aashvi-designs' ),
				esc_html( number_format_i18n( $counts['low'] ) ),
				esc_html__( 'Out of stock:', 'aashvi-designs' ),
				esc_html( number_format_i18n( $counts['out'] ) ),
				esc_url( admin_url( 'admin.php?page=aashvi-store' ) ),
				esc_html__( 'Open the store panel', 'aashvi-designs' )
			);
		}
	);
}
add_action( 'wp_dashboard_setup', 'aashvi_dashboard_widget' );
