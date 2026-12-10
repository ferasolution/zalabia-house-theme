<?php
/**
 * Section: cta.
 *
 * @package zalabia-house
 */

defined( 'ABSPATH' ) || exit;
extract( zh_section_vars() ); // phpcs:ignore WordPress.PHP.DontExtract.extract_extract -- shared, theme-built values.
?>
<section class="cta">
<div class="bg par" data-speed="0.12" aria-hidden="true"><img src="<?php echo esc_url( zh_media( 'latte-top.webp' ) ); ?>" alt="" width="1400" height="933" loading="lazy" decoding="async"></div>
<div class="wrap">
<h2>Hungry yet?</h2>
<p>Fresh zalabia and a warm cup are one message away at Zalabia House.</p>
<div class="ctas"><a class="btn b-gold mag wa-order" href="#" target="_blank" rel="noopener">Order on WhatsApp</a><?php if ( zh_has_shop() ) : ?><a class="btn b-copper mag" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>">Order online</a><?php endif; ?><a class="btn b-glass mag" href="<?php echo esc_url( zh_link( 'menu' ) ); ?>">See the menu</a></div>
</div>
</section>
