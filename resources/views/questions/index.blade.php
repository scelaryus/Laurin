<x-app-layout>
    <x-slot name="header">
        <div class="flex w-full flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="laurin-kicker">Question library</p>
                <h1 class="mt-3 font-display text-3xl font-bold text-slate-950 sm:text-4xl">Question bank</h1>
                <p class="mt-2 max-w-2xl text-slate-600">Search, filter, and maintain the prompts powering practice sessions.</p>
            </div>
            <a href="{{ route('questions.create') }}" class="laurin-action">Add question</a>
        </div>
    </x-slot>

    @php
        $activeFilters = collect([
            request('search') ? 'Search: "' . request('search') . '"' : null,
            request('field') ? 'Field selected' : null,
            request('difficulty') ? 'Difficulty: ' . ucfirst(request('difficulty')) : null,
            request('status') ? 'Status: ' . ucfirst(request('status')) : null,
        ])->filter();

        $readiness = $questionStats['total'] > 0
            ? min(100, round(($questionStats['active'] / max($questionStats['total'], 1)) * 100))
            : 0;
    @endphp

    <div class="laurin-page">
        <section class="laurin-live-stage p-6 sm:p-8">
            <div class="laurin-live-surface">
                <div class="grid gap-7 lg:grid-cols-[1fr_0.42fr] lg:items-end">
                    <div>
                        <div class="flex flex-wrap gap-2">
                            <span class="rounded-full border border-cyan-300/30 bg-cyan-300/15 px-3 py-1 text-xs font-black uppercase tracking-[0.16em] text-cyan-100">Curated library</span>
                            <span class="rounded-full border border-emerald-300/30 bg-emerald-300/15 px-3 py-1 text-xs font-black uppercase tracking-[0.16em] text-emerald-100">{{ $questionStats['active'] }} active</span>
                            <span class="rounded-full border border-violet-300/30 bg-violet-300/15 px-3 py-1 text-xs font-black uppercase tracking-[0.16em] text-violet-100">{{ $questionStats['fields'] }} tracks</span>
                        </div>
                        <h2 class="mt-8 max-w-4xl font-display text-4xl font-bold leading-tight text-white sm:text-5xl">
                            Manage the prompts that make every interview sharper.
                        </h2>
                        <p class="mt-5 max-w-3xl text-lg font-semibold leading-8 text-slate-300">
                            Filter by field, difficulty, and state while keeping question quality, coverage, and readiness visible at a glance.
                        </p>
                    </div>

                    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-1">
                        @foreach([
                            ['label' => 'Total prompts', 'value' => number_format($questionStats['total'])],
                            ['label' => 'Advanced prompts', 'value' => number_format($questionStats['advanced'])],
                        ] as $stat)
                            <div class="laurin-glass-tile p-4">
                                <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-300">{{ $stat['label'] }}</p>
                                <p class="mt-2 font-display text-4xl font-bold text-white">{{ $stat['value'] }}</p>
                            </div>
                        @endforeach
                        <div class="laurin-glass-tile p-4 sm:col-span-2 lg:col-span-1">
                            <div class="flex items-center justify-between gap-3">
                                <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-300">Library readiness</p>
                                <p class="font-display text-2xl font-bold text-white">{{ $readiness }}%</p>
                            </div>
                            <div class="mt-4 h-2 rounded-full bg-white/15">
                                <div class="h-full rounded-full bg-gradient-to-r from-cyan-300 via-violet-300 to-pink-300" style="width: {{ $readiness }}%"></div>
                            </div>
                            <p class="mt-3 text-sm font-semibold leading-6 text-slate-300">{{ number_format($questionStats['active']) }} prompts are live and ready for interview sessions.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="laurin-card mt-6 rounded-[2rem] p-5 sm:p-6">
            <form method="GET" action="{{ route('questions.index') }}" class="space-y-5">
                <div class="flex flex-col gap-4 border-b border-slate-200/75 pb-5 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <p class="laurin-kicker">Library controls</p>
                        <h2 class="mt-2 font-display text-2xl font-bold text-slate-950">Find the right prompt fast</h2>
                    </div>
                    @if($activeFilters->isNotEmpty())
                        <div class="flex flex-wrap gap-2">
                            @foreach($activeFilters as $filter)
                                <span class="laurin-chip laurin-chip--violet">{{ $filter }}</span>
                            @endforeach
                        </div>
                    @else
                        <span class="laurin-chip laurin-chip--slate self-start lg:self-auto">Showing full library</span>
                    @endif
                </div>

                <div class="grid gap-4 md:grid-cols-4">
                    <div>
                        <label for="search" class="laurin-label">Search</label>
                        <input type="text" name="search" id="search" value="{{ request('search') }}"
                               placeholder="Search questions..."
                               class="laurin-field mt-2 block w-full text-slate-900">
                    </div>
                    <div>
                        <label for="field" class="laurin-label">Field</label>
                        <select name="field" id="field" class="laurin-field mt-2 block w-full text-slate-900">
                            <option value="">All fields</option>
                            @foreach($interviewFields as $field)
                                <option value="{{ $field->id }}" {{ request('field') == $field->id ? 'selected' : '' }}>{{ $field->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="difficulty" class="laurin-label">Difficulty</label>
                        <select name="difficulty" id="difficulty" class="laurin-field mt-2 block w-full text-slate-900">
                            <option value="">All levels</option>
                            @foreach($difficultyLevels as $level)
                                <option value="{{ $level }}" {{ request('difficulty') == $level ? 'selected' : '' }}>{{ ucfirst($level) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="status" class="laurin-label">Status</label>
                        <select name="status" id="status" class="laurin-field mt-2 block w-full text-slate-900">
                            <option value="">All status</option>
                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                </div>

                <div class="flex flex-col gap-3 sm:flex-row sm:justify-between">
                    <button type="submit" class="laurin-action">Apply filters</button>
                    @if($activeFilters->isNotEmpty())
                        <a href="{{ route('questions.index') }}" class="laurin-ghost">Clear filters</a>
                    @endif
                </div>
            </form>
        </section>

        <section class="mt-6">
            @if($questions->count() > 0)
                <div class="grid gap-4">
                    @foreach($questions as $question)
                        @php
                            $difficultyClass = match($question->difficulty_level) {
                                'beginner' => 'laurin-chip--emerald',
                                'intermediate' => 'laurin-chip--amber',
                                default => 'laurin-chip--red',
                            };
                        @endphp
                        <article class="group laurin-panel laurin-interactive overflow-hidden rounded-[1.75rem] p-0">
                            <div class="grid gap-0 lg:grid-cols-[minmax(0,1fr)_15rem]">
                                <div class="min-w-0 p-5 sm:p-6">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="laurin-chip {{ $difficultyClass }}">{{ ucfirst($question->difficulty_level) }}</span>
                                        <span class="laurin-chip {{ $question->is_active ? 'laurin-chip--emerald' : 'laurin-chip--red' }}">
                                            {{ $question->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                        <span class="laurin-chip laurin-chip--slate">{{ $question->created_at->format('M d, Y') }}</span>
                                    </div>

                                    <h2 class="mt-4 font-display text-2xl font-bold text-slate-950">{{ $question->interviewField->name }}</h2>
                                    <p class="mt-3 text-base font-semibold leading-7 text-slate-700">{{ Str::limit($question->question, 240) }}</p>

                                    <div class="mt-5 grid gap-3 sm:grid-cols-3">
                                        <div class="rounded-2xl border border-slate-200/80 bg-white/70 p-3">
                                            <p class="text-xs font-black uppercase tracking-[0.14em] text-slate-500">Time limit</p>
                                            <p class="mt-1 font-display text-xl font-bold text-slate-950">{{ $question->time_limit_seconds }}s</p>
                                        </div>
                                        <div class="rounded-2xl border border-slate-200/80 bg-white/70 p-3">
                                            <p class="text-xs font-black uppercase tracking-[0.14em] text-slate-500">Answer set</p>
                                            <p class="mt-1 font-display text-xl font-bold text-slate-950">{{ count($question->options) }} options</p>
                                        </div>
                                        <div class="rounded-2xl border border-slate-200/80 bg-white/70 p-3">
                                            <p class="text-xs font-black uppercase tracking-[0.14em] text-slate-500">Readiness</p>
                                            <p class="mt-1 font-display text-xl font-bold {{ $question->is_active ? 'text-emerald-700' : 'text-red-700' }}">{{ $question->is_active ? 'Ready' : 'Paused' }}</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex flex-col justify-between gap-5 border-t border-slate-200/80 bg-slate-950 p-5 text-white lg:border-l lg:border-t-0">
                                    <div>
                                        <p class="text-xs font-black uppercase tracking-[0.18em] text-violet-200">Actions</p>
                                        <p class="mt-2 text-sm font-semibold leading-6 text-slate-300">Review, tune, or retire this prompt from the active interview pool.</p>
                                    </div>
                                    <div class="grid gap-2">
                                        <a href="{{ route('questions.show', $question) }}" class="laurin-action w-full justify-center">View</a>
                                        <a href="{{ route('questions.edit', $question) }}" class="rounded-full border border-white/15 bg-white/10 px-5 py-3 text-center text-sm font-bold text-white transition hover:bg-white/15 focus:outline-none focus:ring-2 focus:ring-white/50">Edit</a>
                                        <form method="POST" action="{{ route('questions.destroy', $question) }}" x-data="{ confirming: false }">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" x-show="! confirming" @click="confirming = true" class="w-full rounded-full border border-red-300/25 bg-red-400/10 px-5 py-3 text-sm font-bold text-red-100 transition hover:bg-red-400/20">Delete</button>
                                            <div x-show="confirming" x-transition class="mt-2 rounded-2xl border border-red-300/30 bg-red-950/50 p-3">
                                                <p class="text-sm font-bold text-red-100">Delete this question?</p>
                                                <p class="mt-1 text-xs font-semibold leading-5 text-red-200">This removes it from future interview practice.</p>
                                                <div class="mt-3 grid gap-2">
                                                    <button type="submit" class="laurin-danger w-full text-sm">Confirm</button>
                                                    <button type="button" @click="confirming = false" class="rounded-full bg-white px-4 py-2 text-sm font-bold text-slate-950">Cancel</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="mt-8">
                    {{ $questions->appends(request()->query())->links() }}
                </div>
            @else
                <div class="laurin-card laurin-empty rounded-[2rem] p-10">
                    <div class="laurin-empty-icon mx-auto">
                        <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5S19.832 5.477 21 6.253v13C19.832 18.477 18.246 18 16.5 18s-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <h2 class="mt-5 font-display text-3xl font-bold text-slate-950">No questions found</h2>
                    <p class="mx-auto mt-2 max-w-md text-slate-600">Try clearing filters or add a new question to the library.</p>
                    <a href="{{ route('questions.create') }}" class="laurin-action mt-6">Create first question</a>
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
