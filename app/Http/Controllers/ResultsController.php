<?php

namespace App\Http\Controllers;

use App\Models\InterviewResult;
use App\Models\UserAchievement;
use App\Models\PerformanceAnalytic;
use App\Models\InterviewField;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\Answer;

class ResultsController extends Controller
{
    /**
     * Display the results dashboard.
     */
    public function dashboard()
    {
        $user = Auth::user();
        
        // Get recent results (last 30 days)
        $recentResults = InterviewResult::where('user_id', $user->id)
            ->where('status', 'completed')
            ->where('completed_at', '>=', Carbon::now()->subDays(30))
            ->with(['interviewField', 'interview'])
            ->orderBy('completed_at', 'desc')
            ->get();

        // Get overall statistics
        $totalInterviews = InterviewResult::where('user_id', $user->id)
            ->where('status', 'completed')
            ->count();

        $averageScore = InterviewResult::where('user_id', $user->id)
            ->where('status', 'completed')
            ->avg('score_percentage') ?? 0;

        $bestScore = InterviewResult::where('user_id', $user->id)
            ->where('status', 'completed')
            ->max('score_percentage') ?? 0;

        // Get performance by field
        $performanceByField = InterviewResult::where('user_id', $user->id)
            ->where('status', 'completed')
            ->with('interviewField')
            ->get()
            ->groupBy('interview_field_id')
            ->map(function ($results) {
                $field = $results->first()->interviewField;
                return [
                    'field' => $field,
                    'total_interviews' => $results->count(),
                    'average_score' => round($results->avg('score_percentage'), 2),
                    'best_score' => $results->max('score_percentage'),
                    'recent_score' => $results->sortByDesc('completed_at')->first()->score_percentage ?? 0,
                ];
            });

        // Get achievements
        $achievements = UserAchievement::where('user_id', $user->id)
            ->orderBy('earned_at', 'desc')
            ->get();

        // Get performance trends (last 7 days)
        $trends = $this->buildPerformanceTrendSeries($user->id);

        // Get skill analysis
        $skillAnalysis = $this->getSkillAnalysis($user->id);

        $latestResult = $recentResults->first();
        $bestField = $performanceByField->sortByDesc('average_score')->first();
        $resultInsights = [
            [
                'label' => 'Latest finish',
                'value' => $latestResult ? round($latestResult->score_percentage ?? 0, 1) . '%' : 'Pending',
                'detail' => $latestResult
                    ? ($latestResult->interviewField->name ?? 'Interview') . ' completed ' . optional($latestResult->completed_at)->diffForHumans()
                    : 'Complete an interview to unlock your first live insight.',
                'tone' => 'from-violet-600 to-fuchsia-500',
            ],
            [
                'label' => 'Best field',
                'value' => $bestField ? ($bestField['field']->name ?? 'Field archived') : 'Pending',
                'detail' => $bestField
                    ? $bestField['average_score'] . '% average across ' . $bestField['total_interviews'] . ' sessions'
                    : 'Field momentum appears after your first completed session.',
                'tone' => 'from-emerald-500 to-teal-500',
            ],
            [
                'label' => 'Achievement stack',
                'value' => (string) $achievements->count(),
                'detail' => $achievements->count()
                    ? 'Milestones earned and ready for the screenshot.'
                    : 'Practice streaks and score milestones will collect here.',
                'tone' => 'from-amber-400 to-orange-500',
            ],
        ];

        return view('results.dashboard', compact(
            'recentResults',
            'totalInterviews',
            'averageScore',
            'bestScore',
            'performanceByField',
            'achievements',
            'trends',
            'skillAnalysis',
            'resultInsights'
        ));
    }

    /**
     * Display interview history.
     */
    public function history(Request $request)
    {
        $user = Auth::user();
        
        $query = InterviewResult::where('user_id', $user->id)
            ->where('status', 'completed')
            ->with(['interviewField', 'interview']);

        // Filter by field
        if ($request->filled('field')) {
            $query->where('interview_field_id', $request->field);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->where('completed_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('completed_at', '<=', $request->date_to);
        }

        // Filter by score range
        if ($request->filled('min_score')) {
            $query->where('score_percentage', '>=', $request->min_score);
        }
        if ($request->filled('max_score')) {
            $query->where('score_percentage', '<=', $request->max_score);
        }

        $results = $query->orderBy('completed_at', 'desc')->paginate(15);
        $interviewFields = InterviewField::where('is_active', true)->get();

        return view('results.history', compact('results', 'interviewFields'));
    }

    /**
     * Display detailed analytics.
     */
    public function analytics(Request $request)
    {
        $user = Auth::user();
        
        // Get analytics data
        $analytics = PerformanceAnalytic::where('user_id', $user->id)
            ->with('interviewField')
            ->orderBy('analytics_date', 'desc')
            ->get();

        // Get performance over time
        $performanceOverTime = $this->getPerformanceOverTime($user->id, $request->get('period', 'monthly'));

        // Get skill breakdown
        $skillBreakdown = $this->getSkillBreakdown($user->id);

        // Get comparative data
        $comparativeData = $this->getComparativeData($user->id);

        return view('results.analytics', compact(
            'analytics',
            'performanceOverTime',
            'skillBreakdown',
            'comparativeData'
        ));
    }

    /**
     * Return performance trend data as JSON.
     */
    public function getPerformanceTrends(Request $request)
    {
        $days = $request->integer('days', 7);
        $series = $this->buildPerformanceTrendSeries(Auth::id(), $days);

        return response()->json([
            'status' => 'success',
            'days' => $days,
            'series' => $series,
        ]);
    }

    /**
     * Display a specific interview result.
     */
    public function show(InterviewResult $result)
    {
        $this->authorizeResultOwner($result);

        $result->load([
            'interviewField',
            'interview.interviewer',
            'user',
            'answers.interviewSession.question',
        ]);

        $answers = $result->answers->sortBy('created_at');
        $metrics = $this->buildResultMetrics($result, $answers);

        return view('results.show', compact('result', 'answers', 'metrics'));
    }

    /**
     * Return structured details for a result.
     */
    public function getDetails(InterviewResult $result)
    {
        $this->authorizeResultOwner($result);

        $result->load(['interviewField', 'interview']);
        $answers = $result->answers()->get();
        $metrics = $this->buildResultMetrics($result, $answers);

        return response()->json([
            'status' => 'success',
            'result' => $result->only([
                'id',
                'interview_id',
                'interview_field_id',
                'score_percentage',
                'total_questions',
                'correct_answers',
                'incorrect_answers',
                'timeout_answers',
                'total_time_seconds',
                'average_response_time',
                'duration_minutes',
                'status',
                'overall_rating',
                'interviewer_notes',
                'difficulty_breakdown',
                'skill_analysis',
                'started_at',
                'completed_at',
            ]),
            'metrics' => $metrics,
        ]);
    }

    /**
     * Return answer-level feedback and analytics.
     */
    public function getAnswers(InterviewResult $result)
    {
        $this->authorizeResultOwner($result);

        $answers = $result->answers()
            ->with(['interviewSession.question'])
            ->orderByDesc('feedback_given_at')
            ->orderBy('created_at')
            ->get()
            ->map(function (Answer $answer) {
                $question = optional($answer->interviewSession)->question;

                return [
                    'id' => $answer->id,
                    'question' => $question?->question,
                    'difficulty' => $question?->difficulty_level,
                    'user_answer' => $answer->answer_text,
                    'is_correct' => $answer->is_correct,
                    'correct_answer' => $question?->correct_answer,
                    'explanation' => $question?->explanation,
                    'time_taken_seconds' => $answer->time_taken_seconds,
                    'confidence_level' => $answer->confidence_level,
                    'difficulty_rating' => $answer->difficulty_rating,
                    'notes' => $answer->notes,
                    'interviewer_feedback' => $answer->interviewer_feedback,
                    'interviewer_rating' => $answer->interviewer_rating,
                    'feedback_given_at' => optional($answer->feedback_given_at)?->toIso8601String(),
                    'answered_at' => optional($answer->answered_at)?->toIso8601String(),
                ];
            });

        return response()->json([
            'status' => 'success',
            'answers' => $answers,
        ]);
    }

    /**
     * Export interview results.
     */
    public function exportResults(Request $request)
    {
        $user = Auth::user();
        
        // Get results based on filters
        $query = InterviewResult::where('user_id', $user->id)
            ->where('status', 'completed')
            ->with(['interviewField', 'interview']);

        if ($request->filled('field')) {
            $query->where('interview_field_id', $request->field);
        }

        if ($request->filled('date_from')) {
            $query->where('completed_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->where('completed_at', '<=', $request->date_to);
        }

        $results = $query->orderBy('completed_at', 'desc')->get();

        return $this->generateCsv($results, $user);
    }

    /**
     * Authorize that the current user owns the result.
     */
    private function authorizeResultOwner(InterviewResult $result): void
    {
        if ($result->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }
    }

    /**
     * Build derived metrics for a result and its answers.
     */
    private function buildResultMetrics(InterviewResult $result, $answers): array
    {
        $answers = collect($answers);
        $answeredCount = $answers->count();
        $totalQuestions = $result->total_questions ?: $answeredCount;
        $correctAnswers = $result->correct_answers ?: $answers->where('is_correct', true)->count();
        $incorrectAnswers = $result->incorrect_answers ?: $answers->where('is_correct', false)->count();
        $timeoutAnswers = $result->timeout_answers ?: max($totalQuestions - $answeredCount, 0);

        $averageConfidence = $answers->avg('confidence_level');
        $averageDifficultyRating = $answers->avg('difficulty_rating');
        $averageAnswerTime = $answers->avg('time_taken_seconds');
        $lastFeedbackAt = $answers->max('feedback_given_at');

        return [
            'answer_count' => $answeredCount,
            'total_questions' => $totalQuestions,
            'correct_answers' => $correctAnswers,
            'incorrect_answers' => $incorrectAnswers,
            'timeout_answers' => $timeoutAnswers,
            'accuracy_percentage' => $totalQuestions > 0 ? round(($correctAnswers / $totalQuestions) * 100, 2) : null,
            'average_confidence' => $averageConfidence ? round($averageConfidence, 2) : null,
            'average_difficulty_rating' => $averageDifficultyRating ? round($averageDifficultyRating, 2) : null,
            'average_answer_time' => $averageAnswerTime ? round($averageAnswerTime, 2) : null,
            'score_percentage' => $result->score_percentage,
            'total_time_seconds' => $result->total_time_seconds,
            'overall_rating' => $result->overall_rating,
            'interviewer_notes' => $result->interviewer_notes,
            'difficulty_breakdown' => $result->difficulty_breakdown,
            'skill_analysis' => $result->skill_analysis,
            'last_feedback_at' => $lastFeedbackAt ? $lastFeedbackAt->toIso8601String() : null,
        ];
    }

    /**
     * Build performance trends for the given time window.
     */
    private function buildPerformanceTrendSeries(int $userId, int $days = 7)
    {
        $days = max(1, min($days, 180));
        $series = [];

        for ($i = $days - 1; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $dayResults = InterviewResult::where('user_id', $userId)
                ->where('status', 'completed')
                ->whereDate('completed_at', $date)
                ->get();

            $series[] = [
                'date' => $date->format('Y-m-d'),
                'label' => $date->format('M d'),
                'interviews' => $dayResults->count(),
                'average_score' => round($dayResults->avg('score_percentage') ?? 0, 2),
            ];
        }

        return $series;
    }

    /**
     * Get skill analysis for the user.
     */
    private function getSkillAnalysis($userId)
    {
        $results = InterviewResult::where('user_id', $userId)
            ->where('status', 'completed')
            ->with('interviewField')
            ->get();

        $skillAnalysis = [];
        foreach ($results as $result) {
            $fieldName = $result->interviewField->name;
            if (!isset($skillAnalysis[$fieldName])) {
                $skillAnalysis[$fieldName] = [
                    'total_interviews' => 0,
                    'total_score' => 0,
                    'best_score' => 0,
                ];
            }

            $skillAnalysis[$fieldName]['total_interviews']++;
            $skillAnalysis[$fieldName]['total_score'] += $result->score_percentage;
            $skillAnalysis[$fieldName]['best_score'] = max(
                $skillAnalysis[$fieldName]['best_score'],
                $result->score_percentage
            );
        }

        // Calculate averages
        foreach ($skillAnalysis as $field => &$data) {
            $data['average_score'] = round($data['total_score'] / $data['total_interviews'], 2);
        }

        return $skillAnalysis;
    }

    /**
     * Get performance over time.
     */
    private function getPerformanceOverTime($userId, $period = 'monthly')
    {
        $startDate = match($period) {
            'weekly' => Carbon::now()->subWeeks(4),
            'monthly' => Carbon::now()->subMonths(6),
            'yearly' => Carbon::now()->subYear(),
            default => Carbon::now()->subMonths(6)
        };

        $results = InterviewResult::where('user_id', $userId)
            ->where('status', 'completed')
            ->where('completed_at', '>=', $startDate)
            ->orderBy('completed_at')
            ->get();

        return $results->groupBy(function ($result) use ($period) {
            return match($period) {
                'weekly' => $result->completed_at->format('Y-W'),
                'monthly' => $result->completed_at->format('Y-m'),
                'yearly' => $result->completed_at->format('Y'),
                default => $result->completed_at->format('Y-m')
            };
        })->map(function ($group) {
            return [
                'interviews' => $group->count(),
                'average_score' => round($group->avg('score_percentage'), 2),
                'best_score' => $group->max('score_percentage'),
            ];
        });
    }

    /**
     * Get skill breakdown.
     */
    private function getSkillBreakdown($userId)
    {
        return InterviewResult::where('user_id', $userId)
            ->where('status', 'completed')
            ->with('interviewField')
            ->get()
            ->groupBy('interview_field_id')
            ->map(function ($results) {
                $field = $results->first()->interviewField;
                return [
                    'field_name' => $field->name,
                    'total_interviews' => $results->count(),
                    'average_score' => round($results->avg('score_percentage'), 2),
                    'improvement_trend' => $this->calculateImprovementTrend($results),
                ];
            });
    }

    /**
     * Get comparative data.
     */
    private function getComparativeData($userId)
    {
        $userAverage = InterviewResult::where('user_id', $userId)
            ->where('status', 'completed')
            ->avg('score_percentage') ?? 0;

        $overallAverage = InterviewResult::where('status', 'completed')
            ->avg('score_percentage') ?? 0;

        return [
            'user_average' => round($userAverage, 2),
            'overall_average' => round($overallAverage, 2),
            'percentile' => $this->calculatePercentile($userId, $userAverage),
        ];
    }

    /**
     * Calculate improvement trend.
     */
    private function calculateImprovementTrend($results)
    {
        if ($results->count() < 2) return 0;

        $sorted = $results->sortBy('completed_at');
        $firstHalf = $sorted->take(ceil($sorted->count() / 2));
        $secondHalf = $sorted->skip(floor($sorted->count() / 2));

        $firstAverage = $firstHalf->avg('score_percentage');
        $secondAverage = $secondHalf->avg('score_percentage');

        return round($secondAverage - $firstAverage, 2);
    }

    /**
     * Calculate user percentile.
     */
    private function calculatePercentile($userId, $userScore)
    {
        $totalUsers = InterviewResult::where('status', 'completed')
            ->distinct('user_id')
            ->count();

        $betterUsers = InterviewResult::where('status', 'completed')
            ->where('user_id', '!=', $userId)
            ->groupBy('user_id')
            ->havingRaw('AVG(score_percentage) > ?', [$userScore])
            ->count();

        return round((($totalUsers - $betterUsers) / $totalUsers) * 100, 1);
    }

    /**
     * Generate a spreadsheet-friendly CSV export.
     */
    private function generateCsv($results, $user)
    {
        $filename = 'laurin-results-' . now()->format('Y-m-d-His') . '.csv';

        return response()->streamDownload(function () use ($results, $user) {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, [
                'Candidate',
                'Field',
                'Completed At',
                'Score %',
                'Total Questions',
                'Correct',
                'Incorrect',
                'Timeouts',
                'Duration Minutes',
                'Average Response Seconds',
                'Overall Rating',
                'Interviewer Notes',
            ]);

            foreach ($results as $result) {
                fputcsv($handle, [
                    $user->name,
                    $result->interviewField->name ?? '',
                    optional($result->completed_at)->format('Y-m-d H:i:s'),
                    $result->score_percentage,
                    $result->total_questions,
                    $result->correct_answers,
                    $result->incorrect_answers,
                    $result->timeout_answers,
                    $result->duration_minutes,
                    $result->average_response_time,
                    $result->overall_rating,
                    $result->interviewer_notes,
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
