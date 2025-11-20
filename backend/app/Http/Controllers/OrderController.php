<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::where('user_id', $request->user()->id)
            ->orderByDesc('created_at')
            ->get(['id', 'created_at', 'total', 'status']);

        return response()->json([
            'data' => $orders,
        ]);
    }

    public function store(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'payment_method' => 'nullable|string', // "cod" by default
        ]);

        $cartItems = CartItem::with('product')
            ->where('user_id', $user->id)
            ->get();

        if ($cartItems->isEmpty()) {
            return response()->json([
                'message' => 'Cart is empty',
            ], 400);
        }

        $paymentMethod = $data['payment_method'] ?? 'cod';

        return DB::transaction(function () use ($user, $cartItems, $paymentMethod) {
            $total = 0;

            foreach ($cartItems as $item) {
                $total += $item->quantity * $item->product->price;
            }

            $order = Order::create([
                'user_id'        => $user->id,
                'total'          => $total,
                'status'         => 'pending',
                'payment_method' => $paymentMethod,
            ]);

            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id'  => $order->id,
                    'product_id'=> $item->product_id,
                    'price'     => $item->product->price,
                    'quantity'  => $item->quantity,
                ]);
            }

            // clear cart
            CartItem::where('user_id', $user->id)->delete();

            return response()->json([
                'message'  => 'Order placed successfully',
                'order_id' => $order->id,
            ], 201);
        });
    }
}
