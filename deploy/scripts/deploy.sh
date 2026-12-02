#!/usr/bin/env bash
# Zero-downtime-style release deploy for LamLab.
#
# Layout on the server:
#   /var/www/lamlab/releases/<timestamp>   one directory per release
#   /var/www/lamlab/shared/.env            production environment (never in git)
#   /var/www/lamlab/shared/storage         persistent storage (logs, private files, sessions)
#   /var/www/lamlab/current -> releases/<timestamp>
#
# Usage: deploy/scripts/deploy.sh <git-ref>
set -euo pipefail

APP_ROOT=/var/www/lamlab
REPO_URL=${REPO_URL:?Set REPO_URL to the git remote}
REF=${1:-main}
RELEASE="$APP_ROOT/releases/$(date +%Y%m%d%H%M%S)"

echo "→ Cloning $REF into $RELEASE"
git clone --depth 1 --branch "$REF" "$REPO_URL" "$RELEASE"
cd "$RELEASE"

ln -s "$APP_ROOT/shared/.env" .env
bash deploy/scripts/update-release.sh

echo "→ Switching release"
ln -s "$RELEASE" "$RELEASE.next"
mv -Tf "$RELEASE.next" "$APP_ROOT/current"
sudo systemctl reload "php$(php -r 'echo PHP_MAJOR_VERSION.".".PHP_MINOR_VERSION;')-fpm"
sudo -u www-data php artisan queue:restart

echo "→ Keeping the five most recent releases"
ls -1dt "$APP_ROOT"/releases/* | tail -n +6 | xargs -r rm -rf

echo "✓ Deployed $REF"
