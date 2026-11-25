<?php
$zone = new WC_Shipping_Zone();
$zone->set_zone_name('France');
$zone->add_location('FR', 'country');
$zone->save();

$a = $zone->add_shipping_method('flat_rate');
update_option("woocommerce_flat_rate_{$a}_settings", ['title' => 'Colissimo', 'tax_status' => 'taxable', 'cost' => '6.90']);

$b = $zone->add_shipping_method('flat_rate');
update_option("woocommerce_flat_rate_{$b}_settings", ['title' => 'Point relais', 'tax_status' => 'taxable', 'cost' => '4.90']);

$c = $zone->add_shipping_method('free_shipping');
update_option("woocommerce_free_shipping_{$c}_settings", ['title' => 'Livraison offerte', 'requires' => 'min_amount', 'min_amount' => '100']);

update_option('woocommerce_bacs_settings', ['enabled' => 'yes', 'title' => 'Virement bancaire', 'description' => 'Paiement par virement, la commande est expédiée à réception.']);
update_option('woocommerce_bacs_accounts', [['account_name' => 'Rhin et Roues', 'account_number' => '', 'sort_code' => '', 'bank_name' => 'Banque fictive', 'iban' => 'FR7600000000000000000000000', 'bic' => 'AAAAFRPP']]);
echo "OK : livraison et virement\n";