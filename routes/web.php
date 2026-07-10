<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\InterviewController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\VideoCallController;
use App\Http\Controllers\InterviewInvitationController;
use App\Http\Controllers\InterviewSessionController;
use App\Http\Controllers\MatchmakingController;
use App\Http\Controllers\InterviewFeedbackController;
use App\Http\Controllers\ResultsController;
use App\Http\Controllers\PublicRoomChatController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }

    return view('welcome', [
        'landingStats' => [
            'fields' => Schema::hasTable('interview_fields') ? \App\Models\InterviewField::where('is_active', true)->count() : 0,
            'questions' => Schema::hasTable('questions') ? \App\Models\Question::count() : 0,
            'rooms' => Schema::hasTable('public_interview_rooms') ? \App\Models\PublicInterviewRoom::whereIn('status', ['waiting', 'active'])->count() : 0,
        ],
    ]);
});

// Chat routes
Route::post('/interviews/{interview}/chat/send', [App\Http\Controllers\ChatController::class, 'sendMessage'])->middleware('auth')->name('chat.send');
Route::get('/interviews/{interview}/chat/messages', [App\Http\Controllers\ChatController::class, 'getMessages'])->middleware('auth')->name('chat.messages');
Route::delete('/interviews/{interview}/chat/clear', [App\Http\Controllers\ChatController::class, 'clearMessages'])->middleware('auth')->name('chat.clear');




Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Matchmaking routes
    Route::prefix('matchmaking')->group(function () {
        Route::get('/form', [MatchmakingController::class, 'showForm'])->name('matchmaking.form');
        Route::post('/join', [MatchmakingController::class, 'join'])->name('matchmaking.join');
        Route::get('/status', [MatchmakingController::class, 'status'])->name('matchmaking.status');
        Route::delete('/leave', [MatchmakingController::class, 'leave'])->name('matchmaking.leave');
        Route::get('/waiting-room', [MatchmakingController::class, 'waitingRoom'])->name('matchmaking.waiting-room');
    });

    // Feedback routes
    Route::prefix('feedback')->group(function () {
        Route::post('/answer/{answer}', [InterviewFeedbackController::class, 'submitAnswerFeedback'])->name('feedback.answer');
        Route::post('/interview/{interview}', [InterviewFeedbackController::class, 'submitOverallFeedback'])->name('feedback.interview');
        Route::get('/interview/{interview}', [InterviewFeedbackController::class, 'getFeedback'])->name('feedback.show');
    });

    // Results routes
    Route::prefix('results')->group(function () {
        Route::get('/', [ResultsController::class, 'dashboard'])->name('results.dashboard');
        Route::get('/history', [ResultsController::class, 'history'])->name('results.history');
        Route::get('/analytics', [ResultsController::class, 'analytics'])->name('results.analytics');
        Route::get('/performance-trends', [ResultsController::class, 'getPerformanceTrends'])->name('results.performance-trends');
        Route::get('/export', [ResultsController::class, 'exportResults'])->name('results.export');
        Route::get('/{result}/details', [ResultsController::class, 'getDetails'])->name('results.details');
        Route::get('/{result}/answers', [ResultsController::class, 'getAnswers'])->name('results.answers');
        Route::get('/{result}', [ResultsController::class, 'show'])->name('results.show');
    });
    
    
    // Interview routes
    Route::resource('interviews', InterviewController::class)->except(['edit', 'update']);
    Route::view('/video-call-lab', 'interviews.video-call-simulation')->name('interviews.video-call-lab');
    Route::post('/interviews/{interview}/start', [InterviewController::class, 'start'])->name('interviews.start');
    Route::post('/interviews/{interview}/complete', [InterviewController::class, 'complete'])->name('interviews.complete');
    Route::get('/interviews/{interview}/session', [InterviewSessionController::class, 'show'])->name('interviews.session');
    
    // Question bank routes
    Route::resource('questions', QuestionController::class);
    
    // Video call routes
    Route::get('/interviews/{interview}/video-call', [VideoCallController::class, 'join'])->name('interviews.video-call');
    Route::post('/interviews/{interview}/signal', [VideoCallController::class, 'signal'])->name('interviews.signal');
    Route::get('/interviews/{interview}/participants', [VideoCallController::class, 'getParticipants'])->name('interviews.participants');
    Route::get('/interviews/{interview}/questions', [InterviewController::class, 'getQuestions'])->name('interviews.questions');
    
    // Public interview room routes
    Route::get('/public-rooms', [App\Http\Controllers\PublicInterviewRoomController::class, 'index'])->name('public-rooms.index');
    Route::get('/public-rooms/create', [App\Http\Controllers\PublicInterviewRoomController::class, 'create'])->name('public-rooms.create');
    Route::post('/public-rooms', [App\Http\Controllers\PublicInterviewRoomController::class, 'store'])->name('public-rooms.store');
    Route::get('/public-rooms/{room}', [App\Http\Controllers\PublicInterviewRoomController::class, 'show'])->name('public-rooms.show');
    
    Route::post('/public-rooms/join', [App\Http\Controllers\PublicInterviewRoomController::class, 'joinByCode'])->name('public-rooms.join');
    Route::post('/public-rooms/{room}/start', [App\Http\Controllers\PublicInterviewRoomController::class, 'start'])->name('public-rooms.start');
    Route::get('/public-rooms/{room}/video-call', [App\Http\Controllers\PublicInterviewRoomController::class, 'videoCall'])->name('public-rooms.video-call');
    Route::post('/public-rooms/{room}/leave', [App\Http\Controllers\PublicInterviewRoomController::class, 'leave'])->name('public-rooms.leave');
    Route::post('/public-rooms/{room}/end', [App\Http\Controllers\PublicInterviewRoomController::class, 'end'])->name('public-rooms.end');
    Route::get('/public-rooms/{room}/questions', [App\Http\Controllers\PublicInterviewRoomController::class, 'getQuestions'])->name('public-rooms.questions');
    Route::post('/public-rooms/{room}/switch-roles', [App\Http\Controllers\PublicInterviewRoomController::class, 'switchRoles'])->name('public-rooms.switch-roles');
    Route::post('/public-rooms/{room}/complete-round', [App\Http\Controllers\PublicInterviewRoomController::class, 'completeRound'])->name('public-rooms.complete-round');
    Route::get('/public-rooms/{room}/round-results', [App\Http\Controllers\PublicInterviewRoomController::class, 'getRoundResults'])->name('public-rooms.round-results');
    Route::get('/public-rooms/{room}/current-round', [App\Http\Controllers\PublicInterviewRoomController::class, 'getCurrentRound'])->name('public-rooms.current-round');
    Route::get('/public-rooms/{room}/snapshot', [App\Http\Controllers\PublicInterviewRoomController::class, 'snapshot'])->name('public-rooms.snapshot');
    Route::get('/public-rooms/{room}/chat/messages', [App\Http\Controllers\PublicRoomChatController::class, 'index'])->name('public-rooms.chat.messages');
    Route::post('/public-rooms/{room}/chat/send', [App\Http\Controllers\PublicRoomChatController::class, 'store'])->name('public-rooms.chat.send');
});

// Interview invitation routes (public - no auth required)
Route::get('/invitations/{token}', [InterviewInvitationController::class, 'show'])->name('invitations.show');
Route::post('/invitations/{token}/accept', [InterviewInvitationController::class, 'accept'])->name('invitations.accept');
Route::post('/invitations/{token}/decline', [InterviewInvitationController::class, 'decline'])->name('invitations.decline');

require __DIR__.'/auth.php';
