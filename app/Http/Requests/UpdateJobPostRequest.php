<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateJobPostRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('jobPost'));
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'sometimes|string|max:60',
            'description' =>'sometimes|string|max:5000',
            'job_type' => 'sometimes|in:full_time,part_time',
            'work_mode' => 'sometimes|in:indoor,remote',
            'location' => 'sometimes|string|required_if:work_mode,indoor|prohibited_if:work_mode,remote',
            'min_experience' =>'sometimes|integer',
            'max_experience' =>'sometimes|integer|gte:min_experience',
            'min_salary' => 'sometimes|numeric',
            'max_salary' => 'sometimes|numeric|gte:min_salary',
            'currency' => 'sometimes|string|max:10',
            'skills' => 'sometimes|array',
            'skills.*' => 'exists:skills,id',
        ];
    }
}
