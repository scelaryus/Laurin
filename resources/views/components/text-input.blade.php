@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'laurin-field w-full text-slate-900 placeholder:text-slate-400 disabled:cursor-not-allowed disabled:opacity-60']) }}>
