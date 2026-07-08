<?php

namespace App\Http\Requests\CourseBuy;

use App\Http\Requests\BaseApiFormRequest;

class UploadPaymentProofRequest extends BaseApiFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'proof' => ['required', 'mimes:svg,png,jpg,jpeg,gif,webp', 'max:2048'],
            'trx_id' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'proof.required' => 'Payment proof image is required.',
            'proof.mimes' => 'Payment proof must be an image (jpg, png, gif, webp, or svg).',
            'proof.max' => 'Payment proof must not be larger than 2 MB.',
            'trx_id.required' => 'Transaction ID is required.',
        ];
    }
}
