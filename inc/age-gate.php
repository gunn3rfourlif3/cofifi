<?php
/**
 * 18+ age gate.
 *
 * Two layers, because the shop sells CBD and THC products and the age of
 * majority in South Africa is 18:
 *
 * 1. A site-wide "Are you 18 or older?" overlay. "Yes" sets a cookie for
 *    COFIFI_AGE_DAYS days; "No" keeps the overlay up with a refusal and no way
 *    through. It works without JavaScript (the buttons are plain links the
 *    server answers) and survives full-page caching (a tiny script in <head>
 *    reads the cookie and hides a cached overlay before first paint).
 * 2. A required "I confirm I am 18 or older" checkbox at checkout, recorded on
 *    the order. Registered for the block checkout through Woo's additional
 *    checkout fields API, and hooked into the classic checkout as a fallback.
 *
 * Neither layer verifies anyone's age — it is a declaration, which is the
 * normal standard for online stores. Delivery-time ID checks are a courier
 * setting, not something the theme can do.
 *
 * @package Cofifi
 */

defined( 'ABSPATH' ) || exit;

const COFIFI_AGE_COOKIE = 'cofifi_age_ok';
const COFIFI_AGE_MIN    = 18;
const COFIFI_AGE_DAYS   = 30;

/**
 * Has this visitor said they are old enough?
 *
 * @return bool
 */
function cofifi_age_confirmed() {
	return isset( $_COOKIE[ COFIFI_AGE_COOKIE ] ) && '1' === $_COOKIE[ COFIFI_AGE_COOKIE ];
}

/**
 * Should the overlay be printed on this request at all?
 *
 * @return bool
 */
function cofifi_age_gate_active() {
	if ( is_admin() || is_customize_preview() || wp_doing_ajax() || is_feed() || is_robots() ) {
		return false;
	}

	/**
	 * Filter whether the age gate runs on this request.
	 *
	 * @param bool $active Active.
	 */
	return (bool) apply_filters( 'cofifi_age_gate_active', ! cofifi_age_confirmed() );
}

/**
 * Cookie path — WordPress may live in a subdirectory (it does locally).
 *
 * @return string
 */
function cofifi_age_cookie_path() {
	return COOKIEPATH ? COOKIEPATH : '/';
}

/**
 * No-JS path: `?cofifi-age=yes` sets the cookie server-side and redirects to
 * the clean URL. `?cofifi-age=no` is left alone; the overlay reads it and shows
 * the refusal.
 */
function cofifi_age_gate_answer() {
	if ( empty( $_GET['cofifi-age'] ) || 'yes' !== $_GET['cofifi-age'] ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return;
	}

	setcookie(
		COFIFI_AGE_COOKIE,
		'1',
		array(
			'expires'  => time() + COFIFI_AGE_DAYS * DAY_IN_SECONDS,
			'path'     => cofifi_age_cookie_path(),
			'domain'   => COOKIE_DOMAIN,
			'secure'   => is_ssl(),
			'httponly' => false, // The front-end script reads it to hide cached overlays.
			'samesite' => 'Lax',
		)
	);

	nocache_headers();
	wp_safe_redirect( remove_query_arg( 'cofifi-age' ) );
	exit;
}
add_action( 'template_redirect', 'cofifi_age_gate_answer', 2 );

/**
 * Before first paint: if the cookie is already there, mark <html> so a cached
 * overlay never shows.
 */
function cofifi_age_gate_head_script() {
	if ( is_admin() || is_customize_preview() ) {
		return;
	}
	?>
<script>(function(d){var ok=/(?:^|;\s*)<?php echo esc_js( COFIFI_AGE_COOKIE ); ?>=1(?:;|$)/.test(d.cookie);if(ok){d.documentElement.classList.add('age-ok');}})(document);</script>
	<?php
}
add_action( 'wp_head', 'cofifi_age_gate_head_script', 0 );

/**
 * The overlay. Printed first thing in <body> so it is first in focus order.
 */
function cofifi_age_gate_render() {
	if ( ! cofifi_age_gate_active() ) {
		return;
	}

	$refused = isset( $_GET['cofifi-age'] ) && 'no' === $_GET['cofifi-age']; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$here    = remove_query_arg( 'cofifi-age' );
	?>
	<div class="age-gate<?php echo $refused ? ' is-refused' : ''; ?>" id="age-gate"
	     role="dialog" aria-modal="true" aria-labelledby="age-gate-title" aria-describedby="age-gate-desc"
	     data-cookie="<?php echo esc_attr( COFIFI_AGE_COOKIE ); ?>"
	     data-days="<?php echo esc_attr( COFIFI_AGE_DAYS ); ?>"
	     data-path="<?php echo esc_attr( cofifi_age_cookie_path() ); ?>"
	     data-secure="<?php echo is_ssl() ? '1' : '0'; ?>"
	     data-nosnippet>
		<span class="grain" aria-hidden="true"></span>
		<span class="glow glow--teal age-gate__glow" aria-hidden="true"></span>

		<div class="age-gate__panel">
			<img class="age-gate__logo" src="<?php echo esc_url( cofifi_img( 'logo-white.png' ) ); ?>"
			     alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" width="296" height="241">

			<div class="age-gate__ask">
				<span class="eyebrow"><?php echo esc_html( sprintf( /* translators: %d: minimum age. */ __( 'Adults only · %d+', 'cofifi' ), COFIFI_AGE_MIN ) ); ?></span>
				<h2 class="age-gate__title" id="age-gate-title">
					<?php echo esc_html( sprintf( /* translators: %d: minimum age. */ __( 'Are you %d or older?', 'cofifi' ), COFIFI_AGE_MIN ) ); ?>
				</h2>
				<p class="age-gate__desc" id="age-gate-desc">
					<?php esc_html_e( 'Part of our range contains CBD and THC, so this shop is for adults only. Please confirm your age to come in.', 'cofifi' ); ?>
				</p>
				<div class="age-gate__actions">
					<a class="btn btn--teal" href="<?php echo esc_url( add_query_arg( 'cofifi-age', 'yes', $here ) ); ?>" data-age="yes" rel="nofollow">
						<?php echo esc_html( sprintf( /* translators: %d: minimum age. */ __( "Yes, I'm %d or older", 'cofifi' ), COFIFI_AGE_MIN ) ); ?>
					</a>
					<a class="btn btn--outline" href="<?php echo esc_url( add_query_arg( 'cofifi-age', 'no', $here ) ); ?>" data-age="no" rel="nofollow">
						<?php echo esc_html( sprintf( /* translators: %d: minimum age. */ __( "No, I'm under %d", 'cofifi' ), COFIFI_AGE_MIN ) ); ?>
					</a>
				</div>
				<p class="legal">
					<?php esc_html_e( 'By entering you confirm you are of legal age to buy these products in South Africa. We remember your answer on this device with a cookie.', 'cofifi' ); ?>
				</p>
			</div>

			<div class="age-gate__refused" role="alert">
				<h2 class="age-gate__title"><?php esc_html_e( 'Sorry, not yet.', 'cofifi' ); ?></h2>
				<p class="age-gate__desc">
					<?php echo esc_html( sprintf( /* translators: %d: minimum age. */ __( 'You need to be %d or older to visit COFiFi. We hope to see you when you are.', 'cofifi' ), COFIFI_AGE_MIN ) ); ?>
				</p>
				<p class="legal">
					<a href="<?php echo esc_url( $here ); ?>" data-age="back"><?php esc_html_e( 'I chose the wrong answer', 'cofifi' ); ?></a>
				</p>
			</div>
		</div>
	</div>
	<?php
}
add_action( 'wp_body_open', 'cofifi_age_gate_render', 1 );

/* -------------------------------------------------------------------------
 * Checkout confirmation
 * ---------------------------------------------------------------------- */

/**
 * Label used by both checkouts.
 *
 * @return string
 */
function cofifi_age_checkout_label() {
	/* translators: %d: minimum age. */
	return sprintf( __( 'I confirm I am %d or older', 'cofifi' ), COFIFI_AGE_MIN );
}

/**
 * Block checkout: a required checkbox in the order section, saved on the order
 * as `_wc_other/cofifi/age-confirmed` and shown in the order admin.
 */
function cofifi_age_register_checkout_field() {
	if ( ! function_exists( 'woocommerce_register_additional_checkout_field' ) ) {
		return;
	}

	woocommerce_register_additional_checkout_field( array(
		'id'            => 'cofifi/age-confirmed',
		'label'         => cofifi_age_checkout_label(),
		'location'      => 'order',
		'type'          => 'checkbox',
		'required'      => true,
		/* translators: %d: minimum age. */
		'error_message' => sprintf( __( 'Please confirm you are %d or older to place this order.', 'cofifi' ), COFIFI_AGE_MIN ),
	) );
}
add_action( 'woocommerce_init', 'cofifi_age_register_checkout_field' );

/**
 * Classic (shortcode) checkout fallback: only runs if the checkout page is
 * ever switched back from the block.
 */
function cofifi_age_classic_field() {
	woocommerce_form_field( 'cofifi_age_confirmed', array(
		'type'     => 'checkbox',
		'class'    => array( 'form-row-wide', 'cofifi-age-confirm' ),
		'label'    => cofifi_age_checkout_label(),
		'required' => true,
	), 0 );
}
add_action( 'woocommerce_review_order_before_submit', 'cofifi_age_classic_field' );

/**
 * Classic checkout validation.
 */
function cofifi_age_classic_validate() {
	if ( empty( $_POST['cofifi_age_confirmed'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Woo verifies the checkout nonce.
		/* translators: %d: minimum age. */
		wc_add_notice( sprintf( __( 'Please confirm you are %d or older to place this order.', 'cofifi' ), COFIFI_AGE_MIN ), 'error' );
	}
}
add_action( 'woocommerce_checkout_process', 'cofifi_age_classic_validate' );

/**
 * Classic checkout: record the confirmation on the order.
 *
 * @param WC_Order $order Order.
 */
function cofifi_age_classic_save( $order ) {
	if ( ! empty( $_POST['cofifi_age_confirmed'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
		$order->update_meta_data( '_cofifi_age_confirmed', gmdate( 'c' ) );
	}
}
add_action( 'woocommerce_checkout_create_order', 'cofifi_age_classic_save' );
