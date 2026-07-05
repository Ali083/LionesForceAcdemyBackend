<?php

namespace App\Http\Requests\Course;

use App\Http\Requests\BaseApiFormRequest;
use Illuminate\Validation\Rule;

class UpdateCourseRequest extends BaseApiFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('id');

        return [
            'title' => ['required', 'string', 'max:255', Rule::unique('courses', 'title')->ignore($id)],
            'description' => ['required', 'string'],
            'author' => ['required', 'string'],
            'price' => ['required'],
            'thumbnail' => ['nullable', 'image', 'mimes:webp,jpeg,png,jpg,gif,svg', 'max:2048'],
            'is_paid' => ['required', Rule::in([0, 1, '0', '1'])],
        ];
    }
}
