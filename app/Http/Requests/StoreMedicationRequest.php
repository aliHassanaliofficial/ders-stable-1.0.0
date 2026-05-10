<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMedicationRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name'         => ['required', 'string', 'max:200'],
            'dosage'       => ['nullable', 'string', 'max:100'],
            'route'        => ['nullable', 'string', 'max:50'],
            'frequency'    => ['nullable', 'string', 'max:100'],
            'duration'     => ['nullable', 'string', 'max:80'],
            'instructions' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Medication name is required.',
        ];
    }
}
