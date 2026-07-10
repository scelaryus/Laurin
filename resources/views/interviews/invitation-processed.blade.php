<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="laurin-kicker">Invitation</p>
            <h1 class="mt-3 font-display text-3xl font-bold text-slate-950 sm:text-4xl">Invitation already processed</h1>
            <p class="mt-2 max-w-2xl text-slate-600">This interview invitation has already been {{ $invitation->status }}.</p>
        </div>
    </x-slot>

    <div class="laurin-page">
        <section class="laurin-live-stage mx-auto max-w-5xl p-6 sm:p-8">
            <div class="laurin-live-surface">
                <div class="flex flex-col gap-6 text-left lg:flex-row lg:items-end lg:justify-between">
                    <div>
                        <div class="inline-flex h-16 w-16 items-center justify-center rounded-3xl border border-violet-300/30 bg-violet-300/15 text-violet-100">
                            <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <p class="mt-6 text-xs font-black uppercase tracking-[0.24em] text-violet-200">Invitation status</p>
                        <h2 class="mt-3 max-w-3xl font-display text-4xl font-bold leading-tight text-white sm:text-5xl">Status: {{ ucfirst($invitation->status) }}</h2>
                        <p class="mt-4 max-w-2xl text-sm font-semibold leading-6 text-slate-300">This invitation has already been handled. The session details remain available for orientation.</p>
                    </div>
                    <span class="w-fit rounded-full border px-4 py-2 text-sm font-black uppercase {{ $invitation->status === 'accepted' ? 'border-emerald-300/30 bg-emerald-300/15 text-emerald-100' : 'border-red-300/30 bg-red-300/15 text-red-100' }}">{{ ucfirst($invitation->status) }}</span>
                </div>

                <div class="mt-8 grid gap-4 text-left sm:grid-cols-3">
                    <div class="laurin-glass-tile p-5">
                        <p class="text-xs font-black uppercase tracking-[0.22em] text-slate-300">Field</p>
                        <p class="mt-2 font-display text-xl font-bold text-white">{{ $invitation->interview->interviewField->name }}</p>
                    </div>
                    <div class="laurin-glass-tile p-5">
                        <p class="text-xs font-black uppercase tracking-[0.22em] text-slate-300">Interviewer</p>
                        <p class="mt-2 font-display text-xl font-bold text-white">{{ $invitation->inviter->name }}</p>
                    </div>
                    <div class="laurin-glass-tile p-5">
                        <p class="text-xs font-black uppercase tracking-[0.22em] text-slate-300">Result</p>
                        <p class="mt-2 font-display text-xl font-bold capitalize {{ $invitation->status === 'accepted' ? 'text-emerald-200' : 'text-red-200' }}">{{ $invitation->status }}</p>
                    </div>
                </div>

                <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row">
                    @if($invitation->status === 'accepted')
                        <a href="{{ route('interviews.video-call', $invitation->interview) }}" class="laurin-action justify-center">Join interview</a>
                    @endif
                    <a href="{{ route('dashboard') }}" class="rounded-full border border-white/15 bg-white/10 px-5 py-3 text-center text-sm font-bold text-white transition hover:bg-white/15 focus:outline-none focus:ring-2 focus:ring-white/50">Go to dashboard</a>
                </div>
            </div>
        </section>
    </div>
</x-app-layout>
