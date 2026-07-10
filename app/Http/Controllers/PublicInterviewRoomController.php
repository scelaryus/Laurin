<?php

namespace App\Http\Controllers;

use App\Models\PublicInterviewRoom;
use App\Models\PublicRoomParticipant;
use App\Models\InterviewField;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Events\PublicRoomParticipantsUpdated;
use Illuminate\Support\Facades\Log;

class PublicInterviewRoomController extends Controller
{
    /**
     * Display a listing of public rooms.
     */
    public function index()
    {
        $rooms = PublicInterviewRoom::with(['creator', 'interviewField', 'participants'])
            ->whereIn('status', ['waiting', 'active'])
            ->where('is_public', true)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $interviewFields = InterviewField::where('is_active', true)->get();

        return view('public-rooms.index', compact('rooms', 'interviewFields'));
    }

    /**
     * Show the form for creating a new room.
     */
    public function create()
    {
        $interviewFields = InterviewField::where('is_active', true)->get();
        return view('public-rooms.create', compact('interviewFields'));
    }

    /**
     * Store a newly created room.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'interview_field_id' => 'required|exists:interview_fields,id',
            'max_participants' => 'integer|min:2|max:10'
        ]);

        $room = PublicInterviewRoom::create([
            'room_code' => PublicInterviewRoom::generateRoomCode(),
            'name' => $request->name,
            'description' => $request->description,
            'created_by' => Auth::id(),
            'interview_field_id' => $request->interview_field_id,
            'max_participants' => $request->max_participants ?? 2,
            'current_participants' => 0,
            'is_public' => true,
            'status' => 'waiting',
            'current_round' => 1,
            'total_rounds' => 2,
            'allow_role_switching' => true,
        ]);

        // Add creator as first participant (interviewer)
        PublicRoomParticipant::create([
            'room_id' => $room->id,
            'user_id' => Auth::id(),
            'role' => 'interviewer',
            'status' => 'active',
            'joined_at' => now()
        ]);

        $room->increment('current_participants');

        return redirect()->route('public-rooms.show', $room)
            ->with('success', 'Room created successfully! Share the room code: ' . $room->room_code);
    }

    /**
     * Display the specified room.
     */
    public function show(PublicInterviewRoom $room)
    {
        // Check if room exists (route model binding should handle this, but let's be safe)
        if (!$room) {
            abort(404, 'Room not found');
        }
        
        // Force reload the relationships to ensure they're loaded
        $room = PublicInterviewRoom::with(['creator', 'interviewField', 'participants.user'])->find($room->id);
        
        // Check if room still exists after reload
        if (!$room) {
            abort(404, 'Room not found');
        }
        
        $isParticipant = $room->hasParticipant(Auth::id());
        $userRole = $room->getUserRole(Auth::id());
        $activeParticipantsCount = $room->activeParticipants()->count();

        return view('public-rooms.show', compact('room', 'isParticipant', 'userRole', 'activeParticipantsCount'));
    }

    /**
     * Join a room by room code.
     */
    public function joinByCode(Request $request)
    {
        $request->validate([
            'room_code' => 'required|string|size:6'
        ]);

        $room = PublicInterviewRoom::where('room_code', strtoupper($request->room_code))
            ->where('status', 'waiting')
            ->first();

        if (!$room) {
            return redirect()->back()->with('error', 'Room not found or no longer accepting participants.');
        }

        if ($room->isFull()) {
            return redirect()->back()->with('error', 'Room is full.');
        }

        $existingParticipant = $room->participants()->where('user_id', Auth::id())->first();

        if ($existingParticipant) {
            if ($existingParticipant->status === 'active') {
                return redirect()->route('public-rooms.show', $room)
                    ->with('info', 'You are already in this room.');
            }

            $existingParticipant->join();
            $room->increment('current_participants');

            broadcast(new PublicRoomParticipantsUpdated($room->fresh()))->toOthers();

            return redirect()->route('public-rooms.show', $room)
                ->with('success', 'Welcome back! You have rejoined the room.');
        }

        // Add user as participant (interviewee)
        PublicRoomParticipant::create([
            'room_id' => $room->id,
            'user_id' => Auth::id(),
            'role' => 'interviewee',
            'status' => 'active',
            'joined_at' => now()
        ]);

        $room->increment('current_participants');
        broadcast(new PublicRoomParticipantsUpdated($room->fresh()))->toOthers();

        return redirect()->route('public-rooms.show', $room)
            ->with('success', 'Successfully joined the room!');
    }

    /**
     * Start the interview session.
     */
    public function start(PublicInterviewRoom $room)
    {
        if (!$room) {
            return redirect()->back()->with('error', 'Room not found.');
        }
        
        // Only the creator can start the room
        if ($room->created_by !== Auth::id()) {
            return redirect()->back()->with('error', 'Only the room creator can start the interview.');
        }

        if ($room->current_participants < 2) {
            return redirect()->back()->with('error', 'Need at least 2 participants to start the interview.');
        }

        $room->start();

        broadcast(new PublicRoomParticipantsUpdated($room->fresh()))->toOthers();

        return redirect()->route('public-rooms.video-call', $room)
            ->with('success', 'Interview started!');
    }

    /**
     * Join the video call.
     */
    public function videoCall(PublicInterviewRoom $room)
    {
        if (!$room) {
            return redirect()->route('public-rooms.index')
                ->with('error', 'Room not found.');
        }
        
        if (!$room->hasParticipant(Auth::id())) {
            return redirect()->route('public-rooms.index')
                ->with('error', 'You are not a participant in this room.');
        }

        if ($room->status !== 'active') {
            return redirect()->route('public-rooms.show', $room)
                ->with('error', 'Interview has not started yet.');
        }

        return view('public-rooms.video-call', compact('room'));
    }

    /**
     * Leave the room.
     */
    public function leave(PublicInterviewRoom $room)
    {
        if (!$room) {
            return redirect()->route('public-rooms.index')
                ->with('error', 'Room not found.');
        }
        
        $participant = $room->participants()->where('user_id', Auth::id())->first();
        
        if ($participant) {
            $participant->leave();
            $room->decrement('current_participants');
            broadcast(new PublicRoomParticipantsUpdated($room->fresh()))->toOthers();
        }

        return redirect()->route('public-rooms.index')
            ->with('success', 'You have left the room.');
    }

    /**
     * End the room.
     */
    public function end(PublicInterviewRoom $room)
    {
        if (!$room) {
            return redirect()->route('public-rooms.index')
                ->with('error', 'Room not found.');
        }
        
        // Only the creator can end the room
        if ($room->created_by !== Auth::id()) {
            return redirect()->back()->with('error', 'Only the room creator can end the interview.');
        }

        $room->end();

        return redirect()->route('public-rooms.index')
            ->with('success', 'Interview ended.');
    }

    /**
     * Get questions for the room.
     */
    public function getQuestions(PublicInterviewRoom $room)
    {
        if (!$room) {
            abort(404, 'Room not found.');
        }
        
        if (!$room->hasParticipant(Auth::id())) {
            abort(403, 'You are not authorized to view questions for this room.');
        }

        $questions = \App\Models\Question::where('interview_field_id', $room->interview_field_id)
            ->where('is_active', true)
            ->inRandomOrder()
            ->limit(5)
            ->get()
            ->map(function ($question) {
                return [
                    'id' => $question->id,
                    'question' => $question->question,
                    'options' => $question->options,
                    'correct_answer' => (int) $question->correct_answer, // Ensure it's an integer
                    'difficulty_level' => $question->difficulty_level,
                    'time_limit_seconds' => $question->time_limit_seconds,
                    'explanation' => $question->explanation,
                ];
            });

        return response()->json($questions);
    }

    /**
     * Switch roles between participants.
     */
    public function switchRoles(Request $request, PublicInterviewRoom $room)
    {
        if (!$room) {
            return $this->respondWithSwitchRolesError($request, 'Room not found.', 404);
        }
        
        if (!$room->hasParticipant(Auth::id())) {
            return $this->respondWithSwitchRolesError($request, 'You are not a participant in this room.', 403);
        }

        if (!$room->allow_role_switching) {
            return $this->respondWithSwitchRolesError($request, 'Role switching is not allowed in this room.');
        }

        if ($room->status !== 'active') {
            return $this->respondWithSwitchRolesError($request, 'Roles can only be switched during an active interview.');
        }

        $currentUserRole = $room->getUserRole(Auth::id());
        if ($currentUserRole !== 'interviewer') {
            return $this->respondWithSwitchRolesError($request, 'Only the interviewer can switch roles.');
        }

        Log::info('Switch roles requested', [
            'room_id' => $room->id,
            'user_id' => Auth::id(),
            'current_round' => $room->current_round,
            'total_rounds' => $room->total_rounds,
            'status' => $room->status,
            'allow_role_switching' => $room->allow_role_switching,
            'expects_json' => $request->expectsJson(),
            'user_role' => $currentUserRole,
        ]);

        if ($room->current_round >= $room->total_rounds) {
            return $this->respondWithSwitchRolesError($request, 'All rounds have already been completed.');
        }

        if ($room->isAllRoundsCompleted()) {
            return $this->respondWithSwitchRolesError($request, 'All rounds have been completed.');
        }

        $room->switchRoles();

        $freshRoom = $room->fresh();

        broadcast(new PublicRoomParticipantsUpdated($freshRoom))->toOthers();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Roles switched! Round ' . $freshRoom->current_round . ' of ' . $freshRoom->total_rounds,
                'snapshot' => PublicRoomParticipantsUpdated::snapshotFor($freshRoom),
            ]);
        }

        return redirect()->route('public-rooms.show', $freshRoom)
            ->with('success', 'Roles switched! Round ' . $freshRoom->current_round . ' of ' . $freshRoom->total_rounds);
    }

    /**
     * Complete current round and save results.
     */
    public function completeRound(Request $request, PublicInterviewRoom $room)
    {
        if (!$room) {
            return redirect()->back()->with('error', 'Room not found.');
        }
        
        if (!$room->hasParticipant(Auth::id())) {
            return redirect()->back()->with('error', 'You are not a participant in this room.');
        }

        $request->validate([
            'results' => 'required|array',
            'results.*.user_id' => 'required|integer',
            'results.*.score' => 'required|integer',
            'results.*.total_questions' => 'required|integer',
            'results.*.answers' => 'required|array'
        ]);

        $room->saveRoundResults($request->results);

        if ($room->current_round >= $room->total_rounds) {
            $room->end();
            broadcast(new PublicRoomParticipantsUpdated($room->fresh()))->toOthers();

            return redirect()->route('public-rooms.show', $room)
                ->with('success', 'All rounds completed! Interview finished.');
        }

        if ($room->isAllRoundsCompleted()) {
            $room->end();
            broadcast(new PublicRoomParticipantsUpdated($room->fresh()))->toOthers();
            return redirect()->route('public-rooms.show', $room)
                ->with('success', 'All rounds completed! Interview finished.');
        }

        broadcast(new PublicRoomParticipantsUpdated($room->fresh()))->toOthers();

        return redirect()->route('public-rooms.show', $room)
            ->with('success', 'Round ' . $room->current_round . ' completed! You can switch roles for the next round.');
    }

    /**
     * Get round results.
     */
    public function getRoundResults(PublicInterviewRoom $room)
    {
        if (!$room) {
            abort(404, 'Room not found.');
        }
        
        if (!$room->hasParticipant(Auth::id())) {
            abort(403, 'You are not authorized to view results for this room.');
        }

        $results = $room->getOverallResults();
        return response()->json($results);
    }

    /**
     * Get current round info.
     */
    public function getCurrentRound(PublicInterviewRoom $room)
    {
        if (!$room) {
            abort(404, 'Room not found.');
        }
        
        if (!$room->hasParticipant(Auth::id())) {
            abort(403, 'You are not authorized to view round info for this room.');
        }

        return response()->json([
            'current_round' => $room->current_round,
            'total_rounds' => $room->total_rounds,
            'is_completed' => $room->isAllRoundsCompleted()
        ]);
    }

    public function snapshot(PublicInterviewRoom $room)
    {
        if (!$room) {
            abort(404, 'Room not found.');
        }

        if (!$room->hasParticipant(Auth::id())) {
            abort(403, 'You are not a participant in this room.');
        }

        return response()->json(PublicRoomParticipantsUpdated::snapshotFor($room));
    }

    private function respondWithSwitchRolesError(Request $request, string $message, int $status = 400)
    {
        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => $message,
            ], $status);
        }

        return redirect()->back()->with('error', $message);
    }
}
