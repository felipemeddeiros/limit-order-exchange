<?php

namespace App\Events;

use App\Models\Order;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Queue\SerializesModels;

readonly class OrderCanceledBroadcast implements ShouldBroadcast
{
    use SerializesModels;

    public function __construct(
        public int $userId,
        public Order $order
    ) {}

    public function broadcastOn()
    {
        return new PrivateChannel("user.{$this->userId}");
    }

    public function broadcastAs()
    {
        return 'OrderCanceled';
    }
}
