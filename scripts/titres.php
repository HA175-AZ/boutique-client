<?php
$titres = ['shop' => 'Boutique', 'cart' => 'Panier', 'checkout' => 'Commande', 'myaccount' => 'Mon compte'];
foreach ($titres as $k => $t) {
    $id = wc_get_page_id($k);
    if ($id > 0) { wp_update_post(['ID' => $id, 'post_title' => $t]); }
}
echo "OK : titres des pages\n";