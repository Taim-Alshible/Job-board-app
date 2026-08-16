<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreJobPostRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->user_type == 'employer';
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:60',
            'description' =>'required|string|max:5000',
            'job_type' => 'required|in:full_time,part_time',
            'work_mode' => 'required|in:indoor,remote',
            'location' => 'string|required_if:work_mode,indoor|prohibited_if:work_mode,remote',
            'min_experience' =>'required|integer',
            'max_experience' =>'required|integer|gte:min_experience',
            'min_salary' => 'required|numeric',
            'max_salary' => 'required|numeric|gte:min_salary',
            'currency' => 'required|string|max:10',
            'skills' => 'required|array',
            'skills.*' => 'exists:skills,id',
        ];
    }
}
