#!/bin/bash
# this script is used for codebuild Buildspec. previously it was handle as list of sed command to replace
# Ensure the .env file exists
if [ ! -f .env ]; then
  echo ".env file not found!"
  exit 1
fi

# Read environment variables from Terraform and update .env file
while IFS='=' read -r key value; do
  # Skip empty lines and comments
  [[ -z "$key" || "$key" =~ ^# ]] && continue
  # Update the .env file with the provided values
  if [[ ! -z "${!key}" ]]; then
    sed -i "s|^${key}=.*|${key}=${!key}|g" .env
  fi
done < .env
