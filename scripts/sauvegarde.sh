#!/usr/bin/env bash
set -euo pipefail
export MSYS_NO_PATHCONV=1
cd "$(dirname "$0")/.."
D="$(date +%F)"
mkdir -p sauvegardes

# la base : produits, commandes, reglages, pages
docker compose run --rm -T cli wp db export "/sauvegardes/base-$D.sql"

# les medias : images des produits, logo
docker compose run --rm -T cli tar -czf "/sauvegardes/medias-$D.tar.gz" -C /var/www/html/wp-content uploads

echo "Sauvegarde terminee : sauvegardes/base-$D.sql et medias-$D.tar.gz"