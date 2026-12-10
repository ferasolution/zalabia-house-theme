<?php
/**
 * Security hardening that does not need server access.
 *
 * Pages served from the SpeedyCache HTML cache skip PHP, so the same headers
 * are also set in .htaccess (see README).
 *
 * @package zalabia-house
 */

defined( 'ABSPATH' ) || exit;

// No theme or plugin code editor in wp-admin: a stolen login cannot be used to write PHP.
if ( ! defined( 'DISALLOW_FILE_EDIT' ) ) {
	define( 'DISALLOW_FILE_EDIT', true );
}

/**
 * Browser security headers.
 */
function zh_security_headers() {
	if ( headers_sent() ) {
		return;
	}
	header( 'X-Content-Type-Options: nosniff' );
	header( 'X-Frame-Options: SAMEORIGIN' );
	header( 'Referrer-Policy: strict-origin-when-cross-origin' );
	header( 'Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=(), usb=()' );
	if ( is_ssl() ) {
		header( 'Strict-Transport-Security: max-age=31536000' );
	}
}
add_action( 'send_headers', 'zh_security_headers' );
add_action( 'login_init', 'zh_security_headers' );
add_action( 'admin_init', 'zh_security_headers' );

// XML-RPC is only used by old apps and brute-force bots. The site does not need it.
add_filter( 'xmlrpc_enabled', '__return_false' );
add_filter( 'xmlrpc_methods', '__return_empty_array' );
add_filter( 'pings_open', '__return_false', 99 );

/**
 * Drop the X-Pingback header.
 *
 * @param array $headers Headers.
 * @return array
 */
function zh_no_pingback_header( $headers ) {
	unset( $headers['X-Pingback'] );
	return $headers;
}
add_filter( 'wp_headers', 'zh_no_pingback_header' );

// Tags that advertise the WordPress version or old editing apps.
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'wp_shortlink_wp_head' );
add_filter( 'the_generator', '__return_empty_string' );

/**
 * Hide the user list from the public REST API (it lists login names).
 *
 * @param array $endpoints Endpoints.
 * @return array
 */
function zh_hide_user_endpoints( $endpoints ) {
	if ( is_user_logged_in() ) {
		return $endpoints;
	}
	foreach ( array_keys( $endpoints ) as $route ) {
		if ( 0 === strpos( $route, '/wp/v2/users' ) ) {
			unset( $endpoints[ $route ] );
		}
	}
	return $endpoints;
}
add_filter( 'rest_endpoints', 'zh_hide_user_endpoints' );

/**
 * Same message for a wrong username and a wrong password, so bots cannot test which logins exist.
 *
 * @return string
 */
function zh_login_error() {
	return __( 'The username or password is not correct.', 'zalabia-house' );
}
add_filter( 'login_errors', 'zh_login_error' );

// Comments are not used on this site: switch them off everywhere.
add_filter( 'comments_open', '__return_false', 99 );
add_filter( 'comments_array', '__return_empty_array', 99 );

/**
 * Remove the comments link from the admin bar.
 */
function zh_admin_bar_cleanup() {
	remove_action( 'admin_bar_menu', 'wp_admin_bar_comments_menu', 60 );
}
add_action( 'init', 'zh_admin_bar_cleanup' );
