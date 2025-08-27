#!/bin/bash

# Database credentials
DB_USER="vidolibrary"
DB_PASSWORD="thuvienso@VienDong"
DB_NAME="viendonglibrary"
DB_HOSTNAME="10.10.100.41"
DB_PORT="3310"

# Backup directory
BACKUP_DIR="D:\ThuVienSoVienDong"

# Timestamp (to create unique backup filenames)
TIMESTAMP=$(date +"%Y%m%d%H%M%S")

# Create backup directory if it doesn't exist
mkdir -p $BACKUP_DIR

# Backup the MySQL database
mysqldump --host=$DB_HOSTNAME --port=$DB_PORT --user=$DB_USER --password=$DB_PASSWORD $DB_NAME > $BACKUP_DIR/$TIMESTAMP.sql

# Compress the backup
# gzip $BACKUP_DIR/$TIMESTAMP.sql

# Optionally, you can remove backups older than a certain period
# find $BACKUP_DIR -type f -name "*.gz" -mtime +7 -exec rm {} \;

echo "Backup completed: $BACKUP_DIR/$TIMESTAMP.sql"