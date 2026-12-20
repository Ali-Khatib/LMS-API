<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCourseRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            #"trainer_id"=> ['sometimes','required','integer', Rule::exists('users', 'id')->where('role', 'trainer')],
            'title'=>'sometimes|required|string|max:255',
            'description'=>'sometimes|required|string',
        ];
    }
}
