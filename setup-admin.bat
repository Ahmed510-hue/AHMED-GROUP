@echo off
echo ========================================
echo Bizuena Admin Panel Setup
echo ========================================
echo.

echo Step 1: Running migrations...
php artisan migrate
echo.

echo Step 2: Creating storage link...
php artisan storage:link
echo.

echo Step 3: Creating admin user...
php artisan db:seed --class=AdminUserSeeder
echo.

echo ========================================
echo Setup Complete!
echo ========================================
echo.
echo Admin Login Credentials:
echo Email: admin@bizuena.test
echo Password: password
echo.
echo Access admin panel at: http://localhost:8000/admin/login
echo.
pause
