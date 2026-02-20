# NKR Tech Solutions - Employee Management System

## 🏢 About the Project

A complete, professional **Employee Management System (EMS)** built for NKR Tech Solutions. This system manages employees, attendance, tasks, leaves, and HR operations with a clean, secure, and scalable architecture.

## ✨ Features

### 🔐 Authentication & Security
- Secure login/logout with Laravel authentication
- Role-based access control (Admin/Employee)
- Password hashing and validation
- Middleware protection for all routes
- Active user status checking

### 👨‍💼 Admin Panel
- **Dashboard**: Overview with statistics and analytics
  - Total employees count
  - Present today count
  - Pending tasks and leaves
  - Monthly attendance summary
- **Employee Management**:
  - Add/Edit/Delete employees
  - Assign roles and departments
  - View detailed employee profiles
  - Manage employee status (active/inactive)
- **Task Management**:
  - Assign tasks with deadlines and priorities
  - Track task status and progress
  - View all tasks across organization
- **Leave Management**:
  - Approve/Reject leave requests
  - Add admin remarks
  - View leave history
- **Attendance Management**:
  - View daily attendance records
  - Generate monthly attendance reports
  - Filter by employee and date

### 👤 Employee Panel
- **Personal Dashboard**:
  - Quick attendance marking (Check-in/Check-out)
  - Task summary and statistics
  - Leave balance overview
- **Attendance**:
  - Mark daily attendance with timestamps
  - View attendance history
  - Monthly attendance summary
- **Task Management**:
  - View assigned tasks
  - Update task status (Pending/In Progress/Completed)
  - Add remarks and notes
- **Leave Management**:
  - Apply for leave with date range
  - View leave status and history
  - Cancel pending leave requests
- **Profile**:
  - View personal and employment details

## 🛠️ Tech Stack

- **Backend**: Laravel 10.x (PHP 8.1+)
- **Database**: MySQL 8.0
- **Frontend**: Blade Templates
- **CSS**: Custom Professional Styles
- **Architecture**: MVC Pattern
- **Authentication**: Laravel Built-in Auth

## 📦 Installation

### Prerequisites
- PHP >= 8.1
- Composer
- MySQL >= 8.0
- Node.js & NPM (optional, for asset compilation)

### Step 1: Clone or Setup
```bash
cd NKR
```

### Step 2: Install Dependencies
```bash
composer install
```

### Step 3: Environment Configuration
```bash
# Copy the example environment file
copy .env.example .env

# Generate application key
php artisan key:generate
```

### Step 4: Database Configuration
Edit `.env` file and configure your database:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nkr_ems
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

Create the database:
```sql
CREATE DATABASE nkr_ems;
```

### Step 5: Run Migrations & Seeders
```bash
# Run migrations to create tables
php artisan migrate

# Seed the database with initial data
php artisan db:seed
```

### Step 6: Register Middleware
Edit `bootstrap/app.php` and register the custom middleware:
```php
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\EmployeeMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'admin' => AdminMiddleware::class,
            'employee' => EmployeeMiddleware::class,
        ]);
    })
    ->create();
```

### Step 7: Start the Application
```bash
php artisan serve
```

Access the application at: `http://localhost:8000`

## 🔑 Default Credentials

### Admin Account
- **Email**: admin@nkrtech.com
- **Password**: password

### Sample Employee Accounts
- **Email**: rajesh@nkrtech.com (Password: password)
- **Email**: priya@nkrtech.com (Password: password)
- **Email**: amit@nkrtech.com (Password: password)
- **Email**: sneha@nkrtech.com (Password: password)
- **Email**: vikram@nkrtech.com (Password: password)

⚠️ **Important**: Change these passwords in production!

## 📊 Database Schema

### Tables
- **roles**: User roles (admin, employee)
- **users**: User accounts with authentication
- **employees**: Employee details and profiles
- **attendance**: Daily attendance records
- **tasks**: Task assignments and tracking
- **leaves**: Leave requests and approvals

### Relationships
- Users → Roles (Many to One)
- Users → Employees (One to One)
- Users → Attendance (One to Many)
- Users → Tasks (One to Many)
- Users → Leaves (One to Many)

## 🎨 UI/UX Features

- Clean and professional design
- Responsive layout (desktop-first)
- Intuitive navigation
- Color-coded status badges
- Real-time statistics
- Easy-to-read tables
- Form validation with error messages
- Success/Error notifications

## 🔒 Security Features

- Password hashing with bcrypt
- CSRF protection on all forms
- SQL injection prevention (Eloquent ORM)
- XSS protection (Blade templating)
- Role-based route protection
- Active user status validation
- Session management

## 📁 Project Structure

```
NKR/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/          # Admin controllers
│   │   │   ├── Employee/       # Employee controllers
│   │   │   └── AuthController.php
│   │   └── Middleware/
│   │       ├── AdminMiddleware.php
│   │       └── EmployeeMiddleware.php
│   └── Models/                 # Eloquent models
├── database/
│   ├── migrations/             # Database migrations
│   └── seeders/                # Database seeders
├── resources/
│   └── views/
│       ├── admin/              # Admin views
│       ├── employee/           # Employee views
│       ├── auth/               # Authentication views
│       └── layouts/            # Layout templates
├── routes/
│   └── web.php                 # Web routes
└── public/
    └── css/
        └── style.css           # Custom styles
```

## 🚀 Future Enhancements

The system is designed to be scalable and ready for:
- Payroll management module
- Performance review system
- Project-client mapping
- Advanced reporting and analytics
- Email notifications
- Document management
- Biometric integration
- Mobile app support
- Multi-tenancy support

## 🤝 Contributing

This is a proprietary system for NKR Tech Solutions. For any modifications or enhancements, contact the development team.

## 📝 License

Proprietary - NKR Tech Solutions © 2024-2026

## 👥 Support

For technical support or inquiries:
- **Email**: support@nkrtech.com
- **HR Department**: hr@nkrtech.com

## 📌 Notes

- Regularly backup your database
- Keep Laravel and dependencies updated
- Monitor application logs
- Test thoroughly before production deployment
- Review security settings periodically

---

**Built with ❤️ for NKR Tech Solutions**
