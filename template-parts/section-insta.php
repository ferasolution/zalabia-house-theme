<?php
/**
 * Section: insta.
 *
 * @package zalabia-house
 */

defined( 'ABSPATH' ) || exit;
extract( zh_section_vars() ); // phpcs:ignore WordPress.PHP.DontExtract.extract_extract -- shared, theme-built values.
?>
<section class="band insta">
<div class="wrap">
<div>
<span class="label">Instagram</span>
<h2>Follow on Instagram</h2>
<a class="handle ig-link" href="#" target="_blank" rel="noopener"><svg><use href="#ig"/></svg><?php echo esc_html( $zh_ig_handle ); ?></a>
<p class="sub">New toppings, daily specials and what is coming out of the fryer. Follow along so you never miss a fresh batch.</p>
<div class="ctas"><a class="btn b-copper mag ig-link" href="#" target="_blank" rel="noopener">Follow <?php echo esc_html( $zh_ig_handle ); ?></a></div>
</div>
<div class="grid6" id="gal"></div>
</div>
</section>
