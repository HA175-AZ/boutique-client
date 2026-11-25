<?php
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/image.php';
add_filter('upload_mimes', function ($m) { $m['svg'] = 'image/svg+xml'; return $m; });
add_filter('wp_check_filetype_and_ext', function ($d, $f, $n) {
    if (substr($n, -4) === '.svg') { return ['ext' => 'svg', 'type' => 'image/svg+xml', 'proper_filename' => $n]; }
    return $d;
}, 10, 3);
$tmp = wp_tempnam('/images/logo.svg');
copy('/images/logo.svg', $tmp);
$id = media_handle_sideload(['name' => 'logo.svg', 'tmp_name' => $tmp], 0);
if (is_wp_error($id)) { echo 'Erreur : ' . $id->get_error_message() . "\n"; return; }
update_post_meta($id, '_wp_attachment_image_alt', 'Logo Rhin & Roues');
update_option('site_logo', $id);
echo "OK : logo $id\n";