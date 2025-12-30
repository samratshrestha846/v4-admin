#!/bin/bash

# Define the working directory for the Laradock environment
WORK_DIR="/var/www/html/laradock"
TIMESTAMP=$(date +"%F_%H-%M")  # Include date and time

# File names for backups (without .gz suffix)
MYSQL_FILE_NAME="mysql_backup_${TIMESTAMP}.sql"
AUTH_FILE_NAME="auth_backup_${TIMESTAMP}.sql"
POSTGRES_FILE_NAME="postgres_backup_${TIMESTAMP}.dump"

# Local temporary file paths
MYSQL_BACKUP_FILE="/var/tmp/${MYSQL_FILE_NAME}"
AUTH_DB_BACKUP_FILE="/var/tmp/${AUTH_FILE_NAME}"
POSTGRES_BACKUP_FILE="/var/tmp/${POSTGRES_FILE_NAME}"

# Function to compress a file and return the new file name
compress_file() {
  local file="$1"
  echo "Compressing file: $file" >&2
  gzip "$file"
  echo "${file}.gz"
}

# Function to upload a file to S3 and verify the operation
upload_to_s3() {
  local local_file="$1"
  local remote_file="$2"
  echo "Uploading $local_file to s3://${AWS_BACKUP_BUCKET}/${remote_file} in region ${AWS_DEFAULT_REGION}..."
  aws s3 cp "$local_file" "s3://${AWS_BACKUP_BUCKET}/${remote_file}" --region "$AWS_DEFAULT_REGION"
  if [ $? -eq 0 ]; then
    echo "Upload of ${remote_file} successful."
  else
    echo "Failed to upload ${remote_file} to S3. Exiting."
    exit 1
  fi
}

# Function to verify that a file exists in S3
verify_s3_file() {
  local remote_file="$1"
  echo "Verifying s3://${AWS_BACKUP_BUCKET}/${remote_file}..."
  aws s3 ls "s3://${AWS_BACKUP_BUCKET}/${remote_file}" --region "$AWS_DEFAULT_REGION" > /dev/null
  if [ $? -eq 0 ]; then
    echo "${remote_file} exists in S3."
  else
    echo "${remote_file} not found in S3. Exiting."
    exit 1
  fi
}

# Function to remove a local file
remove_local_file() {
  local file="$1"
  echo "Removing local file: $file"
  rm "$file"
  if [ $? -eq 0 ]; then
    echo "Successfully removed $file."
  else
    echo "Failed to remove $file. Exiting."
    exit 1
  fi
}

# Change to Laradock directory
echo "Navigating to the Laradock directory..."
cd "$WORK_DIR" || { echo "Failed to navigate to $WORK_DIR. Exiting."; exit 1; }

# Source environment variables
echo "Sourcing .env file..."
source .env || { echo "Failed to source .env. Exiting."; exit 1; }

#############################################
# MySQL Backup Section
#############################################
echo "Starting MySQL database backup..."
mysqldump -h 127.0.0.1 -u root -p"$MYSQL_ROOT_PASSWORD" "$MYSQL_DATABASE" > "$MYSQL_BACKUP_FILE"
if [ $? -eq 0 ]; then
  echo "MySQL database backup created successfully: $MYSQL_BACKUP_FILE"
else
  echo "Failed to create MySQL database backup. Exiting."
  exit 1
fi

# Compress MySQL Backup
MYSQL_BACKUP_FILE=$(compress_file "$MYSQL_BACKUP_FILE")

#############################################
# Auth MySQL Backup Section
#############################################
echo "Starting Auth MySQL database backup..."
mysqldump -h 127.0.0.1 -u root -p"$MYSQL_ROOT_PASSWORD" "$AUTH_MYSQL_DATABASE" > "$AUTH_DB_BACKUP_FILE"
if [ $? -eq 0 ]; then
  echo "Auth MySQL database backup created successfully: $AUTH_DB_BACKUP_FILE"
else
  echo "Failed to create Auth MySQL database backup. Exiting."
  exit 1
fi

# Compress Auth Backup
AUTH_DB_BACKUP_FILE=$(compress_file "$AUTH_DB_BACKUP_FILE")

#############################################
# PostgreSQL Backup Section
#############################################
echo "Starting PostgreSQL database backup..."
PGPASSWORD="$POSTGRES_PASSWORD" pg_dump -h 127.0.0.1 -U "$POSTGRES_USER" -d "$POSTGRES_DB" -F c -b -v -f "$POSTGRES_BACKUP_FILE"
if [ $? -eq 0 ]; then
  echo "PostgreSQL database backup created successfully: $POSTGRES_BACKUP_FILE"
else
  echo "Failed to create PostgreSQL database backup. Exiting."
  exit 1
fi

# Compress PostgreSQL Backup
POSTGRES_BACKUP_FILE=$(compress_file "$POSTGRES_BACKUP_FILE")

#############################################
# Upload Backups to S3
#############################################
upload_to_s3 "$MYSQL_BACKUP_FILE" "${MYSQL_FILE_NAME}.gz"
upload_to_s3 "$AUTH_DB_BACKUP_FILE" "${AUTH_FILE_NAME}.gz"
upload_to_s3 "$POSTGRES_BACKUP_FILE" "${POSTGRES_FILE_NAME}.gz"

#############################################
# Verify Files in S3
#############################################
verify_s3_file "${MYSQL_FILE_NAME}.gz"
verify_s3_file "${AUTH_FILE_NAME}.gz"
verify_s3_file "${POSTGRES_FILE_NAME}.gz"

#############################################
# Cleanup Local Backup Files
#############################################
remove_local_file "$MYSQL_BACKUP_FILE"
remove_local_file "$AUTH_DB_BACKUP_FILE"
remove_local_file "$POSTGRES_BACKUP_FILE"

#############################################
# Cleanup Files Older Than 7 Days from S3
#############################################
echo "Cleaning up S3 files older than 7 days..."
aws s3 ls "s3://${AWS_BACKUP_BUCKET}/" --region "$AWS_DEFAULT_REGION" | while read -r line; do
  # Extract the file date and name
  file_date=$(echo "$line" | awk '{print $1" "$2}')
  file_name=$(echo "$line" | awk '{print $4}')

  # Skip if file_name is empty (directories or empty output)
  [ -z "$file_name" ] && continue

  # Convert file date to seconds since epoch
  file_timestamp=$(date -d "$file_date" +%s)
  current_timestamp=$(date +%s)
  file_age=$((current_timestamp - file_timestamp))

  if [ $file_age -gt 604800 ]; then
    echo "Deleting $file_name from S3..."
    aws s3 rm "s3://${AWS_BACKUP_BUCKET}/${file_name}" --region "$AWS_DEFAULT_REGION"
  fi
done

echo "Backup and cleanup process completed successfully."
