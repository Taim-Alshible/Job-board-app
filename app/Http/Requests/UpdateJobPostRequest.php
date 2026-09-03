<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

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
            'location' => 'sometimes|string',
            'min_experience' =>'sometimes|integer',
            'max_experience' =>'sometimes|integer|gte:min_experience',
            'min_salary' => 'sometimes|numeric',
            'max_salary' => 'sometimes|numeric|gte:min_salary',
            'currency' => 'sometimes|string|max:10',
            'skills' => 'sometimes|array',
            'skills.*' => 'exists:skills,id',
        ];
    }

    public function after(): array
    {
       return [
        function (Validator $validator)
        {
            $work_mode = $this->input('work_mode')??$this->route('jobPost')->work_mode;
            $location = $this->input('location') ?? $this->route('jobPost')->location;

            if($work_mode == 'indoor' && empty($location))
                {
                    $validator->errors()->add('location', 'Location can  not be empty !');
                }

            if($work_mode=='remote' && !empty($location))
                {
                    $validator->errors()->add('location', 'Location should be empty !');
                }
        }
       ];
    }
    
}
