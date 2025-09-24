# EasyGo POS System Setup

## System Overview
EasyGo is a dynamic Point of Sale system where:
- Admin can add different businesses and their owners can manage their operations
- Provides inventory management and sales management
- Business owners can track stock, daily/weekly/monthly/yearly profits
- Shows total capital still in stock
- Responsive design with sidebar for desktop and large mobile devices

## Features Implemented

### Admin Features:
- Add and control all shops/enterprises
- Add new users with email and password
- View all registered shops and their status
- Delete users (except admin)

### Shop Owner Features:
- First-time login setup form for shop information
- Add/edit/delete products with buying/selling prices
- Image upload for products
- Sales processing with price modification capability
- Search functionality for products during sales
- Edit/delete sales records
- View daily, weekly, monthly, yearly profit reports
- Low stock alerts
- Shop profile management

### Technical Features:
- MySQL database support
- File upload handling
- Responsive UI with Tailwind CSS
- Role-based access control
- Modern dashboard with statistics

## Database Structure

### Users Table:
- id, name, email, password, role (admin/shop_owner), first_login, timestamps

### Shops Table:
- id, name, phone, district, street, business_type, logo, user_id, timestamps

### Products Table:
- id, name, description, buying_price, selling_price, quantity, image, shop_id, timestamps

### Sales Table:
- id, product_id, shop_id, quantity, unit_price, total_amount, profit, timestamps

## Setup Instructions

1. **Database Setup:**
   ```bash
   # Configure your database in .env file
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=easygo_pos
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

2. **Run Migrations:**
   ```bash
   php artisan migrate
   ```

3. **Create Admin User:**
   ```bash
   php artisan db:seed
   ```

4. **Start the Server:**
   ```bash
   php artisan serve
   ```

## Default Login Credentials

**Admin:**
- Email: admin@easyg0.com
- Password: admin123

## Usage Flow

1. **Admin Login:** Use admin credentials to access admin dashboard
2. **Add Shop Owner:** Admin creates new user with email/password
3. **Shop Owner First Login:** New user logs in and completes shop setup form
4. **Inventory Management:** Add products with buying/selling prices and images
5. **Sales Processing:** Use quick sale form or search products to process sales
6. **Reports:** View profit reports by day/week/month/year
7. **Profile Management:** Edit shop information and logo

## Key Features

- **Dynamic Pricing:** Cashiers can modify selling price for discounts/bargaining
- **Automatic Profit Calculation:** System calculates profit based on buying vs selling price
- **Stock Management:** Automatic stock reduction on sales
- **Capital Tracking:** Shows total capital invested in current stock
- **Receipt Ready:** Shop information available for receipt generation
- **Responsive Design:** Works on desktop and mobile devices
- **Search Functionality:** Quick product search during sales
- **Low Stock Alerts:** Dashboard shows products with low inventory

## File Structure

```
app/
├── Http/Controllers/
│   ├── AdminController.php
│   ├── AuthController.php
│   ├── DashboardController.php
│   ├── ProductController.php
│   ├── SaleController.php
│   └── ShopController.php
├── Http/Middleware/
│   ├── AdminMiddleware.php
│   ├── ShopOwnerMiddleware.php
│   └── ShopExistsMiddleware.php
└── Models/
    ├── User.php
    ├── Shop.php
    ├── Product.php
    └── Sale.php

resources/views/
├── layouts/app.blade.php
├── auth/login.blade.php
├── admin/dashboard.blade.php
├── shop/
│   ├── setup.blade.php
│   └── profile.blade.php
├── products/
│   ├── index.blade.php
│   ├── create.blade.php
│   └── edit.blade.php
├── sales/
│   ├── index.blade.php
│   ├── edit.blade.php
│   └── reports.blade.php
└── dashboard.blade.php
```

The system is now ready for use with all core POS functionality implemented!