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
        $qty = (int) $request->input('qty', 1);
        $cart = static::cart();

        if ($qty < 1) {
            unset($cart[$product->id]);
        } else {
            $cart[$product->id] = min($qty, max(1, $product->stock));
        }

        session()->put('cart', $cart);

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
