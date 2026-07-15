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

    public function messages(): array
    {
        return [
            'title.required' => 'Course title is required.',
            'title.unique' => 'A course with this title already exists.',
            'description.required' => 'Course description is required.',
            'author.required' => 'Course author is required.',
            'price.required' => 'Course price is required.',
            'thumbnail.image' => 'Thumbnail must be an image.',
            'thumbnail.mimes' => 'Thumbnail must be webp, jpeg, png, jpg, gif, or svg.',
            'thumbnail.max' => 'Thumbnail must not be larger than 2 MB.',
            'is_paid.required' => 'Paid status is required.',
            'is_paid.in' => 'Paid status must be 0 (free) or 1 (paid).',
        ];
    }
}
