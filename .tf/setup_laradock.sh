#!/bin/bash

# Set the working directory to the application root
cd /var/www/html || exit

# Check if the 'laradock' directory already exists and is not empty
if [ -d "laradock" ] && [ "$(ls -A laradock)" ]; then
  echo "Laradock is already set up. Skipping Laradock setup."
else
  echo "Setting up Laradock..."

  # Clone the Laradock repository
  git clone https://github.com/laradock/laradock.git

  # Navigate to the Laradock directory
  cd laradock || exit
fi

cp /var/www/html/docker-compose_dev_example.yml /var/www/html/laradock/docker-compose.yml
#cp /var/www/html/laradock/php-worker/supervisord.d/laravel-worker.conf.example /var/www/html/laradock/php-worker/supervisord.d/laravel-worker.conf
cp /var/www/html/.devops/docker/mysql/my.cnf /var/www/html/laradock/mysql/
