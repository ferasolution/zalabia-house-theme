<?php
/**
 * Footer.
 *
 * @package zalabia-house
 */

defined( 'ABSPATH' ) || exit;
$zh_home = is_front_page() ? '' : home_url( '/' );
?>


<footer>
<div class="wrap">
<a class="brand" href="<?php echo esc_url( $zh_home ); ?>#home"><span class="lg logo"><?php echo zh_logo(); // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG. ?></span><span><?php echo zh_wordmark(); // phpcs:ignore WordPress.Security.EscapeOutput -- static markup. ?><small>No regrets, just dessert.</small></span></a>
<nav aria-label="Footer"><a href="<?php echo esc_url( $zh_home ); ?>#menu">Menu</a><a href="<?php echo esc_url( $zh_home ); ?>#process">How it's made</a><a href="<?php echo esc_url( $zh_home ); ?>#gallery">Gallery</a><a href="<?php echo esc_url( $zh_home ); ?>#pair">Build a pair</a><a href="<?php echo esc_url( $zh_home ); ?>#order">Party trays</a><a href="<?php echo esc_url( $zh_home ); ?>#visit">Visit</a><a class="ig-link" href="<?php echo esc_url( zh_opt( 'instagram' ) ); ?>" target="_blank" rel="noopener">Instagram</a></nav>
</div>
<div class="giant" aria-hidden="true"><span data-t="Z"></span><span class="s" data-t="ALABIA"></span> <span data-t="H"></span><span class="s" data-t="OUSE"></span></div>
<div class="base"><span>© <?php echo esc_html( gmdate( 'Y' ) ); ?> Zalabia House Tea and Coffee. Photos and videos from Pexels.</span><span>Website by <a href="https://www.ferasolution.com" target="_blank" rel="noopener">Fera Solution</a></span></div>
</footer>

<a class="wa-float wa-link" href="<?php echo esc_url( 'https://wa.me/' . zh_wa_number() ); ?>" target="_blank" rel="noopener" aria-label="Chat with Zalabia House on WhatsApp"><svg><use href="#wa"/></svg></a>

<?php wp_footer(); ?>
</body>
</html>
