<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $adminEmail = config('services.admin.email');
        $adminPassword = config('services.admin.password');

        if (! $adminEmail || ! $adminPassword) {
            $this->command->warn('ADMIN_EMAIL and ADMIN_PASSWORD are required to seed tutorials.');
            $this->call(LibraryPartSeeder::class);

            return;
        }

        User::updateOrCreate(
            ['email' => $adminEmail],
            [
                'name' => 'Technavi Admin',
                'password' => Hash::make($adminPassword),
                'role' => 'admin',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $this->call([
            LibraryPartSeeder::class,
            TutorialSeeder::class,
        ]);
    }
}
