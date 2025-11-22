<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Question;
use App\Models\InterviewField;

class ProfessionalQuestionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clear existing questions first
        Question::truncate();
        
        // Update existing fields to have proper slugs
        $existingFields = InterviewField::all();
        foreach ($existingFields as $field) {
            if (!$field->slug) {
                $field->slug = strtolower(str_replace(' ', '-', $field->name));
                $field->save();
            }
        }
        
        // Get or create interview fields
        $javascriptField = InterviewField::updateOrCreate([
            'name' => 'JavaScript'
        ], [
            'slug' => 'javascript',
            'difficulty_level' => 'intermediate',
            'description' => 'JavaScript programming and web development',
            'is_active' => true
        ]);

        $phpField = InterviewField::updateOrCreate([
            'name' => 'PHP'
        ], [
            'slug' => 'php',
            'difficulty_level' => 'intermediate',
            'description' => 'PHP programming and backend development',
            'is_active' => true
        ]);

        $laravelField = InterviewField::updateOrCreate([
            'name' => 'Laravel'
        ], [
            'slug' => 'laravel',
            'difficulty_level' => 'intermediate',
            'description' => 'Laravel framework and PHP development',
            'is_active' => true
        ]);

        $systemDesignField = InterviewField::updateOrCreate([
            'name' => 'System Design'
        ], [
            'slug' => 'system-design',
            'difficulty_level' => 'advanced',
            'description' => 'System architecture and design patterns',
            'is_active' => true
        ]);

        $dataScienceField = InterviewField::updateOrCreate([
            'name' => 'Data Science'
        ], [
            'slug' => 'data-science',
            'difficulty_level' => 'intermediate',
            'description' => 'Data analysis, machine learning, and statistics',
            'is_active' => true
        ]);

        $webDevField = InterviewField::updateOrCreate([
            'name' => 'Web Development'
        ], [
            'slug' => 'web-development',
            'difficulty_level' => 'intermediate',
            'description' => 'Full-stack web development',
            'is_active' => true
        ]);

        $behavioralField = InterviewField::updateOrCreate([
            'name' => 'Behavioral'
        ], [
            'slug' => 'behavioral',
            'difficulty_level' => 'beginner',
            'description' => 'Behavioral and soft skills questions',
            'is_active' => true
        ]);

        // JavaScript Questions
        $this->createQuestions($javascriptField, [
            [
                'question' => 'What is the difference between let, const, and var in JavaScript?',
                'options' => [
                    'let and const are block-scoped, var is function-scoped',
                    'var is block-scoped, let and const are function-scoped',
                    'All three are function-scoped',
                    'All three are block-scoped'
                ],
                'correct_answer' => 'let and const are block-scoped, var is function-scoped',
                'explanation' => 'let and const are block-scoped (accessible only within the block they are declared), while var is function-scoped (accessible within the entire function).',
                'difficulty_level' => 'beginner',
                'time_limit_seconds' => 60
            ],
            [
                'question' => 'What is a closure in JavaScript?',
                'options' => [
                    'A function that has access to variables in its outer scope',
                    'A way to close a function',
                    'A method to hide variables',
                    'A type of loop'
                ],
                'correct_answer' => 'A function that has access to variables in its outer scope',
                'explanation' => 'A closure is a function that has access to variables in its outer (enclosing) scope even after the outer function returns.',
                'difficulty_level' => 'intermediate',
                'time_limit_seconds' => 90
            ],
            [
                'question' => 'What is the difference between == and === in JavaScript?',
                'options' => [
                    '== performs type coercion, === does not',
                    '=== performs type coercion, == does not',
                    'They are identical',
                    '== is faster than ==='
                ],
                'correct_answer' => '== performs type coercion, === does not',
                'explanation' => '== performs type coercion (converting types) before comparison, while === performs strict equality without type coercion.',
                'difficulty_level' => 'beginner',
                'time_limit_seconds' => 60
            ],
            [
                'question' => 'What is the purpose of the async/await keywords in JavaScript?',
                'options' => [
                    'To make functions synchronous',
                    'To handle asynchronous operations more elegantly',
                    'To create loops',
                    'To define classes'
                ],
                'correct_answer' => 'To handle asynchronous operations more elegantly',
                'explanation' => 'async/await provides a cleaner way to work with promises and handle asynchronous operations without callback hell.',
                'difficulty_level' => 'intermediate',
                'time_limit_seconds' => 90
            ],
            [
                'question' => 'What is the event loop in JavaScript?',
                'options' => [
                    'A loop that processes events',
                    'The mechanism that handles asynchronous operations',
                    'A type of for loop',
                    'A way to create events'
                ],
                'correct_answer' => 'The mechanism that handles asynchronous operations',
                'explanation' => 'The event loop is the mechanism that allows JavaScript to handle asynchronous operations by managing the call stack and callback queue.',
                'difficulty_level' => 'advanced',
                'time_limit_seconds' => 120
            ]
        ]);

        // PHP Questions
        $this->createQuestions($phpField, [
            [
                'question' => 'What is the difference between == and === in PHP?',
                'options' => [
                    '== performs type coercion, === does not',
                    '=== performs type coercion, == does not',
                    'They are identical',
                    '== is faster than ==='
                ],
                'correct_answer' => '== performs type coercion, === does not',
                'explanation' => '== performs type coercion before comparison, while === performs strict equality without type coercion.',
                'difficulty_level' => 'beginner',
                'time_limit_seconds' => 60
            ],
            [
                'question' => 'What is the purpose of namespaces in PHP?',
                'options' => [
                    'To organize code and avoid naming conflicts',
                    'To create variables',
                    'To define functions',
                    'To create classes'
                ],
                'correct_answer' => 'To organize code and avoid naming conflicts',
                'explanation' => 'Namespaces help organize code and prevent naming conflicts between classes, functions, and constants.',
                'difficulty_level' => 'intermediate',
                'time_limit_seconds' => 90
            ],
            [
                'question' => 'What is dependency injection in PHP?',
                'options' => [
                    'A way to inject code into functions',
                    'A design pattern where dependencies are provided to a class',
                    'A method to create objects',
                    'A way to handle errors'
                ],
                'correct_answer' => 'A design pattern where dependencies are provided to a class',
                'explanation' => 'Dependency injection is a design pattern where a class receives its dependencies from external sources rather than creating them internally.',
                'difficulty_level' => 'intermediate',
                'time_limit_seconds' => 90
            ]
        ]);

        // Laravel Questions
        $this->createQuestions($laravelField, [
            [
                'question' => 'What is the purpose of Laravel\'s Eloquent ORM?',
                'options' => [
                    'To create HTML templates',
                    'To provide an object-relational mapping for database operations',
                    'To handle HTTP requests',
                    'To manage file uploads'
                ],
                'correct_answer' => 'To provide an object-relational mapping for database operations',
                'explanation' => 'Eloquent ORM provides an elegant ActiveRecord implementation for working with databases using object-oriented syntax.',
                'difficulty_level' => 'intermediate',
                'time_limit_seconds' => 90
            ],
            [
                'question' => 'What is the purpose of Laravel\'s Artisan command line tool?',
                'options' => [
                    'To create HTML files',
                    'To provide a command-line interface for Laravel',
                    'To handle database migrations only',
                    'To manage user authentication'
                ],
                'correct_answer' => 'To provide a command-line interface for Laravel',
                'explanation' => 'Artisan is Laravel\'s command-line interface that provides helpful commands for development, including migrations, controllers, and more.',
                'difficulty_level' => 'beginner',
                'time_limit_seconds' => 60
            ],
            [
                'question' => 'What is the purpose of Laravel\'s Service Container?',
                'options' => [
                    'To store services',
                    'To manage dependencies and perform dependency injection',
                    'To handle HTTP requests',
                    'To manage database connections'
                ],
                'correct_answer' => 'To manage dependencies and perform dependency injection',
                'explanation' => 'The Service Container is a powerful tool for managing class dependencies and performing dependency injection.',
                'difficulty_level' => 'advanced',
                'time_limit_seconds' => 120
            ]
        ]);

        // System Design Questions
        $this->createQuestions($systemDesignField, [
            [
                'question' => 'What is the CAP theorem?',
                'options' => [
                    'A theorem about computer architecture',
                    'A theorem stating that a distributed system cannot guarantee Consistency, Availability, and Partition tolerance simultaneously',
                    'A theorem about database design',
                    'A theorem about network protocols'
                ],
                'correct_answer' => 'A theorem stating that a distributed system cannot guarantee Consistency, Availability, and Partition tolerance simultaneously',
                'explanation' => 'The CAP theorem states that in a distributed system, you can only guarantee two out of three: Consistency, Availability, and Partition tolerance.',
                'difficulty_level' => 'advanced',
                'time_limit_seconds' => 120
            ],
            [
                'question' => 'What is the purpose of load balancing?',
                'options' => [
                    'To balance the weight of servers',
                    'To distribute incoming requests across multiple servers',
                    'To balance database queries',
                    'To balance memory usage'
                ],
                'correct_answer' => 'To distribute incoming requests across multiple servers',
                'explanation' => 'Load balancing distributes incoming requests across multiple servers to improve performance, reliability, and scalability.',
                'difficulty_level' => 'intermediate',
                'time_limit_seconds' => 90
            ],
            [
                'question' => 'What is the difference between horizontal and vertical scaling?',
                'options' => [
                    'Horizontal scaling adds more machines, vertical scaling adds more power to existing machines',
                    'Vertical scaling adds more machines, horizontal scaling adds more power to existing machines',
                    'They are the same thing',
                    'Horizontal scaling is always better'
                ],
                'correct_answer' => 'Horizontal scaling adds more machines, vertical scaling adds more power to existing machines',
                'explanation' => 'Horizontal scaling (scaling out) adds more machines to handle increased load, while vertical scaling (scaling up) adds more power (CPU, RAM) to existing machines.',
                'difficulty_level' => 'intermediate',
                'time_limit_seconds' => 90
            ]
        ]);

        // Data Science Questions
        $this->createQuestions($dataScienceField, [
            [
                'question' => 'What is the difference between supervised and unsupervised learning?',
                'options' => [
                    'Supervised learning uses labeled data, unsupervised learning uses unlabeled data',
                    'Unsupervised learning uses labeled data, supervised learning uses unlabeled data',
                    'They are the same thing',
                    'Supervised learning is always better'
                ],
                'correct_answer' => 'Supervised learning uses labeled data, unsupervised learning uses unlabeled data',
                'explanation' => 'Supervised learning uses labeled training data to learn patterns, while unsupervised learning finds patterns in unlabeled data.',
                'difficulty_level' => 'intermediate',
                'time_limit_seconds' => 90
            ],
            [
                'question' => 'What is overfitting in machine learning?',
                'options' => [
                    'When a model performs too well on training data but poorly on new data',
                    'When a model is too simple',
                    'When a model has too many features',
                    'When a model is too fast'
                ],
                'correct_answer' => 'When a model performs too well on training data but poorly on new data',
                'explanation' => 'Overfitting occurs when a model learns the training data too well, including noise, and fails to generalize to new, unseen data.',
                'difficulty_level' => 'intermediate',
                'time_limit_seconds' => 90
            ],
            [
                'question' => 'What is the purpose of cross-validation?',
                'options' => [
                    'To validate data quality',
                    'To assess model performance and prevent overfitting',
                    'To create more data',
                    'To speed up training'
                ],
                'correct_answer' => 'To assess model performance and prevent overfitting',
                'explanation' => 'Cross-validation helps assess how well a model will generalize to new data and helps prevent overfitting by testing on multiple data splits.',
                'difficulty_level' => 'intermediate',
                'time_limit_seconds' => 90
            ]
        ]);

        // Web Development Questions
        $this->createQuestions($webDevField, [
            [
                'question' => 'What is the difference between GET and POST HTTP methods?',
                'options' => [
                    'GET is for retrieving data, POST is for sending data',
                    'POST is for retrieving data, GET is for sending data',
                    'They are identical',
                    'GET is faster than POST'
                ],
                'correct_answer' => 'GET is for retrieving data, POST is for sending data',
                'explanation' => 'GET is used to retrieve data from a server, while POST is used to send data to a server for processing.',
                'difficulty_level' => 'beginner',
                'time_limit_seconds' => 60
            ],
            [
                'question' => 'What is the purpose of CSS Grid?',
                'options' => [
                    'To create tables',
                    'To create two-dimensional layouts',
                    'To create animations',
                    'To create forms'
                ],
                'correct_answer' => 'To create two-dimensional layouts',
                'explanation' => 'CSS Grid is a layout system that allows you to create complex two-dimensional layouts with rows and columns.',
                'difficulty_level' => 'intermediate',
                'time_limit_seconds' => 90
            ],
            [
                'question' => 'What is the purpose of RESTful APIs?',
                'options' => [
                    'To create websites',
                    'To provide a standardized way to build web services',
                    'To create databases',
                    'To handle user authentication'
                ],
                'correct_answer' => 'To provide a standardized way to build web services',
                'explanation' => 'RESTful APIs provide a standardized way to build web services using HTTP methods and resource-based URLs.',
                'difficulty_level' => 'intermediate',
                'time_limit_seconds' => 90
            ]
        ]);

        // Behavioral Questions
        $this->createQuestions($behavioralField, [
            [
                'question' => 'Tell me about a time you had to work with a difficult team member.',
                'options' => [
                    'I avoided them completely',
                    'I tried to understand their perspective and find common ground',
                    'I complained to management',
                    'I worked around them'
                ],
                'correct_answer' => 'I tried to understand their perspective and find common ground',
                'explanation' => 'The best approach is to try to understand the other person\'s perspective and find ways to work together effectively.',
                'difficulty_level' => 'beginner',
                'time_limit_seconds' => 120
            ],
            [
                'question' => 'How do you handle tight deadlines?',
                'options' => [
                    'I panic and work frantically',
                    'I prioritize tasks and communicate with stakeholders',
                    'I work overtime without telling anyone',
                    'I ask for extensions immediately'
                ],
                'correct_answer' => 'I prioritize tasks and communicate with stakeholders',
                'explanation' => 'The best approach is to prioritize tasks based on importance and communicate with stakeholders about realistic timelines.',
                'difficulty_level' => 'beginner',
                'time_limit_seconds' => 90
            ],
            [
                'question' => 'Describe a time when you had to learn a new technology quickly.',
                'options' => [
                    'I gave up and asked for help',
                    'I created a learning plan and practiced hands-on',
                    'I read documentation only',
                    'I asked someone else to do it'
                ],
                'correct_answer' => 'I created a learning plan and practiced hands-on',
                'explanation' => 'The best approach is to create a structured learning plan and get hands-on experience with the technology.',
                'difficulty_level' => 'beginner',
                'time_limit_seconds' => 90
            ]
        ]);

        $this->command->info('✅ Created professional interview questions for all fields!');
        $this->command->info('📊 Total questions created: ' . Question::count());
    }

    private function createQuestions($field, $questions)
    {
        foreach ($questions as $questionData) {
            Question::create([
                'interview_field_id' => $field->id,
                'question' => $questionData['question'],
                'options' => $questionData['options'],
                'correct_answer' => $questionData['correct_answer'],
                'explanation' => $questionData['explanation'],
                'difficulty_level' => $questionData['difficulty_level'],
                'time_limit_seconds' => $questionData['time_limit_seconds'],
                'is_active' => true
            ]);
        }
    }
}
