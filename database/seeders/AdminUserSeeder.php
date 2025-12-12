<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Check if admin already exists by role
        $admin = User::where('role', 'admin')->first();
        
        if (!$admin) {
            // Check if user with this email exists but is not admin
            $existingUser = User::where('email', 'admin@technavi.com')->first();
            
            if ($existingUser) {
                // Update existing user to be admin
                $existingUser->update([
                    'role' => 'admin',
                    'is_active' => true,
                ]);
                $this->command->info('Existing user updated to admin.');
            } else {
                // Create new admin user
                User::create([
                    'name' => 'Admin User',
                    'email' => 'admin@technavi.com',
                    'password' => Hash::make('admin123'),
                    'role' => 'admin',
                    'is_active' => true,
                ]);
                $this->command->info('Admin user created successfully!');
            }
            
            $this->command->info('Email: admin@technavi.com');
            $this->command->info('Password: admin123');
        } else {
            $this->command->info('Admin user already exists with ID: ' . $admin->id);
        }
    }
}