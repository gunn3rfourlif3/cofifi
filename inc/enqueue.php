<?php
/**
 * Styles and scripts.
 *
 * @package Cofifi
 */

defined( 'ABSPATH' ) || exit;

/**
 * Front-end assets.
 */
function cofifi_enqueue_assets() {
	$css = COFIFI_DIR . '/assets/css/theme.css';
	$js  = COFIFI_DIR . '/assets/js/theme.js';

	wp_enqueue_style(
		'cofifi',
		COFIFI_URI . '/assets/css/theme.css',
		array(),
		file_exists( $css ) ? filemtime( $css ) : COFIFI_VERSION
	);

	// Light theme — only applies under <html data-theme="light">.
	$light = COFIFI_DIR . '/assets/css/theme-light.css';
	wp_enqueue_style(
		'cofifi-light',
		COFIFI_URI . '/assets/css/theme-light.css',
		array( 'cofifi' ),
		file_exists( $light ) ? filemtime( $light ) : COFIFI_VERSION
	);

	// Cart and checkout (Woo blocks) — numbered step cards, sticky summary.
	if ( function_exists( 'is_checkout' ) && ( is_checkout() || is_cart() ) ) {
		$checkout = COFIFI_DIR . '/assets/css/checkout.css';
		wp_enqueue_style(
			'cofifi-checkout',
			COFIFI_URI . '/assets/css/checkout.css',
			array( 'cofifi-light' ),
			file_exists( $checkout ) ? filemtime( $checkout ) : COFIFI_VERSION
		);
	}

	wp_enqueue_script(
		'cofifi',
		COFIFI_URI . '/assets/js/theme.js',
		array(),
		file_exists( $js ) ? filemtime( $js ) : COFIFI_VERSION,
		true
	);

	// Animated add-to-bag (shop cards and simple product pages).
	if ( class_exists( 'WC_AJAX' ) ) {
		$bag = COFIFI_DIR . '/assets/js/add-to-bag.js';
		wp_enqueue_script(
			'cofifi-bag',
			COFIFI_URI . '/assets/js/add-to-bag.js',
			array(),
			file_exists( $bag ) ? filemtime( $bag ) : COFIFI_VERSION,
			true
		);
		wp_localize_script( 'cofifi-bag', 'cofifiBag', array(
			'ajaxUrl' => WC_AJAX::get_endpoint( '%%endpoint%%' ),
			'cartUrl' => wc_get_cart_url(),
			'i18n'    => array(
				'adding'     => __( 'Adding', 'cofifi' ),
				'added'      => __( 'Added', 'cofifi' ),
				/* translators: %s: product name. */
				'addedNamed' => __( '%s is in your bag.', 'cofifi' ),
				'addedPlain' => __( 'Added to your bag.', 'cofifi' ),
				'view'       => __( 'View bag', 'cofifi' ),
			),
		) );
	}

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'cofifi_enqueue_assets' );

/**
 * Preload the self-hosted body font — it is used above the fold everywhere.
 */
function cofifi_preload_body_font() {
	$font = COFIFI_URI . '/assets/fonts/Amulya-Variable.woff2';
	printf(
		'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
		esc_url( $font )
	);
}
add_action( 'wp_head', 'cofifi_preload_body_font', 1 );

/**
 * Drop the WooCommerce stylesheets this theme replaces.
 *
 * `woocommerce-layout` is a float grid — `li.product { float: left; width:
 * 30.75% }` and friends. This theme lays products out with CSS grid, and the
 * two fight: each card ends up at 30% of its own grid track. `smallscreen` is
 * the responsive half of the same float system, and the block styles are for
 * blocks we do not render.
 *
 * `woocommerce-general` stays — it carries the bits that are genuinely Woo's
 * behaviour rather than layout (variation swatches, star ratings, the password
 * strength meter), and the theme overrides its appearance.
 */
function cofifi_dequeue_woo_css() {
	wp_dequeue_style( 'woocommerce-layout' );
	wp_dequeue_style( 'woocommerce-smallscreen' );
	wp_dequeue_style( 'wc-blocks-style' );
}
add_action( 'wp_enqueue_scripts', 'cofifi_dequeue_woo_css', 100 );
