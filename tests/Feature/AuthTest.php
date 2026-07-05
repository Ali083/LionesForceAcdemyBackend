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

    public function test_login_fails_with_wrong_device_id(): void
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
        ])->assertStatus(403)
            ->assertJson([
                'status' => false,
                'message' => 'This account is already logged in on another device.',
            ]);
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
}
