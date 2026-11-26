<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword as ResetPasswordNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Laravel\Socialite\Contracts\Provider;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as GoogleUser;
use Mockery;
use Tests\TestCase;

class AuthenticationFeaturesTest extends TestCase
{
    use RefreshDatabase;

    public function test_password_reset_link_can_be_requested_by_email(): void
    {
        Notification::fake();
        $user = User::factory()->create();

        $response = $this->post(route('password.email'), [
            'email' => $user->email,
        ]);

        $response->assertSessionHas('status');
        Notification::assertSentTo($user, ResetPasswordNotification::class);
    }

    public function test_password_can_be_reset_with_a_valid_token(): void
    {
        $user = User::factory()->create();
        $token = Password::createToken($user);

        $response = $this->post(route('password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'NewPassword1!',
            'password_confirmation' => 'NewPassword1!',
        ]);

        $response->assertRedirect(route('login'));
        $this->assertTrue(Hash::check('NewPassword1!', $user->fresh()->password));
    }

    public function test_student_signup_requires_known_course_year_and_strong_password(): void
    {
        $response = $this->withSession([
            'signup.name' => 'Student User',
            'signup.role' => 'student',
        ])->post(route('signup.student.submit'), [
            'name' => 'Student User',
            'email' => 'student@example.test',
            'course' => 'Unknown Course',
            'year_level' => '12th Year',
            'password' => 'weak',
            'password_confirmation' => 'weak',
        ]);

        $response->assertSessionHasErrors(['course', 'year_level', 'password']);
        $this->assertDatabaseMissing('users', ['email' => 'student@example.test']);
    }

    public function test_student_signup_stores_course_and_year_and_authenticates_user(): void
    {
        $response = $this->withSession([
            'signup.name' => 'Student User',
            'signup.role' => 'student',
        ])->post(route('signup.student.submit'), [
            'name' => 'Student User',
            'email' => 'student@example.test',
            'course' => 'BS Information Technology',
            'year_level' => '3rd Year',
            'password' => 'StudentPass1!',
            'password_confirmation' => 'StudentPass1!',
        ]);

        $response->assertRedirect(route('signup.success'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'student@example.test',
            'bio' => 'BS Information Technology - 3rd Year',
        ]);
    }

    public function test_google_sign_in_reports_missing_configuration(): void
    {
        config()->set('services.google.client_id');
        config()->set('services.google.client_secret');

        $response = $this->get(route('auth.google.redirect'));

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('google');
    }

    public function test_google_callback_creates_and_authenticates_user(): void
    {
        $googleUser = (new GoogleUser())->map([
            'id' => 'google-user-123',
            'name' => 'Google User',
            'email' => 'google-user@example.test',
        ]);
        $provider = Mockery::mock(Provider::class);
        $provider->shouldReceive('user')->once()->andReturn($googleUser);
        Socialite::shouldReceive('driver')->once()->with('google')->andReturn($provider);

        $response = $this->get(route('auth.google.callback'));

        $response->assertRedirect(route('home.page'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'google_id' => 'google-user-123',
            'email' => 'google-user@example.test',
        ]);
    }
}
