# MySQL Setup for EasyGo POS

## Quick Setup

1. **Run the SQL file in MySQL:**
   ```bash
   mysql -u root -p < setup_mysql.sql
   ```

2. **Or manually in MySQL console:**
   ```sql
   mysql -u root -p
   source setup_mysql.sql;
   ```

3. **Update .env if needed:**
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=easygo_pos
   DB_USERNAME=root
   DB_PASSWORD=your_password
   ```

4. **Start the server:**
   ```bash
   php artisan serve
   ```

## Login Credentials
- **Email:** admin@easyg0.com
- **Password:** admin123

The system is now configured for MySQL with full database functionality!