<?php
function rr_bandeau_html() {
    return '<p class="rr-bandeau">Livraison offerte dès 100 € d’achat · Retours sous 14 jours</p>';
}

// Gabarit classique
add_action('woocommerce_single_product_summary', function () {
    $GLOBALS['rr_bandeau_fait'] = true;
    echo rr_bandeau_html();
}, 25);

// Gabarit en blocs
add_filter('render_block', function ($content, $block) {
    if (($block['blockName'] ?? '') === 'woocommerce/add-to-cart-form' && empty($GLOBALS['rr_bandeau_fait'])) {
        $GLOBALS['rr_bandeau_fait'] = true;
        return $content . rr_bandeau_html();
    }
    return $content;
}, 10, 2);

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('rr-style', get_stylesheet_uri(), [], '1.1');
});