#!/bin/bash
cd /var/www/html || exit
# Load environment variables
source /etc/environment

echo "Fetching application .env file for environment: $APP_ENV from AWS Secrets Manager..."
LARAVEL_ENV=$(aws secretsmanager get-secret-value --secret-id "/uhub-backend-${APP_ENV}-sm-1/env" --query "SecretString" --output text)
echo "$LARAVEL_ENV" > /var/www/html/.env
