<?php

namespace App\Http\Requests\Banner;

use App\Http\Requests\BaseApiFormRequest;

class UpdateBannerRequest extends BaseApiFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'banner' => ['required', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048'],
        ];
    }
}
