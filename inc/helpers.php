<?php
/**
 * Settings helpers and the data handed to the front-page script.
 *
 * @package zalabia-house
 */

defined( 'ABSPATH' ) || exit;

/**
 * Default values for every Customizer setting.
 *
 * @return array
 */
function zh_defaults() {
	$media = ZH_URI . '/assets/media/';
	$ver   = '?v=' . zh_media_ver();
	return array(
		'whatsapp'         => '14433336483',
		'whatsapp_display' => '(443) 333-6483',
		'instagram'        => 'https://www.instagram.com/zalabia.house',
		'hero_video'       => $media . 'hero.mp4' . $ver,
		'hero_poster'      => $media . 'hero-poster.webp' . $ver,
		'pair_discount'    => 10,
		'hours_0'          => '12-22',
		'hours_1'          => '14-22',
		'hours_2'          => '14-22',
		'hours_3'          => '14-22',
		'hours_4'          => '14-22',
		'hours_5'          => '14-24',
		'hours_6'          => '12-24',
		'trays'            => "Zalabia, serves 6 | 0 | 1 | 6 | 25\nZalabia, serves 10 | 0 | 7 | 10 | 40\nZalabia, serves 20 | 0 | 11 | 20 | 80\nZalabia, serves 40 | 0 | 21 | 40 | 160",
		'address'          => '',
		'map_url'          => '',
	);
}

/**
 * Read one theme setting with its default.
 *
 * @param string $key Setting key without prefix.
 * @return mixed
 */
function zh_opt( $key ) {
	$defaults = zh_defaults();
	$value    = get_theme_mod( 'zh_' . $key, isset( $defaults[ $key ] ) ? $defaults[ $key ] : '' );
	if ( '' === $value && isset( $defaults[ $key ] ) && ! in_array( $key, array( 'address', 'map_url' ), true ) ) {
		$value = $defaults[ $key ];
	}
	return $value;
}

/**
 * WhatsApp number as digits only.
 *
 * @return string
 */
function zh_wa_number() {
	return preg_replace( '/\D+/', '', (string) zh_opt( 'whatsapp' ) );
}

/**
 * Instagram handle derived from the profile URL, with a leading @.
 *
 * @return string
 */
function zh_ig_handle() {
	$path = trim( (string) wp_parse_url( zh_opt( 'instagram' ), PHP_URL_PATH ), '/' );
	$path = $path ? explode( '/', $path )[0] : 'zalabia.house';
	return '@' . $path;
}

/**
 * Opening hours as [open, close] per weekday, 0 = Sunday. Closed days are [0, 0].
 *
 * @return array
 */
function zh_hours() {
	$out = array();
	for ( $d = 0; $d < 7; $d++ ) {
		$raw = strtolower( trim( (string) zh_opt( 'hours_' . $d ) ) );
		if ( preg_match( '/^(\d{1,2}(?:\.\d+)?)\s*-\s*(\d{1,2}(?:\.\d+)?)$/', $raw, $m ) ) {
			$out[] = array( (float) $m[1], (float) $m[2] );
		} else {
			$out[] = array( 0, 0 );
		}
	}
	return $out;
}

/**
 * Party trays from the Customizer text: "Name | pieces | serves from | serves to | price" per line.
 *
 * @return array
 */
function zh_trays() {
	$out   = array();
	$lines = preg_split( '/\r\n|\r|\n/', (string) zh_opt( 'trays' ) );
	foreach ( $lines as $line ) {
		$parts = array_map( 'trim', explode( '|', $line ) );
		if ( count( $parts ) < 5 || '' === $parts[0] ) {
			continue;
		}
		$out[] = array(
			'n'  => sanitize_text_field( $parts[0] ),
			'pc' => absint( $parts[1] ),
			's'  => array( absint( $parts[2] ), absint( $parts[3] ) ),
			'p'  => (float) $parts[4],
		);
	}
	return $out;
}

/**
 * Everything the front-page script needs, as plain data.
 *
 * @return array
 */
function zh_front_data() {
	return array(
		'wa'       => zh_wa_number(),
		'ig'       => esc_url_raw( zh_opt( 'instagram' ) ),
		'media'    => ZH_URI . '/assets/media/',
		'mv'       => zh_media_ver(),
		'menu'     => zh_menu_data(),
		'trays'    => zh_trays(),
		'hours'    => zh_hours(),
		'discount' => max( 0, min( 50, (int) zh_opt( 'pair_discount' ) ) ),
		'tz'       => zh_shop_timezone(),
		'cats'     => zh_front_categories(),
		'gallery'  => zh_gallery_cards(),
		'grid'     => zh_instagram_grid(),
		'shop'     => zh_has_shop() ? esc_url_raw( wc_get_page_permalink( 'shop' ) ) : '',
	);
}

/**
 * Time zone used for the "Open now" status. Uses the WordPress time zone when it is
 * a named zone (Settings > General), otherwise the shop's local zone in Maryland.
 */
function zh_shop_timezone() {
	$tz = function_exists( 'wp_timezone_string' ) ? wp_timezone_string() : '';
	return ( $tz && false !== strpos( $tz, '/' ) ) ? $tz : 'America/New_York';
}

/**
 * Version stamp for the media folder: changes whenever any photo or video is replaced,
 * so browsers fetch the new file instead of a cached copy with the same name.
 *
 * @return string
 */
function zh_media_ver() {
	static $ver = null;
	if ( null === $ver ) {
		$latest = 0;
		foreach ( (array) glob( ZH_DIR . '/assets/media/*' ) as $file ) {
			$latest = max( $latest, (int) @filemtime( $file ) );
		}
		$ver = $latest ? (string) $latest : ZH_VERSION;
	}
	return $ver;
}

/**
 * URL of one theme media file, with the version stamp.
 *
 * @param string $file File name inside assets/media.
 * @return string
 */
function zh_media( $file ) {
	return ZH_URI . '/assets/media/' . $file . '?v=' . zh_media_ver();
}

/**
 * Menu tabs for the home page: product categories when the shop is on.
 *
 * @return array List of [slug, label].
 */
function zh_front_categories() {
	$cats = ( zh_has_shop() && zh_shop_categories() ) ? zh_shop_categories() : zh_menu_categories();
	$out  = array();
	foreach ( $cats as $slug => $label ) {
		$out[] = array( $slug, wp_strip_all_tags( $label ) );
	}
	return $out;
}

/**
 * Sideways gallery: photo or video (v:), title, caption, wide card.
 *
 * @return array
 */
function zh_gallery_cards() {
	return apply_filters(
		'zh_gallery_cards',
		array(
			array( 'real-kunafa-round', 'Kunafa', 'Golden on top, sweet cheese inside', 1 ),
			array( 'real-dubai-strawberry-cup', 'Dubai strawberry cup', 'Kunafa, pistachio and chocolate', 0 ),
			array( 'v:real-kunafa-cut', 'Cut from the tray', 'Fresh kunafa, served warm', 1 ),
			array( 'real-baklava-pistachio-tray', 'Pistachio baklava', 'By the dozen or by the tray', 0 ),
			array( 'v:real-stall', 'At our stall', 'Find us at local markets and events', 1 ),
			array( 'real-sambosa', 'Sambosa', 'Golden and savory', 0 ),
			array( 'real-dubai-kunafa-pie', 'Dubai chocolate kunafa pie', 'Pistachio cream under a chocolate top', 0 ),
			array( 'real-event-table', 'Party spread', 'Kunafa, baklava and more for your guests', 1 ),
		)
	);
}

/**
 * Instagram grid photos.
 *
 * @return array
 */
function zh_instagram_grid() {
	return apply_filters( 'zh_instagram_grid', array( 'real-classic-zalabia', 'real-kunafa-slice', 'real-chocolate-zalabia', 'real-baklava-rolls', 'real-fruit-salad', 'real-karak-chai' ) );
}
