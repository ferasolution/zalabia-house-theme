<?php
/**
 * Section: menu.
 *
 * @package zalabia-house
 */

defined( 'ABSPATH' ) || exit;
extract( zh_section_vars() ); // phpcs:ignore WordPress.PHP.DontExtract.extract_extract -- shared, theme-built values.
?>
<section class="band" id="menu" style="padding-top:0">
<div class="wrap">
<div class="head"><div><span class="label">The menu</span><h2>Something sweet, something warm</h2></div><p class="sub">Every zalabia order is fried fresh. Pick a category, then tap a dish to order it.</p></div>
<div class="mtabs" id="mtabs" role="group" aria-label="Menu categories"></div>
<div class="mlist" id="mlist"></div>
<?php if ( zh_has_shop() ) : ?><p class="shop-cta"><a class="btn b-copper" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>">Order online</a></p><?php endif; ?>
</div>
</section>
