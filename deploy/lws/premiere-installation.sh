#!/bin/bash
# First switch from the old hand-made site to the GitHub version (run once).
# Before: git clone -b feat/seo-foundations <repo> ~/ffaci-nouveau
# The old site is kept in ~/ffaci-ancien-<date> for a rollback.
set -e

NOUVEAU="$HOME/ffaci-nouveau"
SITE="$HOME/htdocs/ffaci-platform"
ANCIEN="$HOME/ffaci-ancien-$(date +%Y%m%d-%H%M)"

echo "1/6 Installation des bibliotheques..."
cd "$NOUVEAU"
composer install --no-dev --optimize-autoloader --no-interaction

echo "2/6 Site en maintenance..."
cd "$SITE"
php artisan down || true

echo "3/6 Reprise du .env, des photos et des journaux..."
cp "$SITE/.env" "$NOUVEAU/.env"
rm -rf "$NOUVEAU/storage"
cp -a "$SITE/storage" "$NOUVEAU/storage"
if [ -d "$SITE/public/storage" ]; then cp -a "$SITE/public/storage" "$NOUVEAU/public/storage"; fi

echo "4/6 Protections .htaccess..."
cp "$NOUVEAU/deploy/lws/.htaccess-application" "$NOUVEAU/.htaccess"
cp "$HOME/htdocs/.htaccess" "$HOME/htaccess-racine-ancien"
cp "$NOUVEAU/deploy/lws/.htaccess" "$HOME/htdocs/.htaccess"

echo "5/6 Bascule vers la nouvelle version..."
mv "$SITE" "$ANCIEN"
mv "$NOUVEAU" "$SITE"
cd "$SITE"

php deploy/lws/reglages-production.php
if ! grep -q "^VAPID_PUBLIC_KEY=" .env; then
    echo "" >> .env
    php artisan notifications:cles --no-ansi | grep "^VAPID" >> .env
    echo "VAPID_SUBJECT=https://coffaci.com" >> .env
fi

echo "6/6 Mise a jour de la base et remise en ligne..."
php artisan migrate --force
php artisan optimize:clear
php artisan optimize
php artisan up

echo ""
echo "MISE A JOUR OK. Ancienne version gardee dans : $ANCIEN"
