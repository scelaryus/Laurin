<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('public_interview_rooms')
            ->whereNull('allow_role_switching')
            ->update(['allow_role_switching' => true]);

        DB::table('public_interview_rooms')
            ->whereNull('current_round')
            ->update(['current_round' => 1]);

        DB::table('public_interview_rooms')
            ->whereNull('total_rounds')
            ->update(['total_rounds' => 2]);
    }

    public function down(): void
    {
        // No-op: data correction migration.
    }
};
