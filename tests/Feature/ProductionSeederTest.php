<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductionSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_production_catalog_and_admin_can_be_seeded_idempotently(): void
    {
        config()->set('services.admin.email', 'production-admin@example.test');
        config()->set('services.admin.password', 'ProductionAdmin1!');

        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseHas('users', [
            'email' => 'production-admin@example.test',
            'role' => 'admin',
        ]);
        $this->assertDatabaseCount('library_parts', 26);
        $this->assertDatabaseCount('tutorials', 20);
    }
}
