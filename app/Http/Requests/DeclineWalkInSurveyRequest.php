<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DeclineWalkInSurveyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'client_name' => ['required', 'string', 'max:255'],
            'client_email' => ['required', 'email', 'max:255'],
            'client_phone' => ['required', 'string', 'max:30', 'regex:/^[\d\s\-\+\(\)]+$/'],
            'visited_at' => ['required', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'client_name.required' => 'Please enter your name.',
            'client_email.required' => 'Please enter your email address.',
            'client_phone.required' => 'Please enter your phone number.',
            'client_phone.regex' => 'Please enter a valid phone number.',
        ];
    }
}