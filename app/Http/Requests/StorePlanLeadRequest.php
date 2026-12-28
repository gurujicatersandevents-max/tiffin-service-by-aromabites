<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePlanLeadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        // Reject silent spam bots filling the honeypot field
        if ($this->filled('website_url')) {
            abort(422, 'Invalid submission.');
        }
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'contactNo' => ['required', 'string', 'min:8', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'streetAddress' => ['required', 'string', 'max:500'],
            'city' => ['nullable', 'string', 'max:100'],
            'district' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'country' => ['nullable', 'string', 'max:100'],
            'pinCode' => ['required', 'string', 'max:20'],
            'packageSelection' => ['required', 'string', 'max:100'],
            'category' => ['required', 'string', 'max:100'],
            'combo' => ['required', 'string', 'max:150'],
            'tastingSlot' => ['nullable', 'string', 'max:100'],
            'descriptionAllergies' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Please enter your full name.',
            'contactNo.required' => 'Please enter your contact number.',
            'streetAddress.required' => 'Please enter your street address for delivery.',
            'pinCode.required' => 'Please enter your PIN code.',
        ];
    }
}
