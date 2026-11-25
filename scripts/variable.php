<?php
if (wc_get_product_id_by_sku('RR-VIL-005')) { echo "Deja cree\n"; return; }
$cat = get_term_by('name', 'Vélos de ville', 'product_cat');

$p = new WC_Product_Variable();
$p->set_name('Vélo urbain Neudorf');
$p->set_status('publish');
$p->set_sku('RR-VIL-005');
$p->set_category_ids([(int) $cat->term_id]);
$p->set_short_description('Vélo urbain disponible en trois tailles.');
$p->set_description('Cadre aluminium, 8 vitesses, garde-boues et béquille. Choisis ta taille selon ta hauteur.');

$a = new WC_Product_Attribute();
$a->set_name('Taille');
$a->set_options(['S', 'M', 'L']);
$a->set_position(0);
$a->set_visible(true);
$a->set_variation(true);
$p->set_attributes([$a]);
$id = $p->save();

$vars = [['S', 'RR-VIL-005-S', 579, 5], ['M', 'RR-VIL-005-M', 589, 8], ['L', 'RR-VIL-005-L', 599, 3]];
foreach ($vars as $v) {
    $x = new WC_Product_Variation();
    $x->set_parent_id($id);
    $x->set_attributes(['taille' => $v[0]]);
    $x->set_sku($v[1]);
    $x->set_regular_price((string) $v[2]);
    $x->set_manage_stock(true);
    $x->set_stock_quantity($v[3]);
    $x->save();
}
WC_Product_Variable::sync($id);
echo "OK : produit variable cree\n";