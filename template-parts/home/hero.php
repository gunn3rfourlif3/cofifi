<?php
/**
 * Homepage hero — lifestyle photo of the coffee bag on the table, copy on the
 * dark side. The photo sits right on desktop and stacks above the copy on phones.
 *
 * @package Cofifi
 */

defined( 'ABSPATH' ) || exit;

$trust = array(
	array( 'origin', __( '100%', 'cofifi' ), __( 'Ethiopian', 'cofifi' ) ),
	array( 'women', __( 'Roasted', 'cofifi' ), __( 'by women', 'cofifi' ) ),
	array( 'tested', __( '3rd-party', 'cofifi' ), __( 'tested', 'cofifi' ) ),
	array( 'thc', __( 'Strictly', 'cofifi' ), __( '18 and over', 'cofifi' ) ),
);
?>

<section class="hero">
	<div class="glow glow--amber hero__glow-a" aria-hidden="true"></div>
	<div class="glow glow--teal hero__glow-b" aria-hidden="true"></div>

	<div class="hero__photo">
		<img class="hero__photo-img"
		     src="<?php echo esc_url( cofifi_img( 'hero-coffee-table.webp' ) ); ?>"
		     srcset="<?php echo esc_url( cofifi_img( 'hero-coffee-table-800.webp' ) ); ?> 800w, <?php echo esc_url( cofifi_img( 'hero-coffee-table.webp' ) ); ?> 1280w"
		     sizes="(max-width: 980px) 100vw, 62vw"
		     alt="<?php esc_attr_e( 'A bag of COFiFi Coffee, 100% Ethiopian, on a wooden table with roasted beans, a woven basket and a cup of coffee', 'cofifi' ); ?>"
		     width="1280" height="852" fetchpriority="high">
	</div>

	<div class="grain" aria-hidden="true"></div>

	<div class="wrap hero__inner">
		<div class="hero__copy">
			<p class="eyebrow eyebrow--rule"><?php esc_html_e( 'Afro Coffee &amp; Treats Co. · Est. 2022', 'cofifi' ); ?></p>

			<h1 class="t-hero">
				<?php esc_html_e( 'Premium African coffee.', 'cofifi' ); ?><br>
				<?php esc_html_e( 'Roasted with fire.', 'cofifi' ); ?><br>
				<em><?php esc_html_e( 'Rooted in ritual.', 'cofifi' ); ?></em>
			</h1>

			<p class="lede">
				<?php esc_html_e( 'Fresh, artisanal coffee inspired by the ancient Ethiopian coffee ceremony — crafted to reconnect people, revive culture and create community.', 'cofifi' ); ?>
			</p>

			<div class="hero__cta">
				<a class="btn btn--bone" href="<?php echo esc_url( cofifi_shop_url() ); ?>">
					<?php esc_html_e( 'Shop the coffee', 'cofifi' ); ?>
					<?php cofifi_icon( 'arrow', 18 ); ?>
				</a>
				<a class="btn btn--ghost" href="<?php echo esc_url( cofifi_shop_url() ); ?>">
					<?php esc_html_e( 'Explore CBD oil', 'cofifi' ); ?>
				</a>
			</div>

			<ul class="trust" style="list-style:none;margin:0;padding:0">
				<?php foreach ( $trust as $item ) : ?>
					<li class="trust__item">
						<?php cofifi_icon( $item[0], 22 ); ?>
						<span><?php echo esc_html( $item[1] ); ?><br><?php echo esc_html( $item[2] ); ?></span>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>
</section>
