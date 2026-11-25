<?php
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

$groupes = [];
foreach (glob('/images/*.jpg') as $f) {
    $nom = basename($f, '.jpg');
    if (preg_match('/^(RR-[A-Z]+-\d{3})(?:_(\d))?$/', $nom, $m)) {
        $groupes[$m[1]][] = $f;
    }
}

foreach ($groupes as $sku => $fichiers) {
    sort($fichiers);
    $id = wc_get_product_id_by_sku($sku);
    if (!$id) { echo "SKU inconnu : $sku\n"; continue; }
    $p = wc_get_product($id);
    $galerie = [];
    foreach ($fichiers as $k => $f) {
        $tmp = wp_tempnam($f);
        copy($f, $tmp);
        $att = media_handle_sideload(['name' => basename($f), 'tmp_name' => $tmp], $id);
        if (is_wp_error($att)) { echo "Erreur $f : " . $att->get_error_message() . "\n"; continue; }
        update_post_meta($att, '_wp_attachment_image_alt', $p->get_name() . ($k ? ' (vue ' . ($k + 1) . ')' : ''));
        if ($k === 0) { $p->set_image_id($att); } else { $galerie[] = $att; }
    }
    if ($galerie) { $p->set_gallery_image_ids($galerie); }
    $p->save();
    echo "OK : $sku (" . count($fichiers) . " image(s))\n";
}