#!/bin/bash
# Load environment variables from .env file
if [ -f /var/www/html/laradock/.env ]; then
  # shellcheck disable=SC2046
  source /var/www/html/laradock/.env
  echo "Loaded environment variables from .env"
else
  echo ".env file not found."
  exit 1
fi


cd /var/www/html/laradock || exit

# Validate Docker containers
echo "Validating Docker containers..."

# Check if the necessary containers are running
#containers=("nginx" "mysql" "workspace" "certbot" "postgres-postgis")
containers=("nginx" "mysql" "workspace"  "postgres-postgis")

for container in "${containers[@]}"; do
    if ! docker-compose ps | grep -q "$container"; then
        echo "Error: $container is not running."
        exit 1
    fi
done

echo "All Docker containers are running."

# Validate that the web service is up
if curl -s --head https://$APP_DOMAIN  | grep "200 OK" > /dev/null; then
    echo "Web service is up and running."
else
    echo "Error: Web service is not running or not reachable."
    exit 1
fi

echo "Validation completed successfully."
