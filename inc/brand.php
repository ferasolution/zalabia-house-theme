<?php
/**
 * Logo and wordmark.
 *
 * @package zalabia-house
 */

defined( 'ABSPATH' ) || exit;

/**
 * Vector logo (rebuilt from the business card). Each call gets unique ids.
 *
 * @return string SVG markup.
 */
function zh_logo() {
	static $n = 0;
	$n++;
	return str_replace( '{id}', 'zhl' . $n, '<svg viewBox="0 0 240 240" role="img" aria-label="Zalabia House Tea and Coffee logo" style="width:100%;height:100%;display:block"><defs><path id="{id}t" d="M40 128a80 80 0 0 1 160 0"/><path id="{id}b" d="M38 140a82 82 0 0 0 164 0"/></defs><path d="M14 126A106 106 0 0 1 226 126" fill="none" stroke="#a85326" stroke-width="2.4" stroke-linecap="round"/><path d="M24 168A100 100 0 0 0 216 168" fill="none" stroke="#a85326" stroke-width="2.4" stroke-linecap="round"/><text font-family="Cinzel,Georgia,serif" font-weight="700" font-size="16" letter-spacing="2" fill="#3a1d10"><textPath href="#{id}t" startOffset="50%" text-anchor="middle"><tspan font-size="25">Z</tspan>ALABIA <tspan font-size="25">H</tspan>OUSE</textPath></text><text font-family="Cinzel,Georgia,serif" font-weight="700" font-size="15" letter-spacing="3" fill="#3a1d10"><textPath href="#{id}b" startOffset="50%" text-anchor="middle">TEA &amp; COFFEE</textPath></text><g fill="none" stroke="#a85326" stroke-width="3.2" stroke-linecap="round"><path d="M114 96c-6-7 6-10 0-17s4-9 2-13"/><path d="M125 96c-4-5 4-8 0-13"/></g><path d="M72 102h96c0 30-12 54-48 56-36-2-48-26-48-56z" fill="url(#cupG)"/><ellipse cx="120" cy="102" rx="48" ry="5" fill="#e9c9a8"/><path d="M166 110c18-6 26 6 20 18-5 10-16 14-26 14" fill="none" stroke="url(#cupG)" stroke-width="8" stroke-linecap="round"/><path d="M78 150l42-34 42 34" fill="none" stroke="#3a1a0a" stroke-width="6" stroke-linecap="round" stroke-linejoin="round"/><rect x="97" y="122" width="7" height="12" fill="#3a1a0a"/><g fill="#3a1a0a"><rect x="113" y="134" width="6" height="6"/><rect x="121" y="134" width="6" height="6"/><rect x="113" y="142" width="6" height="6"/><rect x="121" y="142" width="6" height="6"/></g></svg>' );
}

/**
 * The ZH wordmark: large Z and H, the rest in small capitals.
 *
 * @return string
 */
function zh_wordmark() {
	return '<span class="zh">Z<span class="s">alabia</span> H<span class="s">ouse</span></span>';
}
