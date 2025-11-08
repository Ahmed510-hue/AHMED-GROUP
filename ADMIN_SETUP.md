# Bizuena Admin Panel Setup Guide

## Quick Setup

Run the setup script to automatically configure everything:

```bash
setup-admin.bat
```

Or manually run these commands:

```bash
# Run migrations
php artisan migrate

# Create storage link for image uploads
php artisan storage:link

# Create admin user
php artisan db:seed --class=AdminUserSeeder
```

## Admin Login Credentials

- **Email:** admin@bizuena.test
- **Password:** password

**⚠️ Important:** Change the default password after first login!

## Accessing the Admin Panel

1. Start your Laravel development server:
   ```bash
   php artisan serve
   ```

2. Navigate to: `http://localhost:8000/admin/login`

3. Login with the credentials above

## Admin Panel Features

### Dashboard
- View statistics (total orders, pending orders, completed orders)
- Quick access to all admin features

### Custom Orders Management
- View all custom order requests
- See customer details and measurements
- View uploaded design images
- Update order status (Pending → In Progress → Completed)
- Delete orders

## Order Status Workflow

1. **Pending** - New order received
2. **In Progress** - Order is being worked on
3. **Completed** - Order is finished
4. **Cancelled** - Order was cancelled

## File Structure

```
app/
├── Http/Controllers/
│   ├── AdminController.php          # Admin authentication & dashboard
│   ├── CustomOrderController.php    # Order management
│   └── HomeController.php           # Public pages
├── Models/
│   └── CustomOrder.php              # Order model
resources/views/
├── admin/
│   ├── layouts/
│   │   └── app.blade.php           # Admin layout
│   ├── orders/
│   │   ├── index.blade.php         # Orders list
│   │   └── show.blade.php          # Order details
│   ├── dashboard.blade.php         # Admin dashboard
│   └── login.blade.php             # Admin login
database/
├── migrations/
│   └── 2024_01_01_000000_create_custom_orders_table.php
└── seeders/
    └── AdminUserSeeder.php
```

## Troubleshooting

### Images not displaying
Make sure you've run:
```bash
php artisan storage:link
```

### Can't login
Make sure you've run the seeder:
```bash
php artisan db:seed --class=AdminUserSeeder
```

### Database errors
Run migrations:
```bash
php artisan migrate
```

## Security Notes

- Change default admin password immediately
- Use strong passwords in production
- Enable HTTPS in production
- Consider adding role-based permissions for multiple admins
