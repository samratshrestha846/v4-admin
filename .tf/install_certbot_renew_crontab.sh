#!/bin/bash
# This is not used for project-level crontab since Laradock will handle those.
# Crontab is not supported in AWS LINUX 2023.
# https://repost.aws/questions/QU0wkAYHXZQxyaCFs0VATkuA/amazon-linux-2023-does-not-contain-etc-cron-d-folder

# Define the backup script path with absolute Docker path and logging
BACKUP_SCRIPT='/usr/bin/docker restart uhub_backend-certbot-1 && /usr/bin/docker restart uhub_backend-nginx-1'


# Check if the systemd service or timer already exists; if they do, exit the script.
if systemctl list-unit-files | grep -q "certbot_renew.service" || systemctl list-unit-files | grep -q "certbot_renew.timer"; then
    echo "Systemd service or timer already exists. Exiting."
    exit 0
fi

# Create the systemd service file
echo "Creating systemd service for the certbot renew script..."

sudo bash -c "cat > /etc/systemd/system/certbot_renew.service <<EOF
[Unit]
Description=Run the certbot renew script

[Service]
Type=oneshot
ExecStart=$BACKUP_SCRIPT
RemainAfterExit=yes

[Install]
WantedBy=multi-user.target
EOF"

echo "Creating systemd timer to run certbot renew every day at 23:00 PM..."

sudo bash -c "cat > /etc/systemd/system/certbot_renew.timer <<EOF
[Unit]
Description=Run the certbot_renew every day at 23:00 PM

[Timer]
OnCalendar=23:00
Persistent=true

[Install]
WantedBy=timers.target
EOF"

# Reload systemd to recognize the new service and timer
echo "Reloading systemd configuration..."
sudo systemctl daemon-reload

# Enable and start the timer
echo "Enabling and starting the certbot_renew timer..."
sudo systemctl enable certbot_renew.timer
sudo systemctl start certbot_renew.timer

# Verify that the timer is running
echo "Verifying that the timer is running..."
if sudo systemctl is-active --quiet certbot_renew.timer; then
    echo "certbot_renew timer is successfully set to run every day at 23:00 PM"
else
    echo "Failed to set up the certbot_renew timer. Please check the systemd logs for details."
    exit 1
fi

echo "Setup complete."
