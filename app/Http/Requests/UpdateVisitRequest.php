<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateVisitRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'chief_complaint' => ['nullable', 'string', 'max:2000'],
            'diagnosis'       => ['nullable', 'string', 'max:5000'],
            'clinical_notes'  => ['nullable', 'string'],
            'follow_up_date'  => ['nullable', 'date', 'after:today'],
            'status'          => ['nullable', 'in:open,completed,pending_results'],
        ];
    }
}
