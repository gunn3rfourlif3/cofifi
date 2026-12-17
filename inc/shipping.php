<?php
/**
 * Delivery by The Courier Guy.
 *
 * Two options at checkout, priced off The Courier Guy's parcel-size card
 * (effective November 2026, VAT inclusive):
 *
 *  - Locker pickup: we drop the parcel at a Courier Guy locker and it goes to
 *    the locker the customer names. Charged at the Locker-to-Locker price.
 *  - Door delivery: we drop it at a locker and a driver takes it to the
 *    customer's address. Charged at the Locker-to-Door price plus a buffer for
 *    the monthly fuel surcharge, which The Courier Guy adds to door services
 *    only. The buffer is a setting on the method (default 15%).
 *
 * The parcel size is the smallest one on the card that takes both the weight
 * and the volume of what is in the bag. Weight is each product's weight plus a
 * packing allowance; volume comes from the product's dimensions where they are
 * set, otherwise from a per-category estimate below. An order too big for one
 * XL parcel goes as several.
 *
 * Every number lives in this file or in the method's settings under
 * WooCommerce → Settings → Shipping → (zone) → Courier Guy.
 *
 * @package Cofifi
 */

defined( 'ABSPATH' ) || exit;

/** Rate ids, fixed so the checkout field below can refer to them. */
const COFIFI_TCG_LOCKER = 'cofifi_tcg_locker';
const COFIFI_TCG_DOOR   = 'cofifi_tcg_door';

/**
 * The Courier Guy rate card, effective November 2026, rands incl. VAT.
 *
 * Dimensions in cm, max weight in kg. Smallest first.
 *
 * @return array[]
 */
function cofifi_tcg_rate_card() {
	return apply_filters( 'cofifi_tcg_rate_card', array(
		'XS' => array( 'dims' => array( 60, 17, 8 ),  'kg' => 2,  'locker' => 59,  'door' => 79 ),
		'S'  => array( 'dims' => array( 60, 41, 8 ),  'kg' => 5,  'locker' => 69,  'door' => 89 ),
		'M'  => array( 'dims' => array( 60, 41, 19 ), 'kg' => 10, 'locker' => 79,  'door' => 119 ),
		'L'  => array( 'dims' => array( 60, 41, 41 ), 'kg' => 15, 'locker' => 109, 'door' => 176 ),
		'XL' => array( 'dims' => array( 60, 41, 69 ), 'kg' => 20, 'locker' => 248, 'door' => 299 ),
	) );
}

/**
 * Packed size of one unit, by category, when the product has no dimensions.
 *
 * Litres and kilograms per unit, including the item's own packaging. The
 * catalogue's weights are net contents (a 250 g bag is 0.25), so these are
 * what actually goes in the box. First matching category wins.
 *
 * @return array[]
 */
function cofifi_tcg_unit_estimates() {
	return apply_filters( 'cofifi_tcg_unit_estimates', array(
		'drip'    => array( 'litres' => 0.15, 'kg' => 0.015 ), // 10 g sachet.
		'coffee'  => array( 'litres' => 2.0,  'kg' => 0.28 ),  // 250 g stand-up bag, ~22 × 13 × 7 cm.
		'cordial' => array( 'litres' => 0.4,  'kg' => 0.25 ),  // 100 ml glass bottle, wrapped.
		'cbd-oil' => array( 'litres' => 0.2,  'kg' => 0.1 ),   // 30 ml dropper in its carton.
		'thc'     => array( 'litres' => 0.2,  'kg' => 0.1 ),
		'cbd'     => array( 'litres' => 0.2,  'kg' => 0.1 ),
	) );
}

/** Box and filler for the whole parcel, in kg. */
const COFIFI_TCG_BOX_KG = 0.2;

/** Share of a parcel's volume that can really be filled. */
const COFIFI_TCG_FILL = 0.7;

/**
 * Weight (kg) and volume (litres) of a shipping package.
 *
 * @param array $package WooCommerce shipping package.
 * @return float[] array( kg, litres )
 */
function cofifi_tcg_measure( $package ) {
	$kg     = 0.0;
	$litres = 0.0;

	foreach ( $package['contents'] as $line ) {
		$product = $line['data'];
		$qty     = (int) $line['quantity'];

		if ( ! $product || ! $product->needs_shipping() ) {
			continue;
		}

		$estimate = cofifi_tcg_estimate_for( $product );

		$unit_kg = (float) wc_get_weight( (float) $product->get_weight(), 'kg' );
		$unit_kg = max( $unit_kg, $estimate['kg'] );

		$l = (float) $product->get_length();
		$w = (float) $product->get_width();
		$h = (float) $product->get_height();

		if ( $l && $w && $h ) {
			$unit_litres = wc_get_dimension( $l, 'cm' ) * wc_get_dimension( $w, 'cm' ) * wc_get_dimension( $h, 'cm' ) / 1000;
		} else {
			$unit_litres = $estimate['litres'];
		}

		$kg     += $unit_kg * $qty;
		$litres += $unit_litres * $qty;
	}

	return array( $kg + COFIFI_TCG_BOX_KG, $litres );
}

/**
 * Per-unit estimate for a product, from its categories.
 *
 * @param WC_Product $product Product.
 * @return array
 */
function cofifi_tcg_estimate_for( $product ) {
	$id    = $product->get_parent_id() ? $product->get_parent_id() : $product->get_id();
	$slugs = wp_get_post_terms( $id, 'product_cat', array( 'fields' => 'slugs' ) );
	$slugs = is_wp_error( $slugs ) ? array() : $slugs;

	foreach ( cofifi_tcg_unit_estimates() as $slug => $estimate ) {
		if ( in_array( $slug, $slugs, true ) ) {
			return $estimate;
		}
	}

	// Unknown product: treat it like a bag of coffee rather than as nothing.
	return array( 'litres' => 2.0, 'kg' => 0.3 );
}

/**
 * The parcels an order needs: as many XL as it takes, then the smallest size
 * that fits the rest.
 *
 * @param float $kg     Total weight.
 * @param float $litres Total volume.
 * @return string[] Size codes.
 */
function cofifi_tcg_parcels( $kg, $litres ) {
	$card    = cofifi_tcg_rate_card();
	$parcels = array();
	$room    = array();

	foreach ( $card as $code => $size ) {
		$room[ $code ] = array( $size['kg'], $size['dims'][0] * $size['dims'][1] * $size['dims'][2] / 1000 * COFIFI_TCG_FILL );
	}

	$largest = array_key_last( $card );

	// Whole XL parcels while the rest still would not fit in one.
	while ( $kg > $room[ $largest ][0] || $litres > $room[ $largest ][1] ) {
		$parcels[] = $largest;
		$kg        = max( 0, $kg - $room[ $largest ][0] );
		$litres    = max( 0, $litres - $room[ $largest ][1] );
	}

	foreach ( $room as $code => $fits ) {
		if ( $kg <= $fits[0] && $litres <= $fits[1] ) {
			$parcels[] = $code;
			break;
		}
	}

	return $parcels;
}

/**
 * Register the method once WooCommerce's shipping classes are loaded.
 */
function cofifi_tcg_load_method() {
	if ( ! class_exists( 'WC_Shipping_Method' ) || class_exists( 'Cofifi_Courier_Guy_Shipping' ) ) {
		return;
	}

	/**
	 * Courier Guy locker and door delivery, priced by parcel size.
	 */
	class Cofifi_Courier_Guy_Shipping extends WC_Shipping_Method {

		/**
		 * @param int $instance_id Zone method instance.
		 */
		public function __construct( $instance_id = 0 ) {
			$this->id                 = 'cofifi_courier_guy';
			$this->instance_id        = absint( $instance_id );
			$this->method_title       = __( 'Courier Guy', 'cofifi' );
			$this->method_description = __( 'Locker pickup and door delivery by The Courier Guy, priced from their November 2026 parcel-size rates.', 'cofifi' );
			$this->supports           = array( 'shipping-zones', 'instance-settings', 'instance-settings-modal' );

			$this->instance_form_fields = array(
				'title'        => array(
					'title'   => __( 'Method title', 'cofifi' ),
					'type'    => 'text',
					'default' => __( 'Courier Guy', 'cofifi' ),
				),
				'locker'       => array(
					'title'   => __( 'Locker pickup', 'cofifi' ),
					'type'    => 'checkbox',
					'label'   => __( 'Offer delivery to a Courier Guy locker', 'cofifi' ),
					'default' => 'yes',
				),
				'locker_title' => array(
					'title'   => __( 'Locker label', 'cofifi' ),
					'type'    => 'text',
					'default' => __( 'Courier Guy locker pickup', 'cofifi' ),
				),
				'door'         => array(
					'title'   => __( 'Door delivery', 'cofifi' ),
					'type'    => 'checkbox',
					'label'   => __( 'Offer delivery to the customer\'s address', 'cofifi' ),
					'default' => 'yes',
				),
				'door_title'   => array(
					'title'   => __( 'Door label', 'cofifi' ),
					'type'    => 'text',
					'default' => __( 'Courier Guy door delivery', 'cofifi' ),
				),
				'fuel'         => array(
					'title'       => __( 'Fuel surcharge on door delivery (%)', 'cofifi' ),
					'type'        => 'number',
					'default'     => '15',
					'description' => __( 'The Courier Guy adds a monthly fuel surcharge to door services. Set this to their current figure.', 'cofifi' ),
					'custom_attributes' => array( 'min' => 0, 'step' => '0.5' ),
				),
			);

			$this->init_settings();
			$this->title = $this->get_option( 'title' );
		}

		/**
		 * Add the locker and door rates for this package.
		 *
		 * @param array $package Shipping package.
		 */
		public function calculate_shipping( $package = array() ) {
			list( $kg, $litres ) = cofifi_tcg_measure( $package );

			$parcels = cofifi_tcg_parcels( $kg, $litres );
			$card    = cofifi_tcg_rate_card();

			if ( ! $parcels ) {
				return;
			}

			$locker = 0;
			$door   = 0;

			foreach ( $parcels as $code ) {
				$locker += $card[ $code ]['locker'];
				$door   += $card[ $code ]['door'];
			}

			$fuel = max( 0, (float) $this->get_option( 'fuel', 15 ) );
			$door = ceil( $door * ( 1 + $fuel / 100 ) );

			$meta = array(
				__( 'Parcel', 'cofifi' ) => implode( ' + ', $parcels ),
				__( 'Est. weight', 'cofifi' ) => wc_format_decimal( $kg, 2 ) . ' kg',
			);

			if ( 'yes' === $this->get_option( 'locker' ) ) {
				$this->add_rate( array(
					'id'        => COFIFI_TCG_LOCKER,
					'label'     => $this->get_option( 'locker_title' ),
					'cost'      => $locker,
					'taxes'     => false,
					'meta_data' => $meta,
				) );
			}

			if ( 'yes' === $this->get_option( 'door' ) ) {
				$this->add_rate( array(
					'id'        => COFIFI_TCG_DOOR,
					'label'     => $this->get_option( 'door_title' ),
					'cost'      => $door,
					'taxes'     => false,
					'meta_data' => $meta,
				) );
			}
		}
	}
}
add_action( 'woocommerce_shipping_init', 'cofifi_tcg_load_method' );

/**
 * @param array $methods Shipping method classes by id.
 * @return array
 */
function cofifi_tcg_register_method( $methods ) {
	$methods['cofifi_courier_guy'] = 'Cofifi_Courier_Guy_Shipping';
	return $methods;
}
add_filter( 'woocommerce_shipping_methods', 'cofifi_tcg_register_method' );

/**
 * Ask which locker, shown and required only when locker pickup is chosen.
 *
 * Saved on the order and shown in wp-admin with the rest of the order details,
 * so whoever packs it knows where to send it.
 */
function cofifi_tcg_locker_field() {
	if ( ! function_exists( 'woocommerce_register_additional_checkout_field' ) ) {
		return;
	}

	$chose_locker = array(
		'cart' => array(
			'properties' => array(
				'shipping_rates' => array(
					'contains' => array( 'const' => COFIFI_TCG_LOCKER ),
				),
			),
		),
	);

	woocommerce_register_additional_checkout_field( array(
		'id'       => 'cofifi/tcg-locker',
		'label'    => __( 'Which Courier Guy locker? (name or address)', 'cofifi' ),
		'location' => 'order',
		'type'     => 'text',
		'required' => $chose_locker,
		'hidden'   => array(
			'cart' => array(
				'properties' => array(
					'shipping_rates' => array(
						'not' => array( 'contains' => array( 'const' => COFIFI_TCG_LOCKER ) ),
					),
				),
			),
		),
	) );
}
add_action( 'woocommerce_init', 'cofifi_tcg_locker_field' );

/**
 * Make sure every zone that covers South Africa offers Courier Guy, and that
 * there is such a zone. The flat rate the shop was set up with stays where it
 * is (it was created switched off, with no figure).
 *
 * Run from the bootstrap; safe to run again.
 */
function cofifi_tcg_install() {
	if ( ! class_exists( 'WC_Shipping_Zones' ) ) {
		return;
	}

	$covers_country = false;

	foreach ( WC_Shipping_Zones::get_zones( 'admin' ) as $data ) {
		$zone  = new WC_Shipping_Zone( $data['id'] );
		$in_sa = false;

		foreach ( $zone->get_zone_locations() as $location ) {
			if ( 'country' === $location->type && 'ZA' === $location->code ) {
				$in_sa          = true;
				$covers_country = true;
			} elseif ( 'state' === $location->type && 0 === strpos( $location->code, 'ZA:' ) ) {
				$in_sa = true;
			}
		}

		if ( $in_sa ) {
			cofifi_tcg_add_to_zone( $zone );
		}
	}

	if ( ! $covers_country ) {
		$zone = new WC_Shipping_Zone();
		$zone->set_zone_name( __( 'South Africa', 'cofifi' ) );
		$zone->set_zone_order( 99 );
		$zone->add_location( 'ZA', 'country' );
		$zone->save();
		cofifi_tcg_add_to_zone( $zone );
	}

	WC_Cache_Helper::get_transient_version( 'shipping', true );
}

/**
 * @param WC_Shipping_Zone $zone Zone.
 */
function cofifi_tcg_add_to_zone( $zone ) {
	foreach ( $zone->get_shipping_methods() as $method ) {
		if ( 'cofifi_courier_guy' === $method->id ) {
			return;
		}
	}

	$zone->add_shipping_method( 'cofifi_courier_guy' );
}
