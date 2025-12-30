#!/bin/bash
echo "providing webapp permission to all the cache folder"
chown -R webapp:webapp /var/app/current/storage/framework/cache
