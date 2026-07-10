#!/bin/sh
set -e

# Ajustar permisos para que www-data pueda escribir en el proyecto
chown -R www-data:www-data /var/www/html
chown -R www-data:www-data /var/www/html/writable

exec "$@"
