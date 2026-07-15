<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

abstract class BaseApiFormRequest extends \Illuminate\Foundation\Http\FormRequest
{
    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(apiValidateResponse($validator));
    }

    /**
     * Accept common mobile field names without requiring an app update.
     */
    protected function prepareForValidation(): void
    {
        $merge = [];

        if (! $this->filled('device_id')) {
            if ($this->header('Device-ID')) {
                $merge['device_id'] = $this->header('Device-ID');
            } elseif ($this->header('device_id')) {
                $merge['device_id'] = $this->header('device_id');
            } elseif ($this->header('X-Device-ID')) {
                $merge['device_id'] = $this->header('X-Device-ID');
            } elseif ($this->has('deviceId')) {
                $merge['device_id'] = $this->input('deviceId');
            } elseif ($this->has('deviceID')) {
                $merge['device_id'] = $this->input('deviceID');
            } elseif ($this->has('device-id')) {
                $merge['device_id'] = $this->input('device-id');
            }
        }

        if (! $this->filled('device_token') && $this->has('deviceToken')) {
            $merge['device_token'] = $this->input('deviceToken');
        }

        if (! $this->filled('full_name')) {
            if ($this->has('fullName')) {
                $merge['full_name'] = $this->input('fullName');
            } elseif ($this->has('name')) {
                $merge['full_name'] = $this->input('name');
            }
        }

        if (! $this->filled('phone')) {
            if ($this->has('phone_number')) {
                $merge['phone'] = $this->input('phone_number');
            } elseif ($this->has('phoneNumber')) {
                $merge['phone'] = $this->input('phoneNumber');
            } elseif ($this->has('mobile')) {
                $merge['phone'] = $this->input('mobile');
            }
        }

        foreach (['full_name', 'email', 'password', 'city', 'phone', 'device_id', 'device_token'] as $field) {
            $value = $merge[$field] ?? $this->input($field);
            if (is_string($value)) {
                $merge[$field] = trim($value);
            }
        }

        if (isset($merge['email']) || $this->filled('email')) {
            $email = strtolower((string) ($merge['email'] ?? $this->input('email')));
            $merge['email'] = $email;
        }

        if (isset($merge['phone']) || $this->filled('phone')) {
            $phone = (string) ($merge['phone'] ?? $this->input('phone'));
            $merge['phone'] = $this->normalizePhoneNumber($phone);
        }

        if ($merge !== []) {
            $this->merge($merge);
        }
    }

    /**
     * Normalize common Pakistani phone formats to 03XXXXXXXXX.
     */
    protected function normalizePhoneNumber(string $phone): string
    {
        $phone = preg_replace('/[\s\-\(\)]+/', '', $phone) ?? $phone;

        if (str_starts_with($phone, '+92')) {
            $phone = '0' . substr($phone, 3);
        } elseif (str_starts_with($phone, '0092')) {
            $phone = '0' . substr($phone, 4);
        } elseif (preg_match('/^92\d{10}$/', $phone)) {
            $phone = '0' . substr($phone, 2);
        }

        return $phone;
    }

    /**
     * Friendly field labels used in default validation messages.
     */
    public function attributes(): array
    {
        return [
            'full_name' => 'full name',
            'email' => 'email',
            'password' => 'password',
            'device_id' => 'device ID',
            'device_token' => 'device token',
            'city' => 'city',
            'phone' => 'phone number',
            'otp' => 'OTP',
            'course_id' => 'course',
            'proof' => 'payment proof',
            'trx_id' => 'transaction ID',
            'id' => 'notification',
            'thumbnail' => 'thumbnail',
            'is_paid' => 'paid status',
            'quiz_id' => 'quiz',
            'correct_answer' => 'correct answer',
            'time_limit' => 'time limit',
            'ids' => 'user IDs',
            'ids.*' => 'user ID',
        ];
    }

    protected function emailFieldMessages(): array
    {
        return [
            'email.required' => 'Email is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email is already registered. Please login or use another email.',
            'email.exists' => 'No account found with this email address.',
        ];
    }

    protected function passwordFieldMessages(int $min = 6): array
    {
        return [
            'password.required' => 'Password is required.',
            'password.min' => "Password must be at least {$min} characters.",
            'password.confirmed' => 'Password confirmation does not match.',
        ];
    }
}
