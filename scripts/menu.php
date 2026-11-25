<?php
$u = function ($k) { return wp_make_link_relative(get_permalink(wc_get_page_id($k))); };
$shop = $u('shop');
$header = <<<EOT
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"1rem","bottom":"1rem","left":"1.5rem","right":"1.5rem"}}},"backgroundColor":"blanc","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignfull has-blanc-background-color has-background" style="padding-top:1rem;padding-right:1.5rem;padding-bottom:1rem;padding-left:1.5rem">
<!-- wp:site-logo {"width":200} /-->
<!-- wp:navigation {"overlayMenu":"mobile","layout":{"type":"flex","justifyContent":"center"}} -->
<!-- wp:navigation-link {"label":"Accueil","url":"/","kind":"custom","isTopLevelLink":true} /-->
<!-- wp:navigation-link {"label":"Boutique","url":"{$shop}","kind":"custom","isTopLevelLink":true} /-->
<!-- /wp:navigation -->
<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:woocommerce/customer-account /--><!-- wp:woocommerce/mini-cart /--></div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
EOT;
file_put_contents('/var/www/html/wp-content/themes/rhin-roues/parts/header.html', $header);
$page = get_page_by_path('accueil');
if ($page) {
    wp_update_post(['ID' => $page->ID, 'post_content' => str_replace('href="/boutique/"', 'href="' . $shop . '"', $page->post_content)]);
}
echo "OK : menu ($shop)\n";