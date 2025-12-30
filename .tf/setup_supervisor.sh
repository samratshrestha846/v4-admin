#!/bin/bash

cd /var/www/html/laradock || exit

# Copy laravel-worker.conf.example to laravel-worker.conf if it doesn't exist
if [ ! -f "laradock/php-worker/supervisord.d/laravel-worker.conf" ]; then
  echo "Copying laravel-worker.conf.example to laravel-worker.conf..."
  cp php-worker/supervisord.d/laravel-worker.conf.example php-worker/supervisord.d/laravel-worker.conf
else
  echo "laravel-worker.conf already exists. Skipping copy."
fi
