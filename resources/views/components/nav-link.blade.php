@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex min-h-11 items-center rounded-full bg-slate-950 px-4 text-sm font-bold leading-5 text-white shadow-lg shadow-slate-950/20 ring-1 ring-white/60 transition duration-200 ease-out focus:outline-none focus-visible:ring-4 focus-visible:ring-slate-300'
            : 'inline-flex min-h-11 items-center rounded-full px-4 text-sm font-bold leading-5 text-slate-600 transition duration-200 ease-out hover:-translate-y-0.5 hover:bg-white/82 hover:text-violet-700 active:translate-y-0 focus:outline-none focus-visible:bg-white focus-visible:text-violet-800 focus-visible:ring-4 focus-visible:ring-violet-200';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
