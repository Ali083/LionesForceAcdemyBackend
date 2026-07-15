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

    public function messages(): array
    {
        return [
            'banner.required' => 'Banner image is required.',
            'banner.mimes' => 'Banner must be jpeg, png, jpg, gif, or svg.',
            'banner.max' => 'Banner must not be larger than 2 MB.',
        ];
    }
}
