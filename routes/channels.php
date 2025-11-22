<?php

use Illuminate\Support\Facades\Broadcast;
use App\Models\Interview;
use App\Models\PublicInterviewRoom;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('public-room.{roomId}', function ($user, $roomId) {
    $room = PublicInterviewRoom::find($roomId);

    return $room && $room->participants()
        ->where('user_id', $user->id)
        ->where('status', 'active')
        ->exists();
});

Broadcast::channel('video-call.{interviewId}', function ($user, $interviewId) {
    $interview = Interview::find($interviewId);
    return $interview && ($interview->interviewer_id === $user->id || $interview->interviewee_id === $user->id);
});

Broadcast::channel('interview-chat.{interviewId}', function ($user, $interviewId) {
    $interview = Interview::find($interviewId);
    return $interview && ($interview->interviewer_id === $user->id || $interview->interviewee_id === $user->id);
});
