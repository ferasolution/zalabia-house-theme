<?php
/**
 * Not found.
 *
 * @package zalabia-house
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main class="page-wrap">
	<h1><?php esc_html_e( 'This page went cold', 'zalabia-house' ); ?></h1>
	<p class="sub"><?php esc_html_e( 'We could not find that page. The fresh zalabia are on the home page.', 'zalabia-house' ); ?></p>
	<p style="margin-top:24px"><a class="btn b-copper" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to the home page', 'zalabia-house' ); ?></a></p>
</main>
<?php
get_footer();
