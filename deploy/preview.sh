#!/bin/bash
set -eu
install -d -o mysql -g mysql /run/mysqld
if [ ! -d /var/lib/mysql/mysql ]; then
    mariadb-install-db --user=mysql --datadir=/var/lib/mysql
fi
mariadbd --user=mysql --bind-address=127.0.0.1 --innodb-buffer-pool-size=48M --max-connections=20 --performance-schema=OFF &
for attempt in {1..45}; do
    if mariadb-admin ping --silent; then break; fi
    sleep 1
done
export DB_HOST=127.0.0.1 DB_PORT=3306 DB_USER=sairan SAIRAN_PREVIEW=1
export DB_PASSWORD=$(php -r 'echo bin2hex(random_bytes(24));')
if ! mariadb sairan -e 'SELECT id FROM users LIMIT 1' >/dev/null 2>&1; then
    mariadb < /opt/sairan/schema.sql
fi
mariadb <<SQL
CREATE OR REPLACE USER 'sairan'@'127.0.0.1' IDENTIFIED BY '$DB_PASSWORD';
GRANT SELECT,INSERT,UPDATE ON sairan.* TO 'sairan'@'127.0.0.1';
SQL
exec apache2-foreground
