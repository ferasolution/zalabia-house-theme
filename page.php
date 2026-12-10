<?php
/**
 * Pages. Menu, Our story, Gallery, Party trays and Contact are built from the
 * home page sections; every other page shows its own content.
 *
 * @package zalabia-house
 */

defined( 'ABSPATH' ) || exit;

$zh_slug = zh_section_page();
if ( ! $zh_slug ) {
	require ZH_DIR . '/index.php';
	return;
}

get_header();
?>
<main>
<?php
get_template_part( 'template-parts/page-hero' );
foreach ( zh_section_pages()[ $zh_slug ]['sections'] as $zh_part ) {
	zh_section( $zh_part );
}
?>
</main>
<?php
get_footer();
