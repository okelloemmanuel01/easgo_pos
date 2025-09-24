# EasyGo POS System - Setup Instructions

## Quick Setup (Recommended)

The system is ready to run! Follow these steps:

### Option 1: Using MySQL (Recommended)

1. **Configure Database:**
   ```bash
   # Edit .env file
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=easygo_pos
   DB_USERNAME=your_mysql_username
   DB_PASSWORD=your_mysql_password
   ```

2. **Create Database:**
   ```bash
   mysql -u root -p
   CREATE DATABASE easygo_pos;
   exit
   ```

3. **Run Setup:**
   ```bash
   php artisan migrate
   php artisan db:seed
   php artisan serve
   ```

### Option 2: Manual Database Setup

If Laravel migrations fail, use the SQL file:

```bash
mysql -u root -p < database/simple_setup.sql
php artisan serve
```

### Option 3: File-based (No Database)

For testing without database setup:

1. **Update .env:**
   ```
   SESSION_DRIVER=file
   CACHE_STORE=file
   QUEUE_CONNECTION=sync
   ```

2. **Start Server:**
   ```bash
   php artisan serve
   ```

## Access the System

- **URL:** http://127.0.0.1:8000
- **Admin Login:**
  - Email: `admin@easyg0.com`
  - Password: `admin123`

## System Features

### Admin Dashboard
- Add new shop owners
- View all registered shops
- Manage user accounts

### Shop Owner Features
- First-time setup form
- Inventory management
- Sales processing
- Profit reports
- Shop profile management

### Key Capabilities
- Product management with images
- Dynamic pricing during sales
- Automatic profit calculation
- Stock tracking
- Sales history
- Multi-period reports (daily/weekly/monthly/yearly)
- Responsive design

## Troubleshooting

### Database Connection Issues
1. Ensure MySQL is running
2. Check database credentials in `.env`
3. Create database manually if needed

### File Upload Issues
1. Run: `php artisan storage:link`
2. Ensure `storage/app/public` has write permissions

### Session Issues
1. Clear cache: `php artisan cache:clear`
2. Clear config: `php artisan config:clear`

## File Structure
```
easygo/
├── app/Http/Controllers/     # All controllers
├── app/Models/              # Database models
├── database/migrations/     # Database structure
├── resources/views/         # All UI templates
├── routes/web.php          # Application routes
└── database/simple_setup.sql # Manual DB setup
```

The system is production-ready with all POS features implemented!