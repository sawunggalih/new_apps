#!/bin/sh
set -eu

if [ ! -f .env ]; then
    cp .env.example .env
    chown www-data:www-data .env
fi

if ! grep -q '^APP_KEY=base64:' .env; then
    su-exec www-data php artisan key:generate --force --no-interaction
fi

exec "$@"
