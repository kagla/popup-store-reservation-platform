<?php

namespace App\Events;

use App\Models\Product;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class StockUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public int $productId,
        public string $productName,
        public int $currentStock,
        public int $popupStoreId,
    ) {}

    public function broadcastOn(): Channel
    {
        return new Channel('store.' . $this->popupStoreId);
    }

    public function broadcastAs(): string
    {
        return 'stock.updated';
    }
}
