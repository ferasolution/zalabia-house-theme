<?php
/**
 * Front-end weight: only what this theme uses is loaded for visitors.
 *
 * @package zalabia-house
 */

defined( 'ABSPATH' ) || exit;

/**
 * Remove the emoji script and styles (the browser shows emoji on its own).
 */
function zh_disable_emoji() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
	remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
	remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
	add_filter( 'emoji_svg_url', '__return_false' );
}
add_action( 'init', 'zh_disable_emoji' );

/**
 * The theme does not use the block editor on the front end: skip its CSS.
 */
function zh_dequeue_unused() {
	if ( is_admin() || ! is_front_page() ) {
		return;
	}
	// The shop styles are not used on the home page either.
	foreach ( array( 'woocommerce-general', 'woocommerce-layout', 'woocommerce-smallscreen', 'wc-blocks-style' ) as $handle ) {
		wp_dequeue_style( $handle );
	}
	foreach ( array( 'wp-block-library', 'wp-block-library-theme', 'classic-theme-styles', 'global-styles' ) as $handle ) {
		wp_dequeue_style( $handle );
	}
}
add_action( 'wp_enqueue_scripts', 'zh_dequeue_unused', 100 );

// Feeds of an empty blog, oEmbed discovery and the REST link add requests and nothing else.
remove_action( 'wp_head', 'feed_links', 2 );
remove_action( 'wp_head', 'feed_links_extra', 3 );
remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
remove_action( 'wp_head', 'rest_output_link_wp_head' );
remove_action( 'template_redirect', 'rest_output_link_header', 11 );

/**
 * Feeds are not used: send them to the home page.
 */
function zh_no_feeds() {
	wp_safe_redirect( home_url( '/' ), 301 );
	exit;
}
foreach ( array( 'do_feed', 'do_feed_rdf', 'do_feed_rss', 'do_feed_rss2', 'do_feed_atom' ) as $zh_feed ) {
	add_action( $zh_feed, 'zh_no_feeds', 1 );
}
unset( $zh_feed );
