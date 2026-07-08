<?php

namespace App\Http\Requests\Notification;

use App\Http\Requests\BaseApiFormRequest;

class ReadNotificationRequest extends BaseApiFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id' => ['required', 'exists:custom_notifications,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'id.required' => 'Notification ID is required.',
            'id.exists' => 'Notification not found.',
        ];
    }
}
