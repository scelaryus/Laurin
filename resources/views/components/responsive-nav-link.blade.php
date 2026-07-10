@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full rounded-2xl bg-slate-950 px-4 py-3 text-start text-base font-bold text-white shadow-lg shadow-slate-950/20 transition duration-200 ease-out focus:outline-none focus-visible:ring-4 focus-visible:ring-slate-300'
            : 'block w-full rounded-2xl px-4 py-3 text-start text-base font-bold text-slate-600 transition duration-200 ease-out hover:-translate-y-0.5 hover:bg-white/82 hover:text-violet-700 active:translate-y-0 focus:outline-none focus-visible:bg-white focus-visible:text-violet-800 focus-visible:ring-4 focus-visible:ring-violet-200';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
