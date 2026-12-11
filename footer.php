<?php
/**
 * Footer.
 *
 * @package Cofifi
 */

defined( 'ABSPATH' ) || exit;
?>

<footer class="site-footer">
	<div class="wrap">
		<div class="footer-grid">
			<div class="footer-brand">
				<img src="<?php echo esc_url( cofifi_img( 'logo-white.png' ) ); ?>"
				     alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>"
				     width="296" height="241" loading="lazy">
				<?php
				// No street address is shown for now (owner's call, 11 Dec 2026).
				// An address set later in the Customizer still prints; the old
				// "[Street address]"-style placeholders never do.
				$cofifi_contact = array_filter(
					array(
						cofifi_option( 'address_line_1' ),
						cofifi_option( 'address_line_2' ),
						cofifi_option( 'email' ),
						cofifi_option( 'phone' ),
					),
					function ( $line ) {
						$line = trim( (string) $line );
						return '' !== $line && '[' !== $line[0];
					}
				);
				?>
				<p class="small" style="color:var(--dim)">
					<?php echo implode( '<br>', array_map( 'esc_html', $cofifi_contact ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- each line escaped above. ?>
				</p>
			</div>

			<div class="footer-col">
				<h5><?php esc_html_e( 'Shop', 'cofifi' ); ?></h5>
				<?php
				cofifi_menu( 'footer-shop', array(
					__( 'COFiFi Coffee', 'cofifi' )      => cofifi_shop_url(),
					__( 'Coffee CBD+', 'cofifi' )        => cofifi_shop_url(),
					__( 'CBD Oil — Focus', 'cofifi' )    => cofifi_shop_url(),
					__( 'Bundles', 'cofifi' )            => cofifi_shop_url(),
				) );
				?>
			</div>

			<div class="footer-col">
				<h5><?php esc_html_e( 'Learn', 'cofifi' ); ?></h5>
				<?php
				cofifi_menu( 'footer-learn', array(
					__( 'Our story', 'cofifi' )       => home_url( '/our-story/' ),
					__( 'The ceremony', 'cofifi' )    => home_url( '/the-ceremony/' ),
					__( 'Lab certificates', 'cofifi' ) => home_url( '/lab-certificates/' ),
					__( 'Brewing', 'cofifi' )         => home_url( '/brewing/' ),
				) );
				?>
			</div>

			<div class="footer-col">
				<h5><?php esc_html_e( 'Service', 'cofifi' ); ?></h5>
				<?php
				cofifi_menu( 'footer-service', array(
					__( 'Delivery', 'cofifi' )            => home_url( '/delivery/' ),
					__( 'Returns', 'cofifi' )             => home_url( '/returns/' ),
					__( 'Manage subscription', 'cofifi' ) => home_url( '/my-account/' ),
					__( 'Contact', 'cofifi' )             => home_url( '/contact/' ),
				) );
				?>
			</div>

			<div class="footer-col">
				<h5><?php esc_html_e( 'Follow', 'cofifi' ); ?></h5>
				<?php
				$cofifi_follow = array(
					__( 'Instagram', 'cofifi' ) => cofifi_option( 'instagram_url' ),
					__( 'TikTok', 'cofifi' )    => cofifi_option( 'tiktok_url' ),
					__( 'Facebook', 'cofifi' )  => cofifi_option( 'facebook_url' ),
				);
				$cofifi_follow = array_filter( $cofifi_follow );
				$cofifi_follow[ __( 'Wholesale', 'cofifi' ) ] = home_url( '/wholesale/' );
				cofifi_menu( 'footer-follow', $cofifi_follow );
				?>
			</div>
		</div>

		<div class="footer-legal">
			<p class="legal"><?php echo esc_html( cofifi_compliance_line() ); ?></p>
			<span class="legal" style="white-space:nowrap">
				<?php
				/* translators: %1$s: year, %2$s: registered name. */
				printf( esc_html__( '© %1$s %2$s · Terms · Privacy', 'cofifi' ), esc_html( gmdate( 'Y' ) ), esc_html( cofifi_option( 'legal_name' ) ) );
				?>
			</span>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
