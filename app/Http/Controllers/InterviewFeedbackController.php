<?php

namespace App\Http\Controllers;

use App\Models\Answer;
use App\Models\Interview;
use App\Models\InterviewResult;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InterviewFeedbackController extends Controller
{
    /**
     * Submit feedback for a specific answer.
     */
    public function submitAnswerFeedback(Request $request, Answer $answer)
    {
        $request->validate([
            'feedback' => 'nullable|string|max:2000',
            'rating' => 'nullable|integer|min:1|max:5',
        ]);

        $answer->loadMissing('interviewSession.interview');
        $interview = optional($answer->interviewSession)->interview;

        if (!$interview) {
            abort(404, 'Interview not found for this answer.');
        }

        $this->authorizeInterviewer($interview);

        return DB::transaction(function () use ($answer, $request, $interview) {
            $interviewResult = $this->getOrCreateInterviewResult($interview);

            $answer->update([
                'interviewer_feedback' => $request->input('feedback'),
                'interviewer_rating' => $request->input('rating'),
                'feedback_given_at' => now(),
                'interview_result_id' => $interviewResult->id,
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Feedback saved successfully.',
                'answer' => $answer->fresh(),
            ]);
        });
    }

    /**
     * Submit overall interview feedback.
     */
    public function submitOverallFeedback(Request $request, Interview $interview)
    {
        $request->validate([
            'overall_rating' => 'nullable|integer|min:1|max:5',
            'interviewer_notes' => 'nullable|string|max:5000',
            'status' => 'nullable|in:in_progress,completed,abandoned',
        ]);

        $this->authorizeInterviewer($interview);

        return DB::transaction(function () use ($request, $interview) {
            $interviewResult = $this->getOrCreateInterviewResult($interview);

            $interviewResult->fill([
                'overall_rating' => $request->input('overall_rating', $interviewResult->overall_rating),
                'interviewer_notes' => $request->input('interviewer_notes', $interviewResult->interviewer_notes),
                'status' => $request->input('status', $interviewResult->status),
                'completed_at' => $request->input('status') === 'completed' ? now() : $interviewResult->completed_at,
            ]);

            if (!$interviewResult->started_at) {
                $interviewResult->started_at = $interview->started_at ?? now();
            }

            $interviewResult->save();

            return response()->json([
                'status' => 'success',
                'message' => 'Overall feedback saved successfully.',
                'result' => $interviewResult->fresh('answers'),
            ]);
        });
    }

    /**
     * Retrieve feedback for an interview.
     */
    public function getFeedback(Interview $interview)
    {
        $this->authorizeParticipant($interview);

        $interviewResult = InterviewResult::with(['answers' => function ($query) {
            $query->orderBy('feedback_given_at', 'desc');
        }])
            ->where('interview_id', $interview->id)
            ->where('user_id', $interview->interviewee_id)
            ->first();

        return response()->json([
            'status' => 'success',
            'result' => $interviewResult,
            'answers' => optional($interviewResult)->answers,
        ]);
    }

    /**
     * Ensure current user is the interviewer.
     */
    private function authorizeInterviewer(Interview $interview): void
    {
        if ($interview->interviewer_id !== Auth::id()) {
            abort(403, 'Only the interviewer can perform this action.');
        }
    }

    /**
     * Ensure current user is part of the interview.
     */
    private function authorizeParticipant(Interview $interview): void
    {
        if (!in_array(Auth::id(), [$interview->interviewer_id, $interview->interviewee_id])) {
            abort(403, 'You are not authorized to view this feedback.');
        }
    }

    /**
     * Retrieve or create the interview result linked to the interviewee.
     */
    private function getOrCreateInterviewResult(Interview $interview): InterviewResult
    {
        return InterviewResult::firstOrCreate(
            [
                'interview_id' => $interview->id,
                'user_id' => $interview->interviewee_id,
            ],
            [
                'interview_field_id' => $interview->interview_field_id,
                'status' => 'in_progress',
                'started_at' => $interview->started_at ?? now(),
            ]
        );
    }
}
