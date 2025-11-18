<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ParseResumeRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
          return [
            'resume' => 'required|file|mimes:pdf|max:5120', // 5MB max
            ];
    }

    public function messages(): array
    {
        return [
            'resume.required' => 'Please upload a resume file.',
            'resume.file' => 'The uploaded resume must be a valid file.',
            'resume.mimes' => 'The resume must be a file of type: pdf, doc, docx.',
            'resume.max' => 'The resume may not be greater than 5MB.',
        ];  
    }
}
