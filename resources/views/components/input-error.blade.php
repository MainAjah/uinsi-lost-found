@props(['messages'])

@if ($messages)
    <ul {{ $attributes->merge(['class' => 'space-y-1 text-sm text-rose-600']) }}>
        @foreach ((array) $messages as $message)
            <li class="flex items-start gap-1.5">
                <span class="mt-1.5 inline-block h-1 w-1 shrink-0 rounded-full bg-rose-500"></span>
                <span>{{ $message }}</span>
            </li>
        @endforeach
    </ul>
@endif
