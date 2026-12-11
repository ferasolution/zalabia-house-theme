<?php
/**
 * Multi-page site: shared sections, the inner pages built from them, and links between them.
 *
 * @package zalabia-house
 */

defined( 'ABSPATH' ) || exit;

/**
 * Inner pages made from home page sections.
 * slug => title, intro shown under the title, banner photo, sections in order.
 *
 * @return array
 */
function zh_section_pages() {
	return apply_filters(
		'zh_section_pages',
		array(
			'menu'        => array(
				'title'    => 'Our menu',
				'intro'    => 'Fresh zalabia, kunafa, baklava and more. Tap any dish to order it online for pickup or local delivery.',
				'image'    => 'real-chocolate-zalabia',
				'sections' => array( 'menu', 'pair', 'cta' ),
			),
			'about'       => array(
				'title'    => 'Our story',
				'intro'    => 'Small batches, fried to order and made for sharing. This is how Zalabia House makes every box.',
				'image'    => 'real-classic-zalabia',
				'sections' => array( 'signature', 'why', 'process', 'cta' ),
			),
			'gallery'     => array(
				'title'    => 'Gallery',
				'intro'    => 'From our kitchen, our stall and the tables of the people we cook for.',
				'image'    => 'real-event-table',
				'sections' => array( 'gallery', 'insta', 'cta' ),
			),
			'party-trays' => array(
				'title'    => 'Party trays',
				'intro'    => 'Kunafa, baklava and zalabia trays for Eid, weddings, birthdays and office days. Order at least 24 hours ahead.',
				'image'    => 'real-kunafa-tray',
				'sections' => array( 'trays', 'order', 'cta' ),
			),
			'contact'     => array(
				'title'    => 'Contact',
				'intro'    => 'Order ahead on WhatsApp, follow us on Instagram, or come and find us at our next event.',
				'image'    => 'real-karak-chai',
				'sections' => array( 'visit', 'cta' ),
			),
		)
	);
}

/**
 * Is this one of the section pages?
 *
 * @return string Slug, or '' when not.
 */
function zh_section_page() {
	if ( ! is_page() ) {
		return '';
	}
	$slug = (string) get_post_field( 'post_name', get_queried_object_id() );
	return isset( zh_section_pages()[ $slug ] ) ? $slug : '';
}

/**
 * URL of an inner page, falling back to the home page section.
 *
 * @param string $slug   Page slug.
 * @param string $anchor Optional anchor on that page.
 * @return string
 */
function zh_link( $slug, $anchor = '' ) {
	static $cache = array();
	if ( ! isset( $cache[ $slug ] ) ) {
		$page           = get_page_by_path( $slug );
		$cache[ $slug ] = ( $page && 'publish' === $page->post_status ) ? get_permalink( $page ) : '';
	}
	if ( $cache[ $slug ] ) {
		return $cache[ $slug ] . ( $anchor ? '#' . $anchor : '' );
	}
	$fallback = array(
		'menu'        => 'menu',
		'about'       => 'signature',
		'gallery'     => 'gallery',
		'party-trays' => 'order',
		'contact'     => 'visit',
	);
	return home_url( '/' ) . '#' . ( $anchor ? $anchor : ( $fallback[ $slug ] ?? '' ) );
}

/**
 * Values the section templates share.
 *
 * @return array
 */
function zh_section_vars() {
	static $vars = null;
	if ( null === $vars ) {
		$vars = array(
			'zh_media'      => ZH_URI . '/assets/media/',
			'zh_video'      => zh_opt( 'hero_video' ),
			'zh_poster'     => zh_opt( 'hero_poster' ),
			'zh_wa_display' => zh_opt( 'whatsapp_display' ),
			'zh_ig_handle'  => zh_ig_handle(),
			'zh_address'    => zh_opt( 'address' ),
			'zh_map'        => zh_opt( 'map_url' ),
			'zh_disc'       => max( 0, min( 50, (int) zh_opt( 'pair_discount' ) ) ),
		);
	}
	return $vars;
}

/**
 * Print one section.
 *
 * @param string $name Section name (template-parts/section-{name}.php).
 */
function zh_section( $name ) {
	get_template_part( 'template-parts/section', $name );
}

/**
 * Products for a card row: by category slug, or the first few on the menu.
 *
 * @param string $cat   Category slug or ''.
 * @param int    $limit How many.
 * @return WC_Product[]
 */
function zh_card_products( $cat = '', $limit = 6 ) {
	if ( ! zh_has_shop() ) {
		return array();
	}
	$args = array(
		'status'     => 'publish',
		'limit'      => $limit,
		'visibility' => 'catalog',
		'orderby'    => array(
			'menu_order' => 'ASC',
			'title'      => 'ASC',
		),
	);
	if ( $cat ) {
		$args['category'] = array( $cat );
	}
	return wc_get_products( $args );
}

/**
 * Product card used on the home page and the party trays page.
 *
 * @param WC_Product $product Product.
 */
function zh_product_card( $product ) {
	$url   = get_permalink( $product->get_id() );
	$img   = wp_get_attachment_image( $product->get_image_id(), 'woocommerce_thumbnail', false, array( 'loading' => 'lazy', 'alt' => $product->get_name() ) );
	$badge = (string) $product->get_meta( 'zh_badge' );
	?>
	<article class="pcard rv">
		<a class="pimg" href="<?php echo esc_url( $url ); ?>"><?php echo $img; // phpcs:ignore WordPress.Security.EscapeOutput -- core image markup. ?><?php if ( $badge ) : ?><span class="tagp"><?php echo esc_html( $badge ); ?></span><?php endif; ?></a>
		<div class="pbody">
			<h3><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $product->get_name() ); ?></a></h3>
			<p><?php echo esc_html( wp_strip_all_tags( $product->get_short_description() ) ); ?></p>
			<div class="prow">
				<span class="price"><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
				<?php if ( $product->is_type( 'variable' ) ) : ?>
					<a class="btn b-copper" href="<?php echo esc_url( $url ); ?>"><?php esc_html_e( 'Choose size', 'zalabia-house' ); ?></a>
				<?php elseif ( $product->is_purchasable() && $product->is_in_stock() ) : ?>
					<a class="btn b-copper add_to_cart_button ajax_add_to_cart" href="<?php echo esc_url( $product->add_to_cart_url() ); ?>" data-product_id="<?php echo esc_attr( $product->get_id() ); ?>" data-quantity="1" rel="nofollow" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: product */ __( 'Add %s to your cart', 'zalabia-house' ), $product->get_name() ) ); ?>"><?php esc_html_e( 'Add to cart', 'zalabia-house' ); ?></a>
				<?php endif; ?>
			</div>
		</div>
	</article>
	<?php
}

/**
 * Body class for section pages (they use the home page scripts and effects).
 *
 * @param array $classes Classes.
 * @return array
 */
function zh_section_body_class( $classes ) {
	if ( zh_section_page() ) {
		$classes   = array_diff( $classes, array( 'zh-inner' ) );
		$classes[] = 'zh-page';
	}
	return $classes;
}
add_filter( 'body_class', 'zh_section_body_class', 20 );

/**
 * Search result description for section pages.
 *
 * @param string $html Head HTML.
 * @return string
 */
function zh_section_head( $html ) {
	$slug = zh_section_page();
	if ( ! $slug ) {
		return $html;
	}
	$desc = esc_attr( zh_section_pages()[ $slug ]['intro'] );
	$html = preg_replace( '#<meta name="description" content="[^"]*"\s*/?>\s*#', '', $html );
	$html = preg_replace( '#(</title>)#', '$1' . "\n" . '<meta name="description" content="' . $desc . '">', $html, 1 );
	$html = preg_replace( '#<meta (property|name)="(og:description|twitter:description)" content="[^"]*"#', '<meta $1="$2" content="' . $desc . '"', $html );
	return $html;
}

/**
 * Buffer the head of section pages.
 */
function zh_section_head_start() {
	if ( zh_section_page() ) {
		ob_start( 'zh_section_head' );
	}
}
add_action( 'wp_head', 'zh_section_head_start', -1000 );

/**
 * End of section page head buffer.
 */
function zh_section_head_end() {
	if ( zh_section_page() && ob_get_level() > 0 ) {
		ob_end_flush();
	}
}
add_action( 'wp_head', 'zh_section_head_end', 99999 );

/* ---------------------------------------------------------------------------
 * One-time page setup: the section pages and the two legal pages.
 * ------------------------------------------------------------------------ */

/**
 * Create the pages once (and again when the page list grows).
 */
function zh_seed_pages() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$version = '3';
	if ( get_option( 'zh_pages_seeded' ) === $version ) {
		return;
	}
	update_option( 'zh_pages_seeded', $version, false );

	foreach ( zh_section_pages() as $slug => $page ) {
		if ( ! get_page_by_path( $slug ) ) {
			wp_insert_post(
				array(
					'post_type'    => 'page',
					'post_status'  => 'publish',
					'post_title'   => $page['title'],
					'post_name'    => $slug,
					'post_content' => '',
				)
			);
		}
	}

	require_once ZH_DIR . '/inc/legal.php';

	// Privacy Policy: reuse the page WordPress created, publish it with our text.
	$privacy_id = (int) get_option( 'wp_page_for_privacy_policy' );
	$privacy    = $privacy_id ? get_post( $privacy_id ) : null;
	$args       = array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => 'Privacy Policy',
		'post_name'    => 'privacy-policy',
		'post_content' => zh_privacy_text(),
	);
	if ( $privacy ) {
		$args['ID'] = $privacy_id;
		wp_update_post( $args );
	} else {
		$privacy_id = wp_insert_post( $args );
		update_option( 'wp_page_for_privacy_policy', $privacy_id );
	}

	$terms      = get_page_by_path( 'terms-of-service' );
	$terms_args = array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => 'Terms of Service',
		'post_name'    => 'terms-of-service',
		'post_content' => zh_terms_text(),
	);
	if ( $terms ) {
		$terms_args['ID'] = $terms->ID;
		$terms_id         = wp_update_post( $terms_args );
	} else {
		$terms_id = wp_insert_post( $terms_args );
	}
	if ( $terms_id && zh_has_shop() ) {
		update_option( 'woocommerce_terms_page_id', (int) $terms_id );
	}
}
add_action( 'admin_init', 'zh_seed_pages' );

/**
 * Lowest party tray price, for the "from" labels.
 *
 * @return string Price text like "$25", or a fallback.
 */
function zh_tray_from() {
	$min = 0;
	foreach ( zh_card_products( 'party-trays', 20 ) as $p ) {
		$v = (float) ( $p->is_type( 'variable' ) ? $p->get_variation_price( 'min' ) : $p->get_price() );
		if ( $v > 0 && ( ! $min || $v < $min ) ) {
			$min = $v;
		}
	}
	if ( ! $min ) {
		foreach ( zh_trays() as $t ) {
			if ( $t['p'] > 0 && ( ! $min || $t['p'] < $min ) ) {
				$min = $t['p'];
			}
		}
	}
	return '$' . rtrim( rtrim( number_format( $min, 2, '.', '' ), '0' ), '.' );
}
