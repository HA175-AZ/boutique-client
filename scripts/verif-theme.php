<?php
$t = wp_get_theme();
echo 'Actif : ' . $t->get_stylesheet() . ' | parent : ' . ($t->parent() ? $t->parent()->get_stylesheet() : 'AUCUN') . ' | theme en blocs : ' . (wp_is_block_theme() ? 'oui' : 'non') . "\n";
echo 'functions.php : ' . (file_exists(get_stylesheet_directory() . '/functions.php') ? 'present' : 'absent') . "\n";
echo 'index.html du parent : ' . (file_exists(get_theme_root() . '/twentytwentyfive/templates/index.html') ? 'present' : 'absent') . "\n";