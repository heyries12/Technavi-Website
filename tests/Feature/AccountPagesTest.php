<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccountPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_account_pages_use_the_shared_account_theme(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('profile'))
            ->assertOk()
            ->assertSee('account-profile-hero', escape: false);

        $this->actingAs($user)->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('account-photo-panel', escape: false);

        $this->actingAs($user)->get(route('settings'))
            ->assertOk()
            ->assertSee('account-panel', escape: false);
    }

    public function test_settings_persist_profile_fields_without_allowing_role_changes(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $response = $this->actingAs($user)->post(route('settings.update'), [
            'name' => 'Updated User',
            'email' => 'updated@example.test',
            'profession' => 'Hardware Technician',
            'location' => 'Manila',
            'role' => 'admin',
            'age' => 24,
            'about' => 'Building reliable systems.',
            'expertise' => 'Networking, Cooling',
        ]);

        $response->assertRedirect(route('settings'));

        $user->refresh();
        $this->assertSame('user', $user->role);
        $this->assertSame('Hardware Technician', $user->profession);
        $this->assertSame('Manila', $user->phone);
        $this->assertSame(24, $user->age);
        $this->assertSame('Building reliable systems.', $user->bio);
        $this->assertSame('Networking, Cooling', $user->expertise);
    }

    public function test_profile_update_does_not_allow_role_changes(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $response = $this->actingAs($user)->post(route('profile.update'), [
            'name' => 'Profile User',
            'profession' => 'PC Builder',
            'location' => 'Cebu',
            'role' => 'admin',
            'age' => 22,
            'description' => 'Learning component compatibility.',
            'expertise' => 'PC Assembly',
        ]);

        $response->assertRedirect(route('profile'));
        $this->assertSame('user', $user->fresh()->role);
    }

    public function test_settings_require_a_strong_password_when_changing_it(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->from(route('settings'))->post(route('settings.update'), [
            'name' => $user->name,
            'email' => $user->email,
            'password' => 'weakpass',
            'password_confirmation' => 'weakpass',
        ]);

        $response->assertRedirect(route('settings'));
        $response->assertSessionHasErrors('password');
    }
}
