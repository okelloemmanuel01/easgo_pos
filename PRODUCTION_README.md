# EasyGo POS - Production Deployment Guide

## Quick Setup
1. Extract the zip file to your web server
2. Run: `./production_setup.sh`
3. Update `.env` with your database credentials
4. Import database: `mysql -u username -p database_name < easygo_database_export.sql`

## Requirements
- PHP 8.2+
- MySQL 5.7+
- Composer
- Web server (Apache/Nginx)

## Security Notes
- Change APP_KEY in production
- Use strong database passwords
- Enable HTTPS
- Set proper file permissions

## Default Admin Login
- Email: admin@easygo.com
- Password: admin123

**Change these credentials immediately after first login!**