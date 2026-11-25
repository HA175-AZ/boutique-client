<?php
foreach (get_terms(['taxonomy' => 'product_cat', 'hide_empty' => true]) as $t) {
    $ids = get_posts(['post_type' => 'product', 'numberposts' => 1, 'fields' => 'ids', 'orderby' => 'ID', 'order' => 'ASC',
        'tax_query' => [['taxonomy' => 'product_cat', 'field' => 'term_id', 'terms' => $t->term_id]]]);
    if (!$ids) { continue; }
    $img = get_post_thumbnail_id($ids[0]);
    if ($img) { update_term_meta($t->term_id, 'thumbnail_id', $img); echo "OK : {$t->name}\n"; }
}