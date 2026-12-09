@props(['report', 'alt' => ''])

@php
    $isAdmin = Auth::user()?->isAdmin() ?? false;
    $canSeeActualPhoto = $isAdmin || $report->type !== \App\Enums\ReportType::Found;
    $src = $canSeeActualPhoto && $report->photo_path
        ? asset('storage/'.$report->photo_path)
        : asset('image/hero/box.png');
@endphp

<img src="{{ $src }}" alt="{{ $alt }}" {{ $attributes }}>
