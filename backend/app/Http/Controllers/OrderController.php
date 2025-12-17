<?php

namespace App\Http\Controllers;

use App\Events\OrderCanceled;
use App\Events\OrderCreated;
use App\Models\Asset;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController
{
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'symbol' => 'required|string',
            'side' => 'required|in:buy,sell',
            'price'  => 'required|numeric|gt:0',
            'amount' => 'required|numeric|gt:0',
        ]);

        $order = DB::transaction(function () use ($data, $request) {
            $user = $request->user();

            if ($data['side'] === 'buy') {
                $cost = $data['price'] * $data['amount'];
                abort_if($user->balance < $cost, 422, "balance is not enough");
                $user->balance -= $cost;
                $user->save();
            } else {
                $asset = Asset::where('user_id', $user->id)
                    ->where('symbol', $data['symbol'])
                    ->lockForUpdate()
                    ->first();


                abort_if(! $asset || $asset->amount < $data['amount'], 422, "asset is not enough");


                $asset->amount -= $data['amount'];
                $asset->locked_amount += $data['amount'];
                $asset->save();
            }

            $order = Order::create([
                'user_id' => $user->id,
                'status' => 1,
                ...$data
            ]);

            return $order;
        });

        event(new OrderCreated($order));

        return response()->json($order->load('user:id,name'), 201);
    }

    public function cancel(string $id, Request $request)
    {
        $order = Order::where('id', $id)->first();

        abort_if($order->user_id !== $request->user()->id, 403, 'Order not belong to the user - ' . $id);
        abort_if($order->status !== 1, 422, 'Order not open');

        DB::transaction(function () use ($order) {
            if ($order->side === 'buy') {
                // release locked USD
                $refund = $order->price * $order->amount;
                $order->user->increment('balance', $refund);
            } else {
                // release locked asset
                $asset = Asset::where('user_id', $order->user_id)
                    ->where('symbol', $order->symbol)
                    ->lockForUpdate()
                    ->first();


                $asset->locked_amount -= $order->amount;
                $asset->amount += $order->amount;
                $asset->save();
            }

            $order->update(['status' => 3]); // cancelled
        });

        event(new OrderCanceled($order));

        return response()->json(['status' => 'cancelled']);
    }

    public function getOrders(Request $request)
    {
        return Order::with('user:name,id')
            ->where('status', 1)
            ->when(
                $request->has('symbol'),
                function ($query) use ($request) {
                    $query->where('symbol', $request->symbol);
                }
            )
            ->orderByDesc('id')
            ->get();
    }

    public function myOrders(Request $request)
    {
        return Order::with('user')
            ->where('user_id', $request->user()->id)
            ->orderByDesc('created_at')
            ->get();
    }
}
