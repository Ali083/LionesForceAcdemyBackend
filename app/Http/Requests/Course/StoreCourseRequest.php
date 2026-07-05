<?php

namespace App\Http\Requests\Course;

use App\Http\Requests\BaseApiFormRequest;
use Illuminate\Validation\Rule;

class StoreCourseRequest extends BaseApiFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255', 'unique:courses,title'],
            'description' => ['required', 'string'],
            'author' => ['nullable', 'string'],
            'price' => ['required'],
            'thumbnail' => ['required', 'image', 'mimes:webp,jpeg,png,jpg,gif,svg', 'max:2048'],
            'is_paid' => ['required', Rule::in([0, 1, '0', '1'])],
        ];
    }
}
