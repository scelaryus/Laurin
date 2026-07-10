<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="theme-color" content="#4c1d95">

        <title>{{ config('app.name', 'Laurin') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[60] focus:inline-flex focus:min-h-11 focus:items-center focus:rounded-2xl focus:bg-slate-950 focus:px-4 focus:py-2 focus:text-sm focus:font-black focus:text-white focus:shadow-2xl focus:shadow-slate-950/30">
            Skip to main content
        </a>

        <div class="laurin-shell">
            @include('layouts.navigation')

            @isset($header)
                <header class="relative z-10 border-b border-white/70 bg-white/48 shadow-lg shadow-violet-950/5 backdrop-blur-2xl">
                    <div class="pointer-events-none absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-violet-300/70 to-transparent"></div>
                    <div class="mx-auto flex min-h-24 w-[min(100%-2rem,80rem)] items-center py-6">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <main id="main-content" class="relative z-10" tabindex="-1">
                {{ $slot }}
            </main>
        </div>

        @php
            $flashMessages = collect([
                'success' => session('success'),
                'error' => session('error'),
                'warning' => session('warning'),
                'info' => session('info'),
                'status' => session('status'),
            ])->filter();
        @endphp

        @if($flashMessages->isNotEmpty())
            <div class="laurin-toast-rail" aria-live="polite" aria-atomic="true">
                @foreach($flashMessages as $type => $message)
                    @php
                        $tone = $type === 'error' ? 'danger' : ($type === 'status' ? 'success' : $type);
                    @endphp
                    <div
                        x-data="{ show: true }"
                        x-init="setTimeout(() => show = false, 5200)"
                        x-show="show"
                        x-transition:enter="transition ease-out duration-300"
                        x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                        x-transition:leave="transition ease-in duration-200"
                        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                        x-transition:leave-end="opacity-0 translate-y-2 scale-95"
                        class="laurin-toast laurin-toast--{{ $tone }}"
                        role="{{ $tone === 'danger' ? 'alert' : 'status' }}"
                    >
                        <div class="flex items-start gap-3">
                            <span class="mt-1 h-2.5 w-2.5 shrink-0 rounded-full bg-current opacity-80"></span>
                            <p class="leading-6">{{ $message }}</p>
                            <button type="button" @click="show = false" class="-me-2 ms-auto inline-flex min-h-11 min-w-11 items-center justify-center rounded-full text-lg leading-none opacity-70 transition hover:bg-black/5 hover:opacity-100 focus:outline-none focus-visible:ring-4 focus-visible:ring-current/20" aria-label="Dismiss notification">&times;</button>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        @stack('scripts')
    </body>
</html>
