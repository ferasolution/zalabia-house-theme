<?php
/**
 * Section: pair.
 *
 * @package zalabia-house
 */

defined( 'ABSPATH' ) || exit;
extract( zh_section_vars() ); // phpcs:ignore WordPress.PHP.DontExtract.extract_extract -- shared, theme-built values.
?>
<section class="band pair" id="pair">
<div class="wrap">
<div class="head"><div><span class="label">Build a pair</span><h2>Your perfect pair, <?php echo esc_html( $zh_disc ); ?>% off</h2></div><p class="sub">Zalabia is sweet, so it loves a cup with a little bitterness or spice. Pick one of each and order it in one tap.</p></div>
<div class="pairbox">
<div class="stage">
<svg id="pairArt" viewBox="0 0 640 230" role="img" aria-label="Your chosen pair"></svg>
<div class="total"><div><b id="pairName"></b><span class="was" id="pairWas"></span> <span class="now" id="pairNow"></span></div>
<a class="btn b-wa mag" id="pairBtn" href="#" target="_blank" rel="noopener"><svg><use href="#wa"/></svg>Order this pair</a></div>
</div>
<div class="pickers">
<fieldset><legend>Choose your zalabia</legend><div class="chips" id="pickS"></div></fieldset>
<fieldset><legend>Choose your drink</legend><div class="chips" id="pickD"></div></fieldset>
</div>
</div>
</div>
</section>
