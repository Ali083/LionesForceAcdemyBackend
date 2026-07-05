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
}
