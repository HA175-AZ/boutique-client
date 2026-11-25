<?php
wp_mkdir_p(WPMU_PLUGIN_DIR);
$code = <<<'EOT'
<?php
add_action('phpmailer_init', function ($m) {
    $m->isSMTP();
    $m->Host = 'mailpit';
    $m->Port = 1025;
    $m->SMTPAuth = false;
    $m->SMTPAutoTLS = false;
});
add_filter('wp_mail_from', function () { return 'boutique@rhin-et-roues.example'; });
add_filter('wp_mail_from_name', function () { return 'Rhin & Roues'; });
EOT;
file_put_contents(WPMU_PLUGIN_DIR . '/mailpit.php', $code);
echo "OK : mu-plugin mailpit\n";