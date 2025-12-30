#!/bin/bash

# Define working directory (for example, where your .env file is located)
WORK_DIR="/var/www/html/laradock"

# Change to working directory
echo "Navigating to the Laradock directory..."
cd "$WORK_DIR" || { echo "Failed to navigate to $WORK_DIR. Exiting."; exit 1; }

# Source environment variables from .env file
echo "Sourcing .env file..."
source .env || { echo "Failed to source .env. Exiting."; exit 1; }

#############################################
# Function to download a file from S3
#############################################
download_from_s3() {
  local remote_file="$1"
  local local_file="$2"
  echo "Downloading s3://${AWS_BACKUP_BUCKET}/${remote_file} to ${local_file}..."
  aws s3 cp "s3://${AWS_BACKUP_BUCKET}/${remote_file}" "${local_file}" --region "$AWS_DEFAULT_REGION"
  # shellcheck disable=SC2181
  if [ $? -ne 0 ]; then
    echo "Failed to download ${remote_file} from S3. Exiting."
    exit 1
  fi
}

#############################################
# Function to decompress a gzipped file
#############################################
decompress_file() {
  local file="$1"
  echo "Decompressing file: $file..."
  gunzip -f "$file"
  local decompressed="${file%.gz}"
  echo "$decompressed"
}

#############################################
# Function to restore a MySQL database
#############################################
restore_mysql() {
  local backup_file="$1"
  echo "Restoring MySQL database ($MYSQL_DATABASE) from $backup_file..."
  mysql -h 127.0.0.1 -u root -p"$MYSQL_ROOT_PASSWORD" "$MYSQL_DATABASE" < "$backup_file"
  # shellcheck disable=SC2181
  if [ $? -eq 0 ]; then
    echo "MySQL database restored successfully."
  else
    echo "Failed to restore MySQL database. Exiting."
    exit 1
  fi
}

#############################################
# Function to restore an Auth MySQL database
#############################################
restore_auth_mysql() {
  local backup_file="$1"
  echo "Restoring Auth MySQL database ($AUTH_MYSQL_DATABASE) from $backup_file..."
  mysql -h 127.0.0.1 -u root -p"$MYSQL_ROOT_PASSWORD" "$AUTH_MYSQL_DATABASE" < "$backup_file"
  # shellcheck disable=SC2181
  if [ $? -eq 0 ]; then
    echo "Auth MySQL database restored successfully."
  else
    echo "Failed to restore Auth MySQL database. Exiting."
    exit 1
  fi
}

#############################################
# Function to restore a postgresql database
#############################################
restore_postgres() {
  local backup_file="$1"

  # Check that the backup file exists
  if [ ! -f "$backup_file" ]; then
    echo "Backup file $backup_file does not exist. Exiting."
    exit 1
  fi

  echo "Restoring PostgreSQL database ($POSTGRES_DB) from $backup_file..."

  # Pass the password by mapping POSTGRES_PASSWORD to PGPASSWORD inline
  PGPASSWORD="$POSTGRES_PASSWORD" pg_restore -h 127.0.0.1 -U "$POSTGRES_USER" -d "$POSTGRES_DB" -v "$backup_file"

  if [ $? -eq 0 ]; then
    echo "PostgreSQL database restored successfully."
  else
    echo "Failed to restore PostgreSQL database. Exiting."
    exit 1
  fi
}

#############################################
# Main restore flow: Automatically restore all databases
#############################################

# Retrieve the latest MySQL backup file from S3
echo "Retrieving the latest MySQL backup file from S3..."
MYSQL_BACKUP_S3=$(aws s3 ls s3://"${AWS_BACKUP_BUCKET}"/ --region "${AWS_DEFAULT_REGION}" | \
                   grep "mysql_backup_.*\.sql\.gz" | sort | tail -n 1 | awk '{print $4}')
if [ -z "$MYSQL_BACKUP_S3" ]; then
    echo "No MySQL backup file found in S3. Exiting."
    exit 1
fi
echo "Latest MySQL backup file: $MYSQL_BACKUP_S3"

# Retrieve the latest Auth MySQL backup file from S3
echo "Retrieving the latest Auth MySQL backup file from S3..."
AUTH_MYSQL_BACKUP_S3=$(aws s3 ls s3://"${AWS_BACKUP_BUCKET}"/ --region "${AWS_DEFAULT_REGION}" | \
                        grep "auth_backup_.*\.sql\.gz" | sort | tail -n 1 | awk '{print $4}')
if [ -z "$AUTH_MYSQL_BACKUP_S3" ]; then
    echo "No Auth MySQL backup file found in S3. Exiting."
    exit 1
fi
echo "Latest Auth MySQL backup file: $AUTH_MYSQL_BACKUP_S3"

# Retrieve the latest postgresql backup file from S3
echo "Retrieving the latest postgresql backup file from S3..."
POSTGRES_BACKUP_S3=$(aws s3 ls s3://"${AWS_BACKUP_BUCKET}"/ --region "${AWS_DEFAULT_REGION}" | \
                      grep "postgres_backup_.*\.dump\.gz" | sort | tail -n 1 | awk '{print $4}')
if [ -z "$POSTGRES_BACKUP_S3" ]; then
    echo "No postgresql backup file found in S3. Exiting."
    exit 1
fi
echo "Latest postgresql backup file: $POSTGRES_BACKUP_S3"

# Define local download paths
MYSQL_LOCAL="/var/tmp/${MYSQL_BACKUP_S3}"
AUTH_LOCAL="/var/tmp/${AUTH_MYSQL_BACKUP_S3}"
POSTGRES_LOCAL="/var/tmp/${POSTGRES_BACKUP_S3}"

# Download backups from S3
download_from_s3 "$MYSQL_BACKUP_S3" "$MYSQL_LOCAL"
download_from_s3 "$AUTH_MYSQL_BACKUP_S3" "$AUTH_LOCAL"
download_from_s3 "$POSTGRES_BACKUP_S3" "$POSTGRES_LOCAL"

# Decompress downloaded files
MYSQL_DECOMPRESSED=$(decompress_file "$MYSQL_LOCAL")
AUTH_DECOMPRESSED=$(decompress_file "$AUTH_LOCAL")
POSTGRES_DECOMPRESSED=$(decompress_file "$POSTGRES_LOCAL")

# Restore databases
restore_mysql "$MYSQL_DECOMPRESSED"
restore_auth_mysql "$AUTH_DECOMPRESSED"
restore_postgres "$POSTGRES_DECOMPRESSED"

echo "All databases have been restored successfully."
