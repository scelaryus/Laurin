<?php

namespace Tests\Feature;

use App\Models\Interview;
use App\Models\InterviewField;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InterviewSessionRouteTest extends TestCase
{
    use RefreshDatabase;

    public function test_active_interview_participant_can_view_guided_session(): void
    {
        [$interviewer, $interview] = $this->createInterview('active');

        $response = $this
            ->actingAs($interviewer)
            ->get(route('interviews.session', $interview));

        $response
            ->assertOk()
            ->assertSee('Structured session')
            ->assertSee('Current prompt')
            ->assertSee('laurin-live-stage', false);
    }

    public function test_inactive_interview_redirects_from_guided_session(): void
    {
        [$interviewer, $interview] = $this->createInterview('pending');

        $response = $this
            ->actingAs($interviewer)
            ->get(route('interviews.session', $interview));

        $response
            ->assertRedirect(route('interviews.show', $interview))
            ->assertSessionHas('error', 'Interview session is not active.');
    }

    public function test_non_participant_cannot_view_guided_session(): void
    {
        [, $interview] = $this->createInterview('active');
        $outsider = User::factory()->create();

        $response = $this
            ->actingAs($outsider)
            ->get(route('interviews.session', $interview));

        $response->assertForbidden();
    }

    private function createInterview(string $status): array
    {
        $interviewer = User::factory()->create();
        $interviewee = User::factory()->create();

        $field = InterviewField::create([
            'name' => 'Frontend Systems',
            'slug' => 'frontend-systems',
            'description' => 'Modern UI architecture practice.',
            'category' => 'frontend',
            'difficulty_level' => 'intermediate',
            'is_active' => true,
            'icon' => 'fas fa-code',
            'color' => '#7C3AED',
            'estimated_duration_minutes' => 45,
        ]);

        $interview = Interview::create([
            'interviewer_id' => $interviewer->id,
            'interviewee_id' => $interviewee->id,
            'interview_field_id' => $field->id,
            'status' => $status,
            'scheduled_at' => now()->addHour(),
            'started_at' => $status === 'active' ? now()->subMinutes(5) : null,
            'settings' => ['question_count' => 5, 'time_limit' => 45],
        ]);

        return [$interviewer, $interview];
    }
}
