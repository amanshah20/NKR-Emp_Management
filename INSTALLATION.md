# NKR Tech Solutions - Employee Management System
# Installation & Setup Guide

## 📋 System Requirements

- PHP >= 8.1
- Composer
- MySQL >= 8.0
- Node.js >= 16.x (optional)
- Web Server (Apache/Nginx) or PHP built-in server

## 🚀 Quick Start Installation

### Step 1: Verify Prerequisites
```bash
# Check PHP version
php -v

# Check Composer
composer --version

# Check MySQL
mysql --version
```

### Step 2: Install Composer Dependencies
```bash
cd c:\Users\rajan\OneDrive\Desktop\NKR
composer install
```

If you don't have composer.lock, run:
```bash
composer update
```

### Step 3: Environment Setup
```bash
# Copy environment file
copy .env.example .env

# Generate application key
php artisan key:generate
```

### Step 4: Configure Database

1. Create MySQL database:
```sql
CREATE DATABASE nkr_ems CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

2. Edit `.env` file:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nkr_ems
DB_USERNAME=root
DB_PASSWORD=your_password
```

### Step 5: Run Migrations
```bash
# Run all migrations to create tables
php artisan migrate

# If you need to reset and re-run
php artisan migrate:fresh
```

### Step 6: Seed Database
```bash
# Seed with default data (Admin + Sample Employees)
php artisan db:seed

# Or seed specific seeder
php artisan db:seed --class=RoleSeeder
php artisan db:seed --class=AdminSeeder
php artisan db:seed --class=EmployeeSeeder
```

### Step 7: Start the Application
```bash
php artisan serve
```

Visit: http://localhost:8000

## 🔑 Default Login Credentials

### Admin Account
```
Email: admin@nkrtech.com
Password: password
```

### Sample Employees
```
rajesh@nkrtech.com  - password
priya@nkrtech.com   - password
amit@nkrtech.com    - password
sneha@nkrtech.com   - password
vikram@nkrtech.com  - password
```

## 🛠️ Troubleshooting

### Issue: "Class not found" errors
```bash
composer dump-autoload
php artisan clear-compiled
php artisan optimize
```

### Issue: Permission errors
```bash
# Windows (Run as Administrator)
icacls "storage" /grant Users:F /t
icacls "bootstrap\cache" /grant Users:F /t
```

### Issue: Database connection failed
- Verify MySQL is running
- Check database credentials in `.env`
- Ensure database exists

### Issue: 500 Internal Server Error
```bash
# Check logs
type storage\logs\laravel.log

# Clear all caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

## 📁 Directory Structure Check

Ensure these directories exist:
```
storage/
  app/
  framework/
    cache/
    sessions/
    views/
  logs/
bootstrap/
  cache/
```

## 🔧 Additional Commands

### Clear all caches
```bash
php artisan optimize:clear
```

### Create a new migration
```bash
php artisan make:migration create_table_name
```

### Create a new controller
```bash
php artisan make:controller ControllerName
```

### Create a new model
```bash
php artisan make:model ModelName
```

## 📊 Database Schema Overview

### Tables Created:
1. `roles` - User roles (admin, employee)
2. `users` - User accounts
3. `employees` - Employee profiles
4. `attendance` - Daily attendance records
5. `tasks` - Task assignments
6. `leaves` - Leave requests

### Relationships:
- Users → Roles (Many to One)
- Users → Employees (One to One)
- Users → Attendance (One to Many)
- Users → Tasks (One to Many)
- Users → Leaves (One to Many)

## 🌐 Production Deployment

### 1. Environment Settings
```env
APP_ENV=production
APP_DEBUG=false
```

### 2. Optimize for Production
```bash
composer install --optimize-autoloader --no-dev
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### 3. Set Permissions
```bash
# Ensure proper permissions
chmod -R 755 storage
chmod -R 755 bootstrap/cache
```

### 4. Security Checklist
- [ ] Change all default passwords
- [ ] Update APP_KEY
- [ ] Enable HTTPS
- [ ] Configure CORS if needed
- [ ] Set up backup system
- [ ] Enable error logging
- [ ] Configure email settings

## 📝 Configuration Files

### Key Files to Configure:
1. `.env` - Environment variables
2. `config/app.php` - Application settings
3. `config/database.php` - Database settings
4. `config/auth.php` - Authentication settings
5. `config/session.php` - Session configuration

## 🔄 Updating the System

```bash
# Pull latest changes (if using version control)
git pull origin main

# Update dependencies
composer install

# Run new migrations
php artisan migrate

# Clear caches
php artisan optimize:clear

# Recache for production
php artisan config:cache
php artisan route:cache
```

## 📞 Support

For issues or questions:
- Technical Support: support@nkrtech.com
- HR Department: hr@nkrtech.com

## ✅ Post-Installation Checklist

- [ ] Database connection working
- [ ] Migrations completed successfully
- [ ] Seeders ran without errors
- [ ] Can login as admin
- [ ] Can login as employee
- [ ] Attendance marking works
- [ ] Task assignment works
- [ ] Leave request works
- [ ] All routes are accessible
- [ ] CSS styling loads correctly

## 🎯 Next Steps

1. **Admin Panel**: Login as admin and explore dashboard
2. **Add Real Employees**: Replace sample data with actual employees
3. **Configure Email**: Set up email notifications (optional)
4. **Backup Strategy**: Set up regular database backups
5. **Monitor Logs**: Check `storage/logs/laravel.log` regularly

---

**System Version**: 1.0.0
**Last Updated**: February 2026
**Company**: NKR Tech Solutions
