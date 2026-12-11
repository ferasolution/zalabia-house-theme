<?php
/**
 * Section: hero.
 *
 * @package zalabia-house
 */

defined( 'ABSPATH' ) || exit;
extract( zh_section_vars() ); // phpcs:ignore WordPress.PHP.DontExtract.extract_extract -- shared, theme-built values.
?>
<section class="hero" id="home">
<div class="film" aria-hidden="true">
<img src="<?php echo esc_url( $zh_poster ); ?>" alt="" width="1280" height="720" fetchpriority="high" decoding="async">
<video id="film" muted loop playsinline preload="none" poster="<?php echo esc_url( $zh_poster ); ?>" data-src="<?php echo esc_url( $zh_video ); ?>"<?php if ( zh_defaults()['hero_video'] === $zh_video ) : ?> data-src-small="<?php echo esc_url( zh_media( 'hero-480.mp4' ) ); ?>"<?php endif; ?>></video>
</div>
<canvas id="gl" aria-hidden="true"></canvas>
<svg class="fallback" id="fallback" aria-hidden="true"></svg>
<span class="scue" aria-hidden="true">Scroll</span>
<div class="wrap">
<div>
<div class="kick reveal"><span class="lg logo"><?php echo zh_logo(); // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG. ?></span>Tea, coffee and fresh zalabia</div>
<h1><span class="ln"><span>No regrets,</span></span><span class="ln"><span>just dessert.</span></span></h1>
<p class="lead reveal">Golden zalabia fried to order and a proper cup of coffee or karak. Send us a WhatsApp a day ahead and we will have it ready.</p>
<div class="ctas reveal">
<?php if ( zh_has_shop() ) : ?><a class="btn b-gold mag" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>">Order online</a><?php endif; ?>
<a class="btn b-wa mag wa-order" href="#" target="_blank" rel="noopener"><svg><use href="#wa"/></svg>Order on WhatsApp</a>
<a class="btn b-glass mag" href="<?php echo esc_url( zh_link( 'menu' ) ); ?>">See the menu</a>
</div>
</div>
<div class="hbar reveal">
<a href="<?php echo esc_url( zh_link( 'contact' ) ); ?>"><small>Right now</small><b><i id="hbDot"></i><span id="hbOpen"></span></b></a>
<a class="wa-link" href="#" target="_blank" rel="noopener"><small>WhatsApp orders</small><b><?php echo esc_html( $zh_wa_display ); ?></b></a>
<a class="ig-link" href="#" target="_blank" rel="noopener"><small>Instagram</small><b><?php echo esc_html( $zh_ig_handle ); ?></b></a>
<a href="<?php echo esc_url( zh_link( 'party-trays' ) ); ?>"><small>Party trays</small><b>From <?php echo esc_html( zh_tray_from() ); ?></b></a>
</div>
</div>
</section>
