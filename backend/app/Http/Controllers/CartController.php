<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $items = CartItem::with('product')
            ->where('user_id', $user->id)
            ->get();

        $mapped = $items->map(function ($item) {
            $lineTotal = $item->quantity * $item->product->price;

            return [
                'id'                => $item->id,
                'product_id'        => $item->product_id,
                'product_name'      => $item->product->name,
                'product_image_url' => $item->product->image_url,
                'price'             => $item->product->price,
                'quantity'          => $item->quantity,
                'line_total'        => $lineTotal,
            ];
        });

        return response()->json([
            'items'       => $mapped,
            'total_items' => $mapped->sum('quantity'),
            'subtotal'    => $mapped->sum('line_total'),
        ]);
    }

    public function store(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($data['product_id']);

        // either create new or update existing cart item
        $item = CartItem::where('user_id', $user->id)
            ->where('product_id', $product->id)
            ->first();

        if ($item) {
            $item->quantity += $data['quantity'];
            $item->save();
        } else {
            $item = CartItem::create([
                'user_id'    => $user->id,
                'product_id' => $product->id,
                'quantity'   => $data['quantity'],
            ]);
        }

        return response()->json([
            'message' => 'Added to cart',
        ]);
    }

    public function update(Request $request, $id)
    {
        $user = $request->user();

        $data = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $item = CartItem::where('user_id', $user->id)->findOrFail($id);
        $item->quantity = $data['quantity'];
        $item->save();

        return response()->json([
            'message' => 'Updated',
        ]);
    }

    public function destroy(Request $request, $id)
    {
        $user = $request->user();

        $item = CartItem::where('user_id', $user->id)->findOrFail($id);
        $item->delete();

        return response()->json([
            'message' => 'Removed',
        ]);
    }
}
