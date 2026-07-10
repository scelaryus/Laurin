@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'laurin-callout laurin-callout--success text-sm font-bold', 'role' => 'status', 'aria-live' => 'polite']) }}>
        {{ $status }}
    </div>
@endif
