<?php

namespace Tests\Feature;

use App\Mail\ForgotPasswordEmail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_forgot_password_sends_otp_email(): void
    {
        Mail::fake();

        $user = User::factory()->create([
            'email' => 'testuser@example.com',
        ]);

        $response = $this->postJson('/api/password/forgot', [
            'email' => $user->email,
        ]);

        $response->assertOk()
            ->assertJson([
                'status' => true,
                'message' => 'Please visit your email for OTP',
            ]);

        Mail::assertSent(ForgotPasswordEmail::class, function (ForgotPasswordEmail $mail) use ($user) {
            return $mail->hasTo($user->email)
                && strlen((string) $mail->mailData) === 6;
        });

        $user->refresh();
        $this->assertNotNull($user->otp);
        $this->assertNotNull($user->otp_expires_at);
        $this->assertNull($user->password_reset_verified_at);
    }

    public function test_full_password_reset_flow_works(): void
    {
        Mail::fake();

        $user = User::factory()->create([
            'email' => 'resetflow@example.com',
            'password' => Hash::make('oldpassword'),
            'device_id' => 'device-xyz',
        ]);

        $plainOtp = null;

        $this->postJson('/api/password/forgot', [
            'email' => $user->email,
        ])->assertOk();

        Mail::assertSent(ForgotPasswordEmail::class, function (ForgotPasswordEmail $mail) use (&$plainOtp) {
            $plainOtp = (string) $mail->mailData;

            return strlen($plainOtp) === 6;
        });

        $this->postJson('/api/otp/verify', [
            'email' => $user->email,
            'otp' => $plainOtp,
        ])->assertOk()
            ->assertJson([
                'status' => true,
                'message' => 'OTP verified successfully. You can now reset your password.',
            ]);

        $this->postJson('/api/password/reset', [
            'email' => $user->email,
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ])->assertOk()
            ->assertJson([
                'status' => true,
                'message' => 'Password reset successfully.',
            ]);

        $user->refresh();
        $this->assertTrue(Hash::check('newpassword123', $user->password));
        $this->assertNull($user->password_reset_verified_at);

        $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'newpassword123',
            'device_id' => 'device-xyz',
        ])->assertOk()
            ->assertJsonPath('status', true)
            ->assertJsonStructure(['data' => ['token']]);
    }

    public function test_password_reset_requires_otp_verification_first(): void
    {
        $user = User::factory()->create([
            'email' => 'nootp@example.com',
        ]);

        $this->postJson('/api/password/reset', [
            'email' => $user->email,
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ])->assertStatus(403)
            ->assertJson([
                'status' => false,
                'message' => 'OTP verification required before resetting password.',
            ]);
    }

    public function test_invalid_otp_is_rejected(): void
    {
        Mail::fake();

        $user = User::factory()->create([
            'email' => 'badotp@example.com',
        ]);

        $this->postJson('/api/password/forgot', [
            'email' => $user->email,
        ])->assertOk();

        $this->postJson('/api/otp/verify', [
            'email' => $user->email,
            'otp' => '000000',
        ])->assertStatus(400)
            ->assertJson([
                'status' => false,
                'message' => 'Invalid OTP.',
            ]);
    }

    public function test_forgot_password_does_not_require_bearer_token(): void
    {
        Mail::fake();

        $user = User::factory()->create();

        $this->postJson('/api/password/forgot', [
            'email' => $user->email,
        ], [
            'Authorization' => '',
        ])->assertOk();
    }
}
