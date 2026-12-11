<?php
/**
 * Light / dark theme switch.
 *
 * Dark is the default. A visitor's choice is kept in localStorage
 * ("cofifi-theme") on their device only — no cookie, nothing sent to the
 * server, so full-page caching is unaffected. A tiny inline script in <head>
 * applies the stored choice before first paint, so there is no flash of the
 * wrong theme. The styles live in assets/css/theme-light.css.
 *
 * @package Cofifi
 */

defined( 'ABSPATH' ) || exit;

/**
 * Apply the stored theme before anything paints.
 */
function cofifi_theme_preload() {
	echo "<script>(function(r){var t='dark';try{t=localStorage.getItem('cofifi-theme')==='light'?'light':'dark'}catch(e){}r.setAttribute('data-theme',t)})(document.documentElement);</script>\n";
}
add_action( 'wp_head', 'cofifi_theme_preload', 0 );

/**
 * Print the header switch button.
 */
function cofifi_theme_toggle() {
	$to_light = __( 'Switch to light theme', 'cofifi' );
	$to_dark  = __( 'Switch to dark theme', 'cofifi' );
	printf(
		'<button class="theme-toggle" type="button" aria-pressed="false" aria-label="%1$s" title="%1$s" data-label-light="%1$s" data-label-dark="%2$s">%3$s%4$s</button>',
		esc_attr( $to_light ),
		esc_attr( $to_dark ),
		cofifi_get_icon( 'moon', 18, 'i-moon' ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- trusted static markup.
		cofifi_get_icon( 'sun', 18, 'i-sun' ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- trusted static markup.
	);
}
