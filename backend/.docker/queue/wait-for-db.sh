#!/bin/sh

echo "Waiting for MySQL..."
until php artisan migrate:status >/dev/null 2>&1; do
  sleep 2
done

echo "MySQL is ready, starting queue..."
exec php artisan queue:work --sleep=1 --tries=3 --timeout=90
