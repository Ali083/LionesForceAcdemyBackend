<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_and_login_with_same_device_id(): void
    {
        $this->postJson('/api/register', [
            'full_name' => 'Ali Abid Khan',
            'email' => 'ali@example.com',
            'password' => '123456789',
            'city' => 'Sahiwal',
            'phone' => '03166988904',
            'device_id' => 'xyz',
        ])->assertOk()
            ->assertJson([
                'status' => true,
                'message' => 'Register Successfully',
            ]);

        $this->postJson('/api/login', [
            'email' => 'ali@example.com',
            'password' => '123456789',
            'device_id' => 'xyz',
        ])->assertOk()
            ->assertJsonPath('status', true)
            ->assertJsonStructure(['data' => ['token']]);
    }

    public function test_login_switches_session_to_new_device_id(): void
    {
        User::factory()->create([
            'email' => 'device@example.com',
            'password' => Hash::make('123456789'),
            'device_id' => 'xyz',
        ]);

        $this->postJson('/api/login', [
            'email' => 'device@example.com',
            'password' => '123456789',
            'device_id' => 'different-device',
        ])->assertOk()
            ->assertJsonPath('status', true);
    }

    public function test_blocked_user_cannot_login(): void
    {
        User::factory()->create([
            'email' => 'blocked@example.com',
            'password' => Hash::make('123456789'),
            'device_id' => 'xyz',
            'is_blocked' => true,
        ]);

        $this->postJson('/api/login', [
            'email' => 'blocked@example.com',
            'password' => '123456789',
            'device_id' => 'xyz',
        ])->assertStatus(403)
            ->assertJson([
                'status' => false,
                'message' => 'Account blocked due to unauthorized activity.',
            ]);
    }

    public function test_pluck_route_requires_admin_token(): void
    {
        User::factory()->count(2)->create();

        $this->getJson('/api/pluck')->assertUnauthorized();
    }

    public function test_register_returns_friendly_message_when_email_already_exists(): void
    {
        User::factory()->create(['email' => 'taken@example.com']);

        $this->postJson('/api/register', [
            'full_name' => 'Test User',
            'email' => 'taken@example.com',
            'password' => '123456789',
            'city' => 'Lahore',
            'phone' => '03001234567',
            'device_id' => 'device-test',
        ])->assertStatus(422)
            ->assertJson([
                'status' => false,
                'message' => [
                    'email' => ['This email is already registered. Please login or use another email.'],
                ],
            ]);
    }

    public function test_forgot_password_returns_friendly_message_for_unknown_email(): void
    {
        $this->postJson('/api/password/forgot', [
            'email' => 'missing@example.com',
        ])->assertStatus(422)
            ->assertJson([
                'status' => false,
                'message' => [
                    'email' => ['No account found with this email address.'],
                ],
            ]);
    }

    public function test_login_accepts_device_id_from_header_only(): void
    {
        User::factory()->create([
            'email' => 'headerdevice@example.com',
            'password' => Hash::make('123456789'),
            'device_id' => null,
        ]);

        $this->postJson('/api/login', [
            'email' => 'headerdevice@example.com',
            'password' => '123456789',
        ], [
            'Device-ID' => 'xyz-header-device',
        ])->assertOk()
            ->assertJsonPath('status', true);
    }

    public function test_register_and_login_work_without_device_id_for_legacy_clients(): void
    {
        $this->postJson('/api/register', [
            'full_name' => 'Legacy User',
            'email' => 'legacy@example.com',
            'password' => '123456789',
            'city' => 'Lahore',
            'phone' => '03001234567',
        ])->assertOk()
            ->assertJsonPath('status', true);

        $this->postJson('/api/login', [
            'email' => 'legacy@example.com',
            'password' => '123456789',
        ])->assertOk()
            ->assertJsonPath('status', true)
            ->assertJsonStructure(['data' => ['token']]);
    }

    public function test_register_returns_clear_message_for_invalid_email(): void
    {
        $this->postJson('/api/register', [
            'full_name' => 'Test User',
            'email' => 'not-an-email',
            'password' => '123456789',
            'city' => 'Lahore',
            'phone' => '03001234567',
        ])->assertStatus(422)
            ->assertJson([
                'status' => false,
                'message' => [
                    'email' => ['Please enter a valid email address.'],
                ],
            ]);
    }

    public function test_register_returns_clear_message_for_invalid_phone(): void
    {
        $this->postJson('/api/register', [
            'full_name' => 'Test User',
            'email' => 'phoneuser@example.com',
            'password' => '123456789',
            'city' => 'Lahore',
            'phone' => '12345',
        ])->assertStatus(422)
            ->assertJson([
                'status' => false,
                'message' => [
                    'phone' => ['Please enter a valid phone number (e.g. 03XXXXXXXXX).'],
                ],
            ]);
    }

    public function test_register_accepts_aliased_fields_and_normalized_phone(): void
    {
        $this->postJson('/api/register', [
            'name' => 'Alias User',
            'email' => 'Alias.User@Example.com',
            'password' => '123456789',
            'city' => 'Karachi',
            'phone_number' => '+92 300 1234567',
        ])->assertOk()
            ->assertJsonPath('status', true);

        $this->assertDatabaseHas('users', [
            'email' => 'alias.user@example.com',
            'phone' => '03001234567',
            'name' => 'Alias User',
        ]);
    }

    public function test_register_returns_clear_messages_for_missing_fields(): void
    {
        $this->postJson('/api/register', [])
            ->assertStatus(422)
            ->assertJsonPath('status', false)
            ->assertJsonPath('message.full_name.0', 'Full name is required.')
            ->assertJsonPath('message.email.0', 'Email is required.')
            ->assertJsonPath('message.password.0', 'Password is required.')
            ->assertJsonPath('message.city.0', 'City is required.')
            ->assertJsonPath('message.phone.0', 'Phone number is required.');
    }
}
