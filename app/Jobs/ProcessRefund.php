<?php
namespace App\Jobs;
use App\Models\Reservation;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ProcessRefund implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public Reservation $reservation) {}

    public function handle(): void
    {
        if (!$this->reservation->payment_key) {
            $this->reservation->update(['payment_status' => 'refunded']);
            return;
        }

        $response = Http::withBasicAuth(config('services.toss.secret_key'), '')
            ->post("https://api.tosspayments.com/v1/payments/{$this->reservation->payment_key}/cancel", [
                'cancelReason' => '고객 예약 취소',
            ]);

        if ($response->successful()) {
            $this->reservation->update(['payment_status' => 'refunded']);
            Log::info("Refund processed for reservation #{$this->reservation->id}");
        } else {
            Log::error("Refund failed for reservation #{$this->reservation->id}: " . $response->body());
        }
    }
}
