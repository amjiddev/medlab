<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePatientRegistrationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],

            'phone' => ['nullable', 'string', 'max:30'],

            'email' => ['nullable', 'email', 'max:255'],

            'gender' => ['nullable', 'in:male,female,other'],

            'date_of_birth' => [
                'nullable',
                'date',
                'before_or_equal:today',
            ],

            'age' => ['nullable', 'integer', 'min:0', 'max:150'],

            'address' => ['nullable', 'string', 'max:1000'],

            'doctor_id' => [
                'nullable',
                Rule::exists('doctors', 'id')
                    ->where('is_active', true)
                    ->whereNull('deleted_at'),
            ],

            'registration_date' => [
                'required',
                'date',
                'before_or_equal:today',
            ],

            'tests' => ['required', 'array', 'min:1'],

            'tests.*' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('tests', 'id')
                    ->where('is_active', true)
                    ->whereNull('deleted_at'),
            ],

            'discount' => [
                'nullable',
                'numeric',
                'min:0',
                'decimal:0,2',
            ],

            'paid_amount' => [
                'nullable',
                'numeric',
                'min:0',
                'decimal:0,2',
            ],

            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Patient name is required.',

            'tests.required' => 'Please select at least one laboratory test.',
            'tests.min' => 'Please select at least one laboratory test.',
            'tests.*.exists' => 'One of the selected tests is invalid or inactive.',

            'doctor_id.exists' => 'Selected doctor is invalid or inactive.',

            'registration_date.required' => 'Registration date is required.',
            'registration_date.before_or_equal' => 'Registration date cannot be in the future.',

            'date_of_birth.before_or_equal' => 'Date of birth cannot be in the future.',

            'discount.decimal' => 'Discount can have maximum two decimal places.',
            'paid_amount.decimal' => 'Paid amount can have maximum two decimal places.',
        ];
    }
}
