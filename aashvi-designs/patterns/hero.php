<?php
/**
 * Title: Aashvi hero banner
 * Slug: aashvi-designs/hero
 * Categories: aashvi, banner, featured
 * Keywords: hero, banner, cover, homepage
 * Viewport Width: 1400
 * Description: Homepage banner with the Malayalam welcome, tagline and two buttons. Replace the background with a 2400 x 1350 lifestyle photo with space on the left for text.
 */
?>
<!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/hero-kasavu.svg' ) ); ?>","dimRatio":0,"isUserOverlayColor":true,"focalPoint":{"x":0.5,"y":0.5},"minHeight":78,"minHeightUnit":"vh","contentPosition":"center left","isDark":false,"align":"full","className":"aashvi-hero","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"textColor":"contrast","layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull is-light has-custom-content-position is-position-center-left aashvi-hero has-contrast-color has-text-color" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70);min-height:78vh"><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/hero-kasavu.svg' ) ); ?>" style="object-position:50% 50%" data-object-fit="cover" data-object-position="50% 50%"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"align":"wide","layout":{"type":"constrained","contentSize":"600px","justifyContent":"left"}} -->
<div class="wp-block-group alignwide"><!-- wp:paragraph {"className":"is-style-aashvi-malayalam","textColor":"gold-deep"} -->
<p class="is-style-aashvi-malayalam has-gold-deep-color has-text-color">സ്വാഗതം <span class="aashvi-ml-meaning">Swagatham · welcome</span></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"fontSize":"display"} -->
<h1 class="wp-block-heading has-display-font-size">The weave of home.</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"accent-4","fontSize":"large"} -->
<p class="has-accent-4-color has-text-color has-large-font-size">Handwoven Kuthampully sarees, direct from the looms of Kerala to your door in the Gulf.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--40)"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/shop/">Shop sarees</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"aashvi-btn-whatsapp"} -->
<div class="wp-block-button aashvi-btn-whatsapp"><a class="wp-block-button__link wp-element-button" href="#whatsapp">Order on WhatsApp</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->

<!-- wp:separator {"align":"full","className":"is-style-aashvi-kasavu-border"} -->
<hr class="wp-block-separator alignfull has-alpha-channel-opacity is-style-aashvi-kasavu-border"/>
<!-- /wp:separator -->
