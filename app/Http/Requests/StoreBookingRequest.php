<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_name' => ['required', 'string', 'max:150'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^[0-9+()\-\s]{6,30}$/'],
            'email' => ['nullable', 'email:rfc', 'max:190'],
            'device_brand' => ['required', 'string', 'max:100'],
            'device_model' => ['required', 'string', 'max:150'],
            // Only published services can be chosen.
            'service_id' => ['nullable', Rule::exists('services', 'id')->where('is_published', true)->whereNull('deleted_at')],
            'problem_description' => ['required', 'string', 'min:10', 'max:3000'],
            'preferred_contact_method' => ['required', Rule::in(['phone', 'whatsapp', 'email'])],
            'preferred_date' => ['nullable', 'date', 'after_or_equal:today'],
            // Honeypot: real visitors never see or fill this field.
            'website' => ['prohibited'],
        ];
    }

    public function messages(): array
    {
        return [
            'phone.regex' => 'Please enter a valid phone number.',
            'preferred_date.after_or_equal' => 'The preferred date cannot be in the past.',
            'website.prohibited' => 'Submission rejected.',
        ];
    }

    public function withValidator($validator): void
    {
        // Email is mandatory when the customer asks to be contacted by email.
        $validator->after(function ($v) {
            if ($this->input('preferred_contact_method') === 'email' && ! $this->filled('email')) {
                $v->errors()->add('email', 'Please provide an email address if you prefer to be contacted by email.');
            }
        });
    }
}
