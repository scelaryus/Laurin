<?php

namespace Database\Seeders;

use App\Models\Answer;
use App\Models\ChatMessage;
use App\Models\Interview;
use App\Models\InterviewField;
use App\Models\InterviewResult;
use App\Models\InterviewSession;
use App\Models\PerformanceAnalytic;
use App\Models\PublicInterviewRoom;
use App\Models\PublicRoomChatMessage;
use App\Models\PublicRoomParticipant;
use App\Models\Question;
use App\Models\User;
use App\Models\UserAchievement;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ScreenshotDemoSeeder extends Seeder
{
    public function run(): void
    {
        $john = User::firstOrCreate(
            ['email' => 'john@example.com'],
            ['name' => 'John Interviewer', 'password' => Hash::make('password123')]
        );

        $sarah = User::firstOrCreate(
            ['email' => 'sarah@example.com'],
            ['name' => 'Sarah Candidate', 'password' => Hash::make('password123')]
        );

        $demoUsers = collect([
            $sarah,
            User::firstOrCreate(['email' => 'maya@example.com'], ['name' => 'Maya Frontend', 'password' => Hash::make('password123')]),
            User::firstOrCreate(['email' => 'leo@example.com'], ['name' => 'Leo Systems', 'password' => Hash::make('password123')]),
            User::firstOrCreate(['email' => 'nora@example.com'], ['name' => 'Nora Backend', 'password' => Hash::make('password123')]),
        ]);

        $fields = InterviewField::where('is_active', true)
            ->whereIn('slug', ['javascript', 'react', 'laravel', 'system-design', 'data-structures-algorithms', 'nodejs'])
            ->get()
            ->keyBy('slug');

        if ($fields->isEmpty()) {
            $this->command?->warn('No active interview fields found. Run InterviewFieldSeeder first.');
            return;
        }

        $this->clearPreviousDemo($john);
        $this->createInterviewResults($john, $demoUsers, $fields);
        $this->createLiveInterviews($john, $demoUsers, $fields);
        $this->createPublicRooms($john, $demoUsers, $fields);
        $this->createAnalytics($john, $fields);
        $this->createAchievements($john);

        $this->command?->info('Screenshot demo data seeded. Use john@example.com / password123 for the fullest dashboard.');
    }

    private function clearPreviousDemo(User $john): void
    {
        Interview::where('interviewer_id', $john->id)
            ->where('notes', 'like', 'screenshot-demo:%')
            ->get()
            ->each
            ->delete();

        Interview::where('interviewee_id', $john->id)
            ->where('notes', 'like', 'screenshot-demo:%')
            ->get()
            ->each
            ->delete();

        PublicInterviewRoom::whereIn('room_code', ['WOW101', 'REACT7', 'SYS555', 'NODE42'])->delete();

        PerformanceAnalytic::where('user_id', $john->id)
            ->where('period_type', 'daily')
            ->delete();

        UserAchievement::where('user_id', $john->id)
            ->where('achievement_type', 'like', 'screenshot_demo_%')
            ->delete();
    }

    private function createLiveInterviews(User $john, $demoUsers, $fields): void
    {
        $sessions = [
            [
                'slug' => 'react',
                'candidate' => 1,
                'status' => 'active',
                'scheduled_at' => now()->subMinutes(32),
                'started_at' => now()->subMinutes(18),
                'duration' => 45,
                'title' => 'Live React state management critique',
                'messages' => [
                    [$john, 'Let us start with the cache invalidation tradeoffs before we jump into code.'],
                    [$demoUsers[1], 'I would split server state from local UI state and keep optimistic updates isolated.'],
                    [$john, 'Nice. Now show me where you would put rollback behavior.'],
                ],
            ],
            [
                'slug' => 'system-design',
                'candidate' => 2,
                'status' => 'pending',
                'scheduled_at' => now()->addHours(3)->startOfHour(),
                'started_at' => null,
                'duration' => 50,
                'title' => 'Scheduled architecture scaling round',
                'messages' => [
                    [$john, 'Bring one recent system you have worked on. We will diagram the hot path first.'],
                    [$demoUsers[2], 'Perfect. I will prepare traffic assumptions and a quick read/write split.'],
                ],
            ],
        ];

        foreach ($sessions as $session) {
            $field = $fields->get($session['slug']) ?? $fields->first();

            $interview = Interview::create([
                'interviewer_id' => $john->id,
                'interviewee_id' => $demoUsers[$session['candidate']]->id,
                'interview_field_id' => $field->id,
                'status' => $session['status'],
                'scheduled_at' => $session['scheduled_at'],
                'started_at' => $session['started_at'],
                'completed_at' => null,
                'duration_minutes' => $session['duration'],
                'settings' => ['question_count' => 8, 'time_limit' => $session['duration'], 'screenshot_demo' => true],
                'notes' => 'screenshot-demo:' . $session['title'],
                'last_activity' => $session['started_at'] ?? now()->subMinutes(9),
            ]);

            foreach ($session['messages'] as $offset => [$user, $message]) {
                ChatMessage::create([
                    'interview_id' => $interview->id,
                    'user_id' => $user->id,
                    'message' => $message,
                    'created_at' => now()->subMinutes(12 - ($offset * 3)),
                    'updated_at' => now()->subMinutes(12 - ($offset * 3)),
                ]);
            }
        }
    }

    private function createInterviewResults(User $john, $demoUsers, $fields): void
    {
        $scenarios = [
            ['slug' => 'javascript', 'candidate' => 0, 'score' => 94, 'questions' => 12, 'minutes' => 38, 'days' => 0, 'title' => 'JavaScript event loop deep dive'],
            ['slug' => 'react', 'candidate' => 1, 'score' => 88, 'questions' => 10, 'minutes' => 34, 'days' => 2, 'title' => 'React architecture screen'],
            ['slug' => 'laravel', 'candidate' => 2, 'score' => 91, 'questions' => 11, 'minutes' => 41, 'days' => 5, 'title' => 'Laravel API review'],
            ['slug' => 'system-design', 'candidate' => 3, 'score' => 82, 'questions' => 9, 'minutes' => 46, 'days' => 9, 'title' => 'Realtime chat system design'],
            ['slug' => 'data-structures-algorithms', 'candidate' => 0, 'score' => 76, 'questions' => 8, 'minutes' => 29, 'days' => 14, 'title' => 'Array and graph patterns'],
            ['slug' => 'nodejs', 'candidate' => 1, 'score' => 86, 'questions' => 10, 'minutes' => 36, 'days' => 21, 'title' => 'Node services interview'],
        ];

        foreach ($scenarios as $index => $scenario) {
            $field = $fields->get($scenario['slug']) ?? $fields->first();
            $candidate = $demoUsers[$scenario['candidate']];
            $completedAt = now()->subDays($scenario['days'])->setTime(10 + $index, 15);
            $correct = (int) round($scenario['questions'] * ($scenario['score'] / 100));
            $incorrect = max($scenario['questions'] - $correct, 0);

            $interview = Interview::create([
                'interviewer_id' => $john->id,
                'interviewee_id' => $candidate->id,
                'interview_field_id' => $field->id,
                'status' => 'completed',
                'scheduled_at' => $completedAt->copy()->subHour(),
                'started_at' => $completedAt->copy()->subMinutes($scenario['minutes']),
                'completed_at' => $completedAt,
                'duration_minutes' => $scenario['minutes'],
                'settings' => ['question_count' => $scenario['questions'], 'screenshot_demo' => true],
                'notes' => 'screenshot-demo:' . $scenario['title'],
                'last_activity' => $completedAt,
            ]);

            $result = InterviewResult::create([
                'interview_id' => $interview->id,
                'user_id' => $john->id,
                'interview_field_id' => $field->id,
                'total_questions' => $scenario['questions'],
                'correct_answers' => $correct,
                'incorrect_answers' => $incorrect,
                'timeout_answers' => $index % 3 === 0 ? 1 : 0,
                'score_percentage' => $scenario['score'],
                'total_time_seconds' => $scenario['minutes'] * 60,
                'average_response_time' => round(($scenario['minutes'] * 60) / $scenario['questions'], 2),
                'difficulty_breakdown' => [
                    'beginner' => ['correct' => min($correct, 4), 'total' => 4],
                    'intermediate' => ['correct' => max(min($correct - 4, 5), 0), 'total' => 5],
                    'advanced' => ['correct' => max($correct - 9, 0), 'total' => max($scenario['questions'] - 9, 1)],
                ],
                'skill_analysis' => [
                    'strengths' => ['Clear tradeoff analysis', 'Strong debugging narration', 'Concise examples'],
                    'improvements' => ['Quantify edge cases earlier', 'Name database constraints more explicitly'],
                ],
                'started_at' => $completedAt->copy()->subMinutes($scenario['minutes']),
                'completed_at' => $completedAt,
                'duration_minutes' => $scenario['minutes'],
                'status' => 'completed',
                'interviewer_notes' => 'Screenshot-ready session: confident pacing, crisp examples, and a clear next-step plan.',
                'candidate_feedback' => 'The feedback felt practical and specific.',
                'overall_rating' => min(5, max(4, (int) round($scenario['score'] / 20))),
            ]);

            $questions = Question::where('interview_field_id', $field->id)->limit($scenario['questions'])->get();

            if ($questions->isEmpty()) {
                continue;
            }

            foreach ($questions as $order => $question) {
                $isCorrect = $order < $correct;
                $answeredAt = $completedAt->copy()->subMinutes($scenario['questions'] - $order);

                $session = InterviewSession::create([
                    'interview_id' => $interview->id,
                    'question_id' => $question->id,
                    'question_order' => $order + 1,
                    'started_at' => $answeredAt->copy()->subSeconds(75),
                    'answered_at' => $answeredAt,
                    'time_taken_seconds' => 42 + (($order + $index) * 7) % 55,
                    'is_correct' => $isCorrect,
                    'user_answer' => $isCorrect ? 'Explained the tradeoff and gave a concrete implementation example.' : 'Partially correct; missed one edge case.',
                ]);

                Answer::create([
                    'interview_session_id' => $session->id,
                    'user_id' => $john->id,
                    'interview_result_id' => $result->id,
                    'answer_text' => $session->user_answer,
                    'is_correct' => $isCorrect,
                    'time_taken_seconds' => $session->time_taken_seconds,
                    'answered_at' => $answeredAt,
                    'confidence_level' => $isCorrect ? 5 : 3,
                    'difficulty_rating' => min(5, 2 + ($order % 4)),
                    'notes' => 'Demo answer seeded for visual screenshots.',
                    'interviewer_feedback' => $isCorrect ? 'Strong answer with crisp reasoning.' : 'Good direction; tighten the final edge case.',
                    'interviewer_rating' => $isCorrect ? 5 : 3,
                    'feedback_given_at' => $answeredAt->copy()->addMinutes(2),
                ]);
            }
        }
    }

    private function createPublicRooms(User $john, $demoUsers, $fields): void
    {
        $rooms = [
            ['code' => 'WOW101', 'slug' => 'react', 'name' => 'React Performance Lab', 'status' => 'active', 'round' => 2, 'creator' => $john, 'guest' => $demoUsers[1]],
            ['code' => 'REACT7', 'slug' => 'javascript', 'name' => 'Frontend Systems Drill', 'status' => 'waiting', 'round' => 1, 'creator' => $demoUsers[0], 'guest' => $john],
            ['code' => 'SYS555', 'slug' => 'system-design', 'name' => 'Architecture Whiteboard', 'status' => 'active', 'round' => 1, 'creator' => $demoUsers[2], 'guest' => $john],
            ['code' => 'NODE42', 'slug' => 'nodejs', 'name' => 'Node API Mock Round', 'status' => 'waiting', 'round' => 1, 'creator' => $john, 'guest' => null],
        ];

        foreach ($rooms as $roomData) {
            $field = $fields->get($roomData['slug']) ?? $fields->first();

            $room = PublicInterviewRoom::create([
                'room_code' => $roomData['code'],
                'name' => $roomData['name'],
                'description' => 'Screenshot demo room with rich participant state and polished interview context.',
                'created_by' => $roomData['creator']->id,
                'interview_field_id' => $field->id,
                'status' => $roomData['status'],
                'max_participants' => 2,
                'current_participants' => $roomData['guest'] ? 2 : 1,
                'is_public' => true,
                'settings' => ['time_limit' => 45, 'question_count' => 8, 'screenshot_demo' => true],
                'started_at' => $roomData['status'] === 'active' ? now()->subMinutes(18) : null,
                'current_round' => $roomData['round'],
                'total_rounds' => 3,
                'round_results' => [
                    1 => [
                        (string) $roomData['creator']->id => ['score' => 7, 'total_questions' => 8],
                    ],
                ],
                'allow_role_switching' => true,
                'created_at' => now()->subHours($roomData['round'] + 2),
                'updated_at' => now()->subMinutes(12),
            ]);

            PublicRoomParticipant::create([
                'room_id' => $room->id,
                'user_id' => $roomData['creator']->id,
                'role' => 'interviewer',
                'status' => 'active',
                'joined_at' => now()->subMinutes(24),
            ]);

            if ($roomData['guest']) {
                PublicRoomParticipant::create([
                    'room_id' => $room->id,
                    'user_id' => $roomData['guest']->id,
                    'role' => 'interviewee',
                    'status' => 'active',
                    'joined_at' => now()->subMinutes(21),
                ]);
            }

            $messages = [
                [$roomData['creator'], 'Welcome in. I am keeping this round focused and fast.'],
                [$roomData['guest'] ?? $roomData['creator'], 'Ready when you are. I will talk through assumptions first.'],
                [$roomData['creator'], 'Great. Current prompt is about bottlenecks, measurement, and one concrete fix.'],
            ];

            foreach ($messages as $offset => [$user, $message]) {
                PublicRoomChatMessage::create([
                    'public_interview_room_id' => $room->id,
                    'user_id' => $user->id,
                    'message' => $message,
                    'created_at' => now()->subMinutes(18 - ($offset * 4)),
                    'updated_at' => now()->subMinutes(18 - ($offset * 4)),
                ]);
            }
        }
    }

    private function createAnalytics(User $john, $fields): void
    {
        foreach ($fields->take(5)->values() as $index => $field) {
            PerformanceAnalytic::create([
                'user_id' => $john->id,
                'interview_field_id' => $field->id,
                'analytics_date' => now()->subDays($index),
                'period_type' => 'daily',
                'total_interviews' => 4 + $index,
                'average_score' => 82 + ($index * 3),
                'best_score' => 94 + $index,
                'improvement_rate' => 8 + ($index * 1.5),
                'skill_performance' => ['clarity' => 88, 'depth' => 84 + $index, 'speed' => 79 + $index],
                'difficulty_trends' => ['beginner' => 95, 'intermediate' => 87, 'advanced' => 76 + $index],
                'time_analytics' => ['average_seconds' => 92 - ($index * 4), 'fastest_seconds' => 38 + $index],
                'rank_percentile' => 84 + $index,
                'peer_average' => 73 + $index,
                'strengths' => ['API reasoning', 'Debugging flow', 'Examples under pressure'],
                'weaknesses' => ['System bottleneck estimation', 'Advanced complexity framing'],
            ]);
        }
    }

    private function createAchievements(User $john): void
    {
        $achievements = [
            [
                'achievement_type' => 'screenshot_demo_score',
                'achievement_name' => '94% JavaScript Sprint',
                'description' => 'Scored above 90% on a focused JavaScript interview round.',
                'badge_color' => 'gold',
                'metadata' => ['score' => 94, 'field' => 'JavaScript'],
                'earned_at' => now()->subHours(4),
            ],
            [
                'achievement_type' => 'screenshot_demo_streak',
                'achievement_name' => 'Six Session Streak',
                'description' => 'Completed six polished practice sessions with feedback.',
                'badge_color' => 'purple',
                'metadata' => ['sessions' => 6],
                'earned_at' => now()->subDays(1),
            ],
            [
                'achievement_type' => 'screenshot_demo_room',
                'achievement_name' => 'Live Room Leader',
                'description' => 'Hosted an active public room with role switching enabled.',
                'badge_color' => 'blue',
                'metadata' => ['room_code' => 'WOW101'],
                'earned_at' => now()->subDays(2),
            ],
            [
                'achievement_type' => 'screenshot_demo_feedback',
                'achievement_name' => 'Feedback Finisher',
                'description' => 'Reviewed answer-level feedback across multiple fields.',
                'badge_color' => 'green',
                'metadata' => ['answers_reviewed' => 60],
                'earned_at' => now()->subDays(3),
            ],
        ];

        foreach ($achievements as $achievement) {
            UserAchievement::create([
                'user_id' => $john->id,
                'achievement_type' => $achievement['achievement_type'],
                'achievement_name' => $achievement['achievement_name'],
                'description' => $achievement['description'],
                'badge_icon' => 'fas fa-trophy',
                'badge_color' => $achievement['badge_color'],
                'metadata' => $achievement['metadata'],
                'earned_at' => $achievement['earned_at'],
                'is_featured' => true,
            ]);
        }
    }
}
