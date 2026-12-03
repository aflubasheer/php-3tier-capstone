#!/bin/sh
set -e

mkdir -p /var/www/inc

cat <<PHP > /var/www/inc/dbinfo.inc
<?php
define('DB_SERVER', '${DB_SERVER:-mysql}');
define('DB_USERNAME', '${DB_USERNAME:-root}');
define('DB_PASSWORD', '${DB_PASSWORD:-}');
define('DB_DATABASE', '${DB_DATABASE:-sample}');
?>
PHP

chmod 644 /var/www/inc/dbinfo.inc
exec docker-php-entrypoint apache2-foreground
