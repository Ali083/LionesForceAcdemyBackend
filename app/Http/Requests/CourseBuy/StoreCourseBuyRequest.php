<?php

namespace App\Http\Requests\CourseBuy;

use App\Http\Requests\BaseApiFormRequest;

class StoreCourseBuyRequest extends BaseApiFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'course_id' => ['required', 'exists:courses,id'],
        ];
    }
}
