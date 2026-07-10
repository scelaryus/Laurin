<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laurin') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 text-white antialiased">
    <main class="min-h-dvh overflow-hidden bg-[radial-gradient(circle_at_18%_10%,rgba(124,58,237,0.42),transparent_28rem),radial-gradient(circle_at_84%_12%,rgba(20,184,166,0.26),transparent_24rem),linear-gradient(135deg,#020617_0%,#111827_48%,#2e1065_100%)]">
        <header class="relative z-10 mx-auto flex w-full max-w-7xl items-center justify-between gap-4 px-4 py-5 sm:px-6 lg:px-8">
            <a href="{{ url('/') }}" class="flex min-h-11 items-center gap-3 rounded-full pr-3 text-white focus:outline-none focus-visible:ring-4 focus-visible:ring-violet-300/40">
                <x-application-logo class="h-10 w-auto" />
            </a>

            @if (Route::has('login'))
                <nav class="flex items-center justify-end gap-3">
                    <a href="{{ route('login') }}" class="laurin-chip laurin-chip--glass min-h-11 px-4">Log in</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="laurin-action hidden sm:inline-flex">Register</a>
                    @endif
                </nav>
            @endif
        </header>

        <section class="relative z-10 mx-auto grid min-h-[calc(100dvh-5.25rem)] w-full max-w-7xl items-center gap-8 px-4 pb-8 pt-4 sm:px-6 lg:grid-cols-[0.9fr_1.1fr] lg:px-8">
            <div class="max-w-3xl py-8 lg:py-14">
                <p class="inline-flex rounded-full border border-emerald-300/25 bg-emerald-300/12 px-3 py-2 text-xs font-black uppercase text-emerald-100">
                    Mock interviews, live rooms, sharper feedback
                </p>
                <h1 class="mt-5 font-display text-5xl font-bold leading-[1.02] text-white sm:text-6xl lg:text-7xl">
                    Laurin makes practice feel like the real round.
                </h1>
                <p class="mt-6 max-w-2xl text-lg font-semibold leading-8 text-slate-300">
                    Run focused interviews, switch roles in public rooms, answer field-specific questions, and review performance with a dashboard that feels ready for serious prep.
                </p>
                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    <a href="{{ route('login') }}" class="laurin-action justify-center bg-none">Start practicing</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="laurin-chip laurin-chip--glass min-h-12 justify-center px-5">Create account</a>
                    @endif
                </div>

                <div class="mt-9 grid max-w-2xl grid-cols-3 gap-3">
                    <div class="laurin-glass-tile p-4">
                        <p class="font-display text-3xl font-bold text-white">{{ number_format($landingStats['fields'] ?? 0) }}</p>
                        <p class="mt-1 text-xs font-black uppercase text-slate-400">Fields</p>
                    </div>
                    <div class="laurin-glass-tile p-4">
                        <p class="font-display text-3xl font-bold text-violet-200">{{ number_format($landingStats['questions'] ?? 0) }}</p>
                        <p class="mt-1 text-xs font-black uppercase text-slate-400">Questions</p>
                    </div>
                    <div class="laurin-glass-tile p-4">
                        <p class="font-display text-3xl font-bold text-emerald-200">{{ number_format($landingStats['rooms'] ?? 0) }}</p>
                        <p class="mt-1 text-xs font-black uppercase text-slate-400">Rooms</p>
                    </div>
                </div>
            </div>

            <div class="relative py-4 lg:py-10">
                <div class="laurin-live-stage rounded-[2rem] p-4 sm:p-5 lg:p-6">
                    <div class="laurin-live-surface">
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <p class="text-xs font-black uppercase tracking-[0.24em] text-violet-200">Live interview room</p>
                                <h2 class="mt-3 font-display text-3xl font-bold text-white sm:text-4xl">React Performance Lab</h2>
                            </div>
                            <span class="w-fit rounded-full border border-emerald-300/25 bg-emerald-300/15 px-4 py-2 text-sm font-black text-emerald-100">Active now</span>
                        </div>

                        <div class="mt-6 grid gap-4 md:grid-cols-2">
                            <div class="laurin-video-frame min-h-48">
                                <div class="absolute inset-x-5 top-5 z-10 flex items-center justify-between">
                                    <span class="rounded-full bg-emerald-400/18 px-3 py-1 text-xs font-black text-emerald-100">Interviewer</span>
                                    <span class="h-2.5 w-2.5 rounded-full bg-emerald-300 shadow-[0_0_0_6px_rgba(16,185,129,0.16)]"></span>
                                </div>
                                <div class="absolute inset-8 rounded-full bg-gradient-to-br from-violet-300/28 via-fuchsia-300/18 to-cyan-300/20 blur-2xl"></div>
                                <div class="laurin-video-label">
                                    <p class="text-sm font-black">Maya Frontend</p>
                                    <p class="text-xs font-bold text-slate-300">Guiding tradeoffs</p>
                                </div>
                            </div>
                            <div class="laurin-video-frame min-h-48">
                                <div class="absolute inset-x-5 top-5 z-10 flex items-center justify-between">
                                    <span class="rounded-full bg-cyan-300/18 px-3 py-1 text-xs font-black text-cyan-100">Candidate</span>
                                    <span class="h-2.5 w-2.5 rounded-full bg-cyan-300 shadow-[0_0_0_6px_rgba(34,211,238,0.16)]"></span>
                                </div>
                                <div class="absolute inset-8 rounded-full bg-gradient-to-br from-cyan-300/24 via-emerald-300/18 to-violet-300/20 blur-2xl"></div>
                                <div class="laurin-video-label">
                                    <p class="text-sm font-black">Leo Systems</p>
                                    <p class="text-xs font-bold text-slate-300">Answering aloud</p>
                                </div>
                            </div>
                        </div>

                        <div class="mt-5 grid gap-4 lg:grid-cols-[1fr_0.7fr]">
                            <div class="laurin-glass-tile p-5">
                                <p class="text-xs font-black uppercase tracking-[0.22em] text-slate-300">Current prompt</p>
                                <p class="mt-3 font-display text-2xl font-bold leading-tight">Diagnose a slow dashboard and prevent layout shift while data streams in.</p>
                                <div class="mt-5 h-2 overflow-hidden rounded-full bg-white/10">
                                    <div class="h-full w-3/4 rounded-full bg-gradient-to-r from-emerald-300 via-violet-300 to-fuchsia-300"></div>
                                </div>
                            </div>
                            <div class="laurin-glass-tile p-5">
                                <p class="text-xs font-black uppercase tracking-[0.22em] text-slate-300">Signal</p>
                                <div class="mt-4 space-y-3">
                                    <div class="flex items-center justify-between gap-3 text-sm font-bold text-slate-200">
                                        <span>Clarity</span>
                                        <span class="text-emerald-200">94%</span>
                                    </div>
                                    <div class="h-2 rounded-full bg-white/10"><div class="h-full w-[94%] rounded-full bg-emerald-300"></div></div>
                                    <div class="flex items-center justify-between gap-3 text-sm font-bold text-slate-200">
                                        <span>Depth</span>
                                        <span class="text-violet-200">88%</span>
                                    </div>
                                    <div class="h-2 rounded-full bg-white/10"><div class="h-full w-[88%] rounded-full bg-violet-300"></div></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
</body>
</html>
