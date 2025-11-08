# Database Setup Guide

## Option 1: Create MySQL Database (Recommended)

If you have MySQL installed:

1. Open MySQL command line or phpMyAdmin
2. Create a new database:
   ```sql
   CREATE DATABASE bizuena_shop;
   ```

3. Update your `.env` file:
   ```
   DB_DATABASE=bizuena_shop
   ```

4. Run the setup:
   ```bash
   php artisan migrate
   php artisan storage:link
   php artisan db:seed --class=AdminUserSeeder
   ```

## Option 2: Use SQLite (Simpler, No MySQL Required)

1. Update your `.env` file:
   ```
   DB_CONNECTION=sqlite
   # Comment out or remove these lines:
   # DB_HOST=127.0.0.1
   # DB_PORT=3306
   # DB_DATABASE=laravel
   # DB_USERNAME=root
   # DB_PASSWORD=
   ```

2. Create the database file:
   ```bash
   type nul > database\database.sqlite
   ```

3. Run the setup:
   ```bash
   php artisan migrate
   php artisan storage:link
   php artisan db:seed --class=AdminUserSeeder
   ```

## After Database Setup

Once your database is configured, you can:

1. Start the server:
   ```bash
   php artisan serve
   ```

2. Access the website at: `http://localhost:8000`
3. Access admin panel at: `http://localhost:8000/admin/login`

**Admin Credentials:**
- Email: admin@bizuena.test
- Password: password
