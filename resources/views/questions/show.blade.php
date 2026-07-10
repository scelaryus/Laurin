<x-app-layout>
    <x-slot name="header">
        <div class="flex w-full flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="laurin-kicker">Question detail</p>
                <h1 class="mt-3 font-display text-3xl font-bold text-slate-950 sm:text-4xl">{{ $question->interviewField->name }}</h1>
                <p class="mt-2 max-w-2xl text-slate-600">Review the prompt, answer options, explanation, and usage metadata.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('questions.edit', $question) }}" class="laurin-action">Edit question</a>
                <a href="{{ route('questions.index') }}" class="laurin-ghost">Back</a>
            </div>
        </div>
    </x-slot>

    <div class="laurin-page">
        @php
            $difficultyClass = match($question->difficulty_level) {
                'beginner' => 'bg-emerald-50 text-emerald-700 border-emerald-100',
                'intermediate' => 'bg-amber-50 text-amber-700 border-amber-100',
                default => 'bg-red-50 text-red-700 border-red-100',
            };
            $usageCount = $question->interviewSessions()->count();
            $optionCount = count($question->options);
            $readinessLabel = $question->is_active ? 'Ready for sessions' : 'Paused from sessions';
            $readinessTone = $question->is_active ? 'text-emerald-100' : 'text-red-100';
        @endphp

        <div class="grid gap-6 lg:grid-cols-[1fr_0.42fr]">
            <section class="space-y-6">
                <div class="laurin-live-stage p-6 sm:p-8">
                    <div class="laurin-live-surface">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="laurin-chip laurin-chip--glass">{{ ucfirst($question->difficulty_level) }}</span>
                            <span class="laurin-chip laurin-chip--glass {{ $question->is_active ? 'text-emerald-100' : 'text-red-100' }}">
                                {{ $question->is_active ? 'Active' : 'Inactive' }}
                            </span>
                            <span class="laurin-chip laurin-chip--glass text-violet-100">{{ $question->time_limit_seconds }} seconds</span>
                        </div>

                        <div class="mt-8">
                            <p class="text-xs font-black uppercase tracking-[0.24em] text-violet-200">Prompt preview</p>
                            <h2 class="mt-3 font-display text-4xl font-bold leading-tight text-white">{{ $question->question }}</h2>
                        </div>

                        <div class="mt-8 grid gap-3 sm:grid-cols-3">
                            @foreach([
                                ['label' => 'Options', 'value' => $optionCount],
                                ['label' => 'Time limit', 'value' => $question->time_limit_seconds . 's'],
                                ['label' => 'Used in', 'value' => $usageCount . ' sessions'],
                            ] as $stat)
                                <div class="laurin-glass-tile p-4">
                                    <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-300">{{ $stat['label'] }}</p>
                                    <p class="mt-2 font-display text-3xl font-bold text-white">{{ $stat['value'] }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="laurin-card overflow-hidden rounded-[2rem] p-0">
                    <div class="border-b border-slate-200/80 p-6 sm:p-8">
                        <p class="laurin-kicker">Answer design</p>
                        <h2 class="mt-3 font-display text-2xl font-bold text-slate-950">Answer options</h2>
                        <p class="mt-2 max-w-2xl text-sm font-semibold leading-6 text-slate-500">Correctness is visible without relying on color alone, so the review remains scannable and accessible.</p>
                    </div>
                    <div class="grid gap-3 p-5 sm:p-6">
                        @foreach($question->options as $index => $option)
                            @php $isCorrect = $option === $question->correct_answer; @endphp
                            <div class="flex items-start gap-4 rounded-3xl border p-4 {{ $isCorrect ? 'border-emerald-200 bg-emerald-50/90 shadow-soft' : 'border-slate-200 bg-white/70' }}">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-2xl text-sm font-black {{ $isCorrect ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-600' }}">
                                    {{ chr(65 + $index) }}
                                </span>
                                <div class="min-w-0 flex-1">
                                    <p class="font-semibold text-slate-800">{{ $option }}</p>
                                    @if($isCorrect)
                                        <p class="mt-1 text-sm font-bold text-emerald-700">Correct answer</p>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                @if($question->explanation)
                    <div class="laurin-callout laurin-callout--info mt-6">
                        <p class="laurin-kicker text-blue-700">Evaluator note</p>
                        <h2 class="font-display text-2xl font-bold text-blue-950">Explanation</h2>
                        <p class="mt-2 leading-7 text-slate-700">{{ $question->explanation }}</p>
                    </div>
                @endif
            </section>

            <aside class="space-y-4">
                <div class="overflow-hidden rounded-[2rem] border border-slate-800 bg-slate-950 text-white shadow-2xl shadow-slate-950/25">
                    <div class="p-6">
                        <p class="text-xs font-black uppercase tracking-[0.22em] text-violet-200">Metadata</p>
                        <h2 class="mt-3 font-display text-2xl font-bold">Question health</h2>
                        <p class="mt-2 text-sm font-semibold leading-6 text-slate-300">{{ $readinessLabel }}</p>
                    </div>
                    <dl class="grid gap-3 border-t border-white/10 p-5">
                        <div class="laurin-glass-tile p-4">
                            <dt class="text-xs font-black uppercase tracking-[0.16em] text-slate-300">Field</dt>
                            <dd class="mt-2 font-display text-xl font-bold text-white">{{ $question->interviewField->name ?? 'Field archived' }}</dd>
                        </div>
                        <div class="laurin-glass-tile p-4">
                            <dt class="text-xs font-black uppercase tracking-[0.16em] text-slate-300">Readiness</dt>
                            <dd class="mt-2 font-display text-xl font-bold {{ $readinessTone }}">{{ $question->is_active ? 'Active' : 'Inactive' }}</dd>
                        </div>
                        <div class="rounded-3xl border border-white/10 bg-white/5 p-4">
                            <dt class="text-xs font-black uppercase tracking-[0.16em] text-slate-300">Created</dt>
                            <dd class="mt-2 font-bold text-white">{{ $question->created_at->format('M d, Y \a\t g:i A') }}</dd>
                        </div>
                        <div class="rounded-3xl border border-white/10 bg-white/5 p-4">
                            <dt class="text-xs font-black uppercase tracking-[0.16em] text-slate-300">Last updated</dt>
                            <dd class="mt-2 font-bold text-white">{{ $question->updated_at->format('M d, Y \a\t g:i A') }}</dd>
                        </div>
                    </dl>
                </div>

                @if($usageCount > 0)
                    <div class="laurin-card rounded-[2rem] border-amber-200 bg-amber-50/80 p-6">
                        <h2 class="font-display text-xl font-bold text-amber-950">Usage information</h2>
                        <p class="mt-2 leading-7 text-amber-900">
                            This question has been used in {{ $usageCount }} interview session(s). It cannot be deleted while in use.
                        </p>
                    </div>
                @else
                    <form method="POST" action="{{ route('questions.destroy', $question) }}" x-data="{ confirming: false }" class="space-y-3">
                        @csrf
                        @method('DELETE')
                        <button type="button" x-show="! confirming" @click="confirming = true" class="laurin-danger w-full">Delete question</button>
                        <div x-show="confirming" class="laurin-confirm laurin-confirm--danger">
                            <p class="text-sm font-bold text-red-800">Delete this question permanently?</p>
                            <div class="mt-3 flex gap-2">
                                <button type="submit" class="laurin-danger flex-1 text-sm">Confirm delete</button>
                                <button type="button" @click="confirming = false" class="laurin-soft flex-1 text-sm">Cancel</button>
                            </div>
                        </div>
                    </form>
                @endif
            </aside>
        </div>
    </div>
</x-app-layout>
