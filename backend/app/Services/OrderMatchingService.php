<?php

namespace App\Services;

use App\Events\OrderMatched;
use App\Models\Asset;
use App\Models\Order;
use App\Models\Trade;
use Illuminate\Support\Facades\DB;
use Throwable;

class OrderMatchingService {
    const FEE_RATE = 0.015;

    /**
     * @throws Throwable
     */
    public function match(Order $order): bool
    {
        return DB::transaction(function () use ($order): bool {
            /** @var Order $counter */
            $counter = Order::where('symbol', $order->symbol)
                ->where('status', 1)
                ->where('side', $order->side === 'buy' ? 'sell' : 'buy')
                ->where(function ($q) use ($order) {
                    $order->side === 'buy'
                        ? $q->where('price', '<=', $order->price)
                        : $q->where('price', '>=', $order->price);
                })
                ->orderBy('created_at')
                ->lockForUpdate()
                ->first();


            if (! $counter) return false;


            $amount = $order->amount;
            $price = $counter->price;
            $usd = $amount * $price;
            $fee = $usd * self::FEE_RATE;


            $buyer = $order->side === 'buy' ? $order->user : $counter->user;
            $seller = $order->side === 'sell' ? $order->user : $counter->user;


            $buyer->balance -= ($usd + $fee);
            $buyer->save();


            $asset = Asset::firstOrCreate(
                ['user_id' => $buyer->id, 'symbol' => $order->symbol],
                ['amount' => 0]
            );
            $asset->amount += $amount;
            $asset->save();


            $sellerAsset = Asset::where('user_id', $seller->id)
                ->where('symbol', $order->symbol)
                ->lockForUpdate()
                ->first();


            $sellerAsset->locked_amount -= $amount;
            $seller->balance += $usd;


            $sellerAsset->save();
            $seller->save();


            $order->update(['status' => 2]);
            $counter->update(['status' => 2]);


            Trade::create([
                'buy_order_id' => $order->side === 'buy' ? $order->id : $counter->id,
                'sell_order_id' => $order->side === 'sell' ? $order->id : $counter->id,
                'symbol' => $order->symbol,
                'price' => $price,
                'amount' => $amount,
                'fee_usd'=> $fee,
            ]);

            broadcast(new OrderMatched($buyer->id, $order->side === 'buy' ? $order : $counter));
            broadcast(new OrderMatched($seller->id, $order->side === 'sell' ? $order : $counter));

            return true;
        });
    }
}
