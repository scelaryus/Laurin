<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class TestUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create John Interviewer
        $interviewer = User::create([
            'name' => 'John Interviewer',
            'email' => 'john@example.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);

        // Create Sarah Candidate
        $candidate = User::create([
            'name' => 'Sarah Candidate',
            'email' => 'sarah@example.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);

        $this->command->info('✅ Created test users:');
        $this->command->info('👨‍💼 Interviewer: John Interviewer (john@example.com)');
        $this->command->info('👩‍💼 Candidate: Sarah Candidate (sarah@example.com)');
        $this->command->info('🔑 Password for both: password123');
    }
}

