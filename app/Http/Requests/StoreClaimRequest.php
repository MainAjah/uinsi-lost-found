<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreClaimRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'claim_reason' => ['required', 'string', 'max:3000'],
            'ownership_evidence' => ['required', 'string', 'max:3000'],
            'evidence_file' => [
                'nullable',
                'file',
                'extensions:jpg,jpeg,png,webp,pdf',
                'mimes:jpg,jpeg,png,webp,pdf',
                'mimetypes:image/jpeg,image/png,image/webp,application/pdf',
                'max:2048',
            ],
        ];
    }
}
