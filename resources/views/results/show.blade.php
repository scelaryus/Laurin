<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
                    {{ __('Interview Review') }} · {{ $result->interviewField->name ?? __('Unknown Field') }}
                </h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    {{ __('Completed on :date with :interviewer', [
                        'date' => optional($result->completed_at)->format('M j, Y · g:i A') ?? __('In progress'),
                        'interviewer' => $result->interview?->interviewer?->name ?? __('Unknown interviewer'),
                    ]) }}
                </p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('results.export', ['field' => $result->interview_field_id]) }}"
                   class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-2xl text-sm font-medium text-gray-700 dark:text-gray-200 hover:border-blue-500">
                    <i class="fas fa-file-export mr-2"></i>
                    {{ __('Export') }}
                </a>
                <a href="{{ route('results.dashboard') }}"
                   class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-2xl text-sm font-semibold shadow-lg shadow-blue-500/40">
                    <i class="fas fa-arrow-left mr-2"></i>
                    {{ __('Back to dashboard') }}
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-10"
         x-data="resultReview({
            initialMetrics: @js($metrics),
            initialAnswers: @js($answers->values()),
            detailsUrl: '{{ route('results.details', $result) }}',
            answersUrl: '{{ route('results.answers', $result) }}',
            trendsUrl: '{{ route('results.performance-trends', ['days' => 30]) }}'
         })"
         x-init="init()">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <!-- Summary cards -->
            <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-4">
                <div class="bg-white dark:bg-gray-800 rounded-3xl p-6 shadow-lg">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide">
                            {{ __('Score') }}
                        </h3>
                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-700 dark:bg-blue-900/40 dark:text-blue-200">
                            {{ __('Overall') }}
                        </span>
                    </div>
                    <div class="mt-4">
                        <div class="text-4xl font-extrabold text-gray-900 dark:text-white" x-text="`${metrics.score_percentage ?? 0}%`"></div>
                        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                            {{ __('Accuracy:') }} <span class="font-semibold text-gray-800 dark:text-gray-200" x-text="`${metrics.accuracy_percentage ?? 0}%`"></span>
                        </p>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-3xl p-6 shadow-lg">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide">
                            {{ __('Response Time') }}
                        </h3>
                        <i class="fas fa-stopwatch text-amber-500"></i>
                    </div>
                    <div class="mt-4">
                        <div class="text-4xl font-extrabold text-gray-900 dark:text-white" x-text="formatSeconds(metrics.average_answer_time)"></div>
                        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                            {{ __('Total time:') }} <span class="font-semibold text-gray-800 dark:text-gray-200" x-text="formatSeconds(metrics.total_time_seconds)"></span>
                        </p>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-3xl p-6 shadow-lg">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide">
                            {{ __('Confidence') }}
                        </h3>
                        <i class="fas fa-signal text-emerald-500"></i>
                    </div>
                    <div class="mt-4">
                        <div class="text-4xl font-extrabold text-gray-900 dark:text-white" x-text="metrics.average_confidence ?? '—'"></div>
                        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                            {{ __('Average self-assessment from 1-5 scale') }}
                        </p>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-3xl p-6 shadow-lg">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide">
                            {{ __('Feedback') }}
                        </h3>
                        <i class="fas fa-comments text-purple-500"></i>
                    </div>
                    <div class="mt-4 space-y-2">
                        <div class="text-lg font-semibold text-gray-900 dark:text-white" x-text="metrics.overall_rating ? `${metrics.overall_rating}/5` : '{{ __('Pending') }}'"></div>
                        <p class="text-sm text-gray-500 dark:text-gray-400" x-text="metrics.interviewer_notes ?? '{{ __('No interviewer notes yet.') }}'"></p>
                    </div>
                </div>
            </div>

            <!-- Charts and insights -->
            <div class="grid gap-6 lg:grid-cols-3">
                <div class="lg:col-span-2 bg-white dark:bg-gray-800 rounded-3xl shadow-lg p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ __('Performance Trend (30 days)') }}</h3>
                            <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('Visualize your recent scoring performance and consistency.') }}</p>
                        </div>
                        <span class="inline-flex items-center px-2 py-1 text-xs font-medium bg-blue-100 text-blue-700 dark:bg-blue-900/40 dark:text-blue-200 rounded-full" x-text="`${trendSeries.length} {{ __('days') }}`"></span>
                    </div>
                    <canvas id="scoreTrendChart" class="w-full h-56"></canvas>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-lg p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ __('Strengths & Focus') }}</h3>
                            <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('Understand where you performed strongest or need more practice.') }}</p>
                        </div>
                    </div>
                    <ul class="space-y-3">
                        <li class="flex items-start gap-3">
                            <span class="mt-1 text-green-500"><i class="fas fa-check-circle"></i></span>
                            <div>
                                <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ __('Correct answers') }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">
                                    <span x-text="`${metrics.correct_answers ?? 0} / ${metrics.total_questions ?? 0}`"></span>
                                    {{ __('questions answered correctly') }}
                                </p>
                            </div>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="mt-1 text-yellow-500"><i class="fas fa-lightbulb"></i></span>
                            <div>
                                <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ __('Average difficulty perception') }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">
                                    <span x-text="metrics.average_difficulty_rating ?? '—'"></span> / 5
                                </p>
                            </div>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="mt-1 text-purple-500"><i class="fas fa-comment-dots"></i></span>
                            <div>
                                <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ __('Latest feedback') }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400" x-text="metrics.last_feedback_at ? formatDate(metrics.last_feedback_at) : '{{ __('No feedback captured yet.') }}'"></p>
                            </div>
                        </li>
                    </ul>
                    <canvas id="confidenceChart" class="w-full h-48 mt-4"></canvas>
                </div>
            </div>

            <!-- Answer breakdown -->
            <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-lg p-6">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-4">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ __('Answer Breakdown & Feedback') }}</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('Review each response, your confidence, and interviewer feedback.') }}</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <label class="flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400">
                            <input type="checkbox" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                                   x-model="filters.showCorrectOnly">
                            {{ __('Show correct only') }}
                        </label>
                        <label class="flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400">
                            <input type="checkbox" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                                   x-model="filters.showFeedbackOnly">
                            {{ __('Show with feedback') }}
                        </label>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-900/40">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">#</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">{{ __('Question') }}</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">{{ __('Your Answer') }}</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">{{ __('Result') }}</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">{{ __('Confidence') }}</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">{{ __('Feedback') }}</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            <template x-for="(answer, index) in filteredAnswers" :key="answer.id">
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-900/40 transition-colors">
                                    <td class="px-4 py-4 text-sm text-gray-500 dark:text-gray-400" x-text="index + 1"></td>
                                    <td class="px-4 py-4">
                                        <p class="text-sm font-semibold text-gray-900 dark:text-white" x-text="answer.question ?? '{{ __('Question unavailable') }}'"></p>
                                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400" x-show="answer.explanation" x-text="answer.explanation"></p>
                                    </td>
                                    <td class="px-4 py-4 text-sm text-gray-700 dark:text-gray-200" x-text="answer.user_answer"></td>
                                    <td class="px-4 py-4">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium"
                                              :class="answer.is_correct ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-200' : 'bg-red-100 text-red-700 dark:bg-red-900/40 dark:text-red-200'">
                                            <i :class="answer.is_correct ? 'fas fa-check mr-1' : 'fas fa-times mr-1'"></i>
                                            <span x-text="answer.is_correct ? '{{ __('Correct') }}' : '{{ __('Review') }}'"></span>
                                        </span>
                                        <p class="mt-1 text-xs text-gray-400" x-text="answer.correct_answer ? `{{ __('Expected:') }} ${answer.correct_answer}` : ''"></p>
                                    </td>
                                    <td class="px-4 py-4 text-sm text-gray-700 dark:text-gray-200">
                                        <div class="flex items-center gap-2">
                                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-blue-100 text-blue-700 dark:bg-blue-900/40 dark:text-blue-200" x-text="answer.confidence_level ?? '–'"></span>
                                            <span class="text-xs text-gray-500 dark:text-gray-400" x-text="answer.difficulty ?? ''"></span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-4 text-sm text-gray-700 dark:text-gray-200">
                                        <p x-text="answer.interviewer_feedback ?? '{{ __('No feedback') }}'"></p>
                                        <div class="flex items-center gap-1 mt-1 text-amber-400" x-show="answer.interviewer_rating">
                                            <template x-for="star in 5" :key="star">
                                                <i class="fas" :class="star <= answer.interviewer_rating ? 'fa-star' : 'fa-star-half-alt opacity-30'"></i>
                                            </template>
                                        </div>
                                        <p class="text-xs text-gray-400" x-show="answer.feedback_given_at" x-text="formatDate(answer.feedback_given_at)"></p>
                                    </td>
                                </tr>
                            </template>
                            <tr x-show="filteredAnswers.length === 0">
                                <td colspan="6" class="px-4 py-6 text-center text-sm text-gray-500 dark:text-gray-400">
                                    {{ __('No answers match the current filters.') }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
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
                        await Promise.all([
                            this.fetchDetails(),
                            this.fetchAnswers(),
                            this.fetchTrends(),
                        ]);
                    },
                    async fetchDetails() {
                        try {
                            const response = await fetch(config.detailsUrl, { headers: { 'Accept': 'application/json' } });
                            if (!response.ok) return;
                            const data = await response.json();
                            if (data.status === 'success') {
                                this.metrics = data.metrics;
                                this.refreshCharts();
                            }
                        } catch (e) {
                            console.error('Failed to fetch result details', e);
                        }
                    },
                    async fetchAnswers() {
                        try {
                            const response = await fetch(config.answersUrl, { headers: { 'Accept': 'application/json' } });
                            if (!response.ok) return;
                            const data = await response.json();
                            if (data.status === 'success') {
                                this.answers = data.answers;
                                this.refreshCharts();
                            }
                        } catch (e) {
                            console.error('Failed to fetch answers', e);
                        }
                    },
                    async fetchTrends() {
                        try {
                            const response = await fetch(config.trendsUrl, { headers: { 'Accept': 'application/json' } });
                            if (!response.ok) return;
                            const data = await response.json();
                            if (data.status === 'success') {
                                this.trendSeries = data.series;
                                this.updateScoreTrendChart();
                            }
                        } catch (e) {
                            console.error('Failed to fetch trend data', e);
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
                        if (!value && value !== 0) return '—';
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
