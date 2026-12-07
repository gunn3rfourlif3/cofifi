<?php
/**
 * THC Cordial — the band on the home page.
 *
 * Was the Rasta Roast band. Rasta Roast is not on the December 2026 price list,
 * so the slot now carries the cordials: same markup, same classes, same split
 * layout — only the copy, the image and the category link changed.
 *
 * Copy describes the product, the strength and the restriction. No effect is
 * described, and no health claim is made. See the README.
 *
 * @package Cofifi
 */

defined( 'ABSPATH' ) || exit;

$link = cofifi_shop_url();

if ( function_exists( 'get_term_link' ) ) {
	$term = get_term_by( 'slug', 'cordial', 'product_cat' );
	if ( $term && ! is_wp_error( $term ) ) {
		$url = get_term_link( $term );
		if ( ! is_wp_error( $url ) ) {
			$link = $url;
		}
	}
}
?>

<section class="split split--fade-left rasta" style="border-block:1px solid var(--line-soft)">
	<div class="split__media">
		<img src="<?php echo esc_url( cofifi_img( 'cordial-range.webp' ) ); ?>"
		     alt="<?php esc_attr_e( 'The four THC Cordial flavours: passion fruit, lime, watermelon and blueberry, 100 ml each', 'cofifi' ); ?>"
		     width="1200" height="900" loading="lazy">
	</div>

	<div class="split__copy">
		<p class="eyebrow"><?php esc_html_e( 'THC Cordial · Four flavours', 'cofifi' ); ?></p>
		<h2 class="t-section">
			<?php esc_html_e( 'Pour it.', 'cofifi' ); ?><br>
			<?php esc_html_e( 'Top it up.', 'cofifi' ); ?><br>
			<?php esc_html_e( 'Over ice.', 'cofifi' ); ?>
		</h2>
		<p class="body-muted" style="max-width:52ch">
			<?php esc_html_e( 'Blueberry, watermelon, passion fruit and lime, in 100 ml bottles. 300 mg of THC a bottle, 30 mg per 10 ml. A single shot is 20 ml — mix it into a 250 ml cup with a cold drink and ice.', 'cofifi' ); ?>
		</p>
		<div class="row gap-12" style="flex-wrap:wrap">
			<span class="tag tag--age"><?php esc_html_e( 'Strictly 18+', 'cofifi' ); ?></span>
			<span class="tag"><?php esc_html_e( 'THC 300 mg · 100 ml', 'cofifi' ); ?></span>
			<span class="tag"><?php esc_html_e( '20 ml shot', 'cofifi' ); ?></span>
		</div>
		<div class="row gap-28" style="flex-wrap:wrap;padding-top:12px">
			<a class="btn btn--outline" href="<?php echo esc_url( $link ); ?>">
				<?php esc_html_e( 'Shop THC Cordial', 'cofifi' ); ?>
				<?php cofifi_icon( 'arrow', 16 ); ?>
			</a>
		</div>
		<p class="legal" style="max-width:56ch;padding-top:4px">
			<?php echo esc_html( cofifi_compliance_line( 'thc' ) ); ?>
		</p>
	</div>
</section>
