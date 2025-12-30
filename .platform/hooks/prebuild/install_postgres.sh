#!/bin/sh
PROJECT_DIR=/var/www/html
# Install the needed packages to build the client libraries from source
sudo dnf install -y gcc readline-devel libicu-devel zlib-devel openssl-devel
if [ ! -d "$PROJECT_DIR/cache/postgresql-16.3" ]; then
    echo "Downloading and building PostgreSQL...";
    wget https://ftp.postgresql.org/pub/source/v16.3/postgresql-16.3.tar.gz;
    tar -xvzf postgresql-16.3.tar.gz;
    mv postgresql-16.3 $PROJECT_DIR/cache/postgresql-16.3;
fi


cd $PROJECT_DIR/cache/postgresql-16.3 || exit

# Set bin dir so that executables are put in /usr/bin where psql and the others are installed by RPM
./configure --bindir=/usr/bin --with-openssl

sudo make -C src/bin install
sudo make -C src/include install
sudo make -C src/interfaces install
