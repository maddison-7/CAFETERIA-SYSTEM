<?php

namespace App\Events;

use App\Models\FoodItem;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class LowStockAlert implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public FoodItem $foodItem)
    {
        //
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('tenant.'.$this->foodItem->tenant_id.'.stock'),
        ];
    }

    public function broadcastWith(): array
    {
        return [
            'food_item_id' => $this->foodItem->id,
            'food_name' => $this->foodItem->food_name,
            'quantity' => $this->foodItem->quantity,
            'message' => $this->foodItem->food_name.' is running low ('.$this->foodItem->quantity.' left).',
        ];
    }
}
