<?php

namespace App\Events;

use App\Models\Order;
use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Queue\SerializesModels;

class OrderBookUpdated implements ShouldBroadcast
{
    use SerializesModels;

    public function __construct(
        public Order $order
    ) {}

    public function broadcastOn(): Channel
    {
        return new Channel('orderbook.list');
    }

    public function broadcastAs(): string
    {
        return 'OrderBookUpdated';
    }

    public function broadcastWith(): array
    {
        return [
            'id'     => $this->order->id,
            'symbol' => $this->order->symbol,
            'side'   => $this->order->side,
            'price'  => (float) $this->order->price,
            'amount' => (float) $this->order->amount,
            'status' => $this->order->status,
        ];
    }
}
