# Quick MySQL Fix for EasyGo POS

## The Issue
MySQL access denied for 'root'@'localhost'

## Simple Solutions

### Option 1: Find Your MySQL Credentials
```bash
# Test these common setups:
mysql -u root
mysql -u root -p
mysql -u root -proot
mysql -u root -pmysql
```

### Option 2: Use Your Existing MySQL User
If you have a different MySQL user:
```bash
# Update .env file
DB_USERNAME=your_mysql_username
DB_PASSWORD=your_mysql_password

# Then run:
mysql -u your_username -p < setup_mysql.sql
```

### Option 3: Create New MySQL User
```sql
# In MySQL console:
CREATE USER 'easygo'@'localhost' IDENTIFIED BY 'password123';
GRANT ALL PRIVILEGES ON *.* TO 'easygo'@'localhost';
FLUSH PRIVILEGES;
```

Then update .env:
```
DB_USERNAME=easygo
DB_PASSWORD=password123
```

### Option 4: Use phpMyAdmin
1. Open phpMyAdmin
2. Import the `setup_mysql.sql` file
3. Database will be created automatically

## Once Database is Set Up
The system will work with full functionality:
- Admin login: admin@easyg0.com / admin123
- All POS features enabled
- Multi-shop management
- Inventory & sales tracking

**Just need to get past the MySQL connection issue!**