<x-app-layout>
    <x-slot name="header">
        <div class="flex w-full flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="laurin-kicker">Private practice</p>
                <h1 class="mt-3 font-display text-3xl font-bold text-slate-950 sm:text-4xl">My interviews</h1>
                <p class="mt-2 max-w-2xl text-slate-600">Review scheduled sessions, jump into active calls, and manage your interview history.</p>
            </div>
            <a href="{{ route('interviews.create') }}" class="laurin-action">Create interview</a>
        </div>
    </x-slot>

    <div class="laurin-page">
        @php
            $visibleInterviews = $interviews->getCollection();
            $statusCounts = [
                'active' => $visibleInterviews->where('status', 'active')->count(),
                'pending' => $visibleInterviews->where('status', 'pending')->count(),
                'completed' => $visibleInterviews->where('status', 'completed')->count(),
            ];
        @endphp

        <section class="mb-6 grid gap-4 md:grid-cols-3">
            <div class="laurin-metric laurin-metric--blue">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-xs font-black uppercase tracking-[0.22em] text-blue-600">Active now</p>
                        <p class="mt-2 font-display text-4xl font-bold text-slate-950">{{ $statusCounts['active'] }}</p>
                    </div>
                    <span class="laurin-metric-icon text-blue-700">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.55-2.27A1 1 0 0121 8.62v6.76a1 1 0 01-1.45.89L15 14M5 7h8a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2V9a2 2 0 012-2z" />
                        </svg>
                    </span>
                </div>
                <p class="mt-3 text-sm font-semibold text-slate-600">Calls ready to continue</p>
            </div>
            <div class="laurin-metric laurin-metric--amber">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-xs font-black uppercase tracking-[0.22em] text-amber-600">Scheduled</p>
                        <p class="mt-2 font-display text-4xl font-bold text-slate-950">{{ $statusCounts['pending'] }}</p>
                    </div>
                    <span class="laurin-metric-icon text-amber-700">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3M5 11h14M7 5h10a2 2 0 012 2v12H5V7a2 2 0 012-2z" />
                        </svg>
                    </span>
                </div>
                <p class="mt-3 text-sm font-semibold text-slate-600">Upcoming sessions on this page</p>
            </div>
            <div class="laurin-metric laurin-metric--emerald">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-xs font-black uppercase tracking-[0.22em] text-emerald-600">Completed</p>
                        <p class="mt-2 font-display text-4xl font-bold text-slate-950">{{ $statusCounts['completed'] }}</p>
                    </div>
                    <span class="laurin-metric-icon text-emerald-700">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12.75l2 2 4-5.5M12 21a9 9 0 100-18 9 9 0 000 18z" />
                        </svg>
                    </span>
                </div>
                <p class="mt-3 text-sm font-semibold text-slate-600">Finished interview records</p>
            </div>
        </section>

        <div class="laurin-card rounded-[2rem] p-5 sm:p-6">
            @if($interviews->count() > 0)
                <div class="grid gap-4">
                    @foreach($interviews as $interview)
                        @php
                            $isInterviewer = $interview->interviewer_id === auth()->id();
                            $statusClasses = match($interview->status) {
                                'completed' => 'laurin-chip--emerald',
                                'active' => 'laurin-chip--blue',
                                'pending' => 'laurin-chip--amber',
                                default => 'laurin-chip--slate',
                            };
                        @endphp

                        <article class="laurin-interactive group overflow-hidden rounded-[1.75rem] border border-white/80 bg-white/86 p-5 shadow-[0_20px_58px_-44px_rgba(15,23,42,0.55)]">
                            <div class="flex flex-col gap-5 xl:flex-row xl:items-center xl:justify-between">
                                <div class="flex gap-4">
                                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-violet-600 via-indigo-600 to-cyan-500 text-white shadow-lg shadow-violet-500/20">
                                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h8M8 14h5M5 5h14v14H5z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="flex flex-wrap items-center gap-2">
                                            <h2 class="font-display text-2xl font-bold text-slate-950">
                                                {{ $interview->interviewField->name }}
                                            </h2>
                                            <span class="laurin-chip {{ $statusClasses }}">
                                                {{ ucfirst($interview->status) }}
                                            </span>
                                        </div>
                                        <p class="mt-2 text-sm font-semibold text-slate-600">
                                            @if($isInterviewer)
                                                Interviewing {{ $interview->interviewee->name }}
                                            @else
                                                Interviewed by {{ $interview->interviewer->name }}
                                            @endif
                                        </p>
                                        <div class="mt-3 flex flex-wrap gap-2">
                                            <span class="laurin-chip laurin-chip--slate">{{ optional($interview->scheduled_at)->format('M j, g:i A') ?? 'Flexible time' }}</span>
                                            <span class="laurin-chip laurin-chip--violet">{{ $isInterviewer ? 'Host view' : 'Candidate view' }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex flex-col gap-2 rounded-[1.35rem] border border-slate-200/80 bg-slate-50/70 p-2 sm:flex-row sm:flex-wrap sm:justify-end xl:max-w-md">
                                    <a href="{{ route('interviews.show', $interview) }}" class="laurin-ghost w-full sm:w-auto">View</a>

                                    @if($interview->status === 'pending')
                                        @if($interview->isInterviewer())
                                            <form method="POST" action="{{ route('interviews.start', $interview) }}" class="w-full sm:w-auto">
                                                @csrf
                                                <button type="submit" class="laurin-action w-full sm:w-auto">Start</button>
                                            </form>
                                        @else
                                            <a href="{{ route('interviews.video-call', $interview) }}" class="laurin-action w-full sm:w-auto">Join</a>
                                        @endif
                                    @endif

                                    @if($interview->isInterviewer() && $interview->status !== 'active')
                                        <form method="POST" action="{{ route('interviews.destroy', $interview) }}" x-data="{ confirming: false }" class="w-full sm:w-auto">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" x-show="! confirming" @click="confirming = true" class="laurin-danger-ghost w-full text-sm sm:w-auto">Delete</button>
                                            <div x-show="confirming" x-transition class="laurin-callout laurin-callout--danger p-3 sm:min-w-64">
                                                <p class="text-sm font-bold text-red-800">Delete this interview?</p>
                                                <div class="mt-3 flex flex-col gap-2 sm:flex-row">
                                                    <button type="submit" class="laurin-danger flex-1 text-sm">Confirm</button>
                                                    <button type="button" @click="confirming = false" class="laurin-soft flex-1 text-sm">Cancel</button>
                                                </div>
                                            </div>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="mt-8">
                    {{ $interviews->links() }}
                </div>
            @else
                <div class="laurin-empty rounded-[2rem] p-10">
                    <div class="laurin-empty-icon mx-auto">
                        <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v12m6-6H6" />
                        </svg>
                    </div>
                    <h2 class="mt-5 font-display text-3xl font-bold text-slate-950">No interviews yet</h2>
                    <p class="mx-auto mt-2 max-w-md text-slate-600">Create a private session and start practicing with another user.</p>
                    <a href="{{ route('interviews.create') }}" class="laurin-action mt-6">Create your first interview</a>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
