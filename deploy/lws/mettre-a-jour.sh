#!/bin/bash
# Every later update: fetches the latest code from GitHub and applies it.
# Usage: bash ~/htdocs/ffaci-platform/deploy/lws/mettre-a-jour.sh
set -e

cd "$HOME/htdocs/ffaci-platform"

php artisan down || true
trap 'echo "ERREUR : la mise a jour s arrete. Le site reste en maintenance, envoyez le message ci-dessus."' ERR

git pull --ff-only
composer install --no-dev --optimize-autoloader --no-interaction
php artisan migrate --force
php artisan optimize:clear
php artisan optimize
php artisan up

echo ""
echo "MISE A JOUR OK"
