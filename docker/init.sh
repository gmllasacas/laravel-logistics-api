#!/bin/sh

set -euo pipefail

echo "Waiting for the database service to become available ..."
while ! nc -z "${DB_HOST}" "${DB_PORT}"; do
  echo "Database unavailable. Retrying in 10 seconds...";
  sleep 10;
done;

echo "Connected to the database"

echo "Initialize"

php artisan config:clear
php artisan cache:clear

php artisan migrate --force

php artisan storage:link

php artisan optimize
php artisan config:cache

if [ ! -z ${USE_TEMP_ENVIRONMENT+x} ]; then
    echo "Generating passport keys"
    php artisan passport:install
fi

# TODO: To be removed once we move to prod.
export DOCS_ACCESS_PASS="c120beca30a8a0df6211875ed70ebb99"

# The following variables are common for all environments.
export FAREYE_TIME_OFFSET=1
export OPERATIONAL_START_TIME=11
export OPERATIONAL_END_TIME=23

supervisord -n -c /etc/supervisor/conf.d/supervisord.conf
