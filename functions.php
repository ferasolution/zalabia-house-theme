<?php
/**
 * Zalabia House theme setup.
 *
 * @package zalabia-house
 */

defined( 'ABSPATH' ) || exit;

define( 'ZH_VERSION', '1.0.0' );
define( 'ZH_DIR', get_template_directory() );
define( 'ZH_URI', get_template_directory_uri() );

require ZH_DIR . '/inc/helpers.php';
require ZH_DIR . '/inc/brand.php';
require ZH_DIR . '/inc/menu-items.php';
require ZH_DIR . '/inc/customizer.php';
require ZH_DIR . '/inc/seo.php';
require ZH_DIR . '/inc/security.php';
require ZH_DIR . '/inc/performance.php';
require ZH_DIR . '/inc/shop.php';
require ZH_DIR . '/inc/sections.php';
require ZH_DIR . '/inc/catalog.php';

/**
 * Theme supports.
 */
function zh_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_image_size( 'zh-card', 1000, 1250, true );
	register_nav_menus( array( 'primary' => __( 'Primary menu', 'zalabia-house' ) ) );
}
add_action( 'after_setup_theme', 'zh_setup' );

/**
 * Styles and scripts.
 */
function zh_assets() {
	wp_enqueue_style( 'zh-main', ZH_URI . '/assets/css/main.css', array(), zh_asset_version( 'assets/css/main.css' ) );

	if ( is_front_page() || zh_section_page() ) {
		wp_enqueue_script(
			'zh-main',
			ZH_URI . '/assets/js/main.js',
			array(),
			zh_asset_version( 'assets/js/main.js' ),
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
		wp_add_inline_script( 'zh-main', 'window.ZH = ' . wp_json_encode( zh_front_data() ) . ';', 'before' );
	}
}
add_action( 'wp_enqueue_scripts', 'zh_assets' );

/**
 * Cache-busting version from file time.
 *
 * @param string $rel Path relative to the theme.
 * @return string
 */
function zh_asset_version( $rel ) {
	$file = ZH_DIR . '/' . $rel;
	return file_exists( $file ) ? ZH_VERSION . '.' . filemtime( $file ) : ZH_VERSION;
}

/**
 * Preload the hero poster on the front page.
 */
function zh_preload() {
	if ( is_front_page() ) {
		printf( '<link rel="preload" as="image" href="%s" fetchpriority="high">' . "\n", esc_url( zh_opt( 'hero_poster' ) ) );
	}
	foreach ( array( 'figtree', 'josefin-sans' ) as $zh_font ) {
		printf( '<link rel="preload" as="font" type="font/woff2" href="%s" crossorigin>' . "\n", esc_url( ZH_URI . '/assets/fonts/' . $zh_font . '.woff2' ) );
	}
	echo '<meta name="theme-color" content="#2b140a">' . "\n";
}
add_action( 'wp_head', 'zh_preload', 1 );

/**
 * Body classes: the loader starts on the front page only.
 *
 * @param array $classes Classes.
 * @return array
 */
function zh_body_class( $classes ) {
	$classes[] = is_front_page() ? 'loading zh-front' : 'ready zh-inner';
	return $classes;
}
add_filter( 'body_class', 'zh_body_class' );

/**
 * Favicon from the theme when no Site Icon is set.
 */
function zh_favicon() {
	if ( ! has_site_icon() ) {
		printf( '<link rel="icon" type="image/svg+xml" href="%s">' . "\n", esc_url( ZH_URI . '/assets/media/favicon.svg' ) );
	}
}
add_action( 'wp_head', 'zh_favicon' );
