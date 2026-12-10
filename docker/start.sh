#!/usr/bin/env sh
set -eu

if [ -n "${RENDER_EXTERNAL_URL:-}" ]; then
    export APP_URL="${APP_URL:-$RENDER_EXTERNAL_URL}"
    export ASSET_URL="${ASSET_URL:-$RENDER_EXTERNAL_URL}"
fi

export SESSION_SECURE_COOKIE="${SESSION_SECURE_COOKIE:-true}"

php artisan migrate --force

exec /usr/bin/supervisord -n -c /etc/supervisord.conf
