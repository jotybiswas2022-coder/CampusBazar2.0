<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        $items = [];
        $subtotal = 0;
        $products = Product::whereIn('id', array_keys(CartController::cart()))->get()->keyBy('id');

        foreach (CartController::cart() as $id => $qty) {
            $product = $products->get($id);
            if (! $product) {
                continue;
            }
            $line = $product->price * $qty;
            $subtotal += $line;
            $items[] = ['product' => $product, 'qty' => $qty, 'line' => $line];
        }

        if (empty($items)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $delivery = CartController::deliveryFee($subtotal);
        $total = $subtotal + $delivery;

        return view('frontend.checkout.index', compact('items', 'subtotal', 'delivery', 'total'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'receiver_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'campus' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        $cart = CartController::cart();
        $products = Product::whereIn('id', array_keys($cart))->get()->keyBy('id');

        if ($products->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $subtotal = 0;
        foreach ($cart as $id => $qty) {
            $product = $products->get($id);
            if (! $product || $product->status !== 'active' || $product->stock < $qty) {
                return redirect()->route('cart.index')->with('error', 'Some items are no longer available. Please check your cart.');
            }
            $subtotal += $product->price * $qty;
        }

        $delivery = CartController::deliveryFee($subtotal);

        $order = DB::transaction(function () use ($data, $cart, $products, $subtotal, $delivery) {
            $order = Order::create([
                'code' => Order::makeCode(),
                'buyer_id' => auth()->id(),
                'receiver_name' => $data['receiver_name'],
                'phone' => $data['phone'],
                'campus' => $data['campus'],
                'address' => $data['address'],
                'note' => $data['note'] ?? null,
                'subtotal' => $subtotal,
                'delivery_fee' => $delivery,
                'total' => $subtotal + $delivery,
                'payment_method' => 'cod',
                'status' => 'pending',
            ]);

            foreach ($cart as $id => $qty) {
                $product = $products->get($id);

                $order->items()->create([
                    'product_id' => $product->id,
                    'seller_id' => $product->seller_id,
                    'title' => $product->title,
                    'price' => $product->price,
                    'qty' => $qty,
                    'subtotal' => $product->price * $qty,
                ]);

                $product->stock = max(0, $product->stock - $qty);
                if ($product->stock === 0) {
                    $product->status = 'sold';
                }
                $product->save();
            }

            return $order;
        });

        session()->forget('cart');

        return redirect()->route('orders.show', $order)
            ->with('success', 'Order placed. Pay cash when you receive it.');
    }
}
