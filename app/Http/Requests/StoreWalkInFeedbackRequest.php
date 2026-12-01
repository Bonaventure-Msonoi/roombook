<?php

namespace App\Http\Requests;

use App\Models\WalkInFeedback;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreWalkInFeedbackRequest extends FormRequest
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
            'recommend_score' => ['required', 'integer', 'min:0', 'max:10'],
            'rating_reason' => ['nullable', 'string', 'max:5000'],
            'satisfaction_level' => ['required', 'integer', Rule::in(array_keys(WalkInFeedback::SATISFACTION_LABELS))],
            'improvement_suggestions' => ['nullable', 'string', 'max:5000'],
        ];
    }

    public function messages(): array
    {
        return [
            'client_name.required' => 'Please enter your name.',
            'client_email.required' => 'Please enter your email address.',
            'client_phone.required' => 'Please enter your phone number.',
            'client_phone.regex' => 'Please enter a valid phone number.',
            'recommend_score.required' => 'Please select how likely you are to recommend PPMZ.',
            'satisfaction_level.required' => 'Please select your overall satisfaction level.',
        ];
    }
}