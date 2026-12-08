<?php
/**
 * Title: Aashvi header
 * Slug: aashvi-designs/header
 * Categories: header
 * Block Types: core/template-part/header
 * Inserter: false
 * Description: Announcement bar, search, logo, account, cart and menu.
 */
?>
<!-- wp:group {"className":"aashvi-announcement","style":{"spacing":{"padding":{"top":"0.55rem","bottom":"0.55rem"}},"typography":{"fontSize":"0.78rem","letterSpacing":"0.14em","textTransform":"uppercase"}},"backgroundColor":"accent-3","textColor":"base","layout":{"type":"constrained"}} -->
<div class="wp-block-group aashvi-announcement has-base-color has-accent-3-background-color has-text-color has-background" style="padding-top:0.55rem;padding-bottom:0.55rem;font-size:0.78rem;letter-spacing:0.14em;text-transform:uppercase"><!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">Delivered across the UAE in 2–4 days · Order on WhatsApp</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"aashvi-header","style":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"0"}},"border":{"bottom":{"color":"var:preset|color|accent-2","width":"1px"}}},"backgroundColor":"base","layout":{"type":"constrained"}} -->
<div class="wp-block-group aashvi-header has-base-background-color has-background" style="border-bottom-color:var(--wp--preset--color--accent-2);border-bottom-width:1px;padding-top:var(--wp--preset--spacing--30);padding-bottom:0"><!-- wp:group {"align":"wide","className":"aashvi-header__top","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide aashvi-header__top"><!-- wp:group {"className":"aashvi-header__left","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group aashvi-header__left"><!-- wp:search {"label":"Search","showLabel":false,"placeholder":"Search sarees","buttonText":"Search","buttonPosition":"button-only","buttonUseIcon":true,"isSearchFieldHidden":true,"query":{"post_type":"product"}} /--></div>
<!-- /wp:group -->

<!-- wp:group {"className":"aashvi-header__brand","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"center"}} -->
<div class="wp-block-group aashvi-header__brand"><!-- wp:image {"width":"170px","sizeSlug":"full","linkDestination":"custom","className":"aashvi-header__logo"} -->
<figure class="wp-block-image size-full is-resized aashvi-header__logo"><a href="/"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/aashvi-logo.webp' ) ); ?>" alt="Aashvi Designs" style="width:170px;height:auto"/></a></figure>
<!-- /wp:image -->

<!-- wp:site-title {"level":0,"textAlign":"center","className":"aashvi-header__wordmark"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"className":"aashvi-header__icons","style":{"spacing":{"blockGap":"0.25rem"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"right"}} -->
<div class="wp-block-group aashvi-header__icons"><!-- wp:woocommerce/customer-account {"displayStyle":"icon_only","iconStyle":"line","iconClass":"wc-block-customer-account__account-icon"} /-->

<!-- wp:woocommerce/mini-cart {"hasHiddenPrice":true} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","className":"aashvi-header__nav","style":{"spacing":{"padding":{"top":"var:preset|spacing|20","bottom":"var:preset|spacing|20"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"center"}} -->
<div class="wp-block-group alignwide aashvi-header__nav" style="padding-top:var(--wp--preset--spacing--20);padding-bottom:var(--wp--preset--spacing--20)"><!-- wp:navigation {"overlayMenu":"mobile","overlayBackgroundColor":"base","overlayTextColor":"contrast","layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"blockGap":"2rem"}}} -->
<!-- wp:navigation-link {"label":"Shop","url":"/shop/","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"New Arrivals","url":"/new-arrivals/","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"Best Sellers","url":"/best-sellers/","kind":"custom"} /-->

<!-- wp:navigation-submenu {"label":"Collections","url":"/shop/","kind":"custom"} -->
<!-- wp:navigation-link {"label":"Kasavu Classics","url":"/product-category/kasavu-classics/","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"Tissue \u0026 Coloured Border","url":"/product-category/tissue-coloured-border/","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"Set Mundu \u0026 Dhoti","url":"/product-category/set-mundu-dhoti/","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"Kalyanam","url":"/product-category/kalyanam/","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"Traditional Kuthampully","url":"/product-category/traditional-kuthampully/","kind":"custom"} /-->
<!-- /wp:navigation-submenu -->

<!-- wp:navigation-link {"label":"Festive","url":"/product-category/festive-collection/","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"Our Heritage","url":"/our-heritage/","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"Contact","url":"/contact-us/","kind":"custom"} /-->
<!-- /wp:navigation --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
