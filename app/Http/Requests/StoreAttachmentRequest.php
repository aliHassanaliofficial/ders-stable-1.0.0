<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAttachmentRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'file'    => ['required', 'file', 'max:20480', 'mimes:jpg,jpeg,png,gif,webp,pdf,dicom'],
            'type'    => ['required', 'in:xray,lab_result,other'],
            'caption' => ['nullable', 'string', 'max:300'],
        ];
    }

    public function messages(): array
    {
        return [
            'file.max'   => 'File may not be larger than 20 MB.',
            'file.mimes' => 'Only images (JPG, PNG, GIF, WebP) and PDF files are allowed.',
        ];
    }
}
