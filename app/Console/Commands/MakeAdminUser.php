<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class MakeAdminUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin:create {email?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new admin user or promote an existing user to admin';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');

        // If no email provided, ask for it
        if (!$email) {
            $email = $this->ask('Enter the email address');
        }

        // Validate email format
        $validator = Validator::make(['email' => $email], [
            'email' => 'required|email',
        ]);

        if ($validator->fails()) {
            $this->error('Invalid email address format!');
            return 1;
        }

        // Check if user already exists
        $user = User::where('email', $email)->first();

        if ($user) {
            // User exists - promote to admin if not already
            if ($user->role === 'admin') {
                $this->info('User is already an admin!');
                $this->displayUserInfo($user);
                return 0;
            }

            if ($this->confirm('User exists. Promote to admin?', true)) {
                $user->update(['role' => 'admin', 'is_active' => true]);
                $this->info('User successfully promoted to admin!');
                $this->displayUserInfo($user);
                return 0;
            } else {
                $this->info('Operation cancelled.');
                return 0;
            }
        }

        // User doesn't exist - create new admin user
        $this->info('User not found. Creating new admin user...');
        $this->newLine();

        $name = $this->ask('Enter full name', 'Admin User');
        $password = $this->secret('Enter password (min 8 characters)');
        
        if (strlen($password) < 8) {
            $this->error('Password must be at least 8 characters long!');
            return 1;
        }

        $passwordConfirm = $this->secret('Confirm password');

        if ($password !== $passwordConfirm) {
            $this->error('Passwords do not match!');
            return 1;
        }

        // Create the admin user
        $user = User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
            'role' => 'admin',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        $this->newLine();
        $this->info('Admin user created successfully!');
        $this->displayUserInfo($user);

        return 0;
    }

    /**
     * Display user information
     */
    private function displayUserInfo(User $user)
    {
        $this->newLine();
        $this->table(
            ['Field', 'Value'],
            [
                ['ID', $user->id],
                ['Name', $user->name],
                ['Email', $user->email],
                ['Role', $user->role],
                ['Active', $user->is_active ? 'Yes' : 'No'],
                ['Created', $user->created_at->format('Y-m-d H:i:s')],
            ]
        );
        $this->newLine();
        $this->info('You can now log in at: /login');
        $this->info('Email: ' . $user->email);
    }
}