<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\InterviewField;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuestionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Question::with('interviewField');

        // Filter by interview field
        if ($request->filled('field')) {
            $query->where('interview_field_id', $request->field);
        }

        // Filter by difficulty level
        if ($request->filled('difficulty')) {
            $query->where('difficulty_level', $request->difficulty);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        // Search by question text
        if ($request->filled('search')) {
            $query->where('question', 'like', '%' . $request->search . '%');
        }

        $questions = $query->orderBy('created_at', 'desc')->paginate(15);
        $interviewFields = InterviewField::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $questionStats = [
            'total' => Question::count(),
            'active' => Question::where('is_active', true)->count(),
            'fields' => $interviewFields->count(),
            'advanced' => Question::where('difficulty_level', 'advanced')->count(),
        ];
        
        $difficultyLevels = ['beginner', 'intermediate', 'advanced'];

        return view('questions.index', compact('questions', 'interviewFields', 'difficultyLevels', 'questionStats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $interviewFields = InterviewField::where('is_active', true)->get();
        $difficultyLevels = ['beginner', 'intermediate', 'advanced'];
        
        return view('questions.create', compact('interviewFields', 'difficultyLevels'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'interview_field_id' => 'required|exists:interview_fields,id',
            'question' => 'required|string|max:1000',
            'options' => 'required|array|min:2',
            'options.*' => 'required|string|max:500',
            'correct_answer' => 'required|string|max:500',
            'explanation' => 'nullable|string|max:2000',
            'difficulty_level' => 'required|in:beginner,intermediate,advanced',
            'time_limit_seconds' => 'required|integer|min:30|max:600',
            'is_active' => 'boolean',
        ]);

        // Validate that correct_answer exists in options
        if (!in_array($request->correct_answer, $request->options)) {
            return redirect()->back()
                ->withErrors(['correct_answer' => 'The correct answer must be one of the provided options.'])
                ->withInput();
        }

        Question::create([
            'interview_field_id' => $request->interview_field_id,
            'question' => $request->question,
            'options' => $request->options,
            'correct_answer' => $request->correct_answer,
            'explanation' => $request->explanation,
            'difficulty_level' => $request->difficulty_level,
            'time_limit_seconds' => $request->time_limit_seconds,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('questions.index')
            ->with('success', 'Question created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Question $question)
    {
        $question->load('interviewField');
        return view('questions.show', compact('question'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Question $question)
    {
        $interviewFields = InterviewField::where('is_active', true)->get();
        $difficultyLevels = ['beginner', 'intermediate', 'advanced'];
        
        return view('questions.edit', compact('question', 'interviewFields', 'difficultyLevels'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Question $question)
    {
        $request->validate([
            'interview_field_id' => 'required|exists:interview_fields,id',
            'question' => 'required|string|max:1000',
            'options' => 'required|array|min:2',
            'options.*' => 'required|string|max:500',
            'correct_answer' => 'required|string|max:500',
            'explanation' => 'nullable|string|max:2000',
            'difficulty_level' => 'required|in:beginner,intermediate,advanced',
            'time_limit_seconds' => 'required|integer|min:30|max:600',
            'is_active' => 'boolean',
        ]);

        // Validate that correct_answer exists in options
        if (!in_array($request->correct_answer, $request->options)) {
            return redirect()->back()
                ->withErrors(['correct_answer' => 'The correct answer must be one of the provided options.'])
                ->withInput();
        }

        $question->update([
            'interview_field_id' => $request->interview_field_id,
            'question' => $request->question,
            'options' => $request->options,
            'correct_answer' => $request->correct_answer,
            'explanation' => $request->explanation,
            'difficulty_level' => $request->difficulty_level,
            'time_limit_seconds' => $request->time_limit_seconds,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('questions.index')
            ->with('success', 'Question updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Question $question)
    {
        // Check if question is used in any interviews
        if ($question->interviewSessions()->exists()) {
            return redirect()->back()
                ->with('error', 'Cannot delete question that has been used in interviews.');
        }

        $question->delete();
        
        return redirect()->route('questions.index')
            ->with('success', 'Question deleted successfully!');
    }

    /**
     * Toggle question active status.
     */
    public function toggleStatus(Question $question)
    {
        $question->update(['is_active' => !$question->is_active]);
        
        $status = $question->is_active ? 'activated' : 'deactivated';
        return redirect()->back()
            ->with('success', "Question {$status} successfully!");
    }

    /**
     * Bulk actions for questions.
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:activate,deactivate,delete',
            'question_ids' => 'required|array|min:1',
            'question_ids.*' => 'exists:questions,id',
        ]);

        $questions = Question::whereIn('id', $request->question_ids);

        switch ($request->action) {
            case 'activate':
                $questions->update(['is_active' => true]);
                $message = 'Selected questions activated successfully!';
                break;
            case 'deactivate':
                $questions->update(['is_active' => false]);
                $message = 'Selected questions deactivated successfully!';
                break;
            case 'delete':
                // Check if any questions are used in interviews
                $usedQuestions = $questions->whereHas('interviewSessions')->count();
                if ($usedQuestions > 0) {
                    return redirect()->back()
                        ->with('error', "Cannot delete {$usedQuestions} question(s) that have been used in interviews.");
                }
                $questions->delete();
                $message = 'Selected questions deleted successfully!';
                break;
        }

        return redirect()->back()->with('success', $message);
    }
}
