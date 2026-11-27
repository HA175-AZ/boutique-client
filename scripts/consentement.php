<?php

$page_id = (int) get_option('woocommerce_checkout_page_id');
$page = get_post($page_id);

if (!$page || $page->post_type !== 'page') {
    WP_CLI::error('Page de commande introuvable.');
}

function rr_activer_consentement(array &$blocks, bool &$found): bool
{
    $changed = false;

    foreach ($blocks as &$block) {
        if ($block['blockName'] === 'woocommerce/checkout-terms-block') {
            $found = true;

            if (($block['attrs']['checkbox'] ?? false) !== true) {
                $block['attrs']['checkbox'] = true;
                $changed = true;
            }
        }

        if (rr_activer_consentement($block['innerBlocks'], $found)) {
            $changed = true;
        }
    }

    return $changed;
}

$blocks = parse_blocks($page->post_content);
$found = false;

$changed = rr_activer_consentement($blocks, $found);

if (!$found) {
    WP_CLI::error('Bloc des conditions generales introuvable.');
}

if (!$changed) {
    WP_CLI::success('Consentement deja obligatoire.');
    return;
}

$result = wp_update_post(wp_slash([
    'ID' => $page_id,
    'post_content' => serialize_blocks($blocks)
]), true);

if (is_wp_error($result)) {
    WP_CLI::error($result->get_error_message());
}

WP_CLI::success('Consentement obligatoire active.');
