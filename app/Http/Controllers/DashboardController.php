<?php

namespace App\Http\Controllers;

use App\Models\Interview;
use App\Models\InterviewResult;
use App\Models\Answer;
use App\Models\PublicInterviewRoom;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Total interviews (as interviewer or interviewee)
        $totalInterviews = Interview::where(function($query) use ($user) {
            $query->where('interviewer_id', $user->id)
                  ->orWhere('interviewee_id', $user->id);
        })->count();
        
        // Interviews this week
        $interviewsThisWeek = Interview::where(function($query) use ($user) {
            $query->where('interviewer_id', $user->id)
                  ->orWhere('interviewee_id', $user->id);
        })->where('created_at', '>=', Carbon::now()->startOfWeek())->count();
        
        // Interviews last week (for comparison)
        $interviewsLastWeek = Interview::where(function($query) use ($user) {
            $query->where('interviewer_id', $user->id)
                  ->orWhere('interviewee_id', $user->id);
        })->whereBetween('created_at', [
            Carbon::now()->subWeek()->startOfWeek(),
            Carbon::now()->subWeek()->endOfWeek()
        ])->count();
        
        $interviewsChange = $interviewsLastWeek > 0 
            ? round((($interviewsThisWeek - $interviewsLastWeek) / $interviewsLastWeek) * 100)
            : ($interviewsThisWeek > 0 ? 100 : 0);
        
        // Success rate (average score from completed interview results)
        $userResults = InterviewResult::where('user_id', $user->id)
            ->whereNotNull('score_percentage')
            ->get();
        
        $successRate = $userResults->count() > 0
            ? round($userResults->avg('score_percentage'), 1)
            : 0;
        
        // Success rate this month vs last month
        $resultsThisMonth = InterviewResult::where('user_id', $user->id)
            ->whereNotNull('score_percentage')
            ->where('completed_at', '>=', Carbon::now()->startOfMonth())
            ->get();
        
        $resultsLastMonth = InterviewResult::where('user_id', $user->id)
            ->whereNotNull('score_percentage')
            ->whereBetween('completed_at', [
                Carbon::now()->subMonth()->startOfMonth(),
                Carbon::now()->subMonth()->endOfMonth()
            ])
            ->get();
        
        $avgThisMonth = $resultsThisMonth->count() > 0 
            ? round($resultsThisMonth->avg('score_percentage'), 1)
            : 0;
        
        $avgLastMonth = $resultsLastMonth->count() > 0 
            ? round($resultsLastMonth->avg('score_percentage'), 1)
            : 0;
        
        $successRateChange = $avgLastMonth > 0
            ? round($avgThisMonth - $avgLastMonth, 1)
            : ($avgThisMonth > 0 ? $avgThisMonth : 0);
        
        // Total questions answered
        $totalQuestionsAnswered = Answer::where('user_id', $user->id)->count();
        
        // Questions answered today
        $questionsToday = Answer::where('user_id', $user->id)
            ->whereDate('created_at', Carbon::today())
            ->count();
        
        // Questions answered yesterday (for comparison)
        $questionsYesterday = Answer::where('user_id', $user->id)
            ->whereDate('created_at', Carbon::yesterday())
            ->count();
        
        $questionsChange = $questionsYesterday > 0
            ? round((($questionsToday - $questionsYesterday) / $questionsYesterday) * 100)
            : ($questionsToday > 0 ? 100 : 0);
        
        // Recent interviews (last 5)
        $recentInterviews = Interview::where(function($query) use ($user) {
            $query->where('interviewer_id', $user->id)
                  ->orWhere('interviewee_id', $user->id);
        })
        ->with(['interviewField', 'interviewer', 'interviewee'])
        ->orderBy('created_at', 'desc')
        ->limit(5)
        ->get();
        
        // Recent results (last 5)
        $recentResults = InterviewResult::where('user_id', $user->id)
            ->with(['interview', 'interviewField'])
            ->orderBy('completed_at', 'desc')
            ->limit(5)
            ->get();

        $latestResult = $recentResults->first();
        $bestResult = $userResults->sortByDesc('score_percentage')->first();
        $nextMove = [
            'label' => 'Recommended next move',
            'title' => 'Create a timed interview and review the result history after completion.',
            'detail' => 'Build a score baseline, then compare field momentum after each session.',
            'href' => route('interviews.create'),
            'cta' => 'Start practice',
        ];

        if ($latestResult) {
            $latestField = $latestResult->interviewField->name ?? 'your latest field';
            $nextMove = [
                'label' => 'Next best rep',
                'title' => 'Run one more ' . $latestField . ' session while the feedback is fresh.',
                'detail' => 'Latest score: ' . number_format((float) $latestResult->score_percentage, 1) . '%. Keep the streak visible.',
                'href' => route('interviews.create'),
                'cta' => 'Create session',
            ];
        }

        if ($bestResult && (float) $bestResult->score_percentage >= 90) {
            $bestField = $bestResult->interviewField->name ?? 'top field';
            $nextMove = [
                'label' => 'Momentum unlocked',
                'title' => 'Turn that ' . number_format((float) $bestResult->score_percentage, 1) . '% ' . $bestField . ' result into a public-room rep.',
                'detail' => 'High scores make great live practice anchors. Invite a candidate and switch roles.',
                'href' => route('public-rooms.index'),
                'cta' => 'Find a room',
            ];
        }
        
        // Combine and sort recent activity
        $recentActivity = collect()
            ->merge($recentInterviews->map(function($interview) {
                return [
                    'type' => 'interview',
                    'id' => $interview->id,
                    'title' => $interview->interviewField->name ?? 'Interview',
                    'status' => $interview->status,
                    'other_user' => $interview->interviewer_id === Auth::id() 
                        ? $interview->interviewee 
                        : $interview->interviewer,
                    'role' => $interview->interviewer_id === Auth::id() ? 'Interviewer' : 'Interviewee',
                    'date' => $interview->created_at ?? now(),
                    'url' => route('interviews.show', $interview),
                ];
            }))
            ->merge($recentResults->map(function($result) {
                return [
                    'type' => 'result',
                    'id' => $result->id,
                    'title' => ($result->interviewField->name ?? 'Interview') . ' - Result',
                    'score' => $result->score_percentage ?? 0,
                    'status' => $result->status ?? 'pending',
                    'date' => $result->completed_at ?? $result->created_at ?? now(),
                    'url' => route('results.show', $result),
                ];
            }))
            ->sortByDesc(function($item) {
                return $item['date'] instanceof \Carbon\Carbon 
                    ? $item['date']->timestamp 
                    : strtotime($item['date']);
            })
            ->take(5)
            ->values();
        
        return view('dashboard', compact(
            'totalInterviews',
            'interviewsThisWeek',
            'interviewsChange',
            'successRate',
            'successRateChange',
            'totalQuestionsAnswered',
            'questionsToday',
            'questionsChange',
            'recentActivity',
            'nextMove'
        ));
    }
}

