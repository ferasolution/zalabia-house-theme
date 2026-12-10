<?php
/**
 * Section: party trays from the shop.
 *
 * @package zalabia-house
 */

defined( 'ABSPATH' ) || exit;
$zh_items = zh_card_products( 'party-trays', 8 );
if ( ! $zh_items ) {
	return;
}
?>
<section class="band featured" id="trays">
<div class="wrap">
<div class="head"><div><span class="label">Ready to order</span><h2>Our party trays</h2></div><p class="sub">Order online and pick up, or have it delivered. Need a different size or a mix? Use the planner below and we will put it together for you.</p></div>
<div class="pgrid">
<?php foreach ( $zh_items as $zh_item ) { zh_product_card( $zh_item ); } ?>
</div>
</div>
</section>
