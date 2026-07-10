<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <p class="laurin-kicker">Interview review</p>
                <h1 class="mt-3 font-display text-3xl font-bold text-slate-950 sm:text-4xl">
                    {{ __('Interview Review') }} - {{ $result->interviewField->name ?? __('Field archived') }}
                </h1>
                <p class="mt-2 max-w-2xl text-slate-600">
                    {{ __('Completed on :date with :interviewer', [
                        'date' => optional($result->completed_at)->format('M j, Y - g:i A') ?? __('In progress'),
                        'interviewer' => $result->interview?->interviewer?->name ?? __('Interviewer unavailable'),
                    ]) }}
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('results.export', ['field' => $result->interview_field_id]) }}"
                   class="laurin-ghost">
                    {{ __('Export') }}
                </a>
                <a href="{{ route('results.dashboard') }}"
                   class="laurin-action">
                    {{ __('Back to dashboard') }}
                </a>
            </div>
        </div>
    </x-slot>

    <div class="laurin-page"
         x-data="resultReview({
            initialMetrics: @js($metrics),
            initialAnswers: @js($answers->values()),
            detailsUrl: '{{ route('results.details', $result) }}',
            answersUrl: '{{ route('results.answers', $result) }}',
            trendsUrl: '{{ route('results.performance-trends', ['days' => 30]) }}'
         })"
         x-init="init()">
        <div class="mx-auto max-w-7xl space-y-8">
            <section class="laurin-live-stage p-6 sm:p-8">
                <div class="laurin-live-surface grid gap-6 lg:grid-cols-[1fr_0.42fr] lg:items-end">
                    <div>
                        <p class="text-xs font-black uppercase tracking-[0.24em] text-violet-200">Review snapshot</p>
                        <h2 class="mt-3 max-w-3xl font-display text-4xl font-bold leading-tight text-white sm:text-5xl">
                            {{ $result->interviewField->name ?? __('Interview') }} performance, ready to replay.
                        </h2>
                        <p class="mt-4 max-w-2xl text-sm font-semibold leading-6 text-slate-300">
                            {{ __('Use this review to compare score, pacing, confidence, and answer feedback from one focused session.') }}
                        </p>
                    </div>
                    <div class="laurin-glass-tile p-5">
                        <p class="text-xs font-black uppercase tracking-[0.22em] text-violet-200">{{ __('Session score') }}</p>
                        <p class="mt-3 font-display text-6xl font-bold" x-text="`${metrics.score_percentage ?? 0}%`"></p>
                        <div class="mt-4 h-2 overflow-hidden rounded-full bg-white/10">
                            <div class="h-full rounded-full bg-gradient-to-r from-emerald-300 via-violet-300 to-fuchsia-300 transition-all"
                                 :style="`width: ${Math.min(metrics.score_percentage ?? 0, 100)}%`"></div>
                        </div>
                        <p class="mt-3 text-sm font-semibold text-slate-300" x-text="`${metrics.correct_answers ?? 0} correct answers from ${metrics.total_questions ?? 0} questions`"></p>
                    </div>
                </div>
            </section>

            <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-4">
                <div class="laurin-metric laurin-metric--blue">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-black uppercase tracking-[0.22em] text-slate-400">
                            {{ __('Score') }}
                        </h3>
                        <span class="laurin-chip laurin-chip--blue">
                            {{ __('Overall') }}
                        </span>
                    </div>
                    <div class="mt-4">
                        <div class="font-display text-5xl font-bold text-slate-950" x-text="`${metrics.score_percentage ?? 0}%`"></div>
                        <p class="mt-2 text-sm font-semibold text-slate-500">
                            {{ __('Accuracy:') }} <span class="font-black text-slate-800" x-text="`${metrics.accuracy_percentage ?? 0}%`"></span>
                        </p>
                    </div>
                </div>

                <div class="laurin-metric laurin-metric--amber">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-black uppercase tracking-[0.22em] text-slate-400">
                            {{ __('Response Time') }}
                        </h3>
                        <span class="laurin-metric-icon text-amber-600">T</span>
                    </div>
                    <div class="mt-4">
                        <div class="font-display text-5xl font-bold text-slate-950" x-text="formatSeconds(metrics.average_answer_time)"></div>
                        <p class="mt-2 text-sm font-semibold text-slate-500">
                            {{ __('Total time:') }} <span class="font-black text-slate-800" x-text="formatSeconds(metrics.total_time_seconds)"></span>
                        </p>
                    </div>
                </div>

                <div class="laurin-metric laurin-metric--emerald">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-black uppercase tracking-[0.22em] text-slate-400">
                            {{ __('Confidence') }}
                        </h3>
                        <span class="laurin-metric-icon text-emerald-600">C</span>
                    </div>
                    <div class="mt-4">
                        <div class="font-display text-5xl font-bold text-slate-950" x-text="metrics.average_confidence ?? '—'"></div>
                        <p class="mt-2 text-sm font-semibold text-slate-500">
                            {{ __('Average self-assessment from 1-5 scale') }}
                        </p>
                    </div>
                </div>

                <div class="laurin-metric laurin-metric--violet">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-black uppercase tracking-[0.22em] text-slate-400">
                            {{ __('Feedback') }}
                        </h3>
                        <span class="laurin-metric-icon text-violet-600">F</span>
                    </div>
                    <div class="mt-4 space-y-2">
                        <div class="text-lg font-black text-slate-950" x-text="metrics.overall_rating ? `${metrics.overall_rating}/5` : '{{ __('Pending') }}'"></div>
                        <p class="text-sm font-semibold text-slate-500" x-text="metrics.interviewer_notes ?? '{{ __('No interviewer notes yet.') }}'"></p>
                    </div>
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-3">
                <div class="laurin-card rounded-[2rem] p-6 lg:col-span-2">
                    <div class="mb-4 flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                        <div>
                            <h3 class="font-display text-2xl font-bold text-slate-950">{{ __('Performance Trend (30 days)') }}</h3>
                            <p class="text-sm font-semibold text-slate-500">{{ __('Visualize your recent scoring performance and consistency.') }}</p>
                        </div>
                        <div class="flex flex-col items-start gap-2 sm:flex-row sm:items-center">
                            <span class="laurin-chip laurin-chip--blue" x-text="`${trendSeries.length} {{ __('days') }}`"></span>
                            <span class="laurin-chip"
                                  :class="syncState === 'synced' ? 'laurin-chip--emerald' : (syncState === 'syncing' ? 'laurin-chip--blue' : 'laurin-chip--amber')"
                                  role="status"
                                  aria-live="polite"
                                  x-text="syncLabel"></span>
                        </div>
                    </div>
                    <p x-show="syncMessage"
                       x-transition
                       class="laurin-callout laurin-callout--info mb-4"
                       role="alert"
                       x-text="syncMessage"></p>
                    <canvas id="scoreTrendChart" class="h-56 w-full"></canvas>
                </div>

                <div class="overflow-hidden rounded-[2rem] border border-slate-800 bg-slate-950 text-white shadow-2xl shadow-slate-950/25">
                    <div class="p-6">
                        <div>
                            <p class="text-xs font-black uppercase tracking-[0.22em] text-violet-200">{{ __('Coaching readout') }}</p>
                            <h3 class="mt-3 font-display text-2xl font-bold text-white">{{ __('Strengths & Focus') }}</h3>
                            <p class="mt-2 text-sm font-semibold leading-6 text-slate-300">{{ __('Understand where you performed strongest or need more practice.') }}</p>
                        </div>
                    </div>
                    <ul class="space-y-3 border-t border-white/10 p-5">
                        <li class="laurin-glass-tile flex items-start gap-3 p-4">
                            <span class="mt-1 h-2.5 w-2.5 rounded-full bg-emerald-300 shadow-[0_0_20px_rgba(110,231,183,0.75)]"></span>
                            <div>
                                <p class="text-sm font-bold text-white">{{ __('Correct answers') }}</p>
                                <p class="text-xs font-semibold text-slate-300">
                                    <span x-text="`${metrics.correct_answers ?? 0} / ${metrics.total_questions ?? 0}`"></span>
                                    {{ __('questions answered correctly') }}
                                </p>
                            </div>
                        </li>
                        <li class="laurin-glass-tile flex items-start gap-3 p-4">
                            <span class="mt-1 h-2.5 w-2.5 rounded-full bg-amber-300 shadow-[0_0_20px_rgba(252,211,77,0.7)]"></span>
                            <div>
                                <p class="text-sm font-bold text-white">{{ __('Average difficulty perception') }}</p>
                                <p class="text-xs font-semibold text-slate-300">
                                    <span x-text="metrics.average_difficulty_rating ?? 'Not rated'"></span> / 5
                                </p>
                            </div>
                        </li>
                        <li class="laurin-glass-tile flex items-start gap-3 p-4">
                            <span class="mt-1 h-2.5 w-2.5 rounded-full bg-violet-300 shadow-[0_0_20px_rgba(196,181,253,0.7)]"></span>
                            <div>
                                <p class="text-sm font-bold text-white">{{ __('Latest feedback') }}</p>
                                <p class="text-xs font-semibold text-slate-300" x-text="metrics.last_feedback_at ? formatDate(metrics.last_feedback_at) : '{{ __('No feedback captured yet.') }}'"></p>
                            </div>
                        </li>
                    </ul>
                    <div class="border-t border-white/10 p-5">
                        <canvas id="confidenceChart" class="h-48 w-full"></canvas>
                    </div>
                </div>
            </div>

            <div class="laurin-card overflow-hidden rounded-[2rem] p-0">
                <div class="flex flex-col gap-4 border-b border-slate-200/80 p-6 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <p class="laurin-kicker">{{ __('Answer review') }}</p>
                        <h3 class="font-display text-2xl font-bold text-slate-950">{{ __('Answer Breakdown & Feedback') }}</h3>
                        <p class="text-sm font-semibold text-slate-500">{{ __('Review each response, your confidence, and interviewer feedback.') }}</p>
                    </div>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <label class="laurin-glass-tile flex min-h-12 cursor-pointer items-center justify-between gap-4 rounded-2xl px-4 py-3 text-sm font-bold text-white">
                            <span>{{ __('Show correct only') }}</span>
                            <input type="checkbox" class="sr-only" x-model="filters.showCorrectOnly">
                            <span class="laurin-switch" aria-hidden="true"></span>
                        </label>
                        <label class="laurin-glass-tile flex min-h-12 cursor-pointer items-center justify-between gap-4 rounded-2xl px-4 py-3 text-sm font-bold text-white">
                            <span>{{ __('Show with feedback') }}</span>
                            <input type="checkbox" class="sr-only" x-model="filters.showFeedbackOnly">
                            <span class="laurin-switch" aria-hidden="true"></span>
                        </label>
                    </div>
                </div>

                <div class="grid gap-4 p-5 sm:p-6">
                    <template x-for="(answer, index) in filteredAnswers" :key="answer.id">
                        <article class="group overflow-hidden rounded-[1.75rem] border border-slate-200 bg-white/75 transition duration-300 hover:-translate-y-0.5 hover:border-violet-200 hover:bg-white hover:shadow-card">
                            <div class="grid gap-0 lg:grid-cols-[minmax(0,1fr)_14rem]">
                                <div class="min-w-0 p-5">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="inline-flex h-9 w-9 items-center justify-center rounded-2xl bg-slate-950 text-sm font-black text-white" x-text="index + 1"></span>
                                        <span class="laurin-chip"
                                              :class="answer.is_correct ? 'laurin-chip--emerald' : 'laurin-chip--red'">
                                            <span x-text="answer.is_correct ? '{{ __('Correct') }}' : '{{ __('Review') }}'"></span>
                                        </span>
                                        <span class="laurin-chip laurin-chip--violet" x-text="answer.difficulty ?? '{{ __('Mixed') }}'"></span>
                                    </div>
                                    <h4 class="mt-4 font-display text-2xl font-bold leading-snug text-slate-950" x-text="answer.question ?? '{{ __('Question unavailable') }}'"></h4>
                                    <p class="mt-2 text-sm font-semibold leading-6 text-slate-500" x-show="answer.explanation" x-text="answer.explanation"></p>
                                    <div class="mt-5 grid gap-4 lg:grid-cols-2">
                                        <div class="laurin-callout p-4">
                                            <p class="text-xs font-black uppercase tracking-[0.2em] text-slate-400">{{ __('Your answer') }}</p>
                                            <p class="mt-2 text-sm font-semibold leading-6 text-slate-700" x-text="answer.user_answer || '{{ __('No response captured') }}'"></p>
                                            <p class="mt-3 text-xs font-semibold text-slate-400" x-text="answer.correct_answer ? `{{ __('Expected:') }} ${answer.correct_answer}` : ''"></p>
                                        </div>

                                        <div class="laurin-callout laurin-callout--accent p-4">
                                            <p class="text-xs font-black uppercase tracking-[0.2em] text-violet-500">{{ __('Interviewer feedback') }}</p>
                                            <p class="mt-2 text-sm font-semibold leading-6 text-slate-700" x-text="answer.interviewer_feedback ?? '{{ __('No feedback') }}'"></p>
                                            <p class="mt-3 text-xs font-semibold text-slate-400" x-show="answer.interviewer_rating" x-text="`{{ __('Rating:') }} ${answer.interviewer_rating}/5`"></p>
                                            <p class="mt-2 text-xs font-semibold text-slate-400" x-show="answer.feedback_given_at" x-text="formatDate(answer.feedback_given_at)"></p>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex flex-col justify-between gap-4 border-t border-slate-200/80 bg-slate-950 p-5 text-white lg:border-l lg:border-t-0">
                                    <div>
                                        <p class="text-xs font-black uppercase tracking-[0.18em] text-violet-200">{{ __('Confidence') }}</p>
                                        <p class="mt-2 font-display text-4xl font-bold" x-text="answer.confidence_level ?? '—'"></p>
                                    </div>
                                    <div>
                                        <p class="text-xs font-black uppercase tracking-[0.18em] text-slate-300">{{ __('Outcome') }}</p>
                                        <p class="mt-2 text-sm font-bold" x-text="answer.is_correct ? '{{ __('Answer accepted') }}' : '{{ __('Needs review') }}'"></p>
                                    </div>
                                </div>
                            </div>
                        </article>
                    </template>

                    <div x-show="filteredAnswers.length === 0" class="laurin-empty rounded-[1.75rem] p-8">
                        <h4 class="font-display text-2xl font-bold text-slate-950">{{ __('No answers match the current filters.') }}</h4>
                        <p class="mt-2 text-sm font-semibold text-slate-500">{{ __('Clear a filter to bring more responses back into view.') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            function resultReview(config) {
                return {
                    metrics: config.initialMetrics || {},
                    answers: config.initialAnswers || [],
                    trendSeries: [],
                    syncState: 'syncing',
                    syncMessage: '',
                    filters: {
                        showCorrectOnly: false,
                        showFeedbackOnly: false,
                    },
                    charts: {
                        scoreTrend: null,
                        confidence: null,
                    },
                    init() {
                        this.$watch('filters', () => this.refreshCharts(), { deep: true });
                        this.renderCharts();
                        this.fetchLatestData();
                    },
                    get syncLabel() {
                        if (this.syncState === 'synced') return '{{ __('Live data synced') }}';
                        if (this.syncState === 'error') return '{{ __('Sync retry needed') }}';
                        return '{{ __('Syncing review') }}';
                    },
                    get filteredAnswers() {
                        return this.answers.filter(answer => {
                            if (this.filters.showCorrectOnly && !answer.is_correct) {
                                return false;
                            }
                            if (this.filters.showFeedbackOnly && !answer.interviewer_feedback) {
                                return false;
                            }
                            return true;
                        });
                    },
                    async fetchLatestData() {
                        this.syncState = 'syncing';
                        this.syncMessage = '';

                        const results = await Promise.allSettled([
                            this.fetchDetails(),
                            this.fetchAnswers(),
                            this.fetchTrends(),
                        ]);

                        const failed = results.some(result => result.status === 'rejected' || result.value === false);
                        this.syncState = failed ? 'error' : 'synced';
                        this.syncMessage = failed
                            ? '{{ __('Some review data could not refresh. The saved session data is still visible, and you can reload to try again.') }}'
                            : '';
                    },
                    async fetchDetails() {
                        try {
                            const response = await fetch(config.detailsUrl, { headers: { 'Accept': 'application/json' } });
                            if (!response.ok) return false;
                            const data = await response.json();
                            if (data.status === 'success') {
                                this.metrics = data.metrics;
                                this.refreshCharts();
                                return true;
                            }
                            return false;
                        } catch (e) {
                            return false;
                        }
                    },
                    async fetchAnswers() {
                        try {
                            const response = await fetch(config.answersUrl, { headers: { 'Accept': 'application/json' } });
                            if (!response.ok) return false;
                            const data = await response.json();
                            if (data.status === 'success') {
                                this.answers = data.answers;
                                this.refreshCharts();
                                return true;
                            }
                            return false;
                        } catch (e) {
                            return false;
                        }
                    },
                    async fetchTrends() {
                        try {
                            const response = await fetch(config.trendsUrl, { headers: { 'Accept': 'application/json' } });
                            if (!response.ok) return false;
                            const data = await response.json();
                            if (data.status === 'success') {
                                this.trendSeries = data.series;
                                this.updateScoreTrendChart();
                                return true;
                            }
                            return false;
                        } catch (e) {
                            return false;
                        }
                    },
                    renderCharts() {
                        const trendCtx = document.getElementById('scoreTrendChart');
                        if (trendCtx) {
                            this.charts.scoreTrend = new Chart(trendCtx, {
                                type: 'line',
                                data: {
                                    labels: [],
                                    datasets: [{
                                        label: '{{ __('Average score') }}',
                                        data: [],
                                        borderColor: '#2563EB',
                                        backgroundColor: 'rgba(37, 99, 235, 0.1)',
                                        tension: 0.4,
                                        fill: true,
                                    }],
                                },
                                options: {
                                    responsive: true,
                                    maintainAspectRatio: false,
                                    scales: {
                                        y: { beginAtZero: true, max: 100 },
                                    },
                                },
                            });
                        }

                        const confidenceCtx = document.getElementById('confidenceChart');
                        if (confidenceCtx) {
                            this.charts.confidence = new Chart(confidenceCtx, {
                                type: 'bar',
                                data: {
                                    labels: ['{{ __('Confidence') }}', '{{ __('Interviewer Rating') }}'],
                                    datasets: [{
                                        label: '{{ __('Average') }}',
                                        data: [0, 0],
                                        backgroundColor: ['#10B981', '#F59E0B'],
                                    }],
                                },
                                options: {
                                    responsive: true,
                                    maintainAspectRatio: false,
                                    scales: {
                                        y: { beginAtZero: true, max: 5 },
                                    },
                                },
                            });
                        }

                        this.refreshCharts();
                    },
                    refreshCharts() {
                        this.updateScoreTrendChart();
                        this.updateConfidenceChart();
                    },
                    updateScoreTrendChart() {
                        if (!this.charts.scoreTrend) return;
                        const labels = this.trendSeries.map(point => point.label);
                        const scores = this.trendSeries.map(point => point.average_score);

                        this.charts.scoreTrend.data.labels = labels;
                        this.charts.scoreTrend.data.datasets[0].data = scores;
                        this.charts.scoreTrend.update('none');
                    },
                    updateConfidenceChart() {
                        if (!this.charts.confidence) return;

                        const averageInterviewerRating = this.answers.length
                            ? (this.answers
                                .filter(answer => answer.interviewer_rating)
                                .reduce((sum, answer) => sum + answer.interviewer_rating, 0) /
                                this.answers.filter(answer => answer.interviewer_rating).length || 0)
                            : 0;

                        this.charts.confidence.data.datasets[0].data = [
                            this.metrics.average_confidence || 0,
                            Number.isFinite(averageInterviewerRating) ? Number(averageInterviewerRating.toFixed(2)) : 0,
                        ];
                        this.charts.confidence.update('none');
                    },
                    formatSeconds(value) {
                        if (!value && value !== 0) return 'Not available';
                        const minutes = Math.floor(value / 60);
                        const seconds = value % 60;
                        return `${minutes}m ${seconds.toString().padStart(2, '0')}s`;
                    },
                    formatDate(value) {
                        if (!value) return '';
                        return new Date(value).toLocaleString();
                    },
                };
            }
        </script>
    @endpush
</x-app-layout>

