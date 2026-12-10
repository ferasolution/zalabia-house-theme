<?php
/**
 * Section: visit.
 *
 * @package zalabia-house
 */

defined( 'ABSPATH' ) || exit;
extract( zh_section_vars() ); // phpcs:ignore WordPress.PHP.DontExtract.extract_extract -- shared, theme-built values.
?>
<section class="band visit" id="visit">
<div class="wrap">
<h2>Order and get in touch</h2>
<div class="card"><h3>Opening hours</h3><table class="hours"><tbody id="hours"></tbody></table></div>
<div class="card"><h3>Location</h3><?php if ( $zh_address ) : ?><p><?php echo nl2br( esc_html( $zh_address ) ); ?></p><?php if ( $zh_map ) : ?><p><a href="<?php echo esc_url( $zh_map ); ?>" target="_blank" rel="noopener">Open in Google Maps</a></p><?php endif; ?><?php else : ?><p>Our location details are coming soon.</p><?php endif; ?><p>Order on WhatsApp at least 24 hours ahead.</p></div>
<div class="card"><h3>Get in touch</h3><p>WhatsApp: <a class="wa-link" href="#" target="_blank" rel="noopener"><?php echo esc_html( $zh_wa_display ); ?></a></p><p>Instagram: <a class="ig-link" href="#" target="_blank" rel="noopener"><?php echo esc_html( $zh_ig_handle ); ?></a></p><p>Orders: please message us at least 24 hours ahead.</p></div>
</div>
</section>
