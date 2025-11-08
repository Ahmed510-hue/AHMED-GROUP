<?php

// Load Laravel
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

// Check if user exists
$existingUser = User::where('email', 'admin@benfashionshop.test')->first();

if ($existingUser) {
    echo "Admin user already exists!\n";
    echo "Email: admin@benfashionshop.test\n";
    echo "Password: password\n\n";
    echo "You can login at: http://127.0.0.1:8000/login\n";
} else {
    // Create new admin user
    $user = User::create([
        'name' => 'Admin',
        'email' => 'admin@benfashionshop.test',
        'password' => Hash::make('password'),
        'email_verified_at' => now(),
    ]);
    
    echo "✓ Admin user created successfully!\n\n";
    echo "Login Credentials:\n";
    echo "==================\n";
    echo "Email: admin@benfashionshop.test\n";
    echo "Password: password\n\n";
    echo "Login URL: http://127.0.0.1:8000/login\n";
}
