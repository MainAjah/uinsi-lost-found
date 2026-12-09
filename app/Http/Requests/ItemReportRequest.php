<?php

namespace App\Http\Requests;

use App\Models\Location;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

abstract class ItemReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Aturan yang sama untuk membuat dan mengubah laporan.
     *
     * @return array<string, array<int, mixed>>
     */
    protected function commonRules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'brand' => ['nullable', 'string', 'max:80'],
            'color' => ['nullable', 'string', 'max:40'],
            'category_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id')->where('is_active', true),
            ],
            'location_id' => [
                'required',
                'integer',
                Rule::exists('locations', 'id')->where('is_active', true),
            ],
            'location_detail' => ['nullable', 'string', 'max:150'],
            'incident_date' => ['required', 'date', 'before_or_equal:today'],
            'description' => ['required', 'string', 'max:5000'],
            'private_details' => ['nullable', 'string', 'max:5000'],
            'photo' => [
                'nullable',
                'file',
                'extensions:jpg,jpeg,png,webp',
                'mimes:jpg,jpeg,png,webp',
                'mimetypes:image/jpeg,image/png,image/webp',
                'max:2048',
            ],
            'remove_photo' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * D-03: lokasi "Lainnya" wajib disertai keterangan teks.
     *
     * @return array<int, callable>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $location = Location::find($this->input('location_id'));

                if ($location?->name === 'Lainnya' && blank($this->input('location_detail'))) {
                    $validator->errors()->add(
                        'location_detail',
                        __('Keterangan lokasi wajib diisi jika memilih "Lainnya".'),
                    );
                }
            },
        ];
    }
}
