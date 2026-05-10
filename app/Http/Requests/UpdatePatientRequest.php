<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePatientRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name'               => ['required', 'string', 'max:150'],
            'date_of_birth'      => ['nullable', 'date', 'before:today'],
            'gender'             => ['nullable', 'in:male,female,other'],
            'phone'              => ['nullable', 'string', 'max:30'],
            'blood_type'         => ['nullable', 'in:A+,A-,B+,B-,AB+,AB-,O+,O-'],
            'known_allergies'    => ['nullable', 'string', 'max:2000'],
            'chronic_conditions' => ['nullable', 'string', 'max:2000'],
            'national_id'        => ['nullable', 'string', 'max:50'],
            'address'            => ['nullable', 'string', 'max:300'],
        ];
    }
}
