<?php

namespace App\Listeners;

use App\Events\OrderBookUpdated;
use App\Events\OrderCreated;
use App\Events\OrderCreatedBroadcast;
use App\Services\OrderMatchingService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Throwable;

readonly class NotifyOrderCreated implements ShouldQueue
{
    public function __construct(
        private OrderMatchingService $orderMatchingService
    ) {}

    /**
     * @throws Throwable
     */
    public function handle(OrderCreated $event): void
    {
        if (!$this->orderMatchingService->match($event->order)) {
            broadcast(new OrderCreatedBroadcast($event->order->user_id, $event->order))->toOthers();
        }
        broadcast(new OrderBookUpdated($event->order))->toOthers();
    }
}
