<?php

namespace App\Listeners;

use App\Events\OrderBookUpdated;
use App\Events\OrderCanceled;
use App\Events\OrderCanceledBroadcast;
use Illuminate\Contracts\Queue\ShouldQueue;

readonly class NotifyOrderCanceled implements ShouldQueue
{
    public function handle(OrderCanceled $event): void
    {
        broadcast(new OrderBookUpdated($event->order))->toOthers();
        broadcast(new OrderCanceledBroadcast($event->order->user_id, $event->order))->toOthers();
    }
}
