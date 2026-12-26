<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $base = Order::where('buyer_id', auth()->id());

        $stats = [
            'total' => (clone $base)->count(),
            'active' => (clone $base)->whereIn('status', ['pending', 'confirmed', 'shipped'])->count(),
            'delivered' => (clone $base)->where('status', 'delivered')->count(),
            'spent' => (int) (clone $base)->where('status', '!=', 'cancelled')->sum('total'),
        ];

        $orders = (clone $base)
            ->with(['items.product'])
            ->withCount('items')
            ->latest()
            ->paginate(10);

        return view('frontend.orders.index', compact('orders', 'stats'));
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

        DB::transaction(function () use ($order) {
            $order->status = 'cancelled';
            $order->save();

            foreach ($order->items as $item) {
                $this->releaseConfirmedItem($item);
            }
        });

        return back()->with('success', 'Order cancelled.');
    }

    /**
     * Seller confirms that a product was sold. Only then the product is
     * counted as sold (stock goes down and it leaves the shop).
     */
    public function confirmSale(OrderItem $item)
    {
        abort_unless($item->seller_id === auth()->id(), 403);

        $order = $item->order;

        if (! $order || $order->status === 'cancelled') {
            return back()->with('error', 'This order was cancelled. You cannot confirm this sale.');
        }

        if ($item->isSold()) {
            return back()->with('error', 'This sale is already confirmed as sold.');
        }

        $product = $item->product;

        if ($product && $product->status === 'sold') {
            return back()->with('error', 'This product is already marked as sold.');
        }

        DB::transaction(function () use ($item, $product) {
            $item->sold_at = now();
            $item->save();

            if ($product) {
                $product->stock = max(0, $product->stock - $item->qty);
                if ($product->stock === 0) {
                    $product->status = 'sold';
                }
                $product->save();
            }
        });

        return back()->with('success', 'Sale confirmed. "' . $item->title . '" is now marked as sold.');
    }

    public function sales()
    {
        $items = OrderItem::where('seller_id', auth()->id())
            ->with('order.buyer', 'product')
            ->latest()
            ->paginate(15);

        $awaitingCount = OrderItem::where('seller_id', auth()->id())
            ->whereNull('sold_at')
            ->whereHas('order', fn ($q) => $q->where('status', '!=', 'cancelled'))
            ->count();

        $soldCount = OrderItem::where('seller_id', auth()->id())
            ->whereNotNull('sold_at')
            ->whereHas('order', fn ($q) => $q->where('status', '!=', 'cancelled'))
            ->count();

        $earnings = (int) OrderItem::where('seller_id', auth()->id())
            ->whereNotNull('sold_at')
            ->whereHas('order', fn ($q) => $q->where('status', '!=', 'cancelled'))
            ->sum('subtotal');

        return view('frontend.orders.sales', compact('items', 'awaitingCount', 'soldCount', 'earnings'));
    }

    /**
     * Undo a confirmed sale (used when an order is cancelled):
     * put stock back and make the product active again.
     */
    private function releaseConfirmedItem(OrderItem $item): void
    {
        if (! $item->isSold()) {
            return;
        }

        if ($item->product) {
            $item->product->stock += $item->qty;
            if ($item->product->status === 'sold') {
                $item->product->status = 'active';
            }
            $item->product->save();
        }

        $item->sold_at = null;
        $item->save();
    }
}
