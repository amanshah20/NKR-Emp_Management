# 🚀 QUICK START GUIDE
## NKR Tech Solutions - Employee Management System

---

## ⚡ 5-MINUTE SETUP

```bash
# 1. Navigate to project
cd c:\Users\rajan\OneDrive\Desktop\NKR

# 2. Install dependencies
composer install

# 3. Setup environment
copy .env.example .env
php artisan key:generate

# 4. Edit .env file - Update these lines:
DB_DATABASE=nkr_ems
DB_USERNAME=root
DB_PASSWORD=your_password

# 5. Create database
# Open MySQL and run:
CREATE DATABASE nkr_ems;

# 6. Run migrations and seeders
php artisan migrate
php artisan db:seed

# 7. Start server
php artisan serve
```

**Done! Open http://localhost:8000**

---

## 🔑 LOGIN CREDENTIALS

**Admin:**
- Email: `admin@nkrtech.com`
- Password: `password`

**Employee (any):**
- Email: `rajesh@nkrtech.com`
- Password: `password`

---

## 📋 COMMON COMMANDS

```bash
# Clear all caches
php artisan optimize:clear

# Reset database
php artisan migrate:fresh --seed

# View routes
php artisan route:list

# Check logs
type storage\logs\laravel.log
```

---

## 🎯 MAIN FEATURES

### Admin Can:
- Manage employees
- Assign tasks
- Approve leaves
- View attendance

### Employee Can:
- Mark attendance
- Update tasks
- Apply leave
- View profile

---

## 🆘 TROUBLESHOOTING

**Issue: Connection refused**
```bash
# Check if server is running
php artisan serve
```

**Issue: Database error**
```bash
# Verify database exists
# Check .env credentials
# Run migrations again
php artisan migrate:fresh --seed
```

**Issue: 500 Error**
```bash
# Clear caches
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

---

## 📞 NEED HELP?

Check these files:
1. `README.md` - Full documentation
2. `INSTALLATION.md` - Detailed setup
3. `PROJECT_SUMMARY.md` - Complete overview

---

**Ready to use! 🎉**
