<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="laurin-kicker">Invitation</p>
            <h1 class="mt-3 font-display text-3xl font-bold text-slate-950 sm:text-4xl">Interview invitation</h1>
            <p class="mt-2 max-w-2xl text-slate-600">Review the session details and choose how to proceed.</p>
        </div>
    </x-slot>

    <div class="laurin-page">
        <div class="mx-auto grid max-w-6xl gap-6 lg:grid-cols-[1fr_0.56fr]">
            <section class="laurin-live-stage p-6 sm:p-8">
                <div class="laurin-live-surface">
                    <div class="flex flex-col gap-6 sm:flex-row sm:items-start sm:justify-between">
                        <div>
                            <p class="text-xs font-black uppercase tracking-[0.24em] text-violet-200">Mock interview invite</p>
                            <h2 class="mt-4 max-w-3xl font-display text-4xl font-bold leading-tight text-white sm:text-5xl">
                                {{ $invitation->interview->interviewField->name }}
                            </h2>
                            <p class="mt-4 max-w-2xl text-lg font-semibold leading-8 text-slate-300">
                                {{ $invitation->inviter->name }} invited you into a structured practice room with shared timing, prompts, and review flow.
                            </p>
                        </div>
                        <span class="inline-flex w-fit rounded-full border border-amber-300/25 bg-amber-300/15 px-4 py-2 text-sm font-black text-amber-100">
                            Expires {{ $invitation->expires_at->format('M d, g:i A') }}
                        </span>
                    </div>

                    <div class="mt-8 grid gap-4 sm:grid-cols-3">
                        <div class="laurin-glass-tile p-5">
                            <p class="text-xs font-black uppercase tracking-[0.22em] text-violet-200">Field</p>
                            <p class="mt-2 font-bold">{{ $invitation->interview->interviewField->name }}</p>
                        </div>
                        <div class="laurin-glass-tile p-5">
                            <p class="text-xs font-black uppercase tracking-[0.22em] text-emerald-200">Interviewer</p>
                            <p class="mt-2 font-bold">{{ $invitation->inviter->name }}</p>
                        </div>
                        <div class="laurin-glass-tile p-5">
                            <p class="text-xs font-black uppercase tracking-[0.22em] text-amber-200">Schedule</p>
                            <p class="mt-2 font-bold">
                                @if($invitation->interview->scheduled_at)
                                    {{ $invitation->interview->scheduled_at->format('M d, Y \a\t g:i A') }}
                                @else
                                    Flexible timing
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="laurin-glass-tile mt-8 p-5">
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <p class="text-xs font-black uppercase tracking-[0.2em] text-slate-300">What happens next</p>
                                <p class="mt-2 text-lg font-bold leading-7">Accepting moves you into a focused session with live call controls and answer review.</p>
                            </div>
                            <div class="h-2 w-full overflow-hidden rounded-full bg-white/10 sm:w-44">
                                <div class="h-full w-2/3 rounded-full bg-gradient-to-r from-emerald-300 via-violet-300 to-fuchsia-300"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <aside class="laurin-card rounded-[2rem] p-6 sm:p-8">
                <p class="laurin-kicker">Response</p>
                @if(auth()->check())
                    @if(auth()->id() === $invitation->invitee_id)
                        <h2 class="mt-4 font-display text-3xl font-bold text-slate-950">Ready to join?</h2>
                        <p class="mt-3 text-slate-600">Accept to move forward, or decline if this session is not a fit.</p>
                        <div class="mt-8 grid gap-3">
                            <form method="POST" action="{{ route('invitations.accept', $invitation->token) }}">
                                @csrf
                                <button type="submit" class="laurin-action w-full">Accept interview</button>
                            </form>
                            <form method="POST" action="{{ route('invitations.decline', $invitation->token) }}" x-data="{ confirming: false }" class="space-y-3">
                                @csrf
                                <button type="button" x-show="! confirming" @click="confirming = true" class="laurin-danger-ghost w-full text-sm">Decline interview</button>
                                <div x-show="confirming" x-transition class="laurin-callout laurin-callout--danger p-4">
                                    <p class="text-sm font-bold text-red-800">Decline this interview invitation?</p>
                                    <p class="mt-1 text-sm font-semibold leading-6 text-red-700">The interviewer will see that you declined this session.</p>
                                    <div class="mt-3 flex flex-col gap-2 sm:flex-row">
                                        <button type="submit" class="laurin-danger flex-1 text-sm">Confirm decline</button>
                                        <button type="button" @click="confirming = false" class="laurin-soft flex-1 text-sm">Keep invitation</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    @elseif(auth()->id() === $invitation->inviter_id)
                        <h2 class="mt-4 font-display text-3xl font-bold text-slate-950">Your share link is live.</h2>
                        <p class="mt-3 text-slate-600">You can review the interview or start the room when the candidate is ready.</p>
                        <div class="mt-8 grid gap-3">
                            <a href="{{ route('interviews.show', $invitation->interview) }}" class="laurin-ghost justify-center">View interview details</a>
                            @if($invitation->interview->status === 'pending')
                                <a href="{{ route('interviews.video-call', $invitation->interview) }}" class="laurin-action justify-center">Start interview</a>
                            @endif
                        </div>
                    @else
                        <h2 class="mt-4 font-display text-3xl font-bold text-slate-950">This invite belongs to another account.</h2>
                        <p class="mt-3 text-slate-600">Switch accounts or return to the dashboard to continue practicing.</p>
                        <a href="{{ route('dashboard') }}" class="laurin-ghost mt-8 w-full justify-center">Go to dashboard</a>
                    @endif
                @else
                    <h2 class="mt-4 font-display text-3xl font-bold text-slate-950">Sign in to respond.</h2>
                    <p class="mt-3 text-slate-600">Your account is needed before this invitation can be accepted or declined.</p>
                    <a href="{{ route('login') }}" class="laurin-action mt-8 w-full justify-center">Login to continue</a>
                @endif
            </aside>
        </div>
    </div>
</x-app-layout>
