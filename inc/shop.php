<?php
/**
 * WooCommerce: theme support, page wrappers, WhatsApp ordering, cart in the header,
 * the home page menu built from products, and a one-time store setup.
 *
 * @package zalabia-house
 */

defined( 'ABSPATH' ) || exit;

/**
 * True when WooCommerce is active.
 *
 * @return bool
 */
function zh_has_shop() {
	return class_exists( 'WooCommerce' );
}

/**
 * Theme support.
 */
function zh_shop_support() {
	add_theme_support(
		'woocommerce',
		array(
			'thumbnail_image_width' => 600,
			'single_image_width'    => 900,
			'product_grid'          => array(
				'default_columns' => 3,
				'min_columns'     => 2,
				'max_columns'     => 4,
			),
		)
	);
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
}
add_action( 'after_setup_theme', 'zh_shop_support' );

/**
 * Our own page wrapper around WooCommerce pages.
 */
function zh_shop_wrappers() {
	remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
	remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
	remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
	add_action( 'woocommerce_before_main_content', 'zh_shop_wrap_open', 10 );
	add_action( 'woocommerce_after_main_content', 'zh_shop_wrap_close', 10 );
	// Reviews and the "related products" heading are not used on this small menu.
	add_filter( 'woocommerce_product_tabs', 'zh_product_tabs', 98 );
}
add_action( 'init', 'zh_shop_wrappers' );

/**
 * Wrapper start.
 */
function zh_shop_wrap_open() {
	echo '<main class="page-wrap shop-wrap">';
}

/**
 * Wrapper end.
 */
function zh_shop_wrap_close() {
	echo '</main>';
}

/**
 * Keep only the description tab.
 *
 * @param array $tabs Tabs.
 * @return array
 */
function zh_product_tabs( $tabs ) {
	unset( $tabs['reviews'], $tabs['additional_information'] );
	return $tabs;
}

/**
 * Cart and checkout pages are wider than text pages.
 *
 * @param array $classes Body classes.
 * @return array
 */
function zh_shop_body_class( $classes ) {
	if ( zh_has_shop() && ( is_woocommerce() || is_cart() || is_checkout() || is_account_page() ) ) {
		$classes[] = 'zh-shop';
	}
	return $classes;
}
add_filter( 'body_class', 'zh_shop_body_class' );

/**
 * "Order on WhatsApp" under the add to cart button.
 */
function zh_product_whatsapp() {
	global $product;
	if ( ! $product instanceof WC_Product ) {
		return;
	}
	$text = sprintf(
		/* translators: 1: product name, 2: price */
		__( "Hi Zalabia House, I'd like to order: %1\$s (%2\$s).", 'zalabia-house' ),
		$product->get_name(),
		html_entity_decode( wp_strip_all_tags( wc_price( (float) $product->get_price() ) ) )
	);
	printf(
		'<a class="btn b-wa wa-product" href="%s" target="_blank" rel="noopener"><svg width="20" height="20" aria-hidden="true"><use href="#wa"/></svg>%s</a><p class="wa-note">%s</p>',
		esc_url( 'https://wa.me/' . zh_wa_number() . '?text=' . rawurlencode( $text ) ),
		esc_html__( 'Order on WhatsApp', 'zalabia-house' ),
		esc_html__( 'Add to cart and pay at pickup or on delivery, or send your order to us on WhatsApp.', 'zalabia-house' )
	);
}
add_action( 'woocommerce_single_product_summary', 'zh_product_whatsapp', 35 );

/**
 * Short intro and category chips above the product grid.
 */
function zh_shop_intro() {
	if ( ! is_shop() && ! is_product_category() ) {
		return;
	}
	echo '<p class="shop-intro">' . esc_html__( 'Fresh zalabia, kunafa, baklava and more. Order for pickup or local delivery, and pay when you get it.', 'zalabia-house' ) . '</p>';
	$current = is_product_category() ? get_queried_object_id() : 0;
	echo '<nav class="shop-cats" aria-label="' . esc_attr__( 'Product categories', 'zalabia-house' ) . '">';
	printf( '<a class="chip" href="%s" aria-pressed="%s">%s</a>', esc_url( wc_get_page_permalink( 'shop' ) ), $current ? 'false' : 'true', esc_html__( 'Everything', 'zalabia-house' ) );
	$terms = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'hide_empty' => true,
			'orderby'    => 'meta_value_num',
			'meta_key'   => 'order', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
		)
	);
	if ( ! is_wp_error( $terms ) ) {
		foreach ( $terms as $t ) {
			printf( '<a class="chip" href="%s" aria-pressed="%s">%s</a>', esc_url( get_term_link( $t ) ), $current === $t->term_id ? 'true' : 'false', esc_html( $t->name ) );
		}
	}
	echo '</nav>';
}
add_action( 'woocommerce_archive_description', 'zh_shop_intro', 20 );

// Shop page title.
add_filter(
	'woocommerce_page_title',
	function ( $title ) {
		return is_shop() ? __( 'Order online', 'zalabia-house' ) : $title;
	}
);

// Coupons are not used.
add_filter( 'woocommerce_coupons_enabled', '__return_false' );

/**
 * Cart link with item count for the header.
 *
 * @return string
 */
function zh_cart_link() {
	if ( ! zh_has_shop() || ! function_exists( 'WC' ) || null === WC()->cart ) {
		return '';
	}
	$count = WC()->cart->get_cart_contents_count();
	return sprintf(
		'<a class="cart-link" href="%1$s" aria-label="%2$s"><svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path d="M6 7h12l-1 13H7L6 7zm3 0a3 3 0 0 1 6 0" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg><span class="cart-count%3$s">%4$d</span></a>',
		esc_url( wc_get_cart_url() ),
		/* translators: %d: number of items */
		esc_attr( sprintf( _n( 'Cart, %d item', 'Cart, %d items', $count, 'zalabia-house' ), $count ) ),
		$count ? '' : ' empty',
		(int) $count
	);
}

/**
 * Keep the header count fresh after "Add to cart".
 *
 * @param array $fragments Fragments.
 * @return array
 */
function zh_cart_fragment( $fragments ) {
	$fragments['a.cart-link'] = zh_cart_link();
	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'zh_cart_fragment' );

/**
 * Pair builder drawing for a product, so the home page pairing still works.
 *
 * @param WC_Product $product Product.
 * @param string     $cat     Category slug.
 * @return string
 */
function zh_product_art( $product, $cat ) {
	$set = (string) $product->get_meta( 'zh_art' );
	if ( $set && array_key_exists( $set, zh_menu_arts() ) ) {
		return $set;
	}
	if ( ! in_array( $cat, array( 'zalabia', 'drinks' ), true ) ) {
		return ''; // Only zalabia and drinks take part in the pair builder.
	}
	$slug = $product->get_slug();
	$map  = array(
		'chocolate' => 'choc',
		'pistachio' => 'pista',
		'sugar'     => 'cinn',
		'karak'     => 'karak',
		'chai'      => 'karak',
		'latte'     => 'latte',
		'arabic'    => 'arabic',
		'mint'      => 'mint',
	);
	foreach ( $map as $needle => $art ) {
		if ( false !== strpos( $slug, $needle ) ) {
			return $art;
		}
	}
	if ( 'zalabia' === $cat ) {
		return 'syrup';
	}
	return 'drinks' === $cat ? 'karak' : '';
}

/**
 * Product categories for the home page menu tabs, in menu order.
 *
 * @return array slug => name
 */
function zh_shop_categories() {
	$terms = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'hide_empty' => true,
			'orderby'    => 'meta_value_num',
			'meta_key'   => 'order', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
		)
	);
	$out = array();
	if ( ! is_wp_error( $terms ) ) {
		foreach ( $terms as $t ) {
			if ( 'party-trays' !== $t->slug ) {
				$out[ $t->slug ] = $t->name;
			}
		}
	}
	return $out;
}

/**
 * Home page menu from WooCommerce products.
 *
 * @return array
 */
function zh_shop_menu_data() {
	$cats     = zh_shop_categories();
	$products = wc_get_products(
		array(
			'status'  => 'publish',
			'limit'   => 100,
			'orderby' => array(
				'menu_order' => 'ASC',
				'title'      => 'ASC',
			),
			'visibility' => 'catalog',
		)
	);
	$out = array();
	foreach ( $products as $product ) {
		$slugs = wp_get_post_terms( $product->get_id(), 'product_cat', array( 'fields' => 'slugs' ) );
		$cat   = '';
		foreach ( (array) $slugs as $s ) {
			if ( isset( $cats[ $s ] ) ) {
				$cat = $s;
				break;
			}
		}
		$img   = wp_get_attachment_image_url( $product->get_image_id(), 'woocommerce_single' );
		$badge = (string) $product->get_meta( 'zh_badge' );
		if ( '' === $badge && in_array( 'party-trays', (array) $slugs, true ) ) {
			$badge = __( 'Party tray', 'zalabia-house' );
		}
		$out[] = array(
			'id'  => 'p' . $product->get_id(),
			'n'   => wp_strip_all_tags( $product->get_name() ),
			'd'   => wp_strip_all_tags( $product->get_short_description() ),
			'p'   => (float) $product->get_price(),
			'c'   => $cat,
			'a'   => zh_product_art( $product, $cat ),
			't'   => wp_strip_all_tags( $badge ),
			'img' => $img ? esc_url_raw( $img ) : '',
			'url' => esc_url_raw( get_permalink( $product->get_id() ) ),
		);
	}
	return $out;
}

/* ---------------------------------------------------------------------------
 * One-time store setup: categories, products with photos, pickup and delivery,
 * pay at pickup. Runs once in wp-admin after WooCommerce is activated.
 * ------------------------------------------------------------------------ */

/**
 * Products to create. Prices are placeholders until the client confirms them.
 *
 * @return array
 */
function zh_seed_products() {
	return array(
		array( 'Classic Zalabia', 'zalabia', 8, 'classic-zalabia', 'Golden dough balls fried to order, soaked in warm syrup and topped with crushed pistachio.', 'Best seller', array() ),
		array( 'Chocolate Sprinkle Zalabia', 'zalabia', 9, 'chocolate-zalabia', 'Fresh zalabia with a rich chocolate drizzle and rainbow sprinkles.', '', array() ),
		array( 'Pistachio Cream Zalabia', 'zalabia', 10, 'pistachio-zalabia', 'Fresh zalabia covered in smooth pistachio cream.', 'New', array() ),
		array( 'Powdered Sugar Zalabia', 'zalabia', 7, 'sugar-zalabia', 'Light and fluffy zalabia dusted with powdered sugar.', '', array() ),
		array( 'Kunafa Slice', 'kunafa', 7, 'kunafa-slice', 'A boxed slice of crispy kunafa with sweet cheese, syrup and pistachio.', '', array() ),
		array( 'Kunafa Round', 'kunafa', 45, 'kunafa-round', 'A whole round kunafa, golden on top with melted sweet cheese inside. Serves 8 to 10.', '', array( 'kunafa-round-side' ) ),
		array( 'Kunafa Party Tray', 'kunafa', 85, 'kunafa-tray', 'A full tray of kunafa for Eid, weddings and office events. Syrup comes on the side. Serves 20 to 25.', '', array(), true ),
		array( 'Baklava Rolls', 'baklava-sweets', 15, 'baklava-rolls', 'Crispy rolled baklava filled with nuts and finished with syrup. One dozen.', '', array() ),
		array( 'Pistachio Baklava Tray', 'baklava-sweets', 90, 'baklava-pistachio-tray', 'A full tray of rolled baklava topped with pistachio. Serves 30 to 40.', '', array(), true ),
		array( 'Basbousa', 'baklava-sweets', 12, 'basbousa', 'Soft semolina cake soaked in syrup. Six pieces.', '', array( 'basbousa-2' ) ),
		array( 'Dubai Chocolate Strawberry Cup', 'dubai-specials', 12, 'dubai-strawberry-cup', 'Fresh strawberries layered with crispy kunafa, pistachio cream and chocolate.', 'Popular', array() ),
		array( 'Dubai Chocolate Kunafa Pie', 'dubai-specials', 9, 'dubai-kunafa-pie', 'A slice of crispy kunafa crust, pistachio cream and a chocolate top.', '', array() ),
		array( 'Fruit Salad', 'dubai-specials', 8, 'fruit-salad', 'Fresh mixed fruit in a creamy custard.', '', array() ),
		array( 'Sambosa', 'savory', 10, 'sambosa', 'Golden pastry turnovers with a savory filling. Six pieces.', '', array() ),
		array( 'Karak Chai', 'drinks', 4, 'karak-chai', 'Strong milk tea cooked with spices, served hot.', '', array() ),
	);
}

/**
 * Product categories to create, in menu order.
 *
 * @return array slug => name
 */
function zh_seed_categories() {
	return array(
		'zalabia'        => 'Zalabia',
		'kunafa'         => 'Kunafa',
		'baklava-sweets' => 'Baklava and sweets',
		'dubai-specials' => 'Dubai specials',
		'savory'         => 'Savory',
		'drinks'         => 'Drinks',
		'party-trays'    => 'Party trays',
	);
}

/**
 * Add a theme photo to the Media Library.
 *
 * @param string $key     File name without extension in assets/products.
 * @param int    $post_id Product ID.
 * @return int Attachment ID or 0.
 */
function zh_seed_image( $key, $post_id ) {
	$file = ZH_DIR . '/assets/products/' . $key . '.jpg';
	if ( ! file_exists( $file ) ) {
		return 0;
	}
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$tmp = wp_tempnam( $key . '.jpg' );
	copy( $file, $tmp );
	$id = media_handle_sideload(
		array(
			'name'     => 'zalabia-house-' . $key . '.jpg',
			'tmp_name' => $tmp,
		),
		$post_id
	);
	if ( is_wp_error( $id ) ) {
		wp_delete_file( $tmp );
		return 0;
	}
	return (int) $id;
}

/**
 * Create categories and products once.
 */
function zh_seed_shop() {
	if ( ! zh_has_shop() || ! current_user_can( 'manage_woocommerce' ) || get_option( 'zh_shop_seeded' ) ) {
		return;
	}
	update_option( 'zh_shop_seeded', 'running', false );
	if ( function_exists( 'set_time_limit' ) ) {
		set_time_limit( 300 ); // phpcs:ignore Squiz.PHP.DiscouragedFunctions.Discouraged
	}

	$cat_ids = array();
	$order   = 0;
	foreach ( zh_seed_categories() as $slug => $name ) {
		$term = get_term_by( 'slug', $slug, 'product_cat' );
		if ( ! $term ) {
			$made = wp_insert_term( $name, 'product_cat', array( 'slug' => $slug ) );
			$tid  = is_wp_error( $made ) ? 0 : (int) $made['term_id'];
		} else {
			$tid = (int) $term->term_id;
		}
		if ( $tid ) {
			update_term_meta( $tid, 'order', $order++ );
			$cat_ids[ $slug ] = $tid;
		}
	}

	$pos = 0;
	foreach ( zh_seed_products() as $row ) {
		list( $name, $cat, $price, $img, $desc, $badge, $extra ) = $row;
		$tray = ! empty( $row[7] );
		if ( get_page_by_path( sanitize_title( $name ), OBJECT, 'product' ) ) {
			continue;
		}
		$product = new WC_Product_Simple();
		$product->set_name( $name );
		$product->set_status( 'publish' );
		$product->set_regular_price( (string) $price );
		$product->set_short_description( $desc );
		$product->set_description( $desc . "\n\n" . __( 'Made fresh to order. Order a day ahead for trays and large orders.', 'zalabia-house' ) );
		$product->set_menu_order( $pos++ );
		$product->set_reviews_allowed( false );
		$cats = array( $cat_ids[ $cat ] ?? 0 );
		if ( $tray && isset( $cat_ids['party-trays'] ) ) {
			$cats[] = $cat_ids['party-trays'];
		}
		$product->set_category_ids( array_filter( $cats ) );
		if ( $badge ) {
			$product->update_meta_data( 'zh_badge', $badge );
		}
		$pid = $product->save();
		$main = zh_seed_image( $img, $pid );
		if ( $main ) {
			$product->set_image_id( $main );
		}
		$gallery = array();
		foreach ( $extra as $more ) {
			$gid = zh_seed_image( $more, $pid );
			if ( $gid ) {
				$gallery[] = $gid;
			}
		}
		if ( $gallery ) {
			$product->set_gallery_image_ids( $gallery );
		}
		$product->save();
	}

	zh_seed_store_settings();
	update_option( 'zh_shop_seeded', gmdate( 'c' ), false );
}
add_action( 'admin_init', 'zh_seed_shop' );

/**
 * Store settings: USD, Maryland, pickup and local delivery, pay at pickup or on delivery,
 * classic cart and checkout pages, store open (not "coming soon").
 */
function zh_seed_store_settings() {
	update_option( 'woocommerce_currency', 'USD' );
	update_option( 'woocommerce_default_country', 'US:MD' );
	update_option( 'woocommerce_specific_allowed_countries', array( 'US' ) );
	update_option( 'woocommerce_allowed_countries', 'specific' );
	update_option( 'woocommerce_ship_to_countries', '' );
	update_option( 'woocommerce_calc_taxes', 'no' );
	update_option( 'woocommerce_enable_reviews', 'no' );
	update_option( 'woocommerce_coming_soon', 'no' );
	update_option( 'woocommerce_store_pages_only', 'no' );
	update_option( 'woocommerce_enable_guest_checkout', 'yes' );
	update_option( 'woocommerce_enable_checkout_login_reminder', 'no' );
	update_option( 'woocommerce_onboarding_profile', array( 'skipped' => true ) );
	update_option( 'woocommerce_task_list_hidden', 'yes' );
	update_option( 'woocommerce_feature_order_attribution_enabled', 'no' );
	update_option( 'woocommerce_shop_page_display', '' );

	// Pay at pickup or on delivery.
	update_option(
		'woocommerce_cod_settings',
		array(
			'enabled'            => 'yes',
			'title'              => 'Pay at pickup or on delivery',
			'description'        => 'Pay with cash or card when you pick up your order or when it is delivered.',
			'instructions'       => 'We will message you on WhatsApp to confirm your pickup or delivery time.',
			'enable_for_methods' => array(),
			'enable_for_virtual' => 'yes',
		)
	);

	// Pickup and local delivery for the whole United States zone (narrow it to the delivery area later).
	if ( class_exists( 'WC_Shipping_Zones' ) && ! get_option( 'zh_zone_made' ) ) {
		$zone = new WC_Shipping_Zone();
		$zone->set_zone_name( 'Local area' );
		$zone->add_location( 'US', 'country' );
		$zone->save();
		$pickup_id = $zone->add_shipping_method( 'local_pickup' );
		$flat_id   = $zone->add_shipping_method( 'flat_rate' );
		update_option(
			'woocommerce_local_pickup_' . $pickup_id . '_settings',
			array(
				'title'      => 'Pickup (free)',
				'tax_status' => 'none',
				'cost'       => '',
			)
		);
		update_option(
			'woocommerce_flat_rate_' . $flat_id . '_settings',
			array(
				'title'      => 'Local delivery',
				'tax_status' => 'none',
				'cost'       => '5',
			)
		);
		update_option( 'zh_zone_made', 1 );
	}

	// Classic cart and checkout: they follow the theme design and support pickup.
	$pages = array(
		'woocommerce_cart_page_id'     => '[woocommerce_cart]',
		'woocommerce_checkout_page_id' => '[woocommerce_checkout]',
	);
	foreach ( $pages as $opt => $code ) {
		$pid = (int) get_option( $opt );
		if ( $pid ) {
			wp_update_post(
				array(
					'ID'           => $pid,
					'post_content' => '<!-- wp:shortcode -->' . $code . '<!-- /wp:shortcode -->',
				)
			);
		}
	}
}

/**
 * Admin shortcut: run the setup again (Tools menu link) if something was skipped.
 */
function zh_reseed_link() {
	if ( zh_has_shop() && current_user_can( 'manage_woocommerce' ) && isset( $_GET['zh_reseed'] ) && check_admin_referer( 'zh_reseed' ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		delete_option( 'zh_shop_seeded' );
	}
}
add_action( 'admin_init', 'zh_reseed_link', 1 );
