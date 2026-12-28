<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with('buyer')->withCount('items')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $orders = $query->paginate(15)->withQueryString();

        $statusCounts = [];
        foreach (Order::STATUSES as $status) {
            $statusCounts[$status] = Order::where('status', $status)->count();
        }
        $statusCounts[''] = Order::count();

        return view('backend.orders.index', compact('orders', 'statusCounts'));
    }

    public function show(Order $order)
    {
        $order->load('items.product', 'items.seller', 'buyer');

        return view('backend.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required', 'in:' . implode(',', Order::STATUSES)],
        ]);

        $old = $order->status;

        if ($data['status'] === 'cancelled' && $old !== 'cancelled') {
            foreach ($order->items as $item) {
                // Only items whose seller already confirmed the sale need stock restored.
                if ($item->isSold() && $item->product) {
                    $item->product->stock += $item->qty;
                    if ($item->product->status === 'sold') {
                        $item->product->status = 'active';
                    }
                    $item->product->save();
                }
                if ($item->isSold()) {
                    $item->sold_at = null;
                    $item->save();
                }
            }
        }

        $order->update(['status' => $data['status']]);

        return back()->with('success', 'Order ' . $order->code . ' marked as ' . $data['status'] . '.');
    }
}
