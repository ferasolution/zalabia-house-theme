<?php
/**
 * Starting text for the Privacy Policy and Terms of Service pages.
 * The pages are created once; after that the client edits them in WP Admin > Pages.
 *
 * @package zalabia-house
 */

defined( 'ABSPATH' ) || exit;

/**
 * Contact line used in both documents.
 *
 * @return string
 */
function zh_legal_contact() {
	return sprintf(
		'WhatsApp: <a href="%1$s">%2$s</a><br>Instagram: <a href="%3$s">%4$s</a><br>Website: <a href="%5$s">%6$s</a>',
		esc_url( 'https://wa.me/' . zh_wa_number() ),
		esc_html( zh_opt( 'whatsapp_display' ) ),
		esc_url( zh_opt( 'instagram' ) ),
		esc_html( zh_ig_handle() ),
		esc_url( home_url( '/' ) ),
		esc_html( wp_parse_url( home_url(), PHP_URL_HOST ) )
	);
}

/**
 * Privacy Policy.
 *
 * @return string
 */
function zh_privacy_text() {
	$date    = 'December 11, 2026';
	$contact = zh_legal_contact();
	return <<<HTML
<p><em>Last updated: {$date}</em></p>
<p>Zalabia House Tea &amp; Coffee ("Zalabia House", "we", "us") respects your privacy. This policy explains what information we collect when you visit our website or place an order, how we use it, and the choices you have.</p>

<h2>Information we collect</h2>
<ul>
<li><strong>Order details.</strong> When you order online we collect your name, phone number, email address, the items you order and, for delivery, your delivery address. If you leave a note with your order, we collect that too.</li>
<li><strong>Messages.</strong> When you contact us on WhatsApp or Instagram, we receive the information you share in those messages, such as your name, phone number and order details.</li>
<li><strong>Party tray requests.</strong> The party tray planner on our website prepares a WhatsApp message for you. Nothing is sent to us until you choose to send that message.</li>
<li><strong>Technical information.</strong> Like most websites, our hosting provider records basic technical data such as your IP address, browser type and the pages you visit, for security and to keep the website running.</li>
</ul>

<h2>Cookies</h2>
<p>Our website uses a small number of cookies that are needed for it to work, for example to remember the items in your cart and to complete checkout. We do not use advertising cookies. You can block or delete cookies in your browser settings, but the cart and checkout may not work without them.</p>

<h2>How we use your information</h2>
<ul>
<li>To prepare, confirm and deliver your order, or have it ready for pickup.</li>
<li>To contact you about your order, for example to confirm a pickup or delivery time.</li>
<li>To answer your questions and requests.</li>
<li>To keep records we need for accounting and tax purposes.</li>
<li>To protect our website from fraud and misuse.</li>
</ul>
<p>We do not sell your personal information, and we do not share it with anyone for their own marketing.</p>

<h2>Who we share it with</h2>
<p>We only share information with services that help us run the business, and only as much as they need:</p>
<ul>
<li>Our website hosting provider, which stores the website and order records.</li>
<li>WhatsApp and Instagram (Meta), when you choose to message us there. Their own privacy policies apply to those messages.</li>
<li>A payment provider, if you pay by card online. Card details are handled by the payment provider and are not stored on our website.</li>
<li>Authorities, if the law requires it.</li>
</ul>

<h2>How long we keep it</h2>
<p>We keep order records for as long as we need them for the order, for our accounts and as required by law. You can ask us to delete information we no longer need.</p>

<h2>Your choices</h2>
<p>You can ask us to see, correct or delete the personal information we hold about you. Message us using the contact details below and we will respond within a reasonable time.</p>

<h2>Children</h2>
<p>Our website is not meant for children under 13, and we do not knowingly collect information from them.</p>

<h2>Security</h2>
<p>Our website uses an encrypted (HTTPS) connection, and we take reasonable steps to protect your information. No method of sending or storing data is completely secure, so we cannot guarantee absolute security.</p>

<h2>Changes to this policy</h2>
<p>We may update this policy from time to time. The date at the top shows when it was last changed.</p>

<h2>Contact us</h2>
<p>Zalabia House Tea &amp; Coffee<br>{$contact}</p>
HTML;
}

/**
 * Terms of Service.
 *
 * @return string
 */
function zh_terms_text() {
	$date    = 'December 11, 2026';
	$contact = zh_legal_contact();
	return <<<HTML
<p><em>Last updated: {$date}</em></p>
<p>These terms apply when you use the Zalabia House Tea &amp; Coffee website or place an order with us online, on WhatsApp or on Instagram. By placing an order you agree to these terms.</p>

<h2>Orders</h2>
<ul>
<li>Everything we make is prepared fresh. Please order at least 24 hours ahead, and earlier for party trays and large orders.</li>
<li>An order is confirmed once we have accepted it and agreed a pickup or delivery time with you. We will contact you if we cannot fill your order.</li>
<li>Photos on our website show how our food is usually served. Toppings, colours and portion appearance can vary slightly from batch to batch.</li>
</ul>

<h2>Prices and payment</h2>
<ul>
<li>Prices are shown in US dollars and may change without notice. The price that applies is the one shown when you place your order.</li>
<li>You can pay when you pick up your order or when it is delivered. Where online card payment is offered, payment is processed by our payment provider.</li>
<li>Delivery fees, if any, are shown at checkout before you place your order.</li>
</ul>

<h2>Pickup and delivery</h2>
<ul>
<li>Pickup orders should be collected at the agreed time so they are as fresh as possible.</li>
<li>Local delivery is available within our delivery area. Delivery times are estimates. Please make sure someone is available to receive the order.</li>
<li>Once an order has been picked up or delivered, please keep it stored properly. Syrup-soaked and cream desserts are best eaten the same day.</li>
</ul>

<h2>Changes and cancellations</h2>
<ul>
<li>You can change or cancel an order free of charge up to 24 hours before the agreed pickup or delivery time.</li>
<li>Because party trays and large orders are prepared specially, cancellations made less than 24 hours before the agreed time may not be refunded.</li>
<li>If something is wrong with your order, please message us on the same day with a photo and we will make it right.</li>
</ul>

<h2>Allergies and ingredients</h2>
<p>Many of our products contain <strong>tree nuts (including pistachio), milk and wheat (gluten)</strong>, and all of them are made in a kitchen that handles these and other allergens, so any product may contain traces. If you have a food allergy, please tell us before you order. We cannot guarantee that any item is free from allergens.</p>

<h2>Website use</h2>
<ul>
<li>Please do not misuse the website, try to break its security or use it for anything unlawful.</li>
<li>The text, photos, videos, logo and design on this website belong to Zalabia House or are used with permission. Please do not copy them for commercial use without our written permission.</li>
</ul>

<h2>Responsibility</h2>
<p>We work hard to keep the website accurate and available, but we cannot promise it will always be free of errors or interruptions. To the extent the law allows, our responsibility for any order is limited to the amount you paid for that order.</p>

<h2>Law</h2>
<p>These terms are governed by the laws of the State of Maryland, United States.</p>

<h2>Changes to these terms</h2>
<p>We may update these terms from time to time. The date at the top shows when they were last changed. Orders placed before a change follow the terms that applied at that time.</p>

<h2>Contact us</h2>
<p>Zalabia House Tea &amp; Coffee<br>{$contact}</p>
HTML;
}
