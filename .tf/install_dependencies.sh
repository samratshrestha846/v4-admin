#!/bin/bash

DEPLOYMENT_GROUP_NAME=${DEPLOYMENT_GROUP_NAME:-"test"}

echo "Deployment Group Name: $DEPLOYMENT_GROUP_NAME"


#come to think of this script, I should have put it in ec2 user_data.sh
# I have removed it from terraform script.
#reminder if i need to fresh create this i will remove this.
sudo dnf update -y
sudo dnf install -y git
# Install AWS CLI if not already installed
if ! command -v aws &> /dev/null
then
  curl "https://awscli.amazonaws.com/awscli-exe-linux-x86_64.zip" -o "awscliv2.zip"
  unzip awscliv2.zip
  sudo ./aws/install
fi


# Verify that mysqldump is installed and working
if mysqldump --version; then
    echo "mysqldump installed successfully."
else
    # Install MariaDB client tools only (including mysqldump)
    sudo dnf install -y mariadb105
fi

# Verify that pg_dump is installed and working
if pg_dump --version; then
    echo "pg_dump installed successfully."
else
    # Install the needed packages to build the client libraries from source
    sudo yum install -y gcc readline-devel libicu-devel zlib-devel openssl-devel

    # Download the source, you can browse the source code for other PostgreSQL versions (e.g. 16.2)
    wget https://ftp.postgresql.org/pub/source/v16.1/postgresql-16.1.tar.gz  # PostgreSQL 16.1
    tar -xvzf postgresql-16.1.tar.gz

    cd postgresql-16.1 || exit

    # Set bin dir so that executables are put in /usr/bin where psql and the others are installed by RPM
    ./configure --bindir=/usr/bin --with-openssl

    sudo make -C src/bin install
    sudo make -C src/include install
    sudo make -C src/interfaces install
fi


