<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="laurin-kicker">Invitation</p>
            <h1 class="mt-3 font-display text-3xl font-bold text-slate-950 sm:text-4xl">Invitation expired</h1>
            <p class="mt-2 max-w-2xl text-slate-600">This interview invitation is no longer valid.</p>
        </div>
    </x-slot>

    <div class="laurin-page">
        <section class="laurin-live-stage mx-auto max-w-5xl p-6 sm:p-8">
            <div class="laurin-live-surface text-left">
                <div class="inline-flex h-16 w-16 items-center justify-center rounded-3xl border border-red-300/30 bg-red-300/15 text-red-100">
                    <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </div>
                <p class="mt-6 text-xs font-black uppercase tracking-[0.24em] text-red-200">Invitation expired</p>
                <h2 class="mt-3 max-w-3xl font-display text-4xl font-bold leading-tight text-white sm:text-5xl">This link has expired.</h2>
                <p class="mt-4 max-w-2xl text-sm font-semibold leading-6 text-slate-300">Ask the interviewer for a fresh invitation if you still need to join this mock interview.</p>

                <div class="mt-8 grid gap-4 sm:grid-cols-3">
                    <div class="laurin-glass-tile p-5">
                        <p class="text-xs font-black uppercase tracking-[0.22em] text-slate-300">State</p>
                        <p class="mt-2 font-display text-xl font-bold text-red-200">Expired</p>
                    </div>
                    <div class="laurin-glass-tile p-5">
                        <p class="text-xs font-black uppercase tracking-[0.22em] text-slate-300">Next step</p>
                        <p class="mt-2 font-display text-xl font-bold text-white">Request new link</p>
                    </div>
                    <div class="laurin-glass-tile p-5">
                        <p class="text-xs font-black uppercase tracking-[0.22em] text-slate-300">Workspace</p>
                        <p class="mt-2 font-display text-xl font-bold text-white">Dashboard ready</p>
                    </div>
                </div>

                <a href="{{ route('dashboard') }}" class="laurin-action mt-8 justify-center">Go to dashboard</a>
            </div>
        </section>
    </div>
</x-app-layout>
