<?php

namespace App\Http\Requests;

use App\Enums\ReportType;
use Illuminate\Validation\Rule;

class StoreItemReportRequest extends ItemReportRequest
{
    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'type' => ['required', Rule::enum(ReportType::class)],
            ...$this->commonRules(),
        ];
    }
}
