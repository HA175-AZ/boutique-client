<?php
$noms = ['Vélos de ville', 'VTT et gravel', 'Accessoires'];
$cats = [];
foreach ($noms as $n) {
    $t = term_exists($n, 'product_cat');
    if (!$t) { $t = wp_insert_term($n, 'product_cat'); }
    $cats[$n] = (int) $t['term_id'];
}

$items = [
 ['Vélo de ville Kléber', 'RR-VIL-001', 549, 'Vélos de ville', 8, 'Cadre alu léger, 7 vitesses.', 'Un vélo urbain fiable pour la ville : garde-boues, porte-bagages et éclairage intégré.'],
 ['Vélo de ville Petite France', 'RR-VIL-002', 689, 'Vélos de ville', 5, 'Style rétro, cadre bas.', 'Cadre bas, selle confort et panier avant, pensé pour les ruelles de Strasbourg.'],
 ['Vélo électrique Orangerie', 'RR-VIL-003', 1490, 'Vélos de ville', 4, 'Assistance 250 W, 80 km d autonomie.', 'Moteur moyeu, batterie amovible et écran simple, idéal pour les trajets quotidiens.'],
 ['Vélo pliant Contades', 'RR-VIL-004', 429, 'Vélos de ville', 0, 'Se plie en 10 secondes.', 'Pliant et compact, il se range dans le tram ou sous un bureau.'],
 ['VTT Vosges', 'RR-VTT-001', 799, 'VTT et gravel', 6, 'VTT tout suspendu 29 pouces.', 'Fourche 120 mm, freins à disque hydrauliques, 12 vitesses pour les sentiers vosgiens.'],
 ['Gravel Ballon d Alsace', 'RR-VTT-002', 1190, 'VTT et gravel', 3, 'Gravel polyvalent route et chemin.', 'Cadre carbone, pneus 40 mm et freins à disque pour les longues sorties.'],
 ['VTT électrique Forêt-Noire', 'RR-VTT-003', 2290, 'VTT et gravel', 2, 'VTT électrique 500 Wh.', 'Moteur central puissant et grande batterie pour grimper sans effort.'],
 ['Casque Alsace', 'RR-ACC-001', 59, 'Accessoires', 25, 'Casque ventilé, tailles M et L.', 'Casque léger, ventilé et réglable, aux couleurs de la boutique.'],
 ['Antivol en U Rhin', 'RR-ACC-002', 39, 'Accessoires', 30, 'Antivol en U en acier trempé.', 'Antivol robuste avec support de cadre, bonne protection contre le vol.'],
 ['Sacoche Rhin', 'RR-ACC-003', 45, 'Accessoires', 15, 'Sacoche arrière 15 litres.', 'Sacoche étanche, fixation rapide sur porte-bagages.'],
 ['Kit éclairage Cathédrale', 'RR-ACC-004', 29, 'Accessoires', 40, 'Phare avant et feu arrière USB.', 'Kit rechargeable en USB, 3 modes d éclairage, visible à 200 mètres.'],
];

foreach ($items as $i) {
    if (wc_get_product_id_by_sku($i[1])) { continue; }
    $p = new WC_Product_Simple();
    $p->set_name($i[0]);
    $p->set_status('publish');
    $p->set_sku($i[1]);
    $p->set_regular_price((string) $i[2]);
    $p->set_tax_status('taxable');
    $p->set_manage_stock(true);
    $p->set_stock_quantity($i[4]);
    $p->set_category_ids([$cats[$i[3]]]);
    $p->set_short_description($i[5]);
    $p->set_description($i[6]);
    if ($i[1] === 'RR-VTT-003') {
        $p->set_sale_price('1990');
        $p->set_date_on_sale_from('2026-11-25');
        $p->set_date_on_sale_to('2026-12-06');
    }
    $p->save();
    echo "OK : {$i[0]}\n";
}