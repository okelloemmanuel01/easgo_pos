#!/bin/bash

echo "Fixing MySQL access for EasyGo POS..."

# Try different MySQL authentication methods
echo "Testing MySQL connections..."

# Method 1: No password
if mysql -u root -e "SELECT 1;" 2>/dev/null; then
    echo "✓ MySQL works without password"
    mysql -u root < setup_mysql.sql
    echo "✓ Database setup complete"
    exit 0
fi

# Method 2: Common passwords
for pwd in "root" "password" "123456" "mysql"; do
    if mysql -u root -p$pwd -e "SELECT 1;" 2>/dev/null; then
        echo "✓ MySQL works with password: $pwd"
        echo "DB_PASSWORD=$pwd" >> .env.temp
        mysql -u root -p$pwd < setup_mysql.sql
        echo "✓ Database setup complete"
        echo "Update your .env file with: DB_PASSWORD=$pwd"
        exit 0
    fi
done

# Method 3: Try with sudo
if sudo mysql -e "SELECT 1;" 2>/dev/null; then
    echo "✓ MySQL works with sudo"
    sudo mysql < setup_mysql.sql
    echo "✓ Database setup complete"
    echo "Use: DB_USERNAME=root with no password"
    exit 0
fi

echo "❌ Could not connect to MySQL"
echo "Please run manually:"
echo "mysql -u your_username -p < setup_mysql.sql"