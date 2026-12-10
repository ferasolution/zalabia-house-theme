<?php
/**
 * Search engine extras: business structured data, social share image, clean head.
 *
 * Titles, meta descriptions and sitemaps are left to the SEO plugin (SiteSEO).
 *
 * @package zalabia-house
 */

defined( 'ABSPATH' ) || exit;

/**
 * Share image used for links on WhatsApp, Facebook, Instagram and X.
 *
 * @return string
 */
function zh_share_image() {
	return ZH_URI . '/assets/media/og-image.jpg?v=' . zh_media_ver();
}

/**
 * Opening hours in schema.org form, grouped by identical times.
 *
 * @return array
 */
function zh_schema_hours() {
	$names  = array( 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday' );
	$fmt    = function ( $h ) {
		$h   = fmod( (float) $h, 24 );
		$min = (int) round( ( $h - floor( $h ) ) * 60 );
		return sprintf( '%02d:%02d', (int) floor( $h ), $min );
	};
	$groups = array();
	foreach ( zh_hours() as $d => $pair ) {
		list( $open, $close ) = $pair;
		if ( $open === $close ) {
			continue; // Closed that day.
		}
		$key = $fmt( $open ) . '-' . ( $close >= 24 ? ( $close > 24 ? $fmt( $close ) : '23:59' ) : $fmt( $close ) );
		$groups[ $key ][] = $names[ $d ];
	}
	$out = array();
	foreach ( $groups as $key => $days ) {
		list( $o, $c ) = explode( '-', $key );
		$out[] = array(
			'@type'     => 'OpeningHoursSpecification',
			'dayOfWeek' => $days,
			'opens'     => $o,
			'closes'    => $c,
		);
	}
	return $out;
}

/**
 * The menu as schema.org Menu sections, so search engines can read dishes and prices.
 *
 * @return array
 */
function zh_schema_menu() {
	$cats     = zh_menu_categories();
	$sections = array();
	foreach ( zh_menu_data() as $item ) {
		$entry = array(
			'@type' => 'MenuItem',
			'name'  => $item['n'],
		);
		if ( '' !== $item['d'] ) {
			$entry['description'] = $item['d'];
		}
		if ( $item['p'] > 0 ) {
			$entry['offers'] = array(
				'@type'         => 'Offer',
				'price'         => number_format( $item['p'], 2, '.', '' ),
				'priceCurrency' => 'USD',
			);
		}
		$sections[ $item['c'] ]['items'][] = $entry;
	}
	$out = array();
	foreach ( $sections as $cat => $data ) {
		$label = $cats[ $cat ] ?? ucfirst( $cat );
		$out[] = array(
			'@type'           => 'MenuSection',
			'name'            => wp_strip_all_tags( is_array( $label ) ? reset( $label ) : $label ),
			'hasMenuItem'     => $data['items'],
		);
	}
	return $out;
}

/**
 * Café structured data on the front page (Google business details, hours, menu).
 */
function zh_schema() {
	if ( ! is_front_page() ) {
		return;
	}
	$home = home_url( '/' );
	$data = array(
		'@context'                  => 'https://schema.org',
		'@type'                     => array( 'CafeOrCoffeeShop', 'Bakery' ),
		'@id'                       => $home . '#business',
		'name'                      => 'Zalabia House Tea & Coffee',
		'alternateName'             => 'Zalabia House',
		'slogan'                    => 'No regrets, just dessert.',
		'description'               => 'Fresh zalabia fried to order, Arabic coffee, lattes and karak tea. Order on WhatsApp, with party trays for Eid, weddings and office events.',
		'url'                       => $home,
		'image'                     => zh_share_image(),
		'logo'                      => ZH_URI . '/assets/media/favicon.svg',
		'servesCuisine'             => array( 'Middle Eastern', 'Desserts', 'Coffee', 'Tea' ),
		'priceRange'                => '$',
		'currenciesAccepted'        => 'USD',
		'acceptsReservations'       => false,
		'sameAs'                    => array_values( array_filter( array( esc_url_raw( zh_opt( 'instagram' ) ) ) ) ),
		'openingHoursSpecification' => zh_schema_hours(),
	);
	$phone = zh_wa_number();
	if ( $phone && 0 !== strpos( $phone, '1555' ) ) { // 555 numbers are the demo placeholder.
		$data['telephone'] = '+' . $phone;
	}
	$address = trim( (string) zh_opt( 'address' ) );
	if ( '' !== $address ) {
		$data['address'] = array(
			'@type'         => 'PostalAddress',
			'streetAddress' => $address,
		);
	}
	$map = trim( (string) zh_opt( 'map_url' ) );
	if ( '' !== $map ) {
		$data['hasMap'] = esc_url_raw( $map );
	}
	$menu = zh_schema_menu();
	if ( $menu ) {
		$data['hasMenu'] = array(
			'@type'          => 'Menu',
			'name'           => 'Zalabia House menu',
			'url'            => $home . '#menu',
			'hasMenuSection' => $menu,
		);
	}
	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}
add_action( 'wp_head', 'zh_schema', 30 );

/**
 * Share image tags for the front page (SiteSEO prints the title and description tags).
 */
function zh_share_tags() {
	if ( ! is_front_page() ) {
		return;
	}
	$img = esc_url( zh_share_image() );
	echo '<meta property="og:image" content="' . $img . '">' . "\n";
	echo '<meta property="og:image:width" content="1200">' . "\n";
	echo '<meta property="og:image:height" content="630">' . "\n";
	echo '<meta property="og:image:alt" content="A bowl of golden zalabia from Zalabia House">' . "\n";
	echo '<meta name="twitter:image" content="' . $img . '">' . "\n";
}
add_action( 'wp_head', 'zh_share_tags', 31 );

/**
 * Search result title and description for the front page.
 *
 * @return array
 */
function zh_front_meta() {
	return apply_filters(
		'zh_front_meta',
		array(
			'title' => 'Zalabia House | Fresh Zalabia, Arabic Coffee & Karak Tea',
			'desc'  => 'Golden zalabia fried to order with warm syrup, plus Arabic coffee, lattes and karak tea. Order on WhatsApp or book a party tray for Eid and events.',
		)
	);
}

/**
 * Front page head: proper title and description (the static "Home" page would
 * otherwise be titled "Home"), and the large X share card.
 *
 * @param string $html Head HTML.
 * @return string
 */
function zh_front_head( $html ) {
	$m     = zh_front_meta();
	$title = esc_html( $m['title'] );
	$desc  = esc_attr( $m['desc'] );
	$html  = preg_replace( '#<title>.*?</title>#s', '<title>' . $title . '</title>', $html, 1 );
	$html  = preg_replace( '#<meta name="description" content="[^"]*"\s*/?>\s*#', '', $html );
	$html  = preg_replace( '#(<title>.*?</title>)#s', '$1' . "\n" . '<meta name="description" content="' . $desc . '">', $html, 1 );
	$html  = preg_replace( '#<meta (property|name)="(og:title|twitter:title)" content="[^"]*"#', '<meta $1="$2" content="' . esc_attr( $m['title'] ) . '"', $html );
	$html  = preg_replace( '#<meta (property|name)="(og:description|twitter:description)" content="[^"]*"#', '<meta $1="$2" content="' . $desc . '"', $html );
	$html  = preg_replace( '#<meta name="twitter:card" content="summary"\s*/?>#', '<meta name="twitter:card" content="summary_large_image">', $html );
	return $html;
}

/**
 * Buffer the front page head so it can be finished by zh_front_head().
 */
function zh_head_buffer_start() {
	if ( is_front_page() ) {
		ob_start( 'zh_front_head' );
	}
}
add_action( 'wp_head', 'zh_head_buffer_start', -1000 );

/**
 * End of head buffer.
 */
function zh_head_buffer_end() {
	if ( is_front_page() && ob_get_level() > 0 ) {
		ob_end_flush();
	}
}
add_action( 'wp_head', 'zh_head_buffer_end', 99999 );

/**
 * Author archives only list "admin": send them to the home page.
 */
function zh_no_author_pages() {
	if ( is_author() || ( isset( $_GET['author'] ) && ! is_admin() ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
}
add_action( 'template_redirect', 'zh_no_author_pages', 1 );

/**
 * Keep the users list and default "Uncategorized" archive out of the core sitemap.
 *
 * @param array  $provider Provider.
 * @param string $name     Name.
 * @return array|false
 */
function zh_sitemap_providers( $provider, $name ) {
	return 'users' === $name ? false : $provider;
}
add_filter( 'wp_sitemaps_add_provider', 'zh_sitemap_providers', 10, 2 );
