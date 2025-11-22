<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class InterviewInvitation extends Model
{
    protected $fillable = [
        'interview_id',
        'inviter_id',
        'invitee_id',
        'token',
        'status',
        'expires_at'
    ];

    protected $casts = [
        'expires_at' => 'datetime',
    ];

    public function interview()
    {
        return $this->belongsTo(Interview::class);
    }

    public function inviter()
    {
        return $this->belongsTo(User::class, 'inviter_id');
    }

    public function invitee()
    {
        return $this->belongsTo(User::class, 'invitee_id');
    }

    public static function createInvitation($interviewId, $inviterId, $inviteeId)
    {
        return self::create([
            'interview_id' => $interviewId,
            'inviter_id' => $inviterId,
            'invitee_id' => $inviteeId,
            'token' => Str::random(32),
            'expires_at' => now()->addDays(7),
        ]);
    }

    public function isExpired()
    {
        return $this->expires_at->isPast();
    }

    public function accept()
    {
        $this->update(['status' => 'accepted']);
    }

    public function decline()
    {
        $this->update(['status' => 'declined']);
    }
}
