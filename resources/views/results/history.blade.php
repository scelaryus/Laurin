<x-app-layout>
    <x-slot name="header">
        <div class="flex w-full flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="laurin-kicker">Results archive</p>
                <h1 class="mt-3 font-display text-3xl font-bold text-slate-950 sm:text-4xl">Interview history</h1>
                <p class="mt-2 max-w-2xl text-slate-600">Filter, compare, and reopen completed interview reviews.</p>
            </div>
            <a href="{{ route('results.dashboard') }}" class="laurin-ghost">Back to dashboard</a>
        </div>
    </x-slot>

    @php
        $visibleResults = $results->getCollection();
        $visibleAverage = $visibleResults->count() ? round($visibleResults->avg('score_percentage'), 1) : 0;
        $visibleBest = $visibleResults->count() ? round($visibleResults->max('score_percentage'), 1) : 0;
        $visibleMinutes = round($visibleResults->sum('duration_minutes'));
        $activeFilters = collect([
            request('field') ? 'Field selected' : null,
            request('date_from') ? 'From ' . request('date_from') : null,
            request('date_to') ? 'To ' . request('date_to') : null,
            request('min_score') ? request('min_score') . '% minimum' : null,
        ])->filter();
    @endphp

    <div class="laurin-page">
        <section class="laurin-live-stage p-6 sm:p-8">
            <div class="laurin-live-surface">
                <div class="grid gap-7 lg:grid-cols-[minmax(0,1fr)_22rem] lg:items-end">
                    <div>
                        <div class="flex flex-wrap gap-2">
                            <span class="rounded-full border border-cyan-300/30 bg-cyan-300/15 px-3 py-1 text-xs font-black uppercase tracking-[0.16em] text-cyan-100">Archive command</span>
                            <span class="rounded-full border border-emerald-300/30 bg-emerald-300/15 px-3 py-1 text-xs font-black uppercase tracking-[0.16em] text-emerald-100">{{ $results->total() }} reviews</span>
                            <span class="rounded-full border border-violet-300/30 bg-violet-300/15 px-3 py-1 text-xs font-black uppercase tracking-[0.16em] text-violet-100">{{ $visibleResults->count() }} visible</span>
                        </div>
                        <h2 class="mt-8 max-w-4xl font-display text-4xl font-bold leading-tight text-white sm:text-5xl">
                            Every completed interview, ready to compare and replay.
                        </h2>
                        <p class="mt-5 max-w-3xl text-lg font-semibold leading-8 text-slate-300">
                            Scan momentum, isolate strong sessions, and reopen detailed feedback without digging through a flat archive.
                        </p>
                    </div>

                    <div class="grid gap-3 sm:grid-cols-3 lg:grid-cols-1">
                        @foreach([
                            ['label' => 'Visible average', 'value' => $visibleAverage . '%'],
                            ['label' => 'Best visible score', 'value' => $visibleBest . '%'],
                            ['label' => 'Practice minutes', 'value' => number_format($visibleMinutes)],
                        ] as $stat)
                            <div class="laurin-glass-tile p-4">
                                <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-300">{{ $stat['label'] }}</p>
                                <p class="mt-2 font-display text-4xl font-bold text-white">{{ $stat['value'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <form method="GET" action="{{ route('results.history') }}" class="laurin-card mt-6 rounded-[2rem] p-5 sm:p-6">
            <div class="flex flex-col gap-4 border-b border-slate-200 pb-5 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <p class="laurin-kicker">Archive filters</p>
                    <h2 class="mt-3 font-display text-2xl font-bold text-slate-950">Find the right review fast</h2>
                    <p class="mt-1 text-sm font-semibold text-slate-500">Filter by track, date range, and minimum score without losing context.</p>
                </div>
                @if($activeFilters->isNotEmpty())
                    <div class="flex flex-wrap gap-2">
                        @foreach($activeFilters as $filter)
                            <span class="laurin-chip laurin-chip--violet">{{ $filter }}</span>
                        @endforeach
                    </div>
                @else
                    <span class="laurin-chip laurin-chip--slate w-fit">Showing all completed sessions</span>
                @endif
            </div>

            <div class="mt-5 grid gap-4 md:grid-cols-2 xl:grid-cols-[1.1fr_0.9fr_0.9fr_0.8fr_auto]">
                <div>
                    <label for="field" class="laurin-label">Interview field</label>
                    <select id="field" name="field" class="laurin-field mt-2 block w-full text-slate-900">
                        <option value="">All fields</option>
                        @foreach($interviewFields as $field)
                            <option value="{{ $field->id }}" @selected(request('field') == $field->id)>{{ $field->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="date_from" class="laurin-label">From</label>
                    <input id="date_from" type="date" name="date_from" value="{{ request('date_from') }}" class="laurin-field mt-2 block w-full text-slate-900">
                </div>
                <div>
                    <label for="date_to" class="laurin-label">To</label>
                    <input id="date_to" type="date" name="date_to" value="{{ request('date_to') }}" class="laurin-field mt-2 block w-full text-slate-900">
                </div>
                <div>
                    <label for="min_score" class="laurin-label">Minimum score</label>
                    <input id="min_score" type="number" name="min_score" min="0" max="100" value="{{ request('min_score') }}" placeholder="70" class="laurin-field mt-2 block w-full text-slate-900">
                </div>
                <div class="flex items-end">
                    <button type="submit" class="laurin-action w-full justify-center xl:w-auto">Apply</button>
                </div>
            </div>

            @if($activeFilters->isNotEmpty())
                <div class="mt-5 flex justify-end">
                    <a href="{{ route('results.history') }}" class="laurin-ghost w-full justify-center sm:w-auto">Clear filters</a>
                </div>
            @endif
        </form>

        <section class="laurin-card mt-6 overflow-hidden rounded-[2rem] p-0">
            <div class="flex flex-col gap-2 border-b border-slate-200 p-6 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h2 class="font-display text-2xl font-bold text-slate-950">Completed sessions</h2>
                    <p class="mt-1 text-sm font-semibold text-slate-500">{{ $results->total() }} archived reviews found</p>
                </div>
                <span class="laurin-chip laurin-chip--dark w-fit">Review archive</span>
            </div>

            <div class="grid gap-4 p-5">
                @forelse($results as $result)
                    @php
                        $score = round($result->score_percentage ?? 0, 1);
                        $scoreTone = $score >= 85
                            ? 'from-emerald-500 to-teal-500'
                            : ($score >= 70 ? 'from-amber-400 to-orange-500' : 'from-rose-500 to-red-600');
                        $scoreLabel = $score >= 85 ? 'Strong' : ($score >= 70 ? 'Steady' : 'Needs work');
                        $answered = (int) ($result->correct_answers + $result->incorrect_answers + $result->timeout_answers);
                    @endphp
                    <a href="{{ route('results.show', $result) }}" class="laurin-interactive group overflow-hidden rounded-[1.75rem] border border-slate-200 bg-white/75">
                        <div class="grid gap-0 lg:grid-cols-[minmax(0,1fr)_18rem]">
                            <div class="min-w-0 p-5 sm:p-6">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="laurin-chip laurin-chip--violet">{{ $result->interviewField->name ?? 'Field archived' }}</span>
                                    <span class="laurin-chip laurin-chip--slate">{{ ucfirst($result->status) }}</span>
                                    <span class="laurin-chip {{ $score >= 85 ? 'laurin-chip--emerald' : ($score >= 70 ? 'laurin-chip--amber' : 'laurin-chip--red') }}">{{ $scoreLabel }}</span>
                                </div>
                                <h3 class="mt-4 font-display text-2xl font-bold text-slate-950">
                                    {{ $result->interview?->interviewer?->name ? 'Session with ' . $result->interview->interviewer->name : 'Completed interview review' }}
                                </h3>
                                <p class="mt-2 text-sm font-semibold text-slate-500">{{ optional($result->completed_at)->format('M j, Y - g:i A') ?? 'In progress' }}</p>

                                <div class="mt-5 grid gap-3 sm:grid-cols-3">
                                    <div class="rounded-2xl border border-slate-200/80 bg-white/70 p-3">
                                        <p class="text-xs font-black uppercase tracking-[0.14em] text-slate-500">Questions</p>
                                        <p class="mt-1 font-display text-xl font-bold text-slate-950">{{ $answered }}/{{ $result->total_questions }}</p>
                                    </div>
                                    <div class="rounded-2xl border border-slate-200/80 bg-white/70 p-3">
                                        <p class="text-xs font-black uppercase tracking-[0.14em] text-slate-500">Correct</p>
                                        <p class="mt-1 font-display text-xl font-bold text-emerald-700">{{ $result->correct_answers }}</p>
                                    </div>
                                    <div class="rounded-2xl border border-slate-200/80 bg-white/70 p-3">
                                        <p class="text-xs font-black uppercase tracking-[0.14em] text-slate-500">Duration</p>
                                        <p class="mt-1 font-display text-xl font-bold text-slate-950">{{ $result->duration_minutes }}m</p>
                                    </div>
                                </div>
                            </div>

                            <div class="flex flex-col justify-between gap-5 border-t border-slate-200/80 bg-slate-950 p-5 text-white lg:border-l lg:border-t-0">
                                <div>
                                    <p class="text-xs font-black uppercase tracking-[0.18em] text-violet-200">Score</p>
                                    <p class="mt-2 font-display text-5xl font-bold">{{ $score }}%</p>
                                </div>
                                <div>
                                    <div class="h-2 overflow-hidden rounded-full bg-white/10">
                                        <div class="h-full rounded-full bg-gradient-to-r {{ $scoreTone }}" style="width: {{ min($score, 100) }}%"></div>
                                    </div>
                                    <div class="mt-5 inline-flex min-h-11 w-full items-center justify-center rounded-full bg-white px-5 py-3 text-sm font-black text-slate-950 transition group-hover:bg-violet-100">
                                        Open review
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="laurin-empty rounded-[1.75rem] p-10">
                        <h3 class="font-display text-2xl font-bold text-slate-950">No results match the current filters.</h3>
                        <p class="mx-auto mt-2 max-w-md text-sm font-semibold text-slate-500">Try widening the score or date range to bring more sessions back into view.</p>
                    </div>
                @endforelse
            </div>
            <div class="border-t border-slate-200 p-5">
                {{ $results->links() }}
            </div>
        </section>
    </div>
</x-app-layout>
