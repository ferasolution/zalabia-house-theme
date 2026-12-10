<?php
/**
 * Footer.
 *
 * @package zalabia-house
 */

defined( 'ABSPATH' ) || exit;
?>


<footer>
<div class="wrap">
<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>"><span class="lg logo"><?php echo zh_logo(); // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG. ?></span><span><?php echo zh_wordmark(); // phpcs:ignore WordPress.Security.EscapeOutput -- static markup. ?><small>No regrets, just dessert.</small></span></a>
<nav aria-label="Footer"><a href="<?php echo esc_url( zh_link( 'menu' ) ); ?>">Menu</a><?php if ( zh_has_shop() ) : ?><a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>">Shop</a><?php endif; ?><a href="<?php echo esc_url( zh_link( 'about' ) ); ?>">Our story</a><a href="<?php echo esc_url( zh_link( 'gallery' ) ); ?>">Gallery</a><a href="<?php echo esc_url( zh_link( 'party-trays' ) ); ?>">Party trays</a><a href="<?php echo esc_url( zh_link( 'contact' ) ); ?>">Contact</a><a class="ig-link" href="<?php echo esc_url( zh_opt( 'instagram' ) ); ?>" target="_blank" rel="noopener">Instagram</a></nav>
</div>
<div class="giant" aria-hidden="true"><span data-t="Z"></span><span class="s" data-t="ALABIA"></span> <span data-t="H"></span><span class="s" data-t="OUSE"></span></div>
<div class="base"><span>© <?php echo esc_html( gmdate( 'Y' ) ); ?> Zalabia House. All rights reserved.</span><span class="legal"><a href="<?php echo esc_url( get_privacy_policy_url() ? get_privacy_policy_url() : home_url( '/privacy-policy/' ) ); ?>">Privacy Policy</a><a href="<?php echo esc_url( home_url( '/terms-of-service/' ) ); ?>">Terms of Service</a></span><span>Website by <a href="https://www.ferasolution.com" target="_blank" rel="noopener">Fera Solution</a></span></div>
</footer>

<a class="wa-float wa-link" href="<?php echo esc_url( 'https://wa.me/' . zh_wa_number() ); ?>" target="_blank" rel="noopener" aria-label="Chat with Zalabia House on WhatsApp"><svg><use href="#wa"/></svg></a>

<script>
(function(){var t=document.querySelector('.menu-toggle'),h=document.getElementById('top');if(!t||!h)return;
function set(o){h.classList.toggle('open',o);t.setAttribute('aria-expanded',o?'true':'false');t.setAttribute('aria-label',o?'Close menu':'Open menu');}
t.addEventListener('click',function(){set(!h.classList.contains('open'));});
document.addEventListener('keydown',function(e){if(e.key==='Escape')set(false);});
h.querySelectorAll('#zh-nav-list a').forEach(function(a){a.addEventListener('click',function(){set(false);});});})();
</script>
<?php wp_footer(); ?>
</body>
</html>
