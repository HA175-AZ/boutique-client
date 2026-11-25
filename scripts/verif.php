<?php
foreach (wc_get_products(['limit' => -1]) as $p) {
    echo $p->get_sku() . ' : ' . ($p->get_image_id() ? 'image OK' : 'SANS IMAGE') . ' / galerie ' . count($p->get_gallery_image_ids()) . "\n";
}