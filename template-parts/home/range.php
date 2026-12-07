<?php
/**
 * The range — three product cards.
 *
 * Uses real WooCommerce products when they exist (featured first, then most
 * recent). Falls back to the designed cards so the homepage is never empty on
 * a fresh install. The fallback prices are SAMPLE VALUES — replace them with
 * real products before launch.
 *
 * @package Cofifi
 */

defined( 'ABSPATH' ) || exit;

$products = array();

if ( function_exists( 'wc_get_products' ) ) {
	$products = wc_get_products( array(
		'status'   => 'publish',
		'limit'    => 3,
		'orderby'  => 'menu_order',
		'order'    => 'ASC',
		'featured' => true,
	) );

	if ( count( $products ) < 3 ) {
		$products = wc_get_products( array(
			'status'  => 'publish',
			'limit'   => 3,
			'orderby' => 'date',
			'order'   => 'DESC',
		) );
	}
}
?>

<section class="section" style="padding-top:0">
	<div class="wrap">
		<header class="section-head">
			<div class="section-head__title">
				<p class="eyebrow"><?php esc_html_e( 'The range', 'cofifi' ); ?></p>
				<h2 class="t-section"><?php esc_html_e( 'Three ways to start', 'cofifi' ); ?></h2>
			</div>
			<a class="link-arrow link-arrow--muted" href="<?php echo esc_url( cofifi_shop_url() ); ?>">
				<?php esc_html_e( 'Shop everything', 'cofifi' ); ?>
				<?php cofifi_icon( 'arrow', 16 ); ?>
			</a>
		</header>

		<div class="grid grid-3">
			<?php
			if ( ! empty( $products ) ) {
				foreach ( $products as $product ) {
					get_template_part( 'template-parts/components/product-card', null, array( 'product' => $product ) );
				}
			} else {
				$fallback = array(
					array(
						'img'   => 'prod-coffee-sq.webp',
						'pos'   => '50% 50%',
						'meta'  => __( '100% Ethiopian · 250 g', 'cofifi' ),
						'title' => __( 'Ethiopian Coffee', 'cofifi' ),
						'copy'  => __( 'Creamy, smooth and low in acidity. The everyday bag — traditional pan-roast, ground or whole bean.', 'cofifi' ),
						'price' => 'R150',
						'cbd'   => false,
						'badge' => '',
					),
					array(
						'img'   => 'drip-cbd-plus-10g-sq.webp',
						'pos'   => '50% 50%',
						'meta'  => __( '100% Ethiopian · THC 50 mg · 10 g', 'cofifi' ),
						'title' => __( 'CBD + Coffee Plus Drip Bag', 'cofifi' ),
						'copy'  => __( 'One cup of full spectrum CBD plus, 50 mg of THC in a single-use drip bag. Strictly 18+.', 'cofifi' ),
						'price' => 'R70',
						'cbd'   => true,
						'badge' => __( 'Best seller', 'cofifi' ),
					),
					array(
						'img'   => 'cordial-watermelon-sq.webp',
						'pos'   => '50% 50%',
						'meta'  => __( 'Watermelon · THC 300 mg · 100 ml', 'cofifi' ),
						'title' => __( 'THC Cordial — Watermelon', 'cofifi' ),
						'copy'  => __( 'A 20 ml shot in a 250 ml cup with a cold drink and ice. 30 mg of THC per 10 ml. Strictly 18+.', 'cofifi' ),
						'price' => 'R150',
						'cbd'   => false,
						'badge' => '',
					),
				);

				foreach ( $fallback as $card ) :
					?>
					<article class="prod<?php echo $card['cbd'] ? ' prod--cbd' : ''; ?>">
						<div class="prod__media">
							<img src="<?php echo esc_url( cofifi_img( $card['img'] ) ); ?>"
							     alt="<?php echo esc_attr( $card['title'] ); ?>"
							     style="object-position:<?php echo esc_attr( $card['pos'] ); ?>"
							     width="700" height="700" loading="lazy">
							<?php if ( $card['badge'] ) : ?>
								<span class="badge prod__badge"><?php echo esc_html( $card['badge'] ); ?></span>
							<?php endif; ?>
						</div>
						<div class="prod__body">
							<p class="prod__meta"><?php echo esc_html( $card['meta'] ); ?></p>
							<h3 class="t-card"><?php echo esc_html( $card['title'] ); ?></h3>
							<p class="small"><?php echo esc_html( $card['copy'] ); ?></p>
							<div class="prod__foot">
								<span class="price"><?php echo esc_html( $card['price'] ); ?></span>
								<span class="pill"><?php esc_html_e( 'Add', 'cofifi' ); ?></span>
							</div>
						</div>
					</article>
					<?php
				endforeach;
			}
			?>
		</div>
	</div>
</section>
