<?php
$shop = get_permalink(wc_get_page_id('shop'));
echo "Boutique : $shop\n";

$page = get_page_by_path('accueil');
preg_match_all('/href="([^"]*)"/', $page->post_content, $m);
echo "Liens de l'accueil : " . implode(' | ', $m[1]) . "\n";
$c = preg_replace('#href="(/boutique/|/shop/|[^"]*/shop/?)"#', 'href="' . $shop . '"', $page->post_content);
wp_update_post(['ID' => $page->ID, 'post_content' => wp_slash($c)]);

$ht = '/var/www/html/.htaccess';
if (!file_exists($ht)) {
    $regles = <<<'EOT'
# BEGIN WordPress
<IfModule mod_rewrite.c>
RewriteEngine On
RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]
RewriteBase /
RewriteRule ^index\.php$ - [L]
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule . /index.php [L]
</IfModule>
# END WordPress
EOT;
    file_put_contents($ht, $regles);
    echo "OK : .htaccess recree\n";
}
flush_rewrite_rules(true);
echo "OK : lien et permaliens\n";