<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\ManualNotification;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class SendDueNotifications extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'send-due-notifications';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send manual notifications that are due to be triggered';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $now = Carbon::now('Asia/Karachi')->startOfMinute();
        Log::debug('Starting notification handler at: ' . $now->toDateTimeString());

        $notifications = ManualNotification::where('is_active', true)
            ->where('status', 'scheduled')
            ->where('trigger_at', '<=', $now)
            ->get();

        Log::debug('Found ' . $notifications->count() . ' due notifications.');

        foreach ($notifications as $notification) {
            Log::debug("Processing notification ID {$notification->id}");

            try {
                ManualNotification::sendManualNotification($notification);
                Log::debug("Notification ID {$notification->id} sent successfully.");

                $nextTrigger = null;

                switch ($notification->repeat) {
                    case 'daily':
                        $nextTrigger = Carbon::parse($notification->trigger_at)->addDay();
                        Log::debug("Notification ID {$notification->id} will repeat daily. Next trigger at: " . $nextTrigger);
                        break;

                    case 'weekly':
                        $nextTrigger = Carbon::parse($notification->trigger_at)->addWeek();
                        Log::debug("Notification ID {$notification->id} will repeat weekly. Next trigger at: " . $nextTrigger);
                        break;

                    case 'monthly':
                        $nextTrigger = Carbon::parse($notification->trigger_at)->addMonth();
                        Log::debug("Notification ID {$notification->id} will repeat monthly. Next trigger at: " . $nextTrigger);
                        break;

                    case 'none':
                    default:
                        Log::debug("Notification ID {$notification->id} has no repeat. Marking as sent.");
                        $notification->update(['status' => 'sent']);
                        break;
                }

                if ($nextTrigger) {
                    $notification->update(['trigger_at' => $nextTrigger]);
                    Log::debug("Notification ID {$notification->id} updated with new trigger_at: " . $nextTrigger);
                }

            } catch (\Exception $e) {
                $notification->update(['status' => 'failed']);
                Log::error("Failed to send notification ID {$notification->id}: " . $e->getMessage());
            }
        }

        Log::debug('Finished processing due notifications.');
        $this->info('Due notifications processed.');
    }

}
