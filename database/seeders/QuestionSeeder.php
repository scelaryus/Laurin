<?php

namespace Database\Seeders;

use App\Models\Question;
use App\Models\InterviewField;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class QuestionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $js = InterviewField::where('slug', 'javascript')->first();
        $php = InterviewField::where('slug', 'php')->first();
        $laravel = InterviewField::where('slug', 'laravel')->first();
        $system = InterviewField::where('slug', 'system-design')->first();
        $behavioral = InterviewField::where('slug', 'behavioral')->first();

        $questions = [
            // JavaScript
            [
                'interview_field_id' => $js->id,
                'question' => 'What is the difference between let, const, and var in JavaScript?',
                'options' => [
                    'let and const are block-scoped, var is function-scoped',
                    'All three are function-scoped',
                    'const is immutable, let and var are mutable',
                    'There is no difference',
                ],
                'correct_answer' => 'let and const are block-scoped, var is function-scoped',
                'explanation' => 'let and const are block-scoped, while var is function-scoped. const is immutable, let and var are mutable.',
                'difficulty_level' => 'beginner',
                'time_limit_seconds' => 60,
                'is_active' => true,
            ],
            [
                'interview_field_id' => $js->id,
                'question' => 'What is a closure in JavaScript?',
                'options' => [
                    'A function that has access to variables in its outer scope',
                    'A function that returns another function',
                    'A function that is called immediately',
                    'A function that is passed as an argument',
                ],
                'correct_answer' => 'A function that has access to variables in its outer scope',
                'explanation' => 'A closure is a function that has access to variables in its outer (enclosing) scope even after the outer function returns.',
                'difficulty_level' => 'intermediate',
                'time_limit_seconds' => 90,
                'is_active' => true,
            ],
            // PHP
            [
                'interview_field_id' => $php->id,
                'question' => 'What is the difference between == and === in PHP?',
                'options' => [
                    '== compares values, === compares values and types',
                    '=== compares values, == compares values and types',
                    'There is no difference',
                    '== is deprecated',
                ],
                'correct_answer' => '== compares values, === compares values and types',
                'explanation' => '== compares values with type coercion, while === compares both values and types.',
                'difficulty_level' => 'beginner',
                'time_limit_seconds' => 60,
                'is_active' => true,
            ],
            // Laravel
            [
                'interview_field_id' => $laravel->id,
                'question' => 'What is the purpose of Laravel\'s Eloquent ORM?',
                'options' => [
                    'To provide an active record implementation for database operations',
                    'To handle HTTP requests',
                    'To manage authentication',
                    'To handle file uploads',
                ],
                'correct_answer' => 'To provide an active record implementation for database operations',
                'explanation' => 'Eloquent is Laravel\'s ORM that provides an active record implementation for working with your database.',
                'difficulty_level' => 'intermediate',
                'time_limit_seconds' => 90,
                'is_active' => true,
            ],
            // System Design
            [
                'interview_field_id' => $system->id,
                'question' => 'What is the CAP theorem?',
                'options' => [
                    'Consistency, Availability, Partition tolerance - you can only guarantee two',
                    'Cache, API, Performance',
                    'Code, Architecture, Process',
                    'Centralized, Automated, Parallel',
                ],
                'correct_answer' => 'Consistency, Availability, Partition tolerance - you can only guarantee two',
                'explanation' => 'The CAP theorem states that in a distributed system, you can only guarantee two of: Consistency, Availability, and Partition tolerance.',
                'difficulty_level' => 'advanced',
                'time_limit_seconds' => 120,
                'is_active' => true,
            ],
            // Behavioral
            [
                'interview_field_id' => $behavioral->id,
                'question' => 'Tell me about a time you had to work with a difficult team member.',
                'options' => [
                    'I avoided them',
                    'I reported them to management',
                    'I tried to understand their perspective and find common ground',
                    'I ignored the issue',
                ],
                'correct_answer' => 'I tried to understand their perspective and find common ground',
                'explanation' => 'The best approach is to try to understand their perspective and find common ground to work together effectively.',
                'difficulty_level' => 'beginner',
                'time_limit_seconds' => 120,
                'is_active' => true,
            ],
        ];

        foreach ($questions as $q) {
            Question::updateOrCreate(
                [
                    'interview_field_id' => $q['interview_field_id'],
                    'question' => $q['question'],
                ],
                $q
            );
        }
    }
}
