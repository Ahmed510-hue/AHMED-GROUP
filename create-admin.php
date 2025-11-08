<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

// Check if admin exists
$admin = User::where('email', 'admin@benfashionshop.test')->first();

if ($admin) {
    echo "Admin user already exists!\n";
    echo "Email: admin@benfashionshop.test\n";
    echo "Password: password\n";
} else {
    // Create admin user
    $admin = User::create([
        'name' => 'Admin',
        'email' => 'admin@benfashionshop.test',
        'password' => Hash::make('password'),
    ]);
    
    echo "Admin user created successfully!\n";
    echo "Email: admin@benfashionshop.test\n";
    echo "Password: password\n";
}

echo "\nYou can now login at: http://127.0.0.1:8000/login\n";
