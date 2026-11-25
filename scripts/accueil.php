<?php
$contenu = <<<'EOT'
<!-- wp:cover {"customOverlayColor":"#1F4D3A","minHeight":380,"align":"full"} -->
<div class="wp-block-cover alignfull" style="min-height:380px"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim" style="background-color:#1F4D3A"></span><div class="wp-block-cover__inner-container">
<!-- wp:heading {"textAlign":"center","level":1,"textColor":"creme"} -->
<h1 class="wp-block-heading has-text-align-center has-creme-color has-text-color">Le vélo, version alsacienne</h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"align":"center","textColor":"creme"} -->
<p class="has-text-align-center has-creme-color has-text-color">Vélos de ville, VTT, gravel et accessoires, choisis et réglés à Strasbourg.</p>
<!-- /wp:paragraph -->
<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"rouge-gres","textColor":"blanc"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-blanc-color has-rouge-gres-background-color has-text-color has-background wp-element-button" href="/boutique/">Voir les vélos</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
</div></div>
<!-- /wp:cover -->

<!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center">Nos vélos du moment</h2>
<!-- /wp:heading -->
<!-- wp:shortcode -->
[products limit="4" columns="4"]
<!-- /wp:shortcode -->

<!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center">Nos catégories</h2>
<!-- /wp:heading -->
<!-- wp:shortcode -->
[product_categories number="3" columns="3" hide_empty="1"]
<!-- /wp:shortcode -->

<!-- wp:columns {"align":"wide"} -->
<div class="wp-block-columns alignwide">
<!-- wp:column --><div class="wp-block-column"><!-- wp:heading {"level":3} --><h3 class="wp-block-heading">Livraison offerte</h3><!-- /wp:heading --><!-- wp:paragraph --><p>Dès 100 € d’achat, partout en France.</p><!-- /wp:paragraph --></div><!-- /wp:column -->
<!-- wp:column --><div class="wp-block-column"><!-- wp:heading {"level":3} --><h3 class="wp-block-heading">Retours sous 14 jours</h3><!-- /wp:heading --><!-- wp:paragraph --><p>Tu changes d’avis ? On reprend ton vélo.</p><!-- /wp:paragraph --></div><!-- /wp:column -->
<!-- wp:column --><div class="wp-block-column"><!-- wp:heading {"level":3} --><h3 class="wp-block-heading">Paiement sécurisé</h3><!-- /wp:heading --><!-- wp:paragraph --><p>Virement ou carte bancaire, en toute sécurité.</p><!-- /wp:paragraph --></div><!-- /wp:column -->
</div>
<!-- /wp:columns -->
EOT;
$page = get_page_by_path('accueil');
$args = ['post_title' => 'Accueil', 'post_name' => 'accueil', 'post_content' => $contenu, 'post_status' => 'publish', 'post_type' => 'page'];
if ($page) { $args['ID'] = $page->ID; $id = wp_update_post($args); } else { $id = wp_insert_post($args); }
update_option('show_on_front', 'page');
update_option('page_on_front', $id);
echo "OK : accueil ($id)\n";