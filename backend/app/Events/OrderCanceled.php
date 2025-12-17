<?php

namespace App\Events;

use App\Models\Order;
use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Queue\SerializesModels;

class OrderCanceled
{
    use SerializesModels;

    public function __construct(
        public readonly Order $order
    ) {}
}
