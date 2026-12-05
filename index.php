<?php
/**
 * Fallback template for posts, archives and anything without its own template.
 *
 * @package zalabia-house
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main class="page-wrap">
	<?php if ( have_posts() ) : ?>
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article <?php post_class(); ?>>
				<h1><?php the_title(); ?></h1>
				<div class="entry"><?php the_content(); ?></div>
			</article>
		<?php endwhile; ?>
	<?php else : ?>
		<h1><?php esc_html_e( 'Nothing here yet', 'zalabia-house' ); ?></h1>
		<p><a class="btn b-copper" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to the home page', 'zalabia-house' ); ?></a></p>
	<?php endif; ?>
</main>
<?php
get_footer();
