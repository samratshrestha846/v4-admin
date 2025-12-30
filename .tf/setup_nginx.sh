#!/bin/bash


# Load environment variables from .env file
if [ -f /var/www/html/.env ]; then
  # shellcheck disable=SC2046
  source /var/www/html/.env
  echo "Loaded environment variables from .env"
else
  echo ".env file not found."
  exit 1
fi

# Debugging: Print APP_DOMAIN value
echo "APP_DOMAIN is set to: $APP_DOMAIN"

# Check if APP_DOMAIN is set
if [ -z "$APP_DOMAIN" ]; then
  echo "APP_DOMAIN is not set in .env file."
  exit 1
fi



# Update /etc/hosts to include the domain
if ! grep -q "$APP_DOMAIN" /etc/hosts; then
  echo "Updating /etc/hosts to include $APP_DOMAIN..."
  echo "127.0.0.1 $APP_DOMAIN" | sudo tee -a /etc/hosts
else
  echo "/etc/hosts already contains $APP_DOMAIN. Skipping."
fi


# Load environment variables override with application APP_ENV
source /etc/environment

# Update the Nginx site configuration for the domain
cd /var/www/html/laradock || exit
cp "/var/www/html/.devops/docker/server/conf/dev/${APP_ENV}.conf" nginx/sites/default.conf
