<x-app-layout>
    <x-slot name="header">
        <div class="flex w-full flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="laurin-kicker">Results command center</p>
                <h1 class="mt-3 font-display text-3xl font-bold text-slate-950 sm:text-4xl">Performance dashboard</h1>
                <p class="mt-2 max-w-2xl text-slate-600">Track scores, field momentum, recent sessions, and earned milestones.</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('results.history') }}" class="laurin-ghost">History</a>
                <a href="{{ route('results.analytics') }}" class="laurin-action">Analytics</a>
            </div>
        </div>
    </x-slot>

    <div class="laurin-page">
        <div class="grid gap-5 sm:grid-cols-3">
            <div class="laurin-metric laurin-metric--blue">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-xs font-black uppercase tracking-[0.22em] text-blue-600">Completed</p>
                        <p class="mt-3 font-display text-5xl font-bold text-slate-950">{{ $totalInterviews }}</p>
                    </div>
                    <span class="laurin-metric-icon text-blue-700">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12.75l2 2 4-5.5M12 21a9 9 0 100-18 9 9 0 000 18z" />
                        </svg>
                    </span>
                </div>
                <p class="mt-3 text-sm font-semibold text-slate-600">Total interviews</p>
            </div>
            <div class="laurin-metric laurin-metric--violet">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-xs font-black uppercase tracking-[0.22em] text-violet-600">Average score</p>
                        <p class="mt-3 font-display text-5xl font-bold text-slate-950">{{ round($averageScore, 1) }}%</p>
                    </div>
                    <span class="laurin-metric-icon text-violet-700">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 19V5m0 14h16M8 15l3-3 3 2 5-7" />
                        </svg>
                    </span>
                </div>
                <p class="mt-3 text-sm font-semibold text-slate-600">Across completed sessions</p>
            </div>
            <div class="laurin-metric laurin-metric--emerald">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-xs font-black uppercase tracking-[0.22em] text-emerald-600">Best score</p>
                        <p class="mt-3 font-display text-5xl font-bold text-slate-950">{{ round($bestScore, 1) }}%</p>
                    </div>
                    <span class="laurin-metric-icon text-emerald-700">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3l2.6 5.27 5.82.85-4.21 4.1.99 5.79L12 16.27 6.8 19l.99-5.79-4.21-4.1 5.82-.85L12 3z" />
                        </svg>
                    </span>
                </div>
                <p class="mt-3 text-sm font-semibold text-slate-600">Personal high mark</p>
            </div>
        </div>

        <div class="mt-6 grid gap-4 lg:grid-cols-3">
            @foreach($resultInsights as $insight)
                <div class="laurin-panel rounded-[2rem] p-5">
                    <div class="flex items-start gap-4">
                        <span class="mt-1 h-11 w-2 shrink-0 rounded-full bg-gradient-to-b {{ $insight['tone'] }}"></span>
                        <div>
                            <p class="text-xs font-black uppercase tracking-[0.22em] text-slate-400">{{ $insight['label'] }}</p>
                            <p class="mt-2 font-display text-2xl font-bold text-slate-950">{{ $insight['value'] }}</p>
                            <p class="mt-2 text-sm font-semibold leading-6 text-slate-500">{{ $insight['detail'] }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6 grid gap-6 lg:grid-cols-[1fr_0.72fr]">
            <section class="laurin-card rounded-[2rem] p-6">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h2 class="font-display text-2xl font-bold text-slate-950">Recent results</h2>
                        <p class="mt-1 text-sm font-semibold text-slate-500">Last 30 days</p>
                    </div>
                    <a href="{{ route('results.history') }}" class="laurin-ghost">View all</a>
                </div>

                <div class="mt-6 space-y-3">
                    @forelse($recentResults as $result)
                        <a href="{{ route('results.show', $result) }}" class="laurin-interactive block laurin-tile rounded-3xl p-4">
                            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                <div>
                                    <p class="font-bold text-slate-950">{{ $result->interviewField->name ?? 'Field archived' }}</p>
                                    <p class="mt-1 text-sm font-semibold text-slate-500">{{ optional($result->completed_at)->format('M j, Y - g:i A') ?? 'In progress' }}</p>
                                </div>
                                <span class="laurin-chip laurin-chip--violet text-sm">{{ round($result->score_percentage ?? 0, 1) }}%</span>
                            </div>
                        </a>
                    @empty
                        <div class="laurin-empty rounded-3xl p-8">
                            <p class="font-bold text-slate-950">No completed results yet.</p>
                            <p class="mt-2 text-sm font-semibold text-slate-500">Finish an interview and your review will appear here.</p>
                        </div>
                    @endforelse
                </div>
            </section>

            <aside class="space-y-6">
                <section class="laurin-panel rounded-[2rem] p-6">
                    <h2 class="font-display text-2xl font-bold text-slate-950">Field performance</h2>
                    <div class="mt-5 space-y-3">
                        @forelse($performanceByField as $item)
                            <div class="laurin-tile rounded-3xl p-4">
                                <div class="flex items-center justify-between gap-3">
                                    <div>
                                        <p class="font-bold text-slate-950">{{ $item['field']->name ?? 'Field archived' }}</p>
                                        <p class="text-xs font-semibold text-slate-500">{{ $item['total_interviews'] }} interviews</p>
                                    </div>
                                    <span class="font-display text-2xl font-bold text-slate-950">{{ $item['average_score'] }}%</span>
                                </div>
                            </div>
                        @empty
                            <div class="laurin-empty rounded-3xl p-6 text-center">
                                <div class="laurin-empty-icon mx-auto !h-12 !w-12">
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 19V5m0 14h16M8 15l3-3 3 2 5-7" />
                                    </svg>
                                </div>
                                <p class="mt-4 text-sm font-bold text-slate-950">Field insights are warming up.</p>
                                <p class="mt-1 text-sm font-semibold text-slate-500">Complete your first interview to unlock field-by-field performance.</p>
                            </div>
                        @endforelse
                    </div>
                </section>

                <section class="laurin-live-stage p-6">
                    <div class="laurin-live-surface">
                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <p class="text-xs font-black uppercase tracking-[0.24em] text-violet-200">Milestones</p>
                                <h2 class="mt-2 font-display text-2xl font-bold text-white">Achievements</h2>
                            </div>
                            <span class="laurin-chip laurin-chip--glass">{{ $achievements->count() }} earned</span>
                        </div>
                        <div class="mt-5 space-y-3">
                            @forelse($achievements->take(4) as $achievement)
                                @php
                                    $tone = match($achievement->badge_color) {
                                        'gold' => 'border-amber-300/30 bg-amber-300/15 text-amber-100',
                                        'purple' => 'border-violet-300/30 bg-violet-300/15 text-violet-100',
                                        'blue' => 'border-sky-300/30 bg-sky-300/15 text-sky-100',
                                        'green' => 'border-emerald-300/30 bg-emerald-300/15 text-emerald-100',
                                        default => 'border-white/10 bg-white/10 text-white',
                                    };
                                    $dot = match($achievement->badge_color) {
                                        'gold' => 'bg-amber-300',
                                        'purple' => 'bg-violet-300',
                                        'blue' => 'bg-sky-300',
                                        'green' => 'bg-emerald-300',
                                        default => 'bg-white',
                                    };
                                @endphp
                                <div class="laurin-glass-tile p-4 {{ $tone }}">
                                    <div class="flex items-start gap-3">
                                        <div class="mt-1 flex h-9 w-9 shrink-0 items-center justify-center rounded-2xl bg-white/15">
                                            <span class="h-3 w-3 rounded-full {{ $dot }}"></span>
                                        </div>
                                        <div>
                                            <p class="font-bold text-white">{{ $achievement->achievement_name ?? $achievement->name ?? 'Achievement earned' }}</p>
                                            @if($achievement->description)
                                                <p class="mt-2 text-sm font-semibold leading-6 text-slate-300">{{ $achievement->description }}</p>
                                            @endif
                                            <p class="mt-2 text-xs font-semibold text-slate-400">{{ optional($achievement->earned_at)->format('M j, Y') }}</p>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="laurin-glass-tile p-5 text-sm font-semibold leading-6 text-slate-300">
                                    Achievements will appear as you build consistency.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </section>
            </aside>
        </div>
    </div>
</x-app-layout>
