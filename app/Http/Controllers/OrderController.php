<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('buyer_id', auth()->id())
            ->withCount('items')
            ->latest()
            ->paginate(10);

        return view('frontend.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $isBuyer = $order->buyer_id === auth()->id();
        $isSeller = $order->items()->where('seller_id', auth()->id())->exists();

        abort_unless($isBuyer || $isSeller || auth()->user()->is_admin, 403);

        $order->load('items.product', 'items.seller', 'buyer');

        return view('frontend.orders.show', compact('order', 'isBuyer'));
    }

    public function cancel(Order $order)
    {
        abort_unless($order->buyer_id === auth()->id(), 403);

        if (! in_array($order->status, ['pending', 'confirmed'])) {
            return back()->with('error', 'This order can no longer be cancelled.');
        }

        $order->status = 'cancelled';
        $order->save();

        foreach ($order->items as $item) {
            if ($item->product) {
                $item->product->stock += $item->qty;
                if ($item->product->status === 'sold') {
                    $item->product->status = 'active';
                }
                $item->product->save();
            }
        }

        return back()->with('success', 'Order cancelled.');
    }

    public function sales()
    {
        $items = OrderItem::where('seller_id', auth()->id())
            ->with('order', 'product')
            ->latest()
            ->paginate(15);

        return view('frontend.orders.sales', compact('items'));
    }
}
