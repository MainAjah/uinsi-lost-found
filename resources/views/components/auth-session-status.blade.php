@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'notice notice-success']) }}>
        {{ $status }}
    </div>
@endif
