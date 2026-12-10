<?php
/**
 * Header.
 *
 * @package zalabia-house
 */

defined( 'ABSPATH' ) || exit;
$zh_home = is_front_page() ? '' : home_url( '/' );
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<svg width="0" height="0" style="position:absolute" aria-hidden="true">
<defs>
<radialGradient id="ball" cx="35%" cy="30%" r="75%"><stop offset="0" stop-color="#ffe6a0"/><stop offset=".45" stop-color="#ee9f22"/><stop offset="1" stop-color="#a1540a"/></radialGradient>
<linearGradient id="cupG" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#cd7a44"/><stop offset=".55" stop-color="#a85326"/><stop offset="1" stop-color="#6f3011"/></linearGradient>
<radialGradient id="beanG" cx="35%" cy="30%" r="80%"><stop offset="0" stop-color="#9a5a36"/><stop offset=".6" stop-color="#6a3519"/><stop offset="1" stop-color="#3d1c0b"/></radialGradient>
<radialGradient id="coffee" cx="50%" cy="40%" r="60%"><stop offset="0" stop-color="#c9894f"/><stop offset=".6" stop-color="#7a3f17"/><stop offset="1" stop-color="#3e1d09"/></radialGradient>
<symbol id="bean" viewBox="-30 -40 60 80"><ellipse rx="26" ry="36" fill="url(#beanG)"/><path d="M-3-33c10 14-12 26 0 40s-6 18 2 24" stroke="#2a1105" stroke-width="5" fill="none" stroke-linecap="round"/><ellipse cx="-11" cy="-14" rx="6" ry="11" fill="#c98b62" opacity=".35"/></symbol>
<symbol id="wa" viewBox="0 0 32 32"><path fill="#fff" d="M16 3a13 13 0 0 0-11.2 19.6L3 29l6.6-1.7A13 13 0 1 0 16 3zm0 23.6a10.6 10.6 0 0 1-5.4-1.5l-.4-.2-3.9 1 1-3.8-.2-.4A10.6 10.6 0 1 1 16 26.6zm5.8-7.9c-.3-.2-1.9-.9-2.2-1s-.5-.2-.7.2-.8 1-1 1.2-.4.2-.7.1a8.7 8.7 0 0 1-4.3-3.8c-.3-.6.3-.5.9-1.7.1-.2 0-.4 0-.6l-1-2.4c-.3-.6-.5-.5-.7-.5h-.6a1.2 1.2 0 0 0-.9.4 3.6 3.6 0 0 0-1.1 2.7 6.3 6.3 0 0 0 1.3 3.3 14.4 14.4 0 0 0 5.5 4.9c2 .9 2.8 1 3.9.8a3.3 3.3 0 0 0 2.1-1.5 2.7 2.7 0 0 0 .2-1.5c-.1-.2-.3-.3-.7-.5z"/></symbol>
<symbol id="ig" viewBox="0 0 24 24"><rect x="2.5" y="2.5" width="19" height="19" rx="5.5" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="12" r="4.3" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="17.6" cy="6.4" r="1.3" fill="currentColor"/></symbol>
<clipPath id="cupClip"><path d="M52 92h136c0 62-22 104-68 108-46-4-68-46-68-108z"/></clipPath>
</defs>
</svg>

<?php if ( is_front_page() ) : ?>
<div id="loader" role="status" aria-label="Loading Zalabia House">
<div class="in">
<div class="lcup">
<div class="orbit" aria-hidden="true">
<svg viewBox="-30 -40 60 80"><use href="#bean" x="-30" y="-40" width="60" height="80"/></svg>
<svg viewBox="-30 -40 60 80" style="transform:rotate(70deg)"><use href="#bean" x="-30" y="-40" width="60" height="80"/></svg>
<svg viewBox="-30 -40 60 80" style="transform:rotate(140deg)"><use href="#bean" x="-30" y="-40" width="60" height="80"/></svg>
<svg viewBox="-30 -40 60 80" style="transform:rotate(210deg)"><use href="#bean" x="-30" y="-40" width="60" height="80"/></svg>
<svg viewBox="-30 -40 60 80" style="transform:rotate(30deg) scale(.7)"><use href="#bean" x="-30" y="-40" width="60" height="80"/></svg>
<svg viewBox="-30 -40 60 80" style="transform:rotate(300deg) scale(.7)"><use href="#bean" x="-30" y="-40" width="60" height="80"/></svg>
</div>
<svg viewBox="0 0 240 240" aria-hidden="true">
<ellipse cx="120" cy="214" rx="86" ry="12" fill="#3a1d10" opacity=".12"/>
<path d="M186 110c26-8 38 14 30 32-7 15-24 22-40 22" fill="none" stroke="url(#cupG)" stroke-width="12" stroke-linecap="round"/>
<path d="M52 92h136c0 62-22 104-68 108-46-4-68-46-68-108z" fill="#fff" stroke="#a85326" stroke-width="5"/>
<g clip-path="url(#cupClip)"><g id="lfill" transform="translate(0 200)">
<path class="wave" d="M0 0q15-8 30 0t30 0t30 0t30 0t30 0t30 0t30 0t30 0t30 0t30 0t30 0v220h-330z" fill="#7a3f17"/>
<rect x="0" y="6" width="400" height="220" fill="url(#coffee)"/></g></g>
<path d="M88 180l32-26 32 26" fill="none" stroke="#fff" stroke-width="6" stroke-linecap="round" stroke-linejoin="round" opacity=".9"/>
<g class="lsteam" fill="none" stroke="#a85326" stroke-width="5" stroke-linecap="round" opacity=".6"><path d="M100 76c-10-13 10-18 0-32"/><path d="M120 72c-10-13 10-18 0-32"/><path d="M140 76c-10-13 10-18 0-32"/></g>
</svg>
</div>
<div class="lword" id="lword" aria-hidden="true"></div>
<div class="lmeta"><div class="lbar"><i id="lbar"></i></div><span class="lpct" id="lpct">0%</span></div>
</div>
</div>

<?php endif; ?>
<div class="prog" id="prog" aria-hidden="true"></div>
<div class="cur" id="cur" aria-hidden="true"></div><div class="cur-dot" id="curDot" aria-hidden="true"></div>
<div class="floatimg" id="floatimg" aria-hidden="true"><img alt="" id="floatsrc"></div>

<header class="top" id="top">
<nav class="nav" aria-label="Main">
<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>"><span class="lg logo"><?php echo zh_logo(); // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG. ?></span><span><?php echo zh_wordmark(); // phpcs:ignore WordPress.Security.EscapeOutput -- static markup. ?></span></a>
<ul id="zh-nav-list">
<li><a href="<?php echo esc_url( zh_link( 'menu' ) ); ?>"<?php echo 'menu' === zh_section_page() ? ' aria-current="page"' : ''; ?>>Menu</a></li>
<?php if ( zh_has_shop() ) : ?><li><a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"<?php echo ( function_exists( 'is_woocommerce' ) && ( is_shop() || is_product() || is_product_category() ) ) ? ' aria-current="page"' : ''; ?>>Shop</a></li><?php endif; ?>
<li><a href="<?php echo esc_url( zh_link( 'about' ) ); ?>"<?php echo 'about' === zh_section_page() ? ' aria-current="page"' : ''; ?>>Our story</a></li>
<li><a href="<?php echo esc_url( zh_link( 'gallery' ) ); ?>"<?php echo 'gallery' === zh_section_page() ? ' aria-current="page"' : ''; ?>>Gallery</a></li>
<li><a href="<?php echo esc_url( zh_link( 'party-trays' ) ); ?>"<?php echo 'party-trays' === zh_section_page() ? ' aria-current="page"' : ''; ?>>Party trays</a></li>
<li><a href="<?php echo esc_url( zh_link( 'contact' ) ); ?>"<?php echo 'contact' === zh_section_page() ? ' aria-current="page"' : ''; ?>>Contact</a></li>
</ul>
<span class="status" id="navStatus"><i></i><span></span></span>
<?php echo zh_cart_link(); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in the function. ?>
<button class="menu-toggle" type="button" aria-expanded="false" aria-controls="zh-nav-list" aria-label="Open menu"><span></span><span></span><span></span></button>
<a class="btn b-copper mag" href="<?php echo esc_url( zh_has_shop() ? wc_get_page_permalink( 'shop' ) : $zh_home . '#order' ); ?>">Order now</a>
</nav>
</header>

