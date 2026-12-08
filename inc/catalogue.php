<?php
/**
 * The catalogue — categories and seed products, in one place.
 *
 * setup/provision.php seeds a new install from this; inc/bootstrap.php brings an
 * install that is already running up to date from the same data. Keep it here so
 * the two can never drift.
 *
 * PRICES AND NAMES COME FROM THE OWNERS' PRICE LIST (Price-List.txt, 7 Dec 2026).
 * Strengths, weights and flavour names come off the packaging in the product
 * photographs. Where the two disagreed, the packaging won and it is noted below.
 *
 *   COFFEE 250 g      Ethiopian · CBD focus · CBD plus · Ashwagandha · Magic Dose
 *   DRIP BAGS 10 g    single-use drip bags, same six roasts plus Love
 *   THC CORDIAL       100 ml · 300 mg per bottle · 30 mg per 10 ml
 *                     Blueberry · Watermelon · Passion Fruit · Lime
 *
 * KNOWN GAPS, carried deliberately rather than invented:
 *
 *  - The price list calls the cordials "CBD plus cordial". Every bottle is
 *    printed "THC CORDIAL". The packaging is what a customer holds, so they are
 *    listed as THC and carry the THC notice. Confirmed with the owner.
 *  - No 250 g bag has been photographed — every photo is a 10 g drip bag. The
 *    250 g line reuses the existing studio packshots. Ashwagandha and Magic Dose
 *    have no packshot of their own and share pack-hero.webp; both need a real
 *    photograph before launch.
 *  - There is no photograph of a plain Ethiopian drip bag either; it borrows the
 *    250 g packshot.
 *  - No strength is printed on any 250 g bag in the material supplied, so none is
 *    stated here. The 10 g bags state theirs because the bags do.
 *
 * NOTHING HERE HAS BEEN LEGALLY REVIEWED. See deploy/BLAST-RADIUS.md and the
 * owner review pack: the cannabis position for this catalogue is still open, and
 * Magic Dose raises a separate question again.
 *
 * @package Cofifi
 */

defined( 'ABSPATH' ) || exit;

/**
 * Product categories.
 *
 * The slugs are load-bearing. `cbd`, `cbd-oil` and `cbd-plus` gate the CBD
 * notice; `thc` gates the stronger THC notice. Rename one and a legal notice
 * disappears from a product page without any other symptom.
 *
 * `cbd-oil` and `rasta-roast` are kept although nothing is filed under them any
 * more — the terms carry the notice rules, and deleting a term that an archived
 * product still points at is how the notice quietly stops rendering.
 *
 * @return array slug => name.
 */
function cofifi_product_categories() {
	return array(
		'coffee'      => __( 'Coffee', 'cofifi' ),
		'drip'        => __( 'Drip Bags', 'cofifi' ),
		'cordial'     => __( 'Cordials', 'cofifi' ),
		'cbd'         => __( 'CBD', 'cofifi' ),
		'cbd-oil'     => __( 'CBD Oil', 'cofifi' ),
		'cbd-plus'    => __( 'Coffee CBD+', 'cofifi' ),
		'thc'         => __( 'THC', 'cofifi' ),
		'rasta-roast' => __( 'Rasta Roast', 'cofifi' ),
	);
}

/**
 * Seeded products that are no longer sold.
 *
 * The seeder never deletes. These are moved to draft instead, and only if they
 * still carry the `_cofifi_seeded` marker — a product the shop has taken over by
 * hand is left published whatever this list says. Orders, URLs and media survive.
 *
 * @return string[] SKUs.
 */
function cofifi_retired_skus() {
	return array(
		'COF-CBD-THC750-250', // No 750 mg bag on the new price list.
		'RR-MK-THC500-150',   // Rasta Roast is not on the new price list.
	);
}

/**
 * Every price the sample catalogue ever seeded, before the owners' price list.
 *
 * None of these is on the real list. A product still carrying one, with no
 * `_cofifi_price` record, is a sample figure nobody replaced.
 *
 * @return string[]
 */
function cofifi_sample_prices() {
	return array( '265.00', '395.00', '420.00', '545.00', '620.00' );
}

/**
 * The seed catalogue.
 *
 * `renames` lists earlier SKUs that became this one — the seeder moves the
 * existing product across rather than leaving a duplicate behind.
 *
 * @return array[]
 */
function cofifi_catalogue() {
	$roast = __( "100% Ethiopian beans, handroasted in South Africa the traditional way. Creamy, smooth and low in acidity.", 'cofifi' );

	$thc_notice  = __( "Contains THC. Not for sale to anyone under 18. Edible cannabinoids can take up to two hours to be felt, so start with a small serving and wait before taking another. Do not drive or operate machinery after taking it.", 'cofifi' );
	$drip_notice = __( "One 10 gram single-use drip bag. Sit it on your cup, pour hot water through it, throw the bag away.", 'cofifi' );

	$catalogue = array(

		/* ===============================================================
		 * COFFEE — 250 g bags
		 * ============================================================ */
		array(
			'sku'        => 'COF-ETH-250',
			'renames'    => array( 'COF-COFFEE-250' ),
			'name'       => __( 'Ethiopian Coffee — 250 g', 'cofifi' ),
			'price'      => '150.00',
			'image'      => 'prod-coffee-sq.webp',
			'cats'       => array( 'coffee' ),
			'featured'   => true,
			'weight'     => '0.25',
			'short'      => __( 'The everyday bag. 100% Ethiopian, pan-roasted the traditional way. No cannabinoids, no adaptogens — just the coffee.', 'cofifi' ),
			'long'       => $roast . "\n\n" . __( "This is the plain roast — the bag we hand people who say they do not like black coffee. It contains no CBD, no THC and no added botanicals.", 'cofifi' ),
			'attributes' => array(
				'Origin' => __( '100% Ethiopian', 'cofifi' ),
				'Roast'  => __( 'Traditional pan-roast, medium', 'cofifi' ),
				'Weight' => __( '250 g', 'cofifi' ),
			),
		),

		array(
			'sku'        => 'COF-FOCUS-250',
			'name'       => __( 'CBD Coffee Focus — 250 g', 'cofifi' ),
			'price'      => '250.00',
			'image'      => 'prod-cbd150-sq.webp',
			'cats'       => array( 'coffee', 'cbd' ),
			'featured'   => true,
			'weight'     => '0.25',
			'short'      => __( 'The Ethiopian roast with CBD. A 250 g bag.', 'cofifi' ),
			'long'       => $roast . "\n\n" . __( "Infused with CBD. The strength printed on the 10 g drip bag of the same roast is 30 mg; no strength is printed on the 250 g bag, so none is stated here.", 'cofifi' ),
			'attributes' => array(
				'Origin' => __( '100% Ethiopian', 'cofifi' ),
				'Roast'  => __( 'Handroasted in South Africa', 'cofifi' ),
				'Weight' => __( '250 g', 'cofifi' ),
				'Batch'  => __( '[batch number]', 'cofifi' ),
			),
		),

		array(
			'sku'        => 'COF-PLUS-250',
			'renames'    => array( 'COF-CBD-THC150-250', 'COF-CBD-250' ),
			'name'       => __( 'CBD + Coffee Plus — 250 g', 'cofifi' ),
			'price'      => '300.00',
			'image'      => 'prod-cbd750-sq.webp',
			'cats'       => array( 'coffee', 'cbd', 'cbd-plus', 'thc' ),
			'featured'   => true,
			'weight'     => '0.25',
			'short'      => __( 'Full spectrum CBD plus, in a 250 g bag. Contains THC. Strictly 18+.', 'cofifi' ),
			'long'       => $roast . "\n\n" . __( "Infused with full spectrum CBD plus. The 10 g drip bag of the same roast is printed THC 50 mg; no strength is printed on the 250 g bag, so none is stated here.", 'cofifi' ) . "\n\n" . $thc_notice,
			'attributes' => array(
				'Origin' => __( '100% Ethiopian', 'cofifi' ),
				'Roast'  => __( 'Handroasted in South Africa', 'cofifi' ),
				'Weight' => __( '250 g', 'cofifi' ),
				'Age'    => __( '18+', 'cofifi' ),
				'Batch'  => __( '[batch number]', 'cofifi' ),
			),
		),

		array(
			'sku'        => 'COF-ASH-250',
			'name'       => __( 'Ashwagandha Coffee — 250 g', 'cofifi' ),
			'price'      => '250.00',
			'image'      => 'pack-hero.webp', // No Ashwagandha packshot yet.
			'cats'       => array( 'coffee' ),
			'featured'   => false,
			'weight'     => '0.25',
			'short'      => __( 'The Ethiopian roast with ashwagandha. A 250 g bag.', 'cofifi' ),
			'long'       => $roast . "\n\n" . __( "Blended with ashwagandha root. No cannabinoids.", 'cofifi' ),
			'attributes' => array(
				'Origin' => __( '100% Ethiopian', 'cofifi' ),
				'Blend'  => __( 'Ashwagandha root', 'cofifi' ),
				'Weight' => __( '250 g', 'cofifi' ),
			),
		),

		array(
			'sku'        => 'COF-MAGIC-250',
			'name'       => __( 'Magic Dose Coffee — 250 g', 'cofifi' ),
			'price'      => '300.00',
			'image'      => 'pack-hero.webp', // No Magic Dose packshot yet.
			'cats'       => array( 'coffee' ),
			'featured'   => false,
			'weight'     => '0.25',
			'short'      => __( 'The Ethiopian roast, Magic Dose blend. A 250 g bag. Strictly 18+.', 'cofifi' ),
			'long'       => $roast . "\n\n" . __( "The 10 g bag of this roast is printed Magic Mushroom Coffee. Not for sale to anyone under 18.", 'cofifi' ),
			'attributes' => array(
				'Origin' => __( '100% Ethiopian', 'cofifi' ),
				'Weight' => __( '250 g', 'cofifi' ),
				'Age'    => __( '18+', 'cofifi' ),
				'Batch'  => __( '[batch number]', 'cofifi' ),
			),
		),

		/* ===============================================================
		 * DRIP BAGS — 10 g, single use
		 * ============================================================ */
		array(
			'sku'        => 'COF-DRIP-ETH-10',
			'name'       => __( 'Ethiopian Drip Bag — 10 g', 'cofifi' ),
			'price'      => '50.00',
			'image'      => 'prod-coffee-sq.webp', // No plain Ethiopian drip-bag photo yet.
			'cats'       => array( 'coffee', 'drip' ),
			'featured'   => false,
			'weight'     => '0.01',
			'short'      => __( 'One cup of the plain Ethiopian roast, anywhere you can boil water. No cannabinoids.', 'cofifi' ),
			'long'       => $drip_notice . "\n\n" . $roast . "\n\n" . __( "No CBD, no THC.", 'cofifi' ),
			'attributes' => array(
				'Origin' => __( '100% Ethiopian', 'cofifi' ),
				'Weight' => __( '10 g, single use', 'cofifi' ),
			),
		),

		array(
			'sku'        => 'COF-DRIP-LOVE-10',
			'name'       => __( 'Love Coffee Drip Bag — 10 g', 'cofifi' ),
			'price'      => '50.00',
			'image'      => 'drip-love-10g-sq.webp',
			'cats'       => array( 'coffee', 'drip' ),
			'featured'   => true,
			'weight'     => '0.01',
			'short'      => __( 'One cup of Love Coffee. 100% Ethiopian, creamy, smooth, low in acidity.', 'cofifi' ),
			'long'       => $drip_notice . "\n\n" . $roast,
			'attributes' => array(
				'Origin' => __( '100% Ethiopian', 'cofifi' ),
				'Weight' => __( '10 g, single use', 'cofifi' ),
			),
		),

		array(
			'sku'        => 'COF-DRIP-ASH-10',
			'name'       => __( 'Ashwagandha Coffee Drip Bag — 10 g', 'cofifi' ),
			'price'      => '50.00',
			'image'      => 'drip-ashwagandha-10g-sq.webp',
			'cats'       => array( 'coffee', 'drip' ),
			'featured'   => false,
			'weight'     => '0.01',
			'short'      => __( 'One cup of the ashwagandha roast. No cannabinoids.', 'cofifi' ),
			'long'       => $drip_notice . "\n\n" . $roast . "\n\n" . __( "Blended with ashwagandha root.", 'cofifi' ),
			'attributes' => array(
				'Origin' => __( '100% Ethiopian', 'cofifi' ),
				'Blend'  => __( 'Ashwagandha root', 'cofifi' ),
				'Weight' => __( '10 g, single use', 'cofifi' ),
			),
		),

		array(
			'sku'        => 'COF-DRIP-FOCUS-10',
			'name'       => __( 'CBD Coffee Focus Drip Bag — 10 g', 'cofifi' ),
			'price'      => '50.00',
			'image'      => 'drip-cbd-focus-10g-sq.webp',
			'cats'       => array( 'coffee', 'drip', 'cbd' ),
			'featured'   => true,
			'weight'     => '0.01',
			'short'      => __( 'One cup of the Focus CBD roast. 30 mg, printed on the bag.', 'cofifi' ),
			'long'       => $drip_notice . "\n\n" . $roast . "\n\n" . __( "Infused with CBD at 30 mg per bag.", 'cofifi' ),
			'attributes' => array(
				'Origin' => __( '100% Ethiopian', 'cofifi' ),
				'CBD'    => __( '30 mg per bag', 'cofifi' ),
				'Weight' => __( '10 g, single use', 'cofifi' ),
				'Batch'  => __( '[batch number]', 'cofifi' ),
			),
		),

		array(
			'sku'        => 'COF-DRIP-PLUS-10',
			'name'       => __( 'CBD + Coffee Plus Drip Bag — 10 g', 'cofifi' ),
			'price'      => '70.00',
			'image'      => 'drip-cbd-plus-10g-sq.webp',
			'cats'       => array( 'coffee', 'drip', 'cbd', 'cbd-plus', 'thc' ),
			'featured'   => true,
			'weight'     => '0.01',
			'short'      => __( 'One cup of full spectrum CBD plus. THC 50 mg, printed on the bag. Strictly 18+.', 'cofifi' ),
			'long'       => $drip_notice . "\n\n" . $roast . "\n\n" . __( "Full spectrum CBD plus, THC 50 mg per bag.", 'cofifi' ) . "\n\n" . $thc_notice,
			'attributes' => array(
				'Origin' => __( '100% Ethiopian', 'cofifi' ),
				'THC'    => __( '50 mg per bag', 'cofifi' ),
				'Weight' => __( '10 g, single use', 'cofifi' ),
				'Age'    => __( '18+', 'cofifi' ),
				'Batch'  => __( '[batch number]', 'cofifi' ),
			),
		),

		array(
			'sku'        => 'COF-DRIP-MAGIC-10',
			'name'       => __( 'Magic Dose Coffee Drip Bag — 10 g', 'cofifi' ),
			'price'      => '70.00',
			'image'      => 'drip-magic-dose-10g-sq.webp',
			'cats'       => array( 'coffee', 'drip' ),
			'featured'   => false,
			'weight'     => '0.01',
			'short'      => __( 'One cup of the Magic Dose roast. Strictly 18+.', 'cofifi' ),
			'long'       => $drip_notice . "\n\n" . $roast . "\n\n" . __( "Printed Magic Mushroom Coffee on the bag. Not for sale to anyone under 18.", 'cofifi' ),
			'attributes' => array(
				'Origin' => __( '100% Ethiopian', 'cofifi' ),
				'Weight' => __( '10 g, single use', 'cofifi' ),
				'Age'    => __( '18+', 'cofifi' ),
				'Batch'  => __( '[batch number]', 'cofifi' ),
			),
		),
	);

	$catalogue = array_merge( $catalogue, cofifi_catalogue_cordials(), cofifi_catalogue_oils() );

	/**
	 * Filter the seed catalogue.
	 *
	 * @param array[] $catalogue Seed products.
	 */
	return apply_filters( 'cofifi_catalogue', $catalogue );
}

/**
 * The THC cordials — four flavours off one template.
 *
 * Listed as THC, not CBD. The price list calls them "CBD plus cordial" but every
 * bottle is printed THC CORDIAL, 300 mg, 30 mg per 10 ml. The label is what a
 * customer reads, and the category decides which legal notice renders, so the
 * label wins. Do not move these to `cbd` without new bottles to match.
 *
 * @return array[]
 */
function cofifi_catalogue_cordials() {
	$flavours = array(
		'BLU' => array( __( 'Blueberry', 'cofifi' ), 'cordial-blueberry-sq.webp', true ),
		'WML' => array( __( 'Watermelon', 'cofifi' ), 'cordial-watermelon-sq.webp', true ),
		'PAS' => array( __( 'Passion Fruit', 'cofifi' ), 'cordial-passion-fruit-sq.webp', false ),
		'LIM' => array( __( 'Lime', 'cofifi' ), 'cordial-lime-sq.webp', false ),
	);

	$notice = __( "Contains THC. Not for sale to anyone under 18. Edible cannabinoids can take up to two hours to be felt, so start with a small serving and wait before taking another. Do not drive or operate machinery after taking it.", 'cofifi' );

	$out = array();

	foreach ( $flavours as $code => $row ) {
		list( $flavour, $image, $featured ) = $row;

		$out[] = array(
			'sku'        => 'COF-CORD-' . $code . '-100',
			/* translators: %s: flavour, e.g. Blueberry. */
			'name'       => sprintf( __( 'THC Cordial — %s', 'cofifi' ), $flavour ),
			'price'      => '150.00',
			'image'      => $image,
			'cats'       => array( 'cordial', 'thc' ),
			'featured'   => $featured,
			'weight'     => '0.1',
			/* translators: %s: flavour, e.g. Blueberry. */
			'short'      => sprintf( __( '%s cordial, 100 ml. 300 mg THC a bottle, 30 mg per 10 ml. Mix with a cold drink over ice. Strictly 18+.', 'cofifi' ), $flavour ),
			/* translators: %s: flavour, e.g. Blueberry. */
			'long'       => sprintf( __( "%s cordial in a 100 ml bottle. 300 mg of THC a bottle, 30 mg per 10 ml.\n\nA single shot is 20 ml. Mix it into a 250 ml cup with a cold drink and ice.", 'cofifi' ), $flavour ) . "\n\n" . $notice,
			'attributes' => array(
				'Flavour'  => $flavour,
				'Size'     => __( '100 ml', 'cofifi' ),
				'THC'      => __( '300 mg per bottle (30 mg / 10 ml)', 'cofifi' ),
				'Serving'  => __( '20 ml single shot', 'cofifi' ),
				'Age'      => __( '18+', 'cofifi' ),
				'Batch'    => __( '[batch number]', 'cofifi' ),
			),
		);
	}

	return $out;
}

/**
 * The oils — added to the price list on 8 December 2026.
 *
 * PRICES ARE UNCONFIRMED. The list says CBD oil R450 and THC oil R750; a later
 * message from the owners says "CBD is R350, THC is R500". The later figures are
 * used until the owners say which pair is right.
 *
 * The CBD oil is the 150 mg / 30 ml Focus bottle already on the packaging and in
 * the approved design. The THC oil has no photograph, no stated strength and an
 * open question over whether the payment provider will accept it, so it is
 * seeded as a DRAFT: it exists in wp-admin, ready to publish, but no customer
 * can see or buy it until someone does that deliberately.
 *
 * @return array[]
 */
function cofifi_catalogue_oils() {
	return array(
		array(
			'sku'        => 'COF-OIL-30',
			'name'       => __( 'CBD Oil — Focus, 30 ml', 'cofifi' ),
			'price'      => '350.00',
			'image'      => 'oil-white.jpg',
			'cats'       => array( 'cbd', 'cbd-oil' ),
			'featured'   => false,
			'weight'     => '0.05',
			'short'      => __( 'CBD oil, 150 mg in 30 ml, with a graduated dropper. Contains less than 0.3% THC. Strictly 18+.', 'cofifi' ),
			'long'       => __( "CBD oil in a 30 ml bottle, 150 mg a bottle, with a graduated dropper so a serving is a measurement rather than a squeeze.\n\nThe batch number is printed on the label, and the laboratory certificate is published against it.", 'cofifi' ),
			'attributes' => array(
				'CBD'   => __( '150 mg per bottle', 'cofifi' ),
				'THC'   => __( 'Less than 0.3%', 'cofifi' ),
				'Size'  => __( '30 ml', 'cofifi' ),
				'Age'   => __( '18+', 'cofifi' ),
				'Batch' => __( '[batch number]', 'cofifi' ),
			),
		),
		array(
			'sku'        => 'COF-THC-OIL-30',
			'name'       => __( 'THC Oil, 30 ml', 'cofifi' ),
			'price'      => '500.00',
			'status'     => 'draft',
			'image'      => 'oil-dropper.jpg',
			'cats'       => array( 'thc' ),
			'featured'   => false,
			'weight'     => '0.05',
			'short'      => __( 'THC oil, 30 ml, with a graduated dropper. Contains THC. Strictly 18+.', 'cofifi' ),
			'long'       => __( "THC oil in a 30 ml bottle, with a graduated dropper.\n\nContains THC. Not for sale to anyone under 18. Edible cannabinoids can take up to two hours to be felt, so start with a small serving and wait before taking another. Do not drive or operate machinery after taking it.", 'cofifi' ),
			'attributes' => array(
				'THC'   => __( '[mg per bottle]', 'cofifi' ),
				'Size'  => __( '30 ml', 'cofifi' ),
				'Age'   => __( '18+', 'cofifi' ),
				'Batch' => __( '[batch number]', 'cofifi' ),
			),
		),
	);
}

/**
 * Create the product categories if they are missing.
 *
 * @return int Number of terms created.
 */
function cofifi_seed_categories() {
	$created = 0;

	foreach ( cofifi_product_categories() as $slug => $name ) {
		if ( term_exists( $slug, 'product_cat' ) ) {
			continue;
		}
		wp_insert_term( $name, 'product_cat', array( 'slug' => $slug ) );
		++$created;
	}

	return $created;
}

/**
 * Unpublish seeded products that have left the catalogue.
 *
 * Draft, never delete, and only ever a product still carrying the
 * `_cofifi_seeded` marker. A product the shop has edited by hand has been taken
 * over and is left alone — the price list is our source of truth, not theirs.
 *
 * @return int Number of products drafted.
 */
function cofifi_retire_products() {
	$retired = 0;

	if ( ! function_exists( 'wc_get_product_id_by_sku' ) ) {
		return $retired;
	}

	foreach ( cofifi_retired_skus() as $sku ) {
		$product_id = wc_get_product_id_by_sku( $sku );

		if ( ! $product_id || ! get_post_meta( $product_id, '_cofifi_seeded', true ) ) {
			continue;
		}

		if ( 'publish' !== get_post_status( $product_id ) ) {
			continue;
		}

		wp_update_post( array( 'ID' => $product_id, 'post_status' => 'draft' ) );
		++$retired;
	}

	return $retired;
}

/**
 * Seed or update the catalogue.
 *
 * Creates what is missing. Updates a product only when it carries the
 * `_cofifi_seeded` marker, so a real catalogue edited by hand is never
 * overwritten. Never deletes.
 *
 * @param bool $update_existing Refresh seeded products that already exist.
 * @return array counts: created, updated, skipped, repriced.
 */
function cofifi_seed_products( $update_existing = true ) {
	$counts = array( 'created' => 0, 'updated' => 0, 'skipped' => 0, 'repriced' => 0 );

	if ( ! function_exists( 'wc_get_product_id_by_sku' ) ) {
		return $counts;
	}

	foreach ( cofifi_catalogue() as $item ) {
		$product_id = wc_get_product_id_by_sku( $item['sku'] );
		$is_new     = false;

		// An earlier SKU that became this one — carry the product across so the
		// post, its URL and any orders against it survive the rename.
		if ( ! $product_id && ! empty( $item['renames'] ) ) {
			foreach ( $item['renames'] as $old_sku ) {
				$found = wc_get_product_id_by_sku( $old_sku );
				if ( $found && get_post_meta( $found, '_cofifi_seeded', true ) ) {
					$product_id = $found;
					break;
				}
			}
		}

		if ( $product_id ) {
			if ( ! $update_existing || ! get_post_meta( $product_id, '_cofifi_seeded', true ) ) {
				++$counts['skipped'];
				continue;
			}
			$product = wc_get_product( $product_id );
		} else {
			$product = new WC_Product_Simple();
			$is_new  = true;
		}

		if ( ! $product ) {
			++$counts['skipped'];
			continue;
		}

		$product->set_name( $item['name'] );
		$product->set_sku( $item['sku'] );
		/*
		 * A product seeded as a draft stays a draft until someone publishes it
		 * by hand; after that the seeder must not pull it back down.
		 */
		$wanted_status = isset( $item['status'] ) ? $item['status'] : 'publish';
		if ( $is_new || 'draft' !== $wanted_status ) {
			$product->set_status( $wanted_status );
		}
		$product->set_catalog_visibility( 'visible' );
		$product->set_short_description( $item['short'] );
		$product->set_description( $item['long'] );
		$product->set_weight( $item['weight'] );
		$product->set_featured( $item['featured'] );

		/*
		 * Price.
		 *
		 * This used to be set on creation only, so that the shop owned its own
		 * prices once the site was live. That was right until the owners sent a
		 * real price list and every seeded product was still carrying a sample
		 * figure — "set once" meant the sample figures were the ones that would
		 * have gone live.
		 *
		 * So: remember the price we seeded. Replace it only while the shop's
		 * price still matches what we last put there. The moment anyone edits a
		 * price in wp-admin it stops matching and we never touch it again.
		 */
		$seeded_price  = (string) get_post_meta( $product->get_id(), '_cofifi_price', true );
		$current_price = (string) $product->get_regular_price();

		/*
		 * A product still carrying a figure from the old sample catalogue has
		 * not been priced by hand — it is ours to replace. This catches the
		 * products the 7 December run skipped: it recorded the new price in
		 * `_cofifi_price` without having set it, so they looked hand-edited.
		 */
		$still_sample = '' !== $current_price && in_array( (float) $current_price, array_map( 'floatval', cofifi_sample_prices() ), true );

		$set_price = $is_new || '' === $current_price || $current_price === $seeded_price || $still_sample;

		if ( $set_price ) {
			if ( ! $is_new && $current_price !== $item['price'] ) {
				++$counts['repriced'];
			}
			$product->set_regular_price( $item['price'] );
		}

		if ( $is_new ) {
			$product->set_manage_stock( true );
			$product->set_stock_quantity( 40 );
		}

		$term_ids = array();
		foreach ( $item['cats'] as $slug ) {
			$term = get_term_by( 'slug', $slug, 'product_cat' );
			if ( $term ) {
				$term_ids[] = $term->term_id;
			}
		}
		$product->set_category_ids( $term_ids );

		$attributes = array();
		$position   = 0;

		foreach ( $item['attributes'] as $label => $value ) {
			$attribute = new WC_Product_Attribute();
			$attribute->set_name( $label );
			$attribute->set_options( array( $value ) );
			$attribute->set_position( $position++ );
			$attribute->set_visible( true );
			$attribute->set_variation( false );
			$attributes[] = $attribute;
		}
		$product->set_attributes( $attributes );

		$product_id = $product->save();

		update_post_meta( $product_id, '_cofifi_seeded', '1' );
		// Record the price only when we set it, or a hand-set price would be
		// mistaken for ours on the next run.
		if ( $set_price ) {
			update_post_meta( $product_id, '_cofifi_price', $item['price'] );
		}

		$attachment_id = cofifi_sideload_theme_image( $item['image'], $product_id );
		if ( $attachment_id ) {
			set_post_thumbnail( $product_id, $attachment_id );
		}

		++$counts[ $is_new ? 'created' : 'updated' ];
	}

	$counts['retired'] = cofifi_retire_products();

	return $counts;
}
