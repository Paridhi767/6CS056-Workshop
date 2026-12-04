<?php

namespace App\Http\Requests\Course;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $course = $this->route('course');

        return [
            'name' => 'required|string|max:255',

            'description' => 'nullable|string|max:1000',

            'duration' => 'required|integer|min:1',

            'fee' => 'required|numeric|min:0',

            'difficulty' => [
                'required',
                'string',
                Rule::in(['Easy', 'Medium', 'Hard']),
            ],

            'is_active' => 'required|boolean',
        ];
    }
}
