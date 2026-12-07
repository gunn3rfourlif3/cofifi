<?php
/**
 * CBD spotlight.
 *
 * Was the CBD oil. The oil is not on the December 2026 price list, so the band
 * now carries the CBD coffees — same section, same grid, same teal treatment.
 *
 * Copy here describes the product — carrier, spectrum, dose, testing. It must
 * never describe an effect or imply a health benefit. See the README. The
 * marketing posters supplied with the December photographs DO make effect
 * claims; that is why none of them is used on the site.
 *
 * @package Cofifi
 */

defined( 'ABSPATH' ) || exit;

$link = cofifi_shop_url();

if ( function_exists( 'get_term_link' ) ) {
	$term = get_term_by( 'slug', 'cbd', 'product_cat' );
	if ( $term && ! is_wp_error( $term ) ) {
		$url = get_term_link( $term );
		if ( ! is_wp_error( $url ) ) {
			$link = $url;
		}
	}
}
?>

<section class="section section--cbd">
	<div class="wrap">
		<div class="grid" style="grid-template-columns:5fr 7fr;align-items:center;gap:clamp(24px,3vw,40px)">
			<div class="stack gap-22">
				<p class="eyebrow"><?php esc_html_e( 'CBD Coffee — Focus', 'cofifi' ); ?></p>
				<h2 class="t-section">
					<?php esc_html_e( '30 mg.', 'cofifi' ); ?><br>
					<?php esc_html_e( 'One cup.', 'cofifi' ); ?><br>
					<?php esc_html_e( 'No guesswork.', 'cofifi' ); ?>
				</h2>
				<p class="body-muted" style="max-width:46ch;color:#8ca39d">
					<?php esc_html_e( 'Our Ethiopian roast infused with CBD, in a 10 gram single-use drip bag — 30 mg a bag, printed on the bag, so a serving is a measurement rather than a scoop. Sit it on your cup, pour hot water through it, throw the bag away. Also sold as a 250 gram bag.', 'cofifi' ); ?>
				</p>
				<div class="row gap-12" style="flex-wrap:wrap">
					<span class="tag tag--teal"><?php esc_html_e( 'CBD 30 mg per bag', 'cofifi' ); ?></span>
					<span class="tag tag--teal"><?php esc_html_e( '10 g, single use', 'cofifi' ); ?></span>
					<span class="tag tag--teal"><?php esc_html_e( '100% Ethiopian', 'cofifi' ); ?></span>
				</div>
				<div class="row gap-16" style="flex-wrap:wrap;padding-top:8px">
					<a class="btn btn--teal" href="<?php echo esc_url( $link ); ?>">
						<?php esc_html_e( 'Shop CBD coffee', 'cofifi' ); ?>
						<?php cofifi_icon( 'arrow', 18 ); ?>
					</a>
					<a class="label" style="color:var(--teal-muted)" href="<?php echo esc_url( home_url( '/lab-certificates/' ) ); ?>">
						<?php esc_html_e( 'View batch certificate', 'cofifi' ); ?>
					</a>
				</div>
			</div>

			<div class="grid grid-2">
				<figure style="margin:0;overflow:hidden;border:1px solid var(--line-cbd);aspect-ratio:1/1.15">
					<img src="<?php echo esc_url( cofifi_img( 'drip-cbd-focus-10g-sq.webp' ) ); ?>"
					     alt="<?php esc_attr_e( 'COFiFi CBD Coffee Focus, 10 gram single-use drip bag', 'cofifi' ); ?>"
					     style="width:100%;height:100%;object-fit:cover" width="1000" height="1000" loading="lazy">
				</figure>
				<figure style="margin:0;overflow:hidden;border:1px solid var(--line-cbd);aspect-ratio:1/1.15">
					<img src="<?php echo esc_url( cofifi_img( 'drip-cbd-plus-10g-sq.webp' ) ); ?>"
					     alt="<?php esc_attr_e( 'COFiFi CBD + Coffee Plus, 10 gram single-use drip bag', 'cofifi' ); ?>"
					     style="width:100%;height:100%;object-fit:cover" width="1000" height="1000" loading="lazy">
				</figure>
			</div>
		</div>
	</div>
</section>
