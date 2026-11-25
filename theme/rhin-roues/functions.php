<?php
// Bandeau de reassurance sur la fiche produit
add_action('woocommerce_single_product_summary', function () {
    echo '<p class="rr-bandeau">Livraison offerte dès 100 € d’achat · Retours sous 14 jours</p>';
}, 25);

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('rr-style', get_stylesheet_uri(), [], '1.0');
});