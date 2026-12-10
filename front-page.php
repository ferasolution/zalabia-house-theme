<?php
/**
 * Front page.
 *
 * @package zalabia-house
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main>
<?php
foreach ( array( 'hero', 'marquee', 'signature', 'featured', 'why', 'process', 'gallery', 'insta', 'cta' ) as $zh_part ) {
	zh_section( $zh_part );
}
?>
</main>
<?php
get_footer();
