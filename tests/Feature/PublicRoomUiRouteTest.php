<?php

namespace Tests\Feature;

use App\Models\InterviewField;
use App\Models\PublicInterviewRoom;
use App\Models\PublicRoomParticipant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicRoomUiRouteTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_room_detail_uses_polished_room_surface(): void
    {
        [$creator, $room] = $this->createRoom('waiting');

        $response = $this
            ->actingAs($creator)
            ->get(route('public-rooms.show', $room));

        $response
            ->assertOk()
            ->assertSee('laurin-live-stage', false)
            ->assertSee($room->name)
            ->assertSee('Room code');
    }

    public function test_active_public_room_participant_can_view_video_call_surface(): void
    {
        [$creator, $room] = $this->createRoom('active');

        $response = $this
            ->actingAs($creator)
            ->get(route('public-rooms.video-call', $room));

        $response
            ->assertOk()
            ->assertSee('Public Interview:', false)
            ->assertSee('laurin-live-stage', false)
            ->assertSee('laurin-call-button', false);
    }

    public function test_non_participant_is_redirected_from_public_room_video_call(): void
    {
        [, $room] = $this->createRoom('active');
        $outsider = User::factory()->create();

        $response = $this
            ->actingAs($outsider)
            ->get(route('public-rooms.video-call', $room));

        $response
            ->assertRedirect(route('public-rooms.index'))
            ->assertSessionHas('error', 'You are not a participant in this room.');
    }

    public function test_waiting_public_room_redirects_from_video_call(): void
    {
        [$creator, $room] = $this->createRoom('waiting');

        $response = $this
            ->actingAs($creator)
            ->get(route('public-rooms.video-call', $room));

        $response
            ->assertRedirect(route('public-rooms.show', $room))
            ->assertSessionHas('error', 'Interview has not started yet.');
    }

    private function createRoom(string $status): array
    {
        $creator = User::factory()->create();
        $guest = User::factory()->create();

        $field = InterviewField::create([
            'name' => 'React Performance',
            'slug' => 'react-performance',
            'description' => 'Practice component performance and frontend systems.',
            'category' => 'frontend',
            'difficulty_level' => 'intermediate',
            'is_active' => true,
            'icon' => 'fas fa-bolt',
            'color' => '#7C3AED',
            'estimated_duration_minutes' => 45,
        ]);

        $room = PublicInterviewRoom::create([
            'room_code' => 'TST123',
            'name' => 'React Performance Lab',
            'description' => 'A focused public practice room for rendering, state, and profiling questions.',
            'created_by' => $creator->id,
            'interview_field_id' => $field->id,
            'status' => $status,
            'max_participants' => 2,
            'current_participants' => 2,
            'is_public' => true,
            'started_at' => $status === 'active' ? now()->subMinutes(10) : null,
            'current_round' => 1,
            'total_rounds' => 2,
            'allow_role_switching' => true,
        ]);

        PublicRoomParticipant::create([
            'room_id' => $room->id,
            'user_id' => $creator->id,
            'role' => 'interviewer',
            'status' => 'active',
            'joined_at' => now()->subMinutes(12),
        ]);

        PublicRoomParticipant::create([
            'room_id' => $room->id,
            'user_id' => $guest->id,
            'role' => 'interviewee',
            'status' => 'active',
            'joined_at' => now()->subMinutes(11),
        ]);

        return [$creator, $room];
    }
}
