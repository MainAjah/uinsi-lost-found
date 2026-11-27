@props(['status'])

@php
    $classes = match ($status) {
        \App\Enums\ClaimStatus::Submitted => 'bg-blue-100 text-blue-800',
        \App\Enums\ClaimStatus::UnderReview => 'bg-amber-100 text-amber-800',
        \App\Enums\ClaimStatus::NeedsMoreInfo => 'bg-orange-100 text-orange-800',
        \App\Enums\ClaimStatus::Approved => 'bg-green-100 text-green-800',
        \App\Enums\ClaimStatus::Rejected => 'bg-red-100 text-red-800',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {$classes}"]) }}>
    {{ $status->label() }}
</span>
