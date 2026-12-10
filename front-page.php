<?php
/**
 * Front page: the one-page Zalabia House site.
 *
 * @package zalabia-house
 */

defined( 'ABSPATH' ) || exit;

get_header();

$zh_media      = ZH_URI . '/assets/media/';
$zh_video      = zh_opt( 'hero_video' );
$zh_poster     = zh_opt( 'hero_poster' );
$zh_wa_display = zh_opt( 'whatsapp_display' );
$zh_ig_handle  = zh_ig_handle();
$zh_address    = zh_opt( 'address' );
$zh_map        = zh_opt( 'map_url' );
$zh_disc       = max( 0, min( 50, (int) zh_opt( 'pair_discount' ) ) );
?>
<main>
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
<a class="btn b-wa mag wa-order" href="#" target="_blank" rel="noopener"><svg><use href="#wa"/></svg>Order on WhatsApp</a>
<a class="btn b-glass mag" href="#menu">See the menu</a>
</div>
</div>
<div class="hbar reveal">
<a href="#visit"><small>Right now</small><b><i id="hbDot"></i><span id="hbOpen"></span></b></a>
<a class="wa-link" href="#" target="_blank" rel="noopener"><small>WhatsApp orders</small><b><?php echo esc_html( $zh_wa_display ); ?></b></a>
<a class="ig-link" href="#" target="_blank" rel="noopener"><small>Instagram</small><b><?php echo esc_html( $zh_ig_handle ); ?></b></a>
<a href="#order"><small>Party trays</small><b>From $39</b></a>
</div>
</div>
</section>

<div class="bigm" aria-label="What we serve">
<div class="row" id="row1"></div>
<div class="row rev" id="row2" aria-hidden="true"></div>
</div>

<section class="band sig" id="signature">
<div class="wrap">
<div class="pics">
<div class="ph rv p1"><span class="tagp">House favourite</span><img src="<?php echo esc_url( zh_media( 'real-classic-zalabia.webp' ) ); ?>" alt="A box of Zalabia House zalabia in syrup with crushed pistachio" width="900" height="900" loading="lazy" decoding="async"></div>
<div class="ph rv p2 par" data-speed="-0.08"><img src="<?php echo esc_url( zh_media( 'real-zalabia-trio.webp' ) ); ?>" alt="Zalabia three ways: chocolate with sprinkles, pistachio cream and powdered sugar" width="1000" height="1250" loading="lazy" decoding="async"></div>
</div>
<div>
<span class="label">Our signature</span>
<h2>Classic zalabia, the way it is meant to be</h2>
<p class="sub">A light yeast dough, fried to order until deep gold, then dipped straight into warm syrup. Crisp outside, soft and airy inside, and best eaten in the first five minutes.</p>
<div class="ingr"><span>Fried to order</span><span>Warm syrup</span><span>Soft and airy inside</span><span>Halal ingredients</span></div>
<?php
$zh_sig       = ( zh_has_shop() && function_exists( 'wc_get_product_id_by_sku' ) ) ? get_page_by_path( 'classic-zalabia', OBJECT, 'product' ) : null;
$zh_sig_prod  = $zh_sig ? wc_get_product( $zh_sig->ID ) : null;
$zh_sig_price = $zh_sig_prod ? '$' . number_format( (float) $zh_sig_prod->get_price(), 2 ) : '$6.99';
?>
<div class="sigrow"><span class="price"><?php echo esc_html( $zh_sig_price ); ?></span><?php if ( $zh_sig_prod ) : ?><a class="btn b-copper mag" href="<?php echo esc_url( get_permalink( $zh_sig_prod->get_id() ) ); ?>">Order a box</a><?php else : ?><a class="btn b-copper mag" id="sigBtn" href="#" target="_blank" rel="noopener">Order a box</a><?php endif; ?><a class="btn b-line mag" href="#pair">Pair it with a drink</a></div>
</div>
</div>
</section>

<section class="band" id="why" style="padding-top:0">
<div class="wrap">
<div class="head"><h2>Why people keep coming back to Zalabia House</h2><p class="sub">Small things done properly: hot zalabia, a real cup of coffee, and ordering that takes one message.</p></div>
<div class="bento">
<article class="tile dark t-fry"><div class="bgimg"><video class="lv" muted loop playsinline preload="none" poster="<?php echo esc_url( zh_media( 'real-zalabia-poster.webp' ) ); ?>" data-src="<?php echo esc_url( zh_media( 'real-zalabia.mp4' ) ); ?>" aria-hidden="true"></video></div>
<div><h3>Fried to order, every single time</h3><p style="margin-top:10px;max-width:30em">Nothing waits under a heat lamp. Your zalabia goes into the oil when you order and reaches you crisp outside, soft and airy inside.</p></div></article>
<article class="tile t-open"><p>Right now</p><div><div class="big" id="openBig"></div><p id="openSub"></p></div><a class="more" href="#visit">See all hours</a></article>
<article class="tile t-wa"><p>Order ahead</p><div><div class="num"><?php echo esc_html( $zh_wa_display ); ?></div><p>Message us on WhatsApp at least 24 hours ahead and we will have it ready.</p></div><a class="more wa-order" href="#" target="_blank" rel="noopener">Start a chat</a></article>
<article class="tile dark t-pair"><div class="bgimg"><img src="<?php echo esc_url( zh_media( 'latte-table.webp' ) ); ?>" alt="" width="1000" height="1250" loading="lazy" decoding="async"></div><h3>Pair and save <?php echo esc_html( $zh_disc ); ?>%</h3><p>Any zalabia with any drink.</p><a class="more" href="#pair">Build your pair</a></article>
<article class="tile t-ig"><h3><?php echo esc_html( $zh_ig_handle ); ?></h3><p>Daily specials and fresh batches.</p><a class="more ig-link" href="#" target="_blank" rel="noopener">Follow us</a></article>
<article class="tile t-tray"><div style="flex:1"><h3>Party trays for Eid, weddings and office days</h3><p style="margin-top:8px">Syrup on the side so it stays crisp. Feeds 4 to 40 people.</p><a class="more" href="#order" style="margin-top:14px">Plan a tray</a></div><div class="from">from $39</div></article>
</div>
</div>
</section>

<section class="band" id="menu" style="padding-top:0">
<div class="wrap">
<div class="head"><div><span class="label">The menu</span><h2>Something sweet, something warm</h2></div><p class="sub">Every zalabia order is fried fresh. Pick a category, then tap a dish to order it.</p></div>
<div class="mtabs" id="mtabs" role="group" aria-label="Menu categories"></div>
<div class="mlist" id="mlist"></div>
<?php if ( zh_has_shop() ) : ?><p class="shop-cta"><a class="btn b-copper" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>">Order online</a></p><?php endif; ?>
</div>
</section>

<section class="band proc" id="process">
<div class="wrap">
<div class="pgrid">
<div class="pstage" aria-hidden="true"><span class="pcount" id="pcount">Our process</span><svg viewBox="0 0 500 500" id="pstage"></svg></div>
<div class="steps" id="steps">
<div class="step on" data-i="0"><span class="label">How it's made</span><h2>From dough to your table in minutes</h2><p class="sub">Zalabia is loved from Morocco to the Gulf, sold hot from street carts and made at home for Ramadan and Eid. Here is how we make ours.</p></div>
<div class="step" data-i="1"><span class="n">Step 1</span><h3>Rest the dough</h3><p>A simple yeast dough rests until it is light, bubbly and full of air. That is where the soft middle comes from.</p></div>
<div class="step" data-i="2"><span class="n">Step 2</span><h3>Fry to order</h3><p>Spoonfuls go into clean hot oil the moment you order, and turn until every side is deep gold.</p></div>
<div class="step" data-i="3"><span class="n">Step 3</span><h3>Dip in warm syrup</h3><p>Straight from the oil into warm, light syrup, so the outside stays crisp.</p></div>
<div class="step" data-i="4"><span class="n">Step 4</span><h3>Top it your way</h3><p>Nutella, pistachio, Lotus or cinnamon sugar, then onto the plate next to your coffee while it is still warm.</p></div>
</div>
</div>
</div>
</section>

<section class="hs" id="gallery">
<div class="hs-pin">
<div class="hs-head"><div><span class="label" style="color:var(--gold)">Inside the house</span><h2>Cups, plates and good company</h2></div><p>Scroll through what we make at <span>Zalabia House</span>.</p></div>
<div class="hs-track" id="hsTrack"></div>
<div class="hs-head"><span class="hs-count" id="hsCount"></span></div>
</div>
</section>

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

<section class="band order" id="order">
<div class="wrap">
<div>
<span class="label">Party trays</span>
<h2>Trays for every gathering</h2>
<p class="sub" style="margin-top:14px">Eid, weddings, birthdays and office treats. Tell us how many guests and we will suggest the right tray. Syrup comes on the side so everything stays crisp.</p>
<div class="calc">
<label for="guests" class="glabel">How many guests? <b id="gOut">15</b></label>
<input id="guests" type="range" min="1" max="40" value="15">
<svg id="trayArt" viewBox="0 0 400 170" aria-hidden="true"></svg>
<div class="rec"><div><b id="recName"></b><span id="recInfo"></span></div><span class="price" id="recPrice"></span></div>
<div class="tsizes" id="tsizes"></div>
</div>
</div>
<form id="orderForm" novalidate>
<h3>Request your order</h3>
<p class="hint">This opens WhatsApp with your order written out, ready to send.</p>
<div class="two">
<label for="f-name">Name<input id="f-name" name="name" autocomplete="name"></label>
<label for="f-date">Date needed<input id="f-date" name="date" type="date"></label>
</div>
<div class="two">
<label for="f-size">Order<select id="f-size" name="size"></select></label>
<label for="f-time">Pickup time<input id="f-time" name="time" type="time"></label>
</div>
<label for="f-notes">Toppings and notes<textarea id="f-notes" name="notes" placeholder="Half classic syrup, half Nutella. 4 karak teas too."></textarea></label>
<button class="btn b-wa" type="submit"><svg><use href="#wa"/></svg>Send on WhatsApp</button>
<p class="msg" id="msg" role="status"></p>
</form>
</div>
</section>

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

<section class="band visit" id="visit">
<div class="wrap">
<h2>Order and get in touch</h2>
<div class="card"><h3>Opening hours</h3><table class="hours"><tbody id="hours"></tbody></table></div>
<div class="card"><h3>Location</h3><?php if ( $zh_address ) : ?><p><?php echo nl2br( esc_html( $zh_address ) ); ?></p><?php if ( $zh_map ) : ?><p><a href="<?php echo esc_url( $zh_map ); ?>" target="_blank" rel="noopener">Open in Google Maps</a></p><?php endif; ?><?php else : ?><p>Our location details are coming soon.</p><?php endif; ?><p>Order on WhatsApp at least 24 hours ahead.</p></div>
<div class="card"><h3>Get in touch</h3><p>WhatsApp: <a class="wa-link" href="#" target="_blank" rel="noopener"><?php echo esc_html( $zh_wa_display ); ?></a></p><p>Instagram: <a class="ig-link" href="#" target="_blank" rel="noopener"><?php echo esc_html( $zh_ig_handle ); ?></a></p><p>Orders: please message us at least 24 hours ahead.</p></div>
</div>
</section>

<section class="cta">
<div class="bg par" data-speed="0.12" aria-hidden="true"><img src="<?php echo esc_url( zh_media( 'latte-top.webp' ) ); ?>" alt="" width="1400" height="933" loading="lazy" decoding="async"></div>
<div class="wrap">
<h2>Hungry yet?</h2>
<p>Fresh zalabia and a warm cup are one message away at Zalabia House.</p>
<div class="ctas"><a class="btn b-gold mag wa-order" href="#" target="_blank" rel="noopener">Order on WhatsApp</a><a class="btn b-glass mag" href="#menu">See the menu</a></div>
</div>
</section>
</main>
<?php
get_footer();
