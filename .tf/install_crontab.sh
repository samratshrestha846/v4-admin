#!/bin/bash
# This is not used for project-level crontab since Laradock will handle those.
# Crontab is not supported in AWS LINUX 2023.
# https://repost.aws/questions/QU0wkAYHXZQxyaCFs0VATkuA/amazon-linux-2023-does-not-contain-etc-cron-d-folder

# Define the backup script path
BACKUP_SCRIPT="/var/www/html/.tf/backup_database.sh"

# Check if the systemd service or timer already exists, if they do, exit the script.
if systemctl list-unit-files | grep -q "backup_database.service" || systemctl list-unit-files | grep -q "backup_database.timer"; then
    echo "Systemd service or timer already exists. Exiting."
    exit 0
fi

# Ensure the backup script exists
if [ ! -f "$BACKUP_SCRIPT" ]; then
    echo "Backup script not found at $BACKUP_SCRIPT. Exiting."
    exit 1
fi

# Create the systemd service file
echo "Creating systemd service for the backup script..."

sudo bash -c "cat > /etc/systemd/system/backup_database.service <<EOF
[Unit]
Description=Run the database backup script

[Service]
ExecStart=$BACKUP_SCRIPT
EOF"

# Create the systemd timer file to run every day at 20:50 PM (UTC)
echo "Creating systemd timer to run every day at 20:50 PM..."

sudo bash -c "cat > /etc/systemd/system/backup_database.timer <<EOF
[Unit]
Description=Run the database backup every day at 20:50 PM

[Timer]
OnCalendar=20:50
Persistent=true

[Install]
WantedBy=timers.target
EOF"

# Reload systemd to recognize the new service and timer
echo "Reloading systemd configuration..."
sudo systemctl daemon-reload

# Enable and start the timer
echo "Enabling and starting the backup timer..."
sudo systemctl enable backup_database.timer
sudo systemctl start backup_database.timer

# Verify that the timer is running
echo "Verifying that the timer is running..."
sudo systemctl list-timers --all | grep backup_database

if [ $? -eq 0 ]; then
    echo "Backup timer is successfully set to run every day"
else
    echo "Failed to set up the backup timer. Please check the systemd logs for details."
    exit 1
fi

echo "Setup complete."
