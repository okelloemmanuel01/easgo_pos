#!/bin/bash

echo "EasyGo POS Quick Start Setup"
echo "============================"

# Try to create database and run setup
echo "Setting up database..."

# Method 1: Try with no password
mysql -u root -e "source database/simple_setup.sql" 2>/dev/null && echo "Database setup successful!" || {
    # Method 2: Try with common passwords
    mysql -u root -proot -e "source database/simple_setup.sql" 2>/dev/null && echo "Database setup successful!" || {
        mysql -u root -p123456 -e "source database/simple_setup.sql" 2>/dev/null && echo "Database setup successful!" || {
            echo "Could not connect to MySQL. Please run manually:"
            echo "mysql -u root -p < database/simple_setup.sql"
        }
    }
}

echo ""
echo "Starting Laravel server..."
php artisan serve --host=0.0.0.0 --port=8000 &

echo ""
echo "Setup complete!"
echo "==============="
echo "Access the system at: http://127.0.0.1:8000"
echo ""
echo "Admin Login:"
echo "Email: admin@easyg0.com"
echo "Password: admin123"
echo ""
echo "If database setup failed, run:"
echo "mysql -u root -p < database/simple_setup.sql"