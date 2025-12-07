<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class CheckAdminUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin:check';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check if admin users exist and display their information';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking for admin users in the database...');
        $this->newLine();

        $adminUsers = User::where('role', 'admin')->get();

        if ($adminUsers->isEmpty()) {
            $this->error('No admin users found in the database!');
            $this->newLine();
            $this->info('You can:');
            $this->info('1. Run the seeder: php artisan db:seed --class=AdminPanelSeeder');
            $this->info('2. Create an admin manually: php artisan admin:create');
            return 1;
        }

        $this->info('Found ' . $adminUsers->count() . ' admin user(s):');
        $this->newLine();

        $headers = ['ID', 'Name', 'Email', 'Active', 'Created At'];
        $data = $adminUsers->map(function ($user) {
            return [
                $user->id,
                $user->name,
                $user->email,
                $user->is_active ? 'Yes' : 'No',
                $user->created_at->format('Y-m-d H:i:s'),
            ];
        })->toArray();

        $this->table($headers, $data);

        return 0;
    }
}