<?php
/**
 * One-shot content bootstrap.
 *
 * setup/provision.php is the canonical provisioner and needs WP-CLI. This is
 * the small subset that has to happen on installs that are already running —
 * it fires once, records the version it reached in an autoloaded option, and
 * then costs a single array lookup per request.
 *
 * Bump COFIFI_BOOTSTRAP to make it run again.
 *
 * @package Cofifi
 */

defined( 'ABSPATH' ) || exit;

define( 'COFIFI_BOOTSTRAP', 15 );

/**
 * Run any bootstrap steps this install has not reached yet.
 */
function cofifi_bootstrap() {
	if ( (int) get_option( 'cofifi_bootstrap', 0 ) >= COFIFI_BOOTSTRAP ) {
		return;
	}

	// Claim the run before doing the work, so a burst of requests can't all
	// start it at once.
	update_option( 'cofifi_bootstrap', COFIFI_BOOTSTRAP, true );

	cofifi_bootstrap_brand();
	cofifi_bootstrap_site_icon();
	cofifi_bootstrap_gallery_page();
	cofifi_bootstrap_catalogue();
	cofifi_bootstrap_retire_thc_claim();
	cofifi_bootstrap_footer_shop_menu();
	cofifi_bootstrap_checkout();
	if ( function_exists( 'cofifi_tcg_install' ) ) {
		cofifi_tcg_install(); // Courier Guy on every South African zone.
	}
	cofifi_bootstrap_dedupe_menu( 'primary' );
}

/**
 * Rebuild the footer Shop menu from the catalogue.
 *
 * It was seeded with a "Coffee CBD+" that no longer exists and a "Bundles"
 * that never did. Only items still pointing at whatever they were seeded with
 * are replaced: if every label in the menu has been edited by hand, the whole
 * menu is left alone.
 */
function cofifi_bootstrap_footer_shop_menu() {
	$locations = get_nav_menu_locations();

	if ( empty( $locations['footer-shop'] ) || ! function_exists( 'wc_get_page_permalink' ) ) {
		return;
	}

	$menu_id = (int) $locations['footer-shop'];
	$items   = wp_get_nav_menu_items( $menu_id );
	$seeded  = array(
		'COFiFi Coffee', 'Cofifi Coffee', 'Coffee CBD+', 'CBD Oil — Focus', 'Bundles',
		'CBD + Coffee', 'Rasta Roast',
	);

	if ( $items ) {
		foreach ( $items as $item ) {
			if ( ! in_array( $item->title, $seeded, true ) ) {
				return; // Someone has curated this. Leave it.
			}
		}
		foreach ( $items as $item ) {
			wp_delete_post( $item->ID, true );
		}
	}

	$shop = wc_get_page_permalink( 'shop' );

	$wanted = array(
		array( __( 'Coffee', 'cofifi' ), 'coffee' ),
		array( __( 'Drip Bags', 'cofifi' ), 'drip' ),
		array( __( 'THC Cordials', 'cofifi' ), 'cordial' ),
		array( __( 'CBD', 'cofifi' ), 'cbd' ),
	);

	foreach ( $wanted as $row ) {
		list( $label, $slug ) = $row;

		$term = get_term_by( 'slug', $slug, 'product_cat' );
		$url  = $shop;

		if ( $term && ! is_wp_error( $term ) ) {
			$link = get_term_link( $term );
			if ( ! is_wp_error( $link ) ) {
				$url = $link;
			}
		}

		wp_update_nav_menu_item( $menu_id, 0, array(
			'menu-item-title' => $label,
			'menu-item-url'    => $url,
			'menu-item-type'   => 'custom',
			'menu-item-status' => 'publish',
		) );
	}
}

/**
 * Bring the brand details on a running install up to date.
 *
 * The site title and the contact address were seeded before anyone had the
 * domain. Only the exact seeded values are replaced — anything the shop has
 * since written for itself is left alone.
 *
 * Product names are handled by the catalogue seeder, which runs after this.
 */
function cofifi_bootstrap_brand() {
	if ( 'Cofifi' === get_option( 'blogname' ) ) {
		update_option( 'blogname', 'COFiFi' );
	}

	// The owners gave fifi@cofifi.com as the shop's address on 7 December.
	$stale_email = array( '[hello@cofifi.co]', '[hello@cofifi.com]', 'hello@cofifi.co', 'hello@cofifi.com' );

	if ( in_array( get_theme_mod( 'cofifi_email' ), $stale_email, true ) ) {
		set_theme_mod( 'cofifi_email', 'fifi@cofifi.com' );
	}

	if ( in_array( get_theme_mod( 'cofifi_maintenance_line' ), array( 'Opening [soon].' ), true ) ) {
		set_theme_mod( 'cofifi_maintenance_line', 'Opening soon.' );
	}

	if ( ! get_theme_mod( 'cofifi_legal_name' ) ) {
		set_theme_mod( 'cofifi_legal_name', 'CoFiFi Roastery' );
	}
}

/**
 * Set the site icon, if the shop has not chosen one.
 *
 * The icon is assets/img/site-icon.png — the afro-profile mark on its own,
 * lifted out of the full logo. The whole logo does not survive the trip down
 * to 16px: the oval, the wordmark and "EST. 2022" collapse into a grey smear.
 *
 * WordPress derives the 270, 192, 180 and 32px variants from this one file, so
 * it is the only source anyone has to replace. Setting it here rather than
 * shipping <link rel="icon"> tags means the shop can swap it in Settings →
 * General like any other site, and the Customizer preview stays honest.
 *
 * Never overwrites: if site_icon is already set, this does nothing, even on a
 * later bootstrap bump.
 */
function cofifi_bootstrap_site_icon() {
	if ( (int) get_option( 'site_icon', 0 ) > 0 ) {
		return;
	}

	$attachment_id = cofifi_sideload_theme_image( 'site-icon.png' );

	if ( ! $attachment_id ) {
		return;
	}

	// Without this the attachment has only the ordinary theme sizes, and
	// get_site_icon_url() falls back to the full 512px file for every slot —
	// a 24KB download to paint a 16px tab icon. WP_Site_Icon::additional_sizes
	// is what the Customizer's crop step hooks on; borrow it and rebuild the
	// metadata once, here.
	require_once ABSPATH . 'wp-admin/includes/image.php';
	require_once ABSPATH . 'wp-admin/includes/class-wp-site-icon.php';

	$site_icon = new WP_Site_Icon();
	$sizes     = array( $site_icon, 'additional_sizes' );
	$file      = get_attached_file( $attachment_id );

	if ( $file && file_exists( $file ) ) {
		add_filter( 'intermediate_image_sizes_advanced', $sizes );
		wp_update_attachment_metadata(
			$attachment_id,
			wp_generate_attachment_metadata( $attachment_id, $file )
		);
		remove_filter( 'intermediate_image_sizes_advanced', $sizes );
	}

	update_option( 'site_icon', $attachment_id );
}

/**
 * Retire the sitewide "less than 0.3% THC" line.
 *
 * It was seeded into the Customizer as a theme mod, which beats the default in
 * inc/setup.php. It is false of the infused coffees — they carry 150 mg, 500 mg
 * and 750 mg — so it cannot stand above every page. Only the exact old string
 * is replaced; anything the shop has since written itself is left alone.
 */
function cofifi_bootstrap_retire_thc_claim() {
	$stale = array(
		'Contains less than 0.3% THC',
		'Contains less than 0.3%% THC',
	);

	if ( in_array( get_theme_mod( 'cofifi_utility_2' ), $stale, true ) ) {
		set_theme_mod( 'cofifi_utility_2', __( 'Cannabis range — strictly 18+', 'cofifi' ) );
	}
}
/**
 * Payments and delivery, as the owners set them on 7 December 2026.
 *
 *  - PayFast, on their existing merchant account. That is a plugin plus the
 *    merchant ID and key, which only the owners can enter, so it is not done here.
 *  - Manual EFT as well, with the order held until the money clears. That is
 *    WooCommerce's own "Direct bank transfer": it puts the order on hold and
 *    leaves stock reserved until someone marks it paid.
 *  - Flat-rate delivery, one zone for South Africa. Superseded 17 Dec 2026 by
 *    The Courier Guy (inc/shipping.php); the flat rate stays, switched off.
 *
 * Both only ever fill in what has never been set. A gateway someone has opened
 * and saved in wp-admin, or any shipping zone at all, means the shop has
 * started on this itself, and it is left alone.
 *
 * The flat rate is created DISABLED because no figure was given. An enabled
 * flat rate with no cost is free delivery, which nobody asked for. Enter the
 * cost under WooCommerce → Settings → Shipping and switch it on.
 */
function cofifi_bootstrap_checkout() {
	if ( ! class_exists( 'WC_Shipping_Zones' ) ) {
		return;
	}

	if ( false === get_option( 'woocommerce_bacs_settings', false ) ) {
		update_option( 'woocommerce_bacs_settings', array(
			'enabled'      => 'yes',
			'title'        => __( 'EFT (bank transfer)', 'cofifi' ),
			'description'  => __( 'Pay by EFT into our bank account, using your order number as the reference. Your order is held until the payment clears, then we send it.', 'cofifi' ),
			'instructions' => __( 'Use your order number as the payment reference. Your order is held until the payment clears in our account, then we send it.', 'cofifi' ),
		) );
	}

	if ( WC_Shipping_Zones::get_zones() ) {
		return;
	}

	$zone = new WC_Shipping_Zone();
	$zone->set_zone_name( __( 'South Africa', 'cofifi' ) );
	$zone->set_zone_order( 0 );
	$zone->add_location( 'ZA', 'country' );
	$zone->save();

	$instance_id = $zone->add_shipping_method( 'flat_rate' );

	if ( $instance_id ) {
		update_option( 'woocommerce_flat_rate_' . $instance_id . '_settings', array(
			'title'      => __( 'Flat-rate delivery', 'cofifi' ),
			'tax_status' => 'none',
			'cost'       => '',
		) );

		global $wpdb;
		// add_shipping_method() always enables; there is no API to add one switched off.
		$wpdb->update( $wpdb->prefix . 'woocommerce_shipping_zone_methods', array( 'is_enabled' => 0 ), array( 'instance_id' => $instance_id ) );
		WC_Cache_Helper::get_transient_version( 'shipping', true );
	}
}
add_action( 'init', 'cofifi_bootstrap', 20 );

/**
 * The Gallery page, on the Gallery template, linked from the primary menu.
 *
 * @return int|false Page ID, or false if it could not be made.
 */
function cofifi_bootstrap_gallery_page() {
	$page = get_page_by_path( 'gallery' );

	if ( ! $page ) {
		$page_id = wp_insert_post( array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => __( 'Gallery', 'cofifi' ),
			'post_name'    => 'gallery',
			'post_content' => '',
		) );

		if ( is_wp_error( $page_id ) || ! $page_id ) {
			return false;
		}
	} else {
		$page_id = $page->ID;
	}

	if ( 'page-gallery.php' !== get_page_template_slug( $page_id ) ) {
		update_post_meta( $page_id, '_wp_page_template', 'page-gallery.php' );
	}

	cofifi_bootstrap_menu_item( 'primary', __( 'Gallery', 'cofifi' ), $page_id );

	return $page_id;
}

/**
 * Append a page to a menu location, if it is not already on it.
 *
 * @param string $location Theme menu location.
 * @param string $label    Menu label.
 * @param int    $page_id  Page to link to.
 */
function cofifi_bootstrap_menu_item( $location, $label, $page_id ) {
	$locations = get_nav_menu_locations();

	if ( empty( $locations[ $location ] ) ) {
		return;
	}

	$menu_id = (int) $locations[ $location ];
	$items   = wp_get_nav_menu_items( $menu_id );

	$target = cofifi_menu_link_key( get_permalink( $page_id ) );

	if ( $items ) {
		foreach ( $items as $item ) {
			// The provisioner links pages as custom URLs, so match on where an
			// item goes as well as on the page it points at.
			if ( 'post_type' === $item->type && (int) $item->object_id === (int) $page_id ) {
				return;
			}
			if ( $target && cofifi_menu_link_key( $item->url ) === $target ) {
				return;
			}
		}
	}

	wp_update_nav_menu_item( $menu_id, 0, array(
		'menu-item-title'     => $label,
		'menu-item-object'    => 'page',
		'menu-item-object-id' => $page_id,
		'menu-item-type'      => 'post_type',
		'menu-item-status'    => 'publish',
	) );
}

/**
 * Where a menu link goes, as a comparable key: path and query, no host, no
 * trailing slash. Empty for links that go nowhere.
 *
 * @param string $url Link URL.
 * @return string
 */
function cofifi_menu_link_key( $url ) {
	$parts = wp_parse_url( (string) $url );

	if ( ! $parts || ( empty( $parts['path'] ) && empty( $parts['host'] ) ) ) {
		return '';
	}

	$key = strtolower( untrailingslashit( isset( $parts['path'] ) ? $parts['path'] : '' ) );

	return isset( $parts['query'] ) ? $key . '?' . $parts['query'] : $key;
}

/**
 * Remove top-level menu items that link to the same place as an earlier one.
 *
 * Earlier bootstraps appended a second "Gallery" to the primary menu on
 * installs where the provisioner had already linked it as a custom URL. The
 * first item, in menu order, is kept.
 *
 * @param string $location Theme menu location.
 */
function cofifi_bootstrap_dedupe_menu( $location ) {
	$locations = get_nav_menu_locations();

	if ( empty( $locations[ $location ] ) ) {
		return;
	}

	$items = wp_get_nav_menu_items( (int) $locations[ $location ] );
	$seen  = array();

	foreach ( (array) $items as $item ) {
		if ( (int) $item->menu_item_parent ) {
			continue;
		}

		$key = cofifi_menu_link_key( $item->url );

		if ( '' === $key || '#' === substr( (string) $item->url, 0, 1 ) ) {
			continue;
		}

		if ( isset( $seen[ $key ] ) ) {
			wp_delete_post( $item->ID, true );
			continue;
		}

		$seen[ $key ] = true;
	}
}

/**
 * Bring the catalogue up to date.
 *
 * Categories first, then the products in inc/catalogue.php — created if
 * missing, refreshed if they carry the `_cofifi_seeded` marker, and left alone
 * otherwise. Nothing is ever deleted, and an old SKU listed under `renames` is
 * carried across rather than duplicated.
 */
function cofifi_bootstrap_catalogue() {
	if ( ! function_exists( 'wc_get_product_id_by_sku' ) ) {
		return;
	}

	cofifi_seed_categories();
	cofifi_seed_products();
}

/**
 * Copy a file out of the theme's assets/img into the media library.
 *
 * Re-uses the attachment if the same file has been sideloaded before, so this
 * does not pile up duplicates each time it is bumped.
 *
 * @param string $file      File name inside assets/img.
 * @param int    $parent_id Post to attach to.
 * @return int|false Attachment ID.
 */
function cofifi_sideload_theme_image( $file, $parent_id = 0 ) {
	$existing = get_posts( array(
		'post_type'      => 'attachment',
		'post_status'    => 'inherit',
		'posts_per_page' => 1,
		'fields'         => 'ids',
		'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
			array(
				'key'   => '_cofifi_source',
				'value' => $file,
			),
		),
	) );

	if ( $existing ) {
		return (int) $existing[0];
	}

	$source = COFIFI_DIR . '/assets/img/' . $file;

	if ( ! file_exists( $source ) ) {
		return false;
	}

	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$tmp = wp_tempnam( $file );

	if ( ! $tmp || ! copy( $source, $tmp ) ) {
		return false;
	}

	$attachment_id = media_handle_sideload(
		array(
			'name'     => $file,
			'tmp_name' => $tmp,
		),
		$parent_id
	);

	if ( is_wp_error( $attachment_id ) ) {
		// phpcs:ignore WordPress.WP.AlternativeFunctions.unlink_unlink
		@unlink( $tmp );
		return false;
	}

	update_post_meta( $attachment_id, '_cofifi_source', $file );

	return (int) $attachment_id;
}
