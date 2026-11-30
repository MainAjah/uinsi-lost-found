@props(['status'])

@php
    $classes = match ($status) {
        \App\Enums\ReportStatus::PendingReview => 'bg-amber-100 text-amber-800 ring-1 ring-inset ring-amber-200/70',
        \App\Enums\ReportStatus::Published => 'bg-sage-100 text-sage-800 ring-1 ring-inset ring-sage-200/70',
        \App\Enums\ReportStatus::Rejected => 'bg-rose-100 text-rose-800 ring-1 ring-inset ring-rose-200/70',
        \App\Enums\ReportStatus::Returned => 'bg-sky-100 text-sky-800 ring-1 ring-inset ring-sky-200/70',
        \App\Enums\ReportStatus::Closed => 'bg-cream-100 text-stone-600 ring-1 ring-inset ring-stone-200/70',
    };
@endphp

<span {{ $attributes->merge(['class' => "badge {$classes}"]) }}>
    <span class="inline-block h-1.5 w-1.5 rounded-full bg-current opacity-70"></span>
    {{ $status->label() }}
</span>
