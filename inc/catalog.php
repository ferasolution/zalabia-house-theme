<?php
/**
 * The Zalabia House product list (client's menu and prices, December 2026)
 * and a one-time update that replaces the first sample products with it.
 *
 * To change a price later, edit the product in WP Admin > Products.
 *
 * @package zalabia-house
 */

defined( 'ABSPATH' ) || exit;

/**
 * Product categories, in menu order.
 *
 * @return array slug => name
 */
function zh_catalog_categories() {
	return array(
		'zalabia'     => 'Zalabia',
		'sweet-trays' => 'Kunafa, baklava and basbousa',
		'desserts'    => 'Desserts',
		'savory'      => 'Savory',
		'drinks'      => 'Drinks',
		'party-trays' => 'Party trays',
	);
}

/**
 * Products. 'sizes' makes a product with a size choice (label => price).
 *
 * @return array
 */
function zh_catalog() {
	$zalabia_sizes = array(
		'Serves 6'  => 25,
		'Serves 10' => 40,
	);
	$tray_sizes    = array(
		'Medium tray' => 35,
		'Large tray'  => 50,
		'Party tray'  => 65,
	);
	return array(
		array(
			'name'  => 'Classic Zalabia',
			'cat'   => 'zalabia',
			'sizes' => $zalabia_sizes,
			'img'   => 'sugar-zalabia',
			'desc'  => 'Light, golden zalabia dusted with powdered sugar.',
			'badge' => 'Best seller',
			'art'   => 'cinn',
		),
		array(
			'name'    => 'Pistachio Zalabia',
			'cat'     => 'zalabia',
			'sizes'   => $zalabia_sizes,
			'img'     => 'pistachio-zalabia',
			'gallery' => array( 'classic-zalabia' ),
			'desc'    => 'Golden zalabia covered in pistachio.',
			'art'     => 'pista',
		),
		array(
			'name'  => 'Chocolate Zalabia',
			'cat'   => 'zalabia',
			'sizes' => $zalabia_sizes,
			'img'   => 'chocolate-zalabia',
			'desc'  => 'Golden zalabia with a rich chocolate drizzle and sprinkles.',
			'art'   => 'choc',
		),
		array(
			'name'  => 'Condensed Milk Zalabia',
			'cat'   => 'zalabia',
			'sizes' => $zalabia_sizes,
			'img'   => 'condensed-milk-zalabia',
			'desc'  => 'Golden zalabia finished with sweet condensed milk.',
			'art'   => 'cream',
		),
		array(
			'name'    => 'Kunafa Tray',
			'cat'     => 'sweet-trays',
			'tray'    => true,
			'sizes'   => array(
				'Medium tray' => 50,
				'Party tray'  => 80,
			),
			'img'     => 'kunafa-tray',
			'gallery' => array( 'kunafa-round', 'kunafa-round-side' ),
			'desc'    => 'Crispy kunafa with sweet cheese inside, finished with syrup. Made to order.',
		),
		array(
			'name'    => 'Baklava Tray',
			'cat'     => 'sweet-trays',
			'tray'    => true,
			'sizes'   => $tray_sizes,
			'img'     => 'baklava-pistachio-tray',
			'gallery' => array( 'baklava-rolls' ),
			'desc'    => 'Crispy rolled baklava filled with nuts, finished with syrup and pistachio.',
		),
		array(
			'name'    => 'Basbousa Tray',
			'cat'     => 'sweet-trays',
			'tray'    => true,
			'sizes'   => $tray_sizes,
			'img'     => 'basbousa',
			'gallery' => array( 'basbousa-2' ),
			'desc'    => 'Soft semolina cake soaked in syrup, cut into squares.',
		),
		array(
			'name'  => 'Dubai Chocolate Cheesecake',
			'cat'   => 'desserts',
			'price' => 60,
			'img'   => 'dubai-kunafa-pie',
			'desc'  => 'A whole cheesecake on a crispy kunafa base with pistachio cream and a chocolate top.',
			'badge' => 'Popular',
		),
		array(
			'name'  => 'Dubai Chocolate Zalabia Strawberry Cup',
			'cat'   => 'desserts',
			'price' => 30,
			'img'   => 'dubai-strawberry-cup',
			'desc'  => 'Four cups of fresh strawberries and zalabia layered with crispy kunafa, pistachio and chocolate.',
		),
		array(
			'name'  => 'Fruit Salad',
			'cat'   => 'desserts',
			'tray'  => true,
			'sizes' => array(
				'Small'  => 30,
				'Medium' => 45,
				'Large'  => 60,
			),
			'img'   => 'fruit-salad',
			'desc'  => 'Fresh mixed fruit in a creamy custard.',
		),
		array(
			'name'  => 'Sambosa (24 pieces)',
			'slug'  => 'sambosa',
			'cat'   => 'savory',
			'tray'  => true,
			'price' => 35,
			'img'   => 'sambosa',
			'desc'  => 'Twenty-four golden sambosa filled with beef and cheese.',
		),
		array(
			'name'  => 'Falafel Sandwich',
			'cat'   => 'savory',
			'price' => 6,
			'img'   => 'falafel-sandwich',
			'desc'  => 'Fresh falafel in a sandwich.',
		),
		array(
			'name'  => 'Falafel Tray',
			'cat'   => 'savory',
			'tray'  => true,
			'sizes' => array(
				'Small (serves 5)'  => 25,
				'Medium (serves 7)' => 35,
				'Large (serves 9)'  => 45,
			),
			'img'   => 'falafel-tray',
			'desc'  => 'A tray of fresh falafel for sharing.',
		),
		array(
			'name'  => 'Shawarma Sandwich',
			'cat'   => 'savory',
			'price' => 10,
			'img'   => 'shawarma-sandwich',
			'desc'  => 'Shawarma wrapped and ready to eat.',
		),
		array(
			'name'  => 'Shawarma Tray',
			'cat'   => 'savory',
			'tray'  => true,
			'price' => 60,
			'img'   => 'shawarma-tray',
			'desc'  => 'A shawarma tray that serves 8.',
		),
		array(
			'name'  => 'Chai',
			'cat'   => 'drinks',
			'price' => 4,
			'img'   => 'karak-chai',
			'desc'  => 'Hot chai, made fresh.',
			'art'   => 'karak',
		),
	);
}

/**
 * Attachment for a theme photo: reuse the one already in the Media Library, or add it.
 *
 * @param string $key     File name in assets/products, without .jpg.
 * @param int    $post_id Product ID.
 * @return int
 */
function zh_catalog_image( $key, $post_id ) {
	$found = get_posts(
		array(
			'post_type'      => 'attachment',
			'name'           => sanitize_title( 'zalabia-house-' . $key ),
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'post_status'    => 'inherit',
		)
	);
	if ( $found ) {
		return (int) $found[0];
	}
	return zh_seed_image( $key, $post_id );
}

/**
 * Create every product in the catalog, and the categories.
 */
function zh_catalog_build() {
	$cat_ids = array();
	$order   = 0;
	foreach ( zh_catalog_categories() as $slug => $name ) {
		$term = get_term_by( 'slug', $slug, 'product_cat' );
		if ( $term ) {
			wp_update_term( $term->term_id, 'product_cat', array( 'name' => $name ) );
			$tid = (int) $term->term_id;
		} else {
			$made = wp_insert_term( $name, 'product_cat', array( 'slug' => $slug ) );
			$tid  = is_wp_error( $made ) ? 0 : (int) $made['term_id'];
		}
		if ( $tid ) {
			update_term_meta( $tid, 'order', $order++ );
			$cat_ids[ $slug ] = $tid;
		}
	}

	$pos = 0;
	foreach ( zh_catalog() as $item ) {
		$slug = $item['slug'] ?? sanitize_title( $item['name'] );
		if ( get_page_by_path( $slug, OBJECT, 'product' ) ) {
			continue;
		}
		$sizes   = $item['sizes'] ?? array();
		$product = $sizes ? new WC_Product_Variable() : new WC_Product_Simple();
		$product->set_name( $item['name'] );
		$product->set_slug( $slug );
		$product->set_status( 'publish' );
		$product->set_short_description( $item['desc'] );
		$product->set_description( $item['desc'] . "\n\n" . 'Made fresh to order. Please order at least 24 hours ahead.' );
		$product->set_menu_order( $pos++ );
		$product->set_reviews_allowed( false );
		$cats = array( $cat_ids[ $item['cat'] ] ?? 0 );
		if ( ! empty( $item['tray'] ) && isset( $cat_ids['party-trays'] ) ) {
			$cats[] = $cat_ids['party-trays'];
		}
		$product->set_category_ids( array_values( array_filter( $cats ) ) );
		if ( ! empty( $item['badge'] ) ) {
			$product->update_meta_data( 'zh_badge', $item['badge'] );
		}
		if ( ! empty( $item['art'] ) ) {
			$product->update_meta_data( 'zh_art', $item['art'] );
		}
		if ( $sizes ) {
			$attr = new WC_Product_Attribute();
			$attr->set_name( 'Size' );
			$attr->set_options( array_keys( $sizes ) );
			$attr->set_visible( true );
			$attr->set_variation( true );
			$product->set_attributes( array( $attr ) );
			$product->set_default_attributes( array( 'size' => array_keys( $sizes )[0] ) );
		} else {
			$product->set_regular_price( (string) $item['price'] );
		}
		$pid = $product->save();

		foreach ( $sizes as $label => $price ) {
			$variation = new WC_Product_Variation();
			$variation->set_parent_id( $pid );
			$variation->set_attributes( array( 'size' => $label ) );
			$variation->set_regular_price( (string) $price );
			$variation->set_status( 'publish' );
			$variation->save();
		}
		if ( $sizes ) {
			WC_Product_Variable::sync( $pid );
		}

		$product = wc_get_product( $pid );
		$main    = zh_catalog_image( $item['img'], $pid );
		if ( $main ) {
			$product->set_image_id( $main );
		}
		$gallery = array();
		foreach ( $item['gallery'] ?? array() as $more ) {
			$gid = zh_catalog_image( $more, $pid );
			if ( $gid ) {
				$gallery[] = $gid;
			}
		}
		$product->set_gallery_image_ids( $gallery );
		$product->save();
	}
}

/**
 * One-time update to the client's real menu: removes the first sample products and
 * categories, adds the new list, and switches the site to the client's phone number.
 */
function zh_catalog_update() {
	$version = '2';
	if ( ! zh_has_shop() || ! current_user_can( 'manage_woocommerce' ) || get_option( 'zh_catalog_version' ) === $version ) {
		return;
	}
	update_option( 'zh_catalog_version', $version, false );
	if ( function_exists( 'set_time_limit' ) ) {
		set_time_limit( 300 ); // phpcs:ignore Squiz.PHP.DiscouragedFunctions.Discouraged
	}

	// Remove the sample products (their photos stay in the Media Library and are reused).
	foreach ( wc_get_products( array( 'limit' => -1, 'status' => array( 'publish', 'draft', 'private' ) ) ) as $old ) {
		$old->delete( true );
	}
	foreach ( array( 'kunafa', 'baklava-sweets', 'dubai-specials' ) as $gone ) {
		$term = get_term_by( 'slug', $gone, 'product_cat' );
		if ( $term ) {
			wp_delete_term( $term->term_id, 'product_cat' );
		}
	}

	zh_catalog_build();

	// The client's phone number for WhatsApp orders.
	set_theme_mod( 'zh_whatsapp', '14433336483' );
	set_theme_mod( 'zh_whatsapp_display', '(443) 333-6483' );
	// Party tray planner: zalabia boxes by number of guests.
	set_theme_mod( 'zh_trays', zh_defaults()['trays'] );

	// Refresh the Terms and Privacy pages so they show the new contact number.
	delete_option( 'zh_pages_seeded' );
}
add_action( 'admin_init', 'zh_catalog_update', 5 );
