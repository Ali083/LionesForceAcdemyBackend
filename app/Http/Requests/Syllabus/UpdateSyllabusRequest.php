<?php

namespace App\Http\Requests\Syllabus;

use App\Http\Requests\BaseApiFormRequest;

class UpdateSyllabusRequest extends BaseApiFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'course_id' => ['required', 'integer', 'exists:courses,id'],
            'file' => ['nullable', 'mimes:pdf,doc,docx,xls,xlsx'],
            'thumbnail' => ['nullable', 'mimes:svg,webp,jpg,jpeg,png', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Syllabus name is required.',
            'course_id.required' => 'Please select a course.',
            'course_id.exists' => 'The selected course was not found.',
            'file.mimes' => 'Syllabus file must be pdf, doc, docx, xls, or xlsx.',
            'thumbnail.mimes' => 'Thumbnail must be svg, webp, jpg, jpeg, or png.',
            'thumbnail.max' => 'Thumbnail must not be larger than 2 MB.',
        ];
    }
}
