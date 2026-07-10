<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="laurin-kicker">Interview command center</p>
            <h1 class="mt-3 font-display text-3xl font-bold text-slate-950 sm:text-4xl">
                Welcome back, {{ Auth::user()->name }}
            </h1>
            <p class="mt-2 max-w-2xl text-base leading-7 text-slate-600">
                Build better answers, join live practice rooms, and keep your progress visible.
            </p>
        </div>
    </x-slot>

    @php
        $fields = \App\Models\InterviewField::where('is_active', true)->take(9)->get();
        $stats = [
            [
                'label' => 'Total interviews',
                'value' => $totalInterviews,
                'detail' => ($interviewsChange >= 0 ? '+' : '') . $interviewsThisWeek . ' this week',
                'tone' => 'from-violet-600 to-indigo-600',
                'path' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z',
            ],
            [
                'label' => 'Success rate',
                'value' => number_format($successRate, 1) . '%',
                'detail' => $successRateChange != 0 ? (($successRateChange >= 0 ? '+' : '') . number_format($successRateChange, 1) . '% this month') : 'No change this month',
                'tone' => 'from-emerald-500 to-teal-600',
                'path' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
            ],
            [
                'label' => 'Questions answered',
                'value' => $totalQuestionsAnswered,
                'detail' => $questionsToday . ' today',
                'tone' => 'from-fuchsia-500 to-pink-600',
                'path' => 'M13 10V3L4 14h7v7l9-11h-7z',
            ],
        ];

        $actions = [
            [
                'title' => 'Create Interview',
                'description' => 'Schedule a focused private session.',
                'href' => route('interviews.create'),
                'tone' => 'from-violet-600 to-indigo-600',
                'path' => 'M12 6v12m6-6H6',
            ],
            [
                'title' => 'Public Rooms',
                'description' => 'Practice live with other candidates.',
                'href' => route('public-rooms.index'),
                'tone' => 'from-pink-500 to-rose-600',
                'path' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M9 20H4v-2a3 3 0 015.356-1.857M15 7a3 3 0 11-6 0 3 3 0 016 0z',
            ],
            [
                'title' => 'Create Room',
                'description' => 'Host a room with a shareable code.',
                'href' => route('public-rooms.create'),
                'tone' => 'from-sky-500 to-blue-600',
                'path' => 'M3 7a2 2 0 012-2h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V7zm5 5h8m-4-4v8',
            ],
            [
                'title' => 'Question Bank',
                'description' => 'Browse prompts by field and difficulty.',
                'href' => route('questions.index'),
                'tone' => 'from-amber-500 to-orange-600',
                'path' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5S19.832 5.477 21 6.253v13C19.832 18.477 18.246 18 16.5 18s-3.332.477-4.5 1.253',
            ],
            [
                'title' => 'Video Lab',
                'description' => 'Preview camera and call-room styling.',
                'href' => route('interviews.video-call-lab'),
                'tone' => 'from-slate-800 to-violet-700',
                'path' => 'M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 6h8a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2z',
            ],
        ];
    @endphp

    <div class="laurin-page">
        <section class="grid gap-6 lg:grid-cols-[1.35fr_0.65fr]">
            <div class="laurin-card relative overflow-hidden rounded-[2rem] p-6 sm:p-8">
                <div class="absolute right-8 top-8 hidden h-28 w-28 rounded-[2rem] bg-gradient-to-br from-violet-600/20 to-pink-500/20 blur-2xl sm:block"></div>
                <div class="relative">
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="rounded-full bg-violet-600 px-3 py-1 text-xs font-black uppercase text-white shadow-lg shadow-violet-500/25">Live workspace</span>
                        <span class="laurin-chip laurin-chip--violet">{{ $fields->count() }} fields ready</span>
                    </div>
                    <h2 class="mt-8 max-w-3xl font-display text-4xl font-bold leading-tight text-slate-950 sm:text-6xl">
                        Turn practice sessions into interview-ready confidence.
                    </h2>
                    <p class="mt-5 max-w-2xl text-lg leading-8 text-slate-600">
                        Start a private interview, jump into a room, or sharpen your answer bank from one clean dashboard.
                    </p>
                    <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                        <a href="{{ route('interviews.create') }}" class="laurin-action">Start practice</a>
                        <a href="{{ route('results.dashboard') }}" class="laurin-ghost">View results</a>
                    </div>
                </div>
            </div>

            <aside class="laurin-card rounded-[2rem] p-6">
                <p class="text-sm font-black uppercase text-slate-500">Today focus</p>
                <div class="mt-6 space-y-4">
                    <div class="rounded-3xl bg-slate-950 p-5 text-white">
                        <p class="text-sm font-semibold text-violet-200">Fast lane</p>
                        <p class="mt-2 font-display text-3xl font-bold">{{ $questionsToday }}</p>
                        <p class="mt-1 text-sm text-slate-300">questions answered today</p>
                    </div>
                    <div class="laurin-tile rounded-3xl p-5">
                        <p class="text-sm font-bold text-slate-500">{{ $nextMove['label'] }}</p>
                        <p class="mt-2 text-lg font-bold text-slate-950">{{ $nextMove['title'] }}</p>
                        <p class="mt-2 text-sm font-semibold leading-6 text-slate-500">{{ $nextMove['detail'] }}</p>
                        <a href="{{ $nextMove['href'] }}" class="laurin-ghost mt-4 w-full">{{ $nextMove['cta'] }}</a>
                    </div>
                </div>
            </aside>
        </section>

        <section class="mt-6 grid gap-4 md:grid-cols-3">
            @foreach($stats as $stat)
                <div class="laurin-panel laurin-interactive group rounded-[1.75rem] p-5">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-sm font-black uppercase text-slate-500">{{ $stat['label'] }}</p>
                            <p class="mt-3 font-display text-4xl font-bold text-slate-950">{{ $stat['value'] }}</p>
                            <p class="mt-2 text-sm font-semibold text-slate-500">{{ $stat['detail'] }}</p>
                        </div>
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br {{ $stat['tone'] }} text-white shadow-lg shadow-violet-500/20">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $stat['path'] }}" />
                            </svg>
                        </div>
                    </div>
                </div>
            @endforeach
        </section>

        <section class="mt-6 grid gap-6 lg:grid-cols-[1fr_0.72fr]">
            <div class="laurin-card rounded-[2rem] p-6">
                <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                    <div>
                        <p class="laurin-kicker">Quick actions</p>
                        <h2 class="mt-3 font-display text-3xl font-bold text-slate-950">Choose your next rep</h2>
                    </div>
                    <a href="{{ route('interviews.index') }}" class="laurin-ghost">My interviews</a>
                </div>

                <div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                    @foreach($actions as $action)
                        <a href="{{ $action['href'] }}" class="laurin-interactive group rounded-[1.5rem] border border-slate-200 bg-white/70 p-5">
                            <div class="flex items-start gap-4">
                                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br {{ $action['tone'] }} text-white shadow-lg shadow-violet-500/20 transition duration-300 group-hover:scale-105">
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $action['path'] }}" />
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="font-display text-xl font-bold text-slate-950">{{ $action['title'] }}</h3>
                                    <p class="mt-1 text-sm leading-6 text-slate-500">{{ $action['description'] }}</p>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="laurin-card rounded-[2rem] p-6">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <p class="laurin-kicker">Fields</p>
                        <h2 class="mt-3 font-display text-3xl font-bold text-slate-950">Practice tracks</h2>
                    </div>
                    <span class="laurin-chip laurin-chip--dark">{{ \App\Models\InterviewField::where('is_active', true)->count() }} total</span>
                </div>
                <div class="mt-6 grid gap-3">
                    @foreach($fields as $field)
                        <div class="flex items-center justify-between gap-4 rounded-2xl border border-slate-200 bg-white/70 p-3">
                            <div class="flex items-center gap-3">
                                <span class="h-3 w-3 rounded-full" style="background-color: {{ $field->color ?? '#7C3AED' }}"></span>
                                <span class="font-bold text-slate-800">{{ $field->name }}</span>
                            </div>
                            <span class="laurin-chip laurin-chip--violet">{{ $field->difficulty_level }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="mt-6">
            <div class="laurin-card rounded-[2rem] p-6">
                <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                    <div>
                        <p class="laurin-kicker">Recent activity</p>
                        <h2 class="mt-3 font-display text-3xl font-bold text-slate-950">Your latest work</h2>
                    </div>
                </div>

                <div class="mt-6">
                    @if($recentActivity->count() > 0)
                        <div class="grid gap-3">
                            @foreach($recentActivity as $activity)
                                <a href="{{ $activity['url'] }}" class="laurin-interactive group flex flex-col gap-4 laurin-tile rounded-3xl p-4 sm:flex-row sm:items-center sm:justify-between">
                                    <div class="flex items-center gap-4">
                                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-violet-50 text-violet-700">
                                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $activity['type'] === 'interview' ? 'M8 10h8M8 14h5M5 5h14v14H5z' : 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z' }}" />
                                            </svg>
                                        </div>
                                        <div>
                                            <h3 class="font-bold text-slate-950">{{ $activity['title'] }}</h3>
                                            <p class="mt-1 text-sm font-semibold text-slate-500">
                                                @if($activity['type'] === 'interview')
                                                    {{ $activity['role'] }}
                                                    @if(isset($activity['other_user']))
                                                        with {{ $activity['other_user']->name }}
                                                    @endif
                                                @else
                                                    Score: {{ number_format($activity['score'], 1) }}%
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                    <div class="flex items-center justify-between gap-3 sm:justify-end">
                                        <span class="laurin-chip laurin-chip--slate">
                                            {{ ucfirst($activity['status']) }}
                                        </span>
                                        <span class="text-sm font-bold text-slate-400">{{ $activity['date']->diffForHumans() }}</span>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <div class="laurin-empty rounded-[1.75rem] p-10">
                            <div class="laurin-empty-icon mx-auto">
                                <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v12m6-6H6" />
                                </svg>
                            </div>
                            <h3 class="mt-5 font-display text-2xl font-bold text-slate-950">No recent interviews yet</h3>
                            <p class="mx-auto mt-2 max-w-md text-slate-600">Create your first session or join a public room to start building momentum.</p>
                            <a href="{{ route('interviews.create') }}" class="laurin-action mt-6">Create first interview</a>
                        </div>
                    @endif
                </div>
            </div>
        </section>
    </div>
</x-app-layout>
