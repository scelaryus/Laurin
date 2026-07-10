<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TestUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'john@example.com'],
            [
                'name' => 'John Interviewer',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'sarah@example.com'],
            [
                'name' => 'Sarah Candidate',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );

        $this->command->info('Demo users are ready:');
        $this->command->info('Interviewer: John Interviewer (john@example.com)');
        $this->command->info('Candidate: Sarah Candidate (sarah@example.com)');
        $this->command->info('Password for both: password123');
    }
}
