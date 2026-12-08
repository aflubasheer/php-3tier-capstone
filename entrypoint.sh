#!/bin/sh
set -e

mkdir -p /var/www/inc

cat <<PHP > /var/www/inc/dbinfo.inc
<?php
define('DB_SERVER', '${DB_HOST:-${DB_SERVER:-mysql}}');
define('DB_USERNAME', '${DB_USER:-${DB_USERNAME:-appuser}}');
define('DB_PASSWORD', '${DB_PASS:-${DB_PASSWORD:-apppassword}}');
define('DB_DATABASE', '${DB_NAME:-${DB_DATABASE:-capstone_db}}');
?>
PHP

chmod 644 /var/www/inc/dbinfo.inc
exec docker-php-entrypoint apache2-foreground
