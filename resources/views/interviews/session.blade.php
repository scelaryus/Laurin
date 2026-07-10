<x-app-layout>
    <x-slot name="header">
        <div class="flex w-full flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="laurin-kicker">Structured session</p>
                <h1 class="mt-3 font-display text-3xl font-bold text-slate-950 sm:text-4xl">{{ $interview->interviewField->name ?? 'Interview' }} session</h1>
                <p class="mt-2 max-w-2xl text-slate-600">Answer the active prompt, track progress, and keep the session focused.</p>
            </div>
            <a href="{{ route('interviews.show', $interview) }}" class="laurin-ghost">Interview details</a>
        </div>
    </x-slot>

    <div class="laurin-page">
        @php
            $progress = min(max($stats['progress_percentage'] ?? 0, 0), 100);
        @endphp

        <div class="grid gap-6 lg:grid-cols-[1fr_0.72fr]">
            <section class="laurin-card rounded-[2rem] p-6 sm:p-8">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="laurin-kicker">Current prompt</p>
                        <h2 class="mt-3 font-display text-3xl font-bold text-slate-950">
                            {{ $currentQuestion?->question?->question ?? 'Ready for the next question' }}
                        </h2>
                    </div>
                    <span class="laurin-chip laurin-chip--violet w-fit">
                        {{ ucfirst($interview->status) }}
                    </span>
                </div>

                <div class="mt-6 rounded-3xl border border-violet-100 bg-violet-50/70 p-4" role="status" aria-live="polite">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <p class="text-xs font-black uppercase tracking-[0.2em] text-violet-500">Session progress</p>
                            <p class="mt-1 text-sm font-bold text-violet-900">
                                {{ $stats['answered_questions'] ?? 0 }} of {{ $stats['total_questions'] ?? 0 }} prompts answered
                            </p>
                        </div>
                        <span class="font-display text-3xl font-bold text-violet-700">{{ $progress }}%</span>
                    </div>
                    <div class="mt-4 h-2 overflow-hidden rounded-full bg-white">
                        <div class="h-full rounded-full bg-gradient-to-r from-violet-600 via-fuchsia-500 to-cyan-400" style="width: {{ $progress }}%"></div>
                    </div>
                </div>

                @if($currentQuestion?->question)
                    <div class="mt-8 space-y-3">
                        @foreach($currentQuestion->question->options ?? [] as $option)
                            <div class="flex items-start gap-3 laurin-tile rounded-3xl p-4 transition hover:border-violet-200 hover:bg-white">
                                <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-2xl bg-slate-950 text-xs font-black text-white">
                                    {{ chr(65 + $loop->index) }}
                                </span>
                                <p class="font-bold leading-7 text-slate-800">{{ $option }}</p>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="laurin-empty mt-8 rounded-3xl p-8 text-center">
                        <div class="laurin-empty-icon mx-auto !h-12 !w-12">
                            <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                <path d="M6.3 3.76A1 1 0 005 4.62v10.76a1 1 0 001.55.83l8.08-5.38a1 1 0 000-1.66L6.55 3.79a1 1 0 00-.25-.03z" />
                            </svg>
                        </div>
                        <p class="mt-4 font-bold text-slate-950">No active question yet.</p>
                        <p class="mt-2 text-sm font-semibold text-slate-500">Use the interview room controls to begin or continue the question flow.</p>
                    </div>
                @endif
            </section>

            <aside class="space-y-6">
                <section class="laurin-panel rounded-[2rem] p-6">
                    <h2 class="font-display text-2xl font-bold text-slate-950">Session stats</h2>
                    <div class="mt-5 grid gap-3">
                        <div class="laurin-tile rounded-3xl p-4">
                            <p class="text-xs font-black uppercase tracking-[0.2em] text-slate-400">Progress</p>
                            <p class="mt-2 font-display text-3xl font-bold text-slate-950">{{ $stats['progress_percentage'] ?? 0 }}%</p>
                        </div>
                        <div class="laurin-tile rounded-3xl p-4">
                            <p class="text-xs font-black uppercase tracking-[0.2em] text-slate-400">Accuracy</p>
                            <p class="mt-2 font-display text-3xl font-bold text-emerald-700">{{ $stats['accuracy'] ?? 0 }}%</p>
                        </div>
                        <div class="laurin-tile rounded-3xl p-4">
                            <p class="text-xs font-black uppercase tracking-[0.2em] text-slate-400">Answered</p>
                            <p class="mt-2 font-display text-3xl font-bold text-violet-700">{{ $stats['answered_questions'] ?? 0 }} / {{ $stats['total_questions'] ?? 0 }}</p>
                        </div>
                    </div>
                </section>

                <section class="laurin-live-stage p-6">
                    <div class="laurin-live-surface">
                        <p class="text-xs font-black uppercase tracking-[0.24em] text-violet-200">Room roster</p>
                        <h2 class="mt-2 font-display text-2xl font-bold text-white">Participants</h2>
                        <div class="mt-5 space-y-3">
                            <div class="laurin-glass-tile p-4">
                                <p class="text-xs font-black uppercase tracking-[0.2em] text-violet-200">Interviewer</p>
                                <p class="mt-1 font-bold">{{ $interview->interviewer?->name ?? 'Interviewer unavailable' }}</p>
                            </div>
                            <div class="laurin-glass-tile p-4">
                                <p class="text-xs font-black uppercase tracking-[0.2em] text-emerald-200">Interviewee</p>
                                <p class="mt-1 font-bold">{{ $interview->interviewee?->name ?? 'Interviewee unavailable' }}</p>
                            </div>
                        </div>
                    </div>
                </section>
            </aside>
        </div>
    </div>
</x-app-layout>
