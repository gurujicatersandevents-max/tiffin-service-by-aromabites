<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreContactLeadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('website_url')) {
            abort(422, 'Invalid submission.');
        }
    }

    public function rules(): array
    {
        return [
            'fullName' => ['required', 'string', 'max:150'],
            'mobileNumber' => ['required', 'string', 'min:8', 'max:30'],
            'emailAddress' => ['nullable', 'email', 'max:150'],
            'deliveryLocation' => ['nullable', 'string', 'max:150'],
            'enquiryType' => ['nullable', 'string', 'max:150'],
            'message' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'fullName.required' => 'Please enter your full name.',
            'mobileNumber.required' => 'Please enter your mobile number.',
        ];
    }
}
