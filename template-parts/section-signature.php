<?php
/**
 * Section: signature.
 *
 * @package zalabia-house
 */

defined( 'ABSPATH' ) || exit;
extract( zh_section_vars() ); // phpcs:ignore WordPress.PHP.DontExtract.extract_extract -- shared, theme-built values.
?>
<section class="band sig" id="signature">
<div class="wrap">
<div class="pics">
<div class="ph rv p1"><span class="tagp">House favourite</span><img src="<?php echo esc_url( zh_media( 'real-sugar-zalabia.webp' ) ); ?>" alt="Classic zalabia dusted with powdered sugar" width="900" height="900" loading="lazy" decoding="async"></div>
<div class="ph rv p2 par" data-speed="-0.08"><img src="<?php echo esc_url( zh_media( 'real-zalabia-trio.webp' ) ); ?>" alt="Zalabia three ways: chocolate with sprinkles, pistachio cream and powdered sugar" width="1000" height="1250" loading="lazy" decoding="async"></div>
</div>
<div>
<span class="label">Our signature</span>
<h2>Classic zalabia, the way it is meant to be</h2>
<p class="sub">A light yeast dough, fried until deep gold and dusted with powdered sugar. Crisp outside, soft and airy inside, and made fresh for every order.</p>
<div class="ingr"><span>Fried to order</span><span>Powdered sugar</span><span>Soft and airy inside</span><span>Serves 6 or 10</span></div>
<?php
$zh_sig       = ( zh_has_shop() && function_exists( 'wc_get_product_id_by_sku' ) ) ? get_page_by_path( 'classic-zalabia', OBJECT, 'product' ) : null;
$zh_sig_prod  = $zh_sig ? wc_get_product( $zh_sig->ID ) : null;
$zh_sig_price = $zh_sig_prod ? 'from $' . rtrim( rtrim( number_format( (float) ( $zh_sig_prod->is_type( 'variable' ) ? $zh_sig_prod->get_variation_price( 'min' ) : $zh_sig_prod->get_price() ), 2, '.', '' ), '0' ), '.' ) : '$25';
?>
<div class="sigrow"><span class="price"><?php echo esc_html( $zh_sig_price ); ?></span><?php if ( $zh_sig_prod ) : ?><a class="btn b-copper mag" href="<?php echo esc_url( get_permalink( $zh_sig_prod->get_id() ) ); ?>">Order a box</a><?php else : ?><a class="btn b-copper mag" id="sigBtn" href="#" target="_blank" rel="noopener">Order a box</a><?php endif; ?><a class="btn b-line mag" href="<?php echo esc_url( zh_link( 'menu', 'pair' ) ); ?>">Pair it with a drink</a></div>
</div>
</div>
</section>
