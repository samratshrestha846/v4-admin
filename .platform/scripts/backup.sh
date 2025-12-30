#!/bin/bash

# Define the working directory for the Laradock environment
WORK_DIR="/var/www/html"
TIMESTAMP=$(date +"%F_%H-%M")  # Include date and time
MYSQL_BACKUP_FILE="/var/backups/mysql_backup_$TIMESTAMP.sql"
AUTH_BACKUP_FILE="/var/backups/auth_backup_$TIMESTAMP.sql"
POSTGRES_BACKUP_FILE="/var/backups/postgres_backup_$TIMESTAMP.dump"
# Since /tmp has limit of 2gb, our overall back size is greater than 2gb
# using our own backup folder
BACKUP_TEMP_DIR=/var/backups
###helper
cleanup_backup_directory(){
    echo "Cleanup back up directory"
    rm -rf "${BACKUP_TEMP_DIR:?}/"*
}

cleanup_backup_directory
mkdir -p ${BACKUP_TEMP_DIR}

# Change to project directory
echo "Navigating to the project directory..."
cd "$WORK_DIR" || { echo "Failed to navigate to $WORK_DIR. Exiting."; exit 1; }

# Source environment variables
echo "Sourcing .env file..."
source .env || { echo "Failed to source .env. Exiting."; exit 1; }

# Assign back variable
AWS_BACKUP_BUCKET="${AWS_BUCKET}-backup"
# MySQL Backup Section
echo "Starting MySQL database backup..."
mysqldump -h "$DB_HOST" -u "$DB_USERNAME" -p"$DB_PASSWORD" "$DB_DATABASE" > "$MYSQL_BACKUP_FILE"
if [ $? -eq 0 ]; then
  echo "MySQL database backup created successfully: $MYSQL_BACKUP_FILE"
else
  echo "Failed to create MySQL database backup. Exiting."
  exit 1
fi

# AUTH MySQL Backup Section
echo "Starting AUTH MySQL database backup..."
mysqldump -h "$DB_AUTH_HOST" -u "$DB_AUTH_USERNAME" -p"$DB_AUTH_PASSWORD" "$DB_AUTH_DATABASE" > "$AUTH_BACKUP_FILE"
if [ $? -eq 0 ]; then
  echo "AUTH MySQL database backup created successfully: $AUTH_BACKUP_FILE"
else
  echo "Failed to create AUTH MySQL database backup. Exiting."
  exit 1
fi

# PostgreSQL Backup Section
echo "Starting PostgreSQL database backup..."
PGPASSWORD="$DB_PASSWORD_POSTGRES" pg_dump -h "$DB_HOST_POSTGRES" -U "$DB_USERNAME_POSTGRES" -d "$DB_DATABASE_POSTGRES" -F c -b -v -f "$POSTGRES_BACKUP_FILE"
if [ $? -eq 0 ]; then
  echo "PostgreSQL database backup created successfully: $POSTGRES_BACKUP_FILE"
else
  echo "Failed to create PostgreSQL database backup. Exiting."
  exit 1
fi

# Upload MySQL backup to S3
echo "Uploading MySQL backup file to S3 bucket: $AWS_BACKUP_BUCKET..."
aws s3 cp "$MYSQL_BACKUP_FILE" s3://"$AWS_BACKUP_BUCKET"/mysql_backup_"$TIMESTAMP".sql --region "$AWS_DEFAULT_REGION"
if [ $? -eq 0 ]; then
  echo "MySQL backup file uploaded successfully to S3."
else
  echo "Failed to upload MySQL backup file to S3. Exiting."
  exit 1
fi

# Upload Auth MySQL backup to S3
echo "Uploading Auth MySQL backup file to S3 bucket: $AWS_BACKUP_BUCKET..."
aws s3 cp "$AUTH_BACKUP_FILE" s3://"$AWS_BACKUP_BUCKET"/auth_backup_"$TIMESTAMP".sql --region "$AWS_DEFAULT_REGION"
if [ $? -eq 0 ]; then
  echo "Auth MySQL backup file uploaded successfully to S3."
else
  echo "Failed to upload Auth MySQL backup file to S3. Exiting."
  exit 1
fi

# Upload PostgreSQL backup to S3
echo "Uploading PostgreSQL backup file to S3 bucket: $AWS_BACKUP_BUCKET..."
aws s3 cp "$POSTGRES_BACKUP_FILE" s3://"$AWS_BACKUP_BUCKET"/postgres_backup_"$TIMESTAMP".dump --region "$AWS_DEFAULT_REGION"
if [ $? -eq 0 ]; then
  echo "PostgreSQL backup file uploaded successfully to S3."
else
  echo "Failed to upload PostgreSQL backup file to S3. Exiting."
  exit 1
fi

# Verify if the MySQL file exists in the S3 bucket
echo "Verifying that the MySQL backup file exists in the S3 bucket..."
aws s3 ls s3://"$AWS_BACKUP_BUCKET"/mysql_backup_"$TIMESTAMP".sql --region "$AWS_DEFAULT_REGION"
if [ $? -eq 0 ]; then
  echo "MySQL backup file exists in the S3 bucket."
else
  echo "MySQL backup file not found in the S3 bucket. Exiting."
  exit 1
fi
# Verify if the Auth MySQL file exists in the S3 bucket
echo "Verifying that the MySQL backup file exists in the S3 bucket..."
aws s3 ls s3://"$AWS_BACKUP_BUCKET"/auth_backup_"$TIMESTAMP".sql --region "$AWS_DEFAULT_REGION"
if [ $? -eq 0 ]; then
  echo "Auth MySQL backup file exists in the S3 bucket."
else
  echo "Auth MySQL backup file not found in the S3 bucket. Exiting."
  exit 1
fi

# Verify if the PostgreSQL file exists in the S3 bucket
echo "Verifying that the PostgreSQL backup file exists in the S3 bucket..."
aws s3 ls s3://"$AWS_BACKUP_BUCKET"/postgres_backup_"$TIMESTAMP".dump --region "$AWS_DEFAULT_REGION"
if [ $? -eq 0 ]; then
  echo "PostgreSQL backup file exists in the S3 bucket."
else
  echo "PostgreSQL backup file not found in the S3 bucket. Exiting."
  exit 1
fi

# Remove the local MySQL backup file
echo "Removing local MySQL backup file: $MYSQL_BACKUP_FILE..."
rm "$MYSQL_BACKUP_FILE"
if [ $? -eq 0 ]; then
  echo "Local MySQL backup file removed successfully."
else
  echo "Failed to remove local MySQL backup file. Exiting."
  exit 1
fi

# Remove the local Auth MySQL backup file
echo "Removing local Auth MySQL backup file: $AUTH_BACKUP_FILE..."
rm "$AUTH_BACKUP_FILE"
if [ $? -eq 0 ]; then
  echo "Local Auth MySQL backup file removed successfully."
else
  echo "Failed to remove local Auth MySQL backup file. Exiting."
  exit 1
fi

# Remove the local PostgreSQL backup file
echo "Removing local PostgreSQL backup file: $POSTGRES_BACKUP_FILE..."
rm "$POSTGRES_BACKUP_FILE"
if [ $? -eq 0 ]; then
  echo "Local PostgreSQL backup file removed successfully."
else
  echo "Failed to remove local PostgreSQL backup file. Exiting."
  exit 1
fi

# Cleanup files older than 7 days from S3
echo "Removing files older than 7 days from S3 bucket..."
aws s3 ls s3://"$AWS_BACKUP_BUCKET"/ --region "$AWS_DEFAULT_REGION" | while read -r line; do
  # Extract the file date and name
  file_date=$(echo "$line" | awk '{print $1" "$2}')
  file_name=$(echo "$line" | awk '{print $4}')

  # Skip if file_name is empty (happens with directories or empty output)
  if [ -z "$file_name" ]; then
    continue
  fi

  # Convert file date to seconds since epoch
  file_timestamp=$(date -d "$file_date" +%s)
  current_timestamp=$(date +%s)

  # Calculate the file age in seconds (7 days = 604800 seconds)
  file_age=$((current_timestamp - file_timestamp))

  if [ $file_age -gt 604800 ]; then
    # If file is older than 7 days, delete it
    echo "Deleting $file_name from S3..."
    aws s3 rm s3://"$AWS_BACKUP_BUCKET"/"$file_name" --region "$AWS_DEFAULT_REGION"
  fi
done
cleanup_backup_directory
echo "Backup and cleanup process completed successfully."
