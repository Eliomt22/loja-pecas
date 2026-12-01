#!/bin/sh
set -e

# Porta definida pelo Render
PORTA="${PORT:-10000}"
sed -i "s/^Listen .*/Listen ${PORTA}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:.*>/<VirtualHost *:${PORTA}>/" /etc/apache2/sites-available/000-default.conf

# Certificado do Aiven, adicionado no Render como "Secret File" chamado ca.pem
if [ -f /etc/secrets/ca.pem ]; then
    cp /etc/secrets/ca.pem storage/ca.pem
    chmod 644 storage/ca.pem
    export MYSQL_ATTR_SSL_CA=/var/www/html/storage/ca.pem
fi

php artisan config:cache
php artisan migrate --force
php artisan db:seed --force
php artisan view:cache
chown -R www-data:www-data storage bootstrap/cache

exec apache2-foreground
