<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Check if admin exists
        $admin = User::where('email', 'admin@benfashionshop.test')->first();

        if (!$admin) {
            User::create([
                'name' => 'Admin',
                'email' => 'admin@benfashionshop.test',
                'password' => Hash::make('password'),
            ]);

            $this->command->info('Admin user created successfully!');
        } else {
            $this->command->info('Admin user already exists!');
        }
    }
}
