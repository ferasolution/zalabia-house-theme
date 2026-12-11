<?php
/**
 * Section: why.
 *
 * @package zalabia-house
 */

defined( 'ABSPATH' ) || exit;
extract( zh_section_vars() ); // phpcs:ignore WordPress.PHP.DontExtract.extract_extract -- shared, theme-built values.
?>
<section class="band" id="why" style="padding-top:0">
<div class="wrap">
<div class="head"><h2>Why people keep coming back to Zalabia House</h2><p class="sub">Small things done properly: hot zalabia, a real cup of coffee, and ordering that takes one message.</p></div>
<div class="bento">
<article class="tile dark t-fry"><div class="bgimg"><video class="lv" muted loop playsinline preload="none" poster="<?php echo esc_url( zh_media( 'real-zalabia-poster.webp' ) ); ?>" data-src="<?php echo esc_url( zh_media( 'real-zalabia.mp4' ) ); ?>" aria-hidden="true"></video></div>
<div><h3>Fried to order, every single time</h3><p style="margin-top:10px;max-width:30em">Nothing waits under a heat lamp. Your zalabia goes into the oil when you order and reaches you crisp outside, soft and airy inside.</p></div></article>
<article class="tile t-open"><p>Right now</p><div><div class="big" id="openBig"></div><p id="openSub"></p></div><a class="more" href="<?php echo esc_url( zh_link( 'contact' ) ); ?>">See all hours</a></article>
<article class="tile t-wa"><p>Order ahead</p><div><div class="num"><?php echo esc_html( $zh_wa_display ); ?></div><p>Message us on WhatsApp at least 24 hours ahead and we will have it ready.</p></div><a class="more wa-order" href="#" target="_blank" rel="noopener">Start a chat</a></article>
<article class="tile dark t-pair"><div class="bgimg"><img src="<?php echo esc_url( zh_media( 'latte-table.webp' ) ); ?>" alt="" width="1000" height="1250" loading="lazy" decoding="async"></div><h3>Pair and save <?php echo esc_html( $zh_disc ); ?>%</h3><p>Any zalabia with any drink.</p><a class="more" href="<?php echo esc_url( zh_link( 'menu', 'pair' ) ); ?>">Build your pair</a></article>
<article class="tile t-ig"><h3><?php echo esc_html( $zh_ig_handle ); ?></h3><p>Daily specials and fresh batches.</p><a class="more ig-link" href="#" target="_blank" rel="noopener">Follow us</a></article>
<article class="tile t-tray"><div style="flex:1"><h3>Party trays for Eid, weddings and office days</h3><p style="margin-top:8px">Syrup on the side so it stays crisp. Feeds 4 to 40 people.</p><a class="more" href="<?php echo esc_url( zh_link( 'party-trays' ) ); ?>" style="margin-top:14px">Plan a tray</a></div><div class="from">from <?php echo esc_html( zh_tray_from() ); ?></div></article>
</div>
</div>
</section>
