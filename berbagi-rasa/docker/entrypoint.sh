#!/bin/sh
set -e

# The app filesystem is read-only for the runtime user except /tmp, so
# public uploads (storage/app/public, symlinked to /tmp/app-public in the
# image) must be created here on every container start.
# bootstrap/cache is symlinked to /tmp/bootstrap-cache for the same reason:
# Laravel writes packages.php/services.php manifests there on first boot
# (PackageManifest build), which fails on the read-only filesystem.
# /tmp/blade-cache holds compiled Blade views (VIEW_COMPILED_PATH).
mkdir -p /tmp/app-public/foods /tmp/bootstrap-cache /tmp/blade-cache
chown -R www-data:www-data /tmp/app-public /tmp/bootstrap-cache /tmp/blade-cache

exec docker-php-entrypoint apache2-foreground
