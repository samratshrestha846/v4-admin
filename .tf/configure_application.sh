#!/bin/bash

cd /var/www/html/laradock || exit

# providing permission to laradock
chown -R 1000:1000 /var/www/html/

# Start the Docker containers
# only needed when we need to add new service to our application foreg adding supervisor, php-worker
docker-compose up -d nginx mysql workspace certbot postgres-postgis php-worker
echo "Docker containers started successfully."

# Check if composer dependencies need to be installed
echo "Running composer update..."
docker-compose exec --user=laradock workspace bash -c "composer update"
echo "Composer update completed successfully."

# Run database migrations and seeders
echo "Running migrations and seeders..."
docker-compose exec --user=laradock workspace bash -c "php artisan optimize:clear"
docker-compose exec --user=laradock workspace bash -c "php artisan module:enable"
docker-compose exec --user=laradock workspace bash -c "php artisan migrate"
docker-compose exec --user=laradock workspace bash -c "php artisan db:seed"
docker-compose exec --user=laradock workspace bash -c "php artisan l5-swagger:generate"
docker-compose exec --user=laradock workspace bash -c "php artisan queue:restart"

echo "Migrations and seeders completed successfully."
#reload nginx
docker-compose exec nginx sh -c "nginx -s reload"
#echo "Running npm install and run build"
#docker-compose exec --user=laradock workspace bash -c "npm install && npm run build"
#echo "NPM install and run build completed successfully."
