#!/bin/sh
set -e

# The app filesystem is read-only for the runtime user except /tmp, so
# public uploads (storage/app/public, symlinked to /tmp/app-public in the
# image) must be created here on every container start.
mkdir -p /tmp/app-public/foods
chown -R www-data:www-data /tmp/app-public

exec docker-php-entrypoint apache2-foreground
