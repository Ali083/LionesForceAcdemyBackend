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
}
