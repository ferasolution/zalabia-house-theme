<?php
/**
 * Section: order.
 *
 * @package zalabia-house
 */

defined( 'ABSPATH' ) || exit;
extract( zh_section_vars() ); // phpcs:ignore WordPress.PHP.DontExtract.extract_extract -- shared, theme-built values.
?>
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
