# NKR EMS - Complete Setup Script
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  NKR Tech Solutions - EMS Setup" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

# Step 1: Check MySQL Connection
Write-Host "[1/5] Checking MySQL connection..." -ForegroundColor Yellow
$connected = Test-NetConnection -ComputerName localhost -Port 3306 -InformationLevel Quiet -WarningAction SilentlyContinue

if (-not $connected) {
    Write-Host "✗ MySQL is not running!" -ForegroundColor Red
    Write-Host "Please start MySQL from XAMPP Control Panel and run this script again." -ForegroundColor Yellow
    exit 1
}

Write-Host "✓ MySQL is running!" -ForegroundColor Green
Write-Host ""

# Step 2: Create Database
Write-Host "[2/5] Creating database 'nkr_ems'..." -ForegroundColor Yellow
& "C:\xampp\mysql\bin\mysql.exe" -u root -e "CREATE DATABASE IF NOT EXISTS nkr_ems"
if ($LASTEXITCODE -eq 0) {
    Write-Host "✓ Database created successfully!" -ForegroundColor Green
} else {
    Write-Host "✗ Failed to create database" -ForegroundColor Red
    exit 1
}
Write-Host ""

# Step 3: Run Migrations
Write-Host "[3/5] Running database migrations..." -ForegroundColor Yellow
php artisan migrate --force
if ($LASTEXITCODE -eq 0) {
    Write-Host "✓ Migrations completed successfully!" -ForegroundColor Green
} else {
    Write-Host "✗ Migration failed!" -ForegroundColor Red
    exit 1
}
Write-Host ""

# Step 4: Seed Database
Write-Host "[4/5] Seeding database with admin and sample employees..." -ForegroundColor Yellow
php artisan db:seed --force
if ($LASTEXITCODE -eq 0) {
    Write-Host "✓ Database seeded successfully!" -ForegroundColor Green
} else {
    Write-Host "✗ Seeding failed!" -ForegroundColor Red
    exit 1
}
Write-Host ""

Write-Host "========================================" -ForegroundColor Green
Write-Host "  ✓ Setup Complete!" -ForegroundColor Green
Write-Host "========================================" -ForegroundColor Green
Write-Host ""
Write-Host "📋 Login Credentials:" -ForegroundColor Cyan
Write-Host ""
Write-Host "  Admin Account:" -ForegroundColor Yellow
Write-Host "    Email:    admin@nkrtech.com"
Write-Host "    Password: password"
Write-Host ""
Write-Host "  Sample Employee Accounts:" -ForegroundColor Yellow
Write-Host "    john.doe@nkrtech.com"
Write-Host "    jane.smith@nkrtech.com"
Write-Host "    michael.brown@nkrtech.com"
Write-Host "    sarah.wilson@nkrtech.com"
Write-Host "    david.lee@nkrtech.com"
Write-Host "    (All passwords: password)"
Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "[5/5] Starting Laravel development server..." -ForegroundColor Yellow
Write-Host ""
Write-Host "🌐 Application available at:" -ForegroundColor Green
Write-Host "   http://localhost:8000" -ForegroundColor Cyan
Write-Host ""
Write-Host "Press Ctrl+C to stop the server" -ForegroundColor Yellow
Write-Host ""

php artisan serve
