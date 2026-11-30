#!/usr/bin/env bash
#
# Zumbalu – Deployment (z. B. netcup Webhosting mit SSH-Zugang)
#
# Ablauf:
#   1. Lokale Prüfung: Tests + Code-Style
#   2. Frontend bauen (Vite -> public/build)
#   3. Dateien per rsync auf den Server übertragen (ohne .env, Datenbank, Logs, node_modules)
#   4. Auf dem Server: composer install --no-dev, migrate --force, Caches neu aufbauen
#
# Konfiguration in .deploy.env (wird NICHT eingecheckt), Beispiel:
#   DEPLOY_HOST="hosting123456@hosting123456.a2e7f.netcup.net"
#   DEPLOY_PATH="/zumbalu"                # Projektordner auf dem Server
#   DEPLOY_PHP="/usr/bin/php"             # PHP-CLI auf dem Server (passende Version!)
#   DEPLOY_COMPOSER="composer"            # oder z. B. "/usr/bin/php composer.phar"
#   DEPLOY_SSH_PORT="22"
#
# Hinweis netcup: Die Domain im CCP auf "<DEPLOY_PATH>/public" zeigen lassen.
# Auf dem Server einmalig .env anlegen (APP_ENV=production, APP_DEBUG=false, LEGAL_* ausfüllen).
#
# Aufruf:  ./deploy.sh            (vollständig)
#          ./deploy.sh --skip-tests
set -euo pipefail

cd "$(dirname "$0")"

if [[ ! -f .deploy.env ]]; then
    echo "Fehlt: .deploy.env (siehe Kommentar oben in deploy.sh)" >&2
    exit 1
fi
# shellcheck disable=SC1091
source .deploy.env

: "${DEPLOY_HOST:?DEPLOY_HOST fehlt in .deploy.env}"
: "${DEPLOY_PATH:?DEPLOY_PATH fehlt in .deploy.env}"
DEPLOY_PHP="${DEPLOY_PHP:-php}"
DEPLOY_COMPOSER="${DEPLOY_COMPOSER:-composer}"
DEPLOY_SSH_PORT="${DEPLOY_SSH_PORT:-22}"
SSH="ssh -p ${DEPLOY_SSH_PORT}"

step() { printf '\n\033[1;38;5;208m==> %s\033[0m\n' "$1"; }

if [[ "${1:-}" != "--skip-tests" ]]; then
    step "Tests"
    php artisan test
    step "Code-Style (Pint)"
    ./vendor/bin/pint --test
fi

step "Frontend bauen"
npm ci
npm run build
rm -f public/hot

step "Dateien übertragen nach ${DEPLOY_HOST}:${DEPLOY_PATH}"
rsync -az --delete -e "${SSH}" \
    --exclude '.git/' \
    --exclude '.env' \
    --exclude '.deploy.env' \
    --exclude 'node_modules/' \
    --exclude 'vendor/' \
    --exclude 'UI_Mockups/' \
    --exclude 'tests/' \
    --exclude 'public/hot' \
    --exclude 'database/database.sqlite' \
    --exclude 'storage/app/' \
    --exclude 'storage/framework/cache/data/' \
    --exclude 'storage/framework/sessions/' \
    --exclude 'storage/framework/views/' \
    --exclude 'storage/logs/' \
    --exclude 'start.bat' --exclude 'stop.bat' --exclude 'scripts/' \
    ./ "${DEPLOY_HOST}:${DEPLOY_PATH}/"

step "Server: Abhängigkeiten, Migrationen, Caches"
${SSH} "${DEPLOY_HOST}" bash -se <<REMOTE
set -euo pipefail
cd "${DEPLOY_PATH}"
mkdir -p storage/app/public storage/framework/{cache/data,sessions,views} storage/logs bootstrap/cache
${DEPLOY_COMPOSER} install --no-dev --optimize-autoloader --no-interaction
${DEPLOY_PHP} artisan down --retry=15 || true
${DEPLOY_PHP} artisan migrate --force
${DEPLOY_PHP} artisan optimize:clear
${DEPLOY_PHP} artisan optimize
${DEPLOY_PHP} artisan queue:restart || true
${DEPLOY_PHP} artisan up
REMOTE

step "Fertig – Zumbalu ist live."
echo "Tipp: Für Queue-Mails auf netcup einen Cronjob anlegen:"
echo "  * * * * * cd ${DEPLOY_PATH} && ${DEPLOY_PHP} artisan schedule:run >> /dev/null 2>&1"
