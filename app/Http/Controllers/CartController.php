<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public const DELIVERY_FEE = 60;
    public const FREE_DELIVERY_FROM = 1000;

    public static function cart(): array
    {
        return session()->get('cart', []);
    }

    public static function count(): int
    {
        return array_sum(static::cart());
    }

    public static function deliveryFee(int $subtotal): int
    {
        return $subtotal >= self::FREE_DELIVERY_FROM || $subtotal === 0 ? 0 : self::DELIVERY_FEE;
    }

    public function index()
    {
        $items = [];
        $subtotal = 0;

        $products = Product::whereIn('id', array_keys(static::cart()))->get()->keyBy('id');

        foreach (static::cart() as $id => $qty) {
            $product = $products->get($id);
            if (! $product) {
                continue;
            }
            $line = $product->price * $qty;
            $subtotal += $line;
            $items[] = ['product' => $product, 'qty' => $qty, 'line' => $line];
        }

        $delivery = static::deliveryFee($subtotal);

        return view('frontend.cart.index', compact('items', 'subtotal', 'delivery'));
    }

    public function add(Request $request, Product $product)
    {
        abort_if($product->status !== 'active', 404);

        $qty = max(1, (int) $request->input('qty', 1));
        $cart = static::cart();
        $current = $cart[$product->id] ?? 0;

        if ($current + $qty > $product->stock) {
            return back()->with('error', 'Only ' . $product->stock . ' item(s) left in stock.');
        }

        $cart[$product->id] = $current + $qty;
        session()->put('cart', $cart);

        if ($request->input('buy_now')) {
            return redirect()->route('cart.index');
        }

        return back()->with('success', 'Item added to cart.');
    }

    public function update(Request $request, Product $product)
    {
        $requested = (int) $request->input('qty', 1);
        $max = max(1, (int) $product->stock);
        $cart = static::cart();

        if ($requested < 1) {
            unset($cart[$product->id]);
            $qty = 0;
        } else {
            $qty = min($requested, $max);
            $cart[$product->id] = $qty;
        }

        session()->put('cart', $cart);

        if ($request->expectsJson()) {
            $subtotal = 0;
            $pieces = 0;
            $products = Product::whereIn('id', array_keys($cart))->get()->keyBy('id');

            foreach ($cart as $id => $q) {
                if ($prod = $products->get($id)) {
                    $subtotal += $prod->price * $q;
                    $pieces += $q;
                }
            }

            $delivery = static::deliveryFee($subtotal);
            $capped = $requested > $max;

            return response()->json([
                'ok' => true,
                'product_id' => $product->id,
                'qty' => $qty,
                'max' => $max,
                'line' => $product->price * $qty,
                'line_formatted' => number_format($product->price * $qty),
                'pieces' => $pieces,
                'subtotal' => $subtotal,
                'subtotal_formatted' => number_format($subtotal),
                'delivery' => $delivery,
                'total' => $subtotal + $delivery,
                'total_formatted' => number_format($subtotal + $delivery),
                'capped' => $capped,
                'message' => $capped
                    ? 'Only ' . $max . ' item(s) left in stock.'
                    : 'Cart updated.',
                'message_type' => $capped ? 'warning' : 'success',
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Cart updated.');
    }

    public function remove(Product $product)
    {
        $cart = static::cart();
        unset($cart[$product->id]);
        session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Item removed from cart.');
    }
}
