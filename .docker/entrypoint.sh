#!/bin/sh
set -e

cd /var/www/html

run() {
    su-exec www-data "$@"
}

run php artisan optimize

case "$1" in
    serve)
        if [ "${RUN_MIGRATIONS:-false}" = "true" ]; then
            attempt=1
            until run php artisan migrate --force --no-interaction; do
                [ "$attempt" -ge 10 ] && echo "Migrasi gagal setelah $attempt percobaan" >&2 && exit 1
                echo "Database belum siap, coba lagi ($attempt)..." >&2
                attempt=$((attempt + 1))
                sleep 3
            done
        fi
        php-fpm -D
        exec nginx -g 'daemon off;'
        ;;
    scheduler)
        exec su-exec www-data php artisan schedule:work
        ;;
    *)
        exec "$@"
        ;;
esac
