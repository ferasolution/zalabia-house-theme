<?php
/**
 * Section: favourites from the shop, with Add to cart.
 *
 * @package zalabia-house
 */

defined( 'ABSPATH' ) || exit;
$zh_items = array();
foreach ( array( 'classic-zalabia', 'pistachio-zalabia', 'chocolate-zalabia', 'kunafa-tray', 'dubai-chocolate-cheesecake', 'dubai-chocolate-zalabia-strawberry-cup' ) as $zh_fslug ) {
	$zh_fpost = zh_has_shop() ? get_page_by_path( $zh_fslug, OBJECT, 'product' ) : null;
	$zh_fprod = $zh_fpost ? wc_get_product( $zh_fpost->ID ) : null;
	if ( $zh_fprod && 'publish' === $zh_fprod->get_status() ) {
		$zh_items[] = $zh_fprod;
	}
}
if ( count( $zh_items ) < 3 ) {
	$zh_items = zh_card_products( '', 6 );
}
if ( ! $zh_items ) {
	return;
}
?>
<section class="band featured" id="favourites">
<div class="wrap">
<div class="head"><div><span class="label">Order online</span><h2>Fresh from our kitchen</h2></div><p class="sub">The boxes people order again and again. Add to cart for pickup or local delivery, and pay when you get it.</p></div>
<div class="pgrid">
<?php foreach ( $zh_items as $zh_item ) { zh_product_card( $zh_item ); } ?>
</div>
<p class="shop-cta"><a class="btn b-copper mag" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>">See everything we make</a> <a class="btn b-line mag" href="<?php echo esc_url( zh_link( 'menu' ) ); ?>">Full menu</a></p>
</div>
</section>
