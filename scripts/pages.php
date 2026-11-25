<?php
$pages = [
 'mentions' => ['Mentions légales', '<p>Rhin &amp; Roues, magasin de vélos à Strasbourg (boutique fictive créée pour un projet pédagogique).</p><p>Éditeur : Rhin &amp; Roues, 1 rue Exemple, 67000 Strasbourg. Contact : contact@example.com.</p><p>Hébergement : serveur local de démonstration.</p>'],
 'cgv' => ['Conditions générales de vente', '<p>Les prix sont en euros TTC. La livraison est possible en France métropolitaine (Colissimo ou point relais), gratuite dès 100 € d’achat.</p><p>Droit de rétractation : 14 jours après réception. Paiement par virement bancaire ou carte bancaire (mode test).</p>'],
 'confidentialite' => ['Politique de confidentialité', '<p>Nous collectons uniquement les données nécessaires au traitement des commandes (nom, adresse, e-mail). Elles ne sont jamais revendues.</p><p>Tu peux demander l’accès, la rectification ou la suppression de tes données à contact@example.com.</p>'],
];
$ids = [];
foreach ($pages as $slug => $p) {
    $existing = get_page_by_path($slug);
    if ($existing) { $ids[$slug] = $existing->ID; continue; }
    $ids[$slug] = wp_insert_post(['post_title' => $p[0], 'post_name' => $slug, 'post_content' => $p[1], 'post_status' => 'publish', 'post_type' => 'page']);
}
update_option('woocommerce_terms_page_id', $ids['cgv']);
update_option('wp_page_for_privacy_policy', $ids['confidentialite']);
echo "OK : pages legales (" . implode(', ', $ids) . ")\n";