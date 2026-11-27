@props(['status'])

@php
    $classes = match ($status) {
        \App\Enums\ReportStatus::PendingReview => 'bg-amber-100 text-amber-800',
        \App\Enums\ReportStatus::Published => 'bg-green-100 text-green-800',
        \App\Enums\ReportStatus::Rejected => 'bg-red-100 text-red-800',
        \App\Enums\ReportStatus::Returned => 'bg-blue-100 text-blue-800',
        \App\Enums\ReportStatus::Closed => 'bg-gray-100 text-gray-700',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {$classes}"]) }}>
    {{ $status->label() }}
</span>
