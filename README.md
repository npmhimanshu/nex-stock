# Stock Mate - Inventory Management System

![Stock Mate](https://img.shields.io/badge/version-2.0-blue.svg)
![PHP](https://img.shields.io/badge/PHP-7.4%2B-purple.svg)
![License](https://img.shields.io/badge/license-MIT-green.svg)

A professional, modern inventory management system built with PHP and MySQL. Features a beautiful Bootstrap 5 UI with comprehensive stock tracking, reporting, and management capabilities.

## 🌟 Features

### Core Functionality

- **Dashboard** - Comprehensive overview with KPIs, low stock alerts, and recent activity
- **Items Management** - Full CRUD operations for inventory items
- **Categories** - Organize items into logical categories
- **Suppliers** - Manage supplier information and relationships
- **Stock Operations** - Receive and issue stock with complete tracking
- **Reports** - Stock levels, low stock alerts, and movement activity

### UI/UX Features

- 🎨 Modern, gradient-based design
- 📱 Fully responsive (mobile, tablet, desktop)
- 🔔 Real-time notifications for low stock
- 📊 Interactive dashboard with statistics
- 🎯 Quick action buttons for common tasks
- ✨ Smooth animations and transitions
- 🌓 Enhanced dropdowns and navigation

### Technical Features

- 🔐 Secure authentication system
- 🛡️ SQL injection protection with PDO
- 📝 Clean MVC-like structure
- 🚀 PHP built-in server ready
- 💾 MySQL/MariaDB database backend
- 🔄 RESTful routing architecture

## 📋 Prerequisites

- PHP 7.4 or higher
- MySQL 5.7+ or MariaDB 10.3+
- Web browser (Chrome, Firefox, Safari, Edge)

## 🚀 Installation

### 1. Clone the Repository

```bash
git clone https://github.com/shubhammauryainfo/nex-stock.git
cd nex-stock
```

### 2. Database Setup

Create a MySQL database and import the schema:

```bash
mysql -u root -p
```

```sql
CREATE DATABASE stock_mate CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE stock_mate;
SOURCE database/schema.sql;
```

### 3. Configure Database Connection

Edit `config/db.php` with your database credentials:

```php
<?php
$DB_HOST = 'localhost';
$DB_NAME = 'stock_mate';
$DB_USER = 'root';
$DB_PASS = 'your_password';
```

### 4. Start the Development Server

```bash
php -S localhost:5050
```

### 5. Access the Application

Open your browser and navigate to:

```
http://localhost:5050
```

## 📁 Project Structure

```
stock-mate/
├── config/
│   └── db.php                 # Database configuration
├── database/
│   └── schema.sql             # Database schema
├── middleware/
│   └── auth.php               # Authentication middleware
├── partials/
│   ├── header.php             # Global header with navigation
│   └── footer.php             # Global footer
├── public/
│   ├── index.php              # Entry redirect
│   ├── dashboard.php          # Main dashboard
│   ├── login.php              # Login page
│   ├── register.php           # Registration page
│   ├── logout.php             # Logout handler
│   ├── categories/            # Category management
│   │   ├── index.php
│   │   ├── create.php
│   │   └── edit.php
│   ├── items/                 # Item management
│   │   ├── index.php
│   │   ├── create.php
│   │   └── edit.php
│   ├── suppliers/             # Supplier management
│   │   ├── index.php
│   │   ├── create.php
│   │   └── edit.php
│   ├── stock/                 # Stock operations
│   │   ├── receive.php
│   │   ├── issue.php
│   │   └── movements.php
│   └── reports/               # Reporting
│       ├── stock.php
│       ├── low-stock.php
│       └── movements.php
├── utils/
│   └── helpers.php            # Helper functions
└── index.php                  # Front controller/router
```

## 🗄️ Database Schema

### Tables

1. **users** - User authentication
2. **categories** - Item categories
3. **items** - Inventory items
4. **suppliers** - Supplier information
5. **stock_movements** - Stock in/out tracking

### Relationships

- Items → Categories (Many-to-One)
- Stock Movements → Items (Many-to-One)
- Stock Movements → Suppliers (Many-to-One)

## 🔐 Authentication

The system uses session-based authentication:

1. Register a new account at `/register.php`
2. Login with your credentials at `/login.php`
3. All protected routes check authentication via `middleware/auth.php`

## 📊 Key Features Explained

### Dashboard

- **KPI Cards**: Items count, suppliers, low stock alerts, inventory value
- **Low Stock Alerts**: Visual indicators for items below minimum quantity
- **Recent Activity**: Last 10 stock movements
- **Top Moving Items**: Best sellers in the last 30 days
- **Quick Actions**: One-click access to common operations

### Stock Operations

**Receive Stock** (`/stock/receive.php`)

- Add inventory from suppliers
- Track unit prices
- Add notes and references

**Issue Stock** (`/stock/issue.php`)

- Remove inventory for sales
- Prevent over-issuing (validates available stock)
- Track customers and transactions

**Movement History** (`/stock/movements.php`)

- Complete audit trail
- Filter by item, supplier, customer
- Export to CSV

### Reports

1. **Stock Report** - Current inventory levels with totals
2. **Low Stock Report** - Items below minimum quantity
3. **Movement Report** - Transaction history with export

## 🎨 UI Customization

### Colors

The application uses CSS variables for easy theming. Edit in `partials/header.php`:

```css
:root {
  --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  --success-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
  --warning-gradient: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
  --danger-gradient: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
}
```

### Navbar Height

```css
--navbar-height: 70px;
```

## 🔧 Configuration

### Development Server Port

Change port in startup command:

```bash
php -S localhost:8080  # Use port 8080
```

### Database Settings

Edit `config/db.php`:

- Change host, database name, username, password
- Modify PDO options if needed

## 🛡️ Security Features

- ✅ Prepared statements (SQL injection protection)
- ✅ Password hashing (bcrypt)
- ✅ Session management
- ✅ XSS protection (htmlspecialchars)
- ✅ CSRF protection ready (implement tokens as needed)
- ✅ Input validation

## 📱 Responsive Design

Breakpoints:

- **Mobile**: < 576px
- **Tablet**: 576px - 991px
- **Desktop**: ≥ 992px
- **Large Desktop**: ≥ 1200px

## 🚀 Production Deployment

### Apache Configuration

Create `.htaccess` in the root:

```apache
RewriteEngine On
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*)$ index.php [QSA,L]
```

### Nginx Configuration

```nginx
location / {
    try_files $uri $uri/ /index.php?$query_string;
}

location ~ \.php$ {
    fastcgi_pass unix:/var/run/php/php7.4-fpm.sock;
    fastcgi_index index.php;
    include fastcgi_params;
}
```

### Environment Variables

For production, consider moving sensitive data to environment variables:

```php
$DB_HOST = getenv('DB_HOST') ?: 'localhost';
$DB_NAME = getenv('DB_NAME') ?: 'stock_mate';
$DB_USER = getenv('DB_USER') ?: 'root';
$DB_PASS = getenv('DB_PASS') ?: '';
```

## 🐛 Troubleshooting

### Database Connection Failed

1. Check credentials in `config/db.php`
2. Verify MySQL is running: `mysql -u root -p`
3. Check database exists: `SHOW DATABASES;`

### 404 Errors

1. Ensure you're running from project root
2. Check `index.php` exists in root
3. Verify file paths in routing

### Session Issues

1. Check PHP session.save_path is writable
2. Verify session cookies are enabled in browser
3. Clear browser cache and cookies

### PHP Warnings

**fileinfo extension warning**: Non-critical, can be ignored or enable extension in `php.ini`

## 🔄 Updates & Maintenance

### Backup Database

```bash
mysqldump -u root -p stock_mate > backup_$(date +%Y%m%d).sql
```

### Update Schema

```bash
mysql -u root -p stock_mate < database/schema.sql
```

## 📝 License

This project is licensed under the MIT License - see the LICENSE file for details.

## 👥 Contributing

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## 📧 Support

For issues and questions:

- Create an issue on GitHub
- Email: support@stockmate.example.com

## 🙏 Acknowledgments

- Bootstrap 5 for the UI framework
- Bootstrap Icons for iconography
- PHP community for best practices

## 📊 Changelog

### Version 2.0 (2025-10-09)

- ✨ New front controller routing system
- 🎨 Complete UI redesign with gradients
- 📱 Enhanced mobile responsiveness
- 🔔 Real-time low stock notifications
- 📊 Improved dashboard with KPIs
- 🚀 Runs on root directory (no -t public needed)

### Version 1.0

- Initial release
- Basic inventory management
- Stock tracking
- Reports

---

**Built with ❤️ by Shubham Maurya**
