#!/bin/sh
#https://www.awslagi.com/install-supervisor-on-amazon-linux-2023/
dnf install pip -y
pip install supervisor
mkdir /etc/supervisord.d/
sudo cp .platform/files/supervisord.service /lib/systemd/system/
sudo cp .platform/files/supervisord.conf /etc/supervisord.conf
sudo cp .platform/files/supervisor.ini /etc/supervisord.d/laravel.ini

mkdir -p /var/log/supervisor/
mkdir -p /var/run/supervisor/

sudo systemctl daemon-reload
sudo systemctl enable supervisord
sudo systemctl start supervisord


sudo supervisorctl reread

sudo supervisorctl update
