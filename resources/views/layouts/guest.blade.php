<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laurin') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-slate-950 antialiased">
        <div class="laurin-shell flex min-h-dvh items-center justify-center px-4 py-8 sm:py-10">
            <div class="grid w-full max-w-6xl items-center gap-8 lg:grid-cols-[1.08fr_0.92fr]">
                <section class="hidden lg:block">
                    <div class="mb-10 flex items-center justify-between gap-4">
                        <a href="/" class="inline-flex min-h-11 items-center gap-3 text-slate-950 transition hover:text-violet-700">
                        <x-application-logo class="h-11 w-auto" />
                        </a>
                        @if (Route::has('register') && request()->routeIs('login'))
                            <a href="{{ route('register') }}" class="laurin-ghost">
                                Register
                            </a>
                        @elseif (! request()->routeIs('login'))
                            <a href="{{ route('login') }}" class="laurin-ghost">
                                Sign in
                            </a>
                        @endif
                    </div>

                    <div class="space-y-8">
                        <div class="laurin-kicker">AI interview studio</div>
                        <div>
                            <h1 class="max-w-2xl font-display text-6xl font-bold leading-[0.95] text-slate-950">
                                Practice rooms that feel ready for the real thing.
                            </h1>
                            <p class="mt-6 max-w-xl text-lg leading-8 text-slate-600">
                                Sharpen technical answers, collaborate in live rooms, and track progress with a workspace that finally looks as capable as the product.
                            </p>
                        </div>
                        <div class="laurin-live-stage max-w-2xl p-5">
                            <div class="laurin-live-surface">
                                <div class="flex items-center justify-between gap-4">
                                    <div>
                                        <p class="text-xs font-black uppercase tracking-[0.24em] text-violet-200">Live preview</p>
                                        <h2 class="mt-2 font-display text-2xl font-bold text-white">Frontend systems room</h2>
                                    </div>
                                    <span class="rounded-full border border-emerald-300/25 bg-emerald-300/15 px-3 py-1 text-xs font-black uppercase text-emerald-100">Active</span>
                                </div>

                                <div class="mt-5 grid gap-3 sm:grid-cols-2">
                                    <div class="laurin-video-frame min-h-40">
                                        <div class="flex h-full items-center justify-center bg-gradient-to-br from-slate-900 via-violet-700 to-cyan-500 text-white">
                                            <span class="font-display text-4xl font-bold">J</span>
                                        </div>
                                        <div class="laurin-video-label">
                                            <p class="text-sm font-black">Interviewer</p>
                                            <p class="text-xs uppercase tracking-[0.18em] text-violet-200">Question lead</p>
                                        </div>
                                    </div>
                                    <div class="laurin-video-frame min-h-40">
                                        <div class="flex h-full items-center justify-center bg-gradient-to-br from-slate-900 via-fuchsia-700 to-emerald-500 text-white">
                                            <span class="font-display text-4xl font-bold">S</span>
                                        </div>
                                        <div class="laurin-video-label">
                                            <p class="text-sm font-black">Candidate</p>
                                            <p class="text-xs uppercase tracking-[0.18em] text-emerald-200">Answering live</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-5 grid gap-3 sm:grid-cols-[1fr_0.75fr]">
                                    <div class="laurin-glass-tile p-4">
                                        <p class="text-xs font-black uppercase tracking-[0.2em] text-slate-300">Current prompt</p>
                                        <p class="mt-2 font-semibold leading-6">Walk through how you would prevent layout shifts in a metrics dashboard.</p>
                                        <div class="mt-4 h-2 overflow-hidden rounded-full bg-white/10">
                                            <div class="h-full w-2/3 rounded-full bg-gradient-to-r from-emerald-300 via-violet-300 to-fuchsia-300"></div>
                                        </div>
                                    </div>
                                    <div class="laurin-glass-tile p-4">
                                        <p class="text-xs font-black uppercase tracking-[0.2em] text-slate-300">Session score</p>
                                        <p class="mt-2 font-display text-4xl font-bold text-emerald-200">94%</p>
                                        <p class="mt-1 text-xs font-bold text-slate-300">Clear, specific, interview-ready.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="laurin-card w-full rounded-[2rem] p-6 sm:p-8">
                    <div class="mb-8 flex items-center justify-between gap-4 lg:hidden">
                        <a href="/" class="inline-flex min-h-11 items-center gap-3 text-slate-950">
                            <x-application-logo class="h-10 w-auto" />
                        </a>
                        @if (Route::has('register') && request()->routeIs('login'))
                            <a href="{{ route('register') }}" class="laurin-ghost">
                                Register
                            </a>
                        @elseif (! request()->routeIs('login'))
                            <a href="{{ route('login') }}" class="laurin-ghost">
                                Sign in
                            </a>
                        @endif
                    </div>

                    {{ $slot }}
                </section>
            </div>
        </div>
    </body>
</html>
