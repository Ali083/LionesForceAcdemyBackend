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

    public function messages(): array
    {
        return [
            'title.required' => 'Course title is required.',
            'title.unique' => 'A course with this title already exists.',
            'description.required' => 'Course description is required.',
            'price.required' => 'Course price is required.',
            'thumbnail.required' => 'Course thumbnail is required.',
            'thumbnail.image' => 'Thumbnail must be an image.',
            'thumbnail.mimes' => 'Thumbnail must be webp, jpeg, png, jpg, gif, or svg.',
            'thumbnail.max' => 'Thumbnail must not be larger than 2 MB.',
            'is_paid.required' => 'Paid status is required.',
            'is_paid.in' => 'Paid status must be 0 (free) or 1 (paid).',
        ];
    }
}
