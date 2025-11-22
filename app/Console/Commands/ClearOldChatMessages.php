<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Interview;
use App\Models\ChatMessage;
use Carbon\Carbon;

class ClearOldChatMessages extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'chat:clear-old-messages';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clear chat messages from interviews that have been inactive for more than 15 minutes';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting to clear old chat messages...');

        // Find interviews that have been inactive for more than 15 minutes
        $cutoffTime = Carbon::now()->subMinutes(15);
        
        $inactiveInterviews = Interview::where('last_activity', '<', $cutoffTime)
            ->orWhere(function($query) use ($cutoffTime) {
                $query->whereNull('last_activity')
                      ->where('updated_at', '<', $cutoffTime);
            })
            ->get();

        $totalMessagesCleared = 0;

        foreach ($inactiveInterviews as $interview) {
            // Count messages before deletion
            $messageCount = ChatMessage::where('interview_id', $interview->id)->count();
            
            if ($messageCount > 0) {
                // Delete all chat messages for this interview
                ChatMessage::where('interview_id', $interview->id)->delete();
                
                $totalMessagesCleared += $messageCount;
                
                $this->line("Cleared {$messageCount} messages from interview #{$interview->id}");
            }
        }

        if ($totalMessagesCleared > 0) {
            $this->info("Successfully cleared {$totalMessagesCleared} messages from {$inactiveInterviews->count()} inactive interviews.");
        } else {
            $this->info('No old messages found to clear.');
        }

        return Command::SUCCESS;
    }
}
