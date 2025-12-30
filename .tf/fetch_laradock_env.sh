#!/bin/bash
cd /var/www/html/laradock || exit

# Load environment variables
source /etc/environment

echo "Fetching Laradock .env file for environment: $APP_ENV from AWS Secrets Manager..."

LARADOCK_ENV=$(aws secretsmanager get-secret-value --secret-id "/uhub-backend-${APP_ENV}-laradock-sm-1/env" --query "SecretString" --output text)

echo "$LARADOCK_ENV" > /var/www/html/laradock/.env

echo "Successfully fetched the .env file for $APP_ENV environment."
