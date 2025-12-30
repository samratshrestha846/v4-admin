#!/bin/bash


DEPLOYMENT_GROUP_NAME=${DEPLOYMENT_GROUP_NAME:-"test"}

echo "Deployment Group Name: $DEPLOYMENT_GROUP_NAME"


if [[ "$DEPLOYMENT_GROUP_NAME" == *"uat"* ]]; then
  export APP_ENV="uat"
else
  export APP_ENV="test"
fi

# Save Environment Variable Globally
echo "APP_ENV=${APP_ENV}" >> /etc/environment
source /etc/environment

# Debug Output
echo "Environment variable set: APP_ENV=$APP_ENV"
