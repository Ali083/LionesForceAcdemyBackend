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

        if (! $this->filled('full_name') && $this->has('fullName')) {
            $merge['full_name'] = $this->input('fullName');
        }

        if ($merge !== []) {
            $this->merge($merge);
        }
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
