<?php
/**
 * Banner at the top of an inner page: title, intro and a photo.
 *
 * @package zalabia-house
 */

defined( 'ABSPATH' ) || exit;
$zh_slug = zh_section_page();
$zh_page = zh_section_pages()[ $zh_slug ];
?>
<section class="phero">
<div class="phero-bg" aria-hidden="true"><img src="<?php echo esc_url( zh_media( $zh_page['image'] . '.webp' ) ); ?>" alt="" width="900" height="900" fetchpriority="high" decoding="async"></div>
<div class="wrap">
<nav class="crumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a><span aria-hidden="true">/</span><span aria-current="page"><?php echo esc_html( get_the_title() ); ?></span></nav>
<h1><?php echo esc_html( get_the_title() ); ?></h1>
<p><?php echo esc_html( $zh_page['intro'] ); ?></p>
<div class="phero-ctas">
<?php if ( zh_has_shop() ) : ?><a class="btn b-gold mag" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>">Order online</a><?php endif; ?>
<a class="btn b-glass mag wa-order" href="#" target="_blank" rel="noopener"><svg width="20" height="20" aria-hidden="true"><use href="#wa"/></svg>Order on WhatsApp</a>
</div>
</div>
</section>
