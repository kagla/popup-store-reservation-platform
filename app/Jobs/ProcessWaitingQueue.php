<?php
namespace App\Jobs;
use App\Models\WaitingQueue;
use App\Models\TimeSlot;
use App\Notifications\QueueTurnNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessWaitingQueue implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(): void
    {
        // Expire old notifications
        WaitingQueue::where('status', 'notified')
            ->where('expires_at', '<', now())
            ->update(['status' => 'expired']);

        // Find stores with available slots
        $availableStoreIds = TimeSlot::where('date', '>=', today())
            ->whereColumn('current_bookings', '<', 'max_capacity')
            ->distinct()
            ->pluck('popup_store_id');

        foreach ($availableStoreIds as $storeId) {
            $nextInQueue = WaitingQueue::where('popup_store_id', $storeId)
                ->where('status', 'waiting')
                ->orderBy('queue_number')
                ->first();

            if ($nextInQueue) {
                $nextInQueue->update([
                    'status' => 'notified',
                    'notified_at' => now(),
                    'expires_at' => now()->addMinutes(30),
                ]);

                $nextInQueue->user->notify(new QueueTurnNotification($nextInQueue));
            }
        }
    }
}
