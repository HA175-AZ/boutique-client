#!/usr/bin/env bash
set -euo pipefail
export MSYS_NO_PATHCONV=1
cd "$(dirname "$0")/.."

OLD_URL="${OLD_URL:-http://localhost:8080}"
NEW_URL="${NEW_URL:-http://localhost:8080}"
BASE="$(basename "$(ls -1 sauvegardes/base-*.sql | sort | tail -n 1)")"
DATE="${BASE#base-}"
DATE="${DATE%.sql}"
MEDIAS="medias-${DATE}.tar.gz"

wp() { docker compose run --rm -T cli wp "$@"; }

docker compose up -d
echo "Attente de la base..."
until wp db check >/dev/null 2>&1; do sleep 3; done

wp db import "/sauvegardes/$BASE"
if [ "$OLD_URL" != "$NEW_URL" ]; then
  wp search-replace "$OLD_URL" "$NEW_URL" --all-tables
fi

wp plugin install woocommerce --activate
wp plugin install woocommerce-gateway-stripe --activate
wp theme install twentytwentyfive
wp theme activate rhin-roues
wp language core install fr_FR --activate
wp language plugin install woocommerce fr_FR
docker compose run --rm -T cli tar -xzf "/sauvegardes/$MEDIAS" -C /var/www/html/wp-content
wp eval-file /scripts/mailpit.php
wp eval-file /scripts/consentement.php
wp rewrite flush

echo "Restauration terminee : $NEW_URL"
