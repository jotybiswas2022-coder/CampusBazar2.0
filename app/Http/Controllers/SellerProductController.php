<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SellerProductController extends Controller
{
    public function index()
    {
        $base = Product::where('seller_id', auth()->id());

        $stats = [
            'total' => (clone $base)->count(),
            'active' => (clone $base)->where('status', 'active')->count(),
            'pending' => (clone $base)->where('status', 'pending')->count(),
            'sold' => (clone $base)->where('status', 'sold')->count(),
        ];

        $products = (clone $base)
            ->with('category')
            ->latest()
            ->paginate(9);

        return view('frontend.seller.index', compact('products', 'stats'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('frontend.seller.form', ['product' => new Product(), 'categories' => $categories]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        unset($data['image']);

        if ($name = $this->storeImage($request)) {
            $data['image'] = $name;
        }

        Product::create([
            ...$data,
            'seller_id' => auth()->id(),
            'slug' => Product::makeSlug($data['title']),
            'status' => auth()->user()->is_admin ? 'active' : 'pending',
        ]);

        return redirect()->route('seller.products')
            ->with('success', auth()->user()->is_admin
                ? 'Product published.'
                : 'Product submitted. Admin will review it before it goes live.');
    }

    public function edit(Product $product)
    {
        abort_unless($product->seller_id === auth()->id(), 403);

        return view('frontend.seller.form', [
            'product' => $product,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Product $product)
    {
        abort_unless($product->seller_id === auth()->id(), 403);

        $data = $this->validated($request);
        unset($data['image']);

        if ($request->hasFile('image')) {
            $data['image'] = $this->storeImage($request, $product->image);
        }

        if ($data['title'] !== $product->title) {
            $data['slug'] = Product::makeSlug($data['title']);
        }

        if (! auth()->user()->is_admin) {
            $data['status'] = 'pending';
        }

        $product->update($data);

        return redirect()->route('seller.products')->with('success', 'Product updated.');
    }

    public function destroy(Product $product)
    {
        abort_unless($product->seller_id === auth()->id(), 403);

        if ($product->image) {
            Storage::disk('public')->delete('products/' . $product->image);
        }

        $product->delete();

        return redirect()->route('seller.products')->with('success', 'Product deleted.');
    }

    protected function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'description' => ['required', 'string', 'max:2000'],
            'price' => ['required', 'integer', 'min:1', 'max:1000000'],
            'old_price' => ['nullable', 'integer', 'min:1', 'max:1000000', 'gte:price'],
            'stock' => ['required', 'integer', 'min:1', 'max:10000'],
            'condition' => ['required', 'in:new,used'],
            'location' => ['required', 'string', 'in:' . implode(',', \App\Support\BangladeshLocations::all())],
            'icon' => ['nullable', 'string', 'max:50'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
    }

    protected function storeImage(Request $request, ?string $old = null): ?string
    {
        if (! $request->hasFile('image')) {
            return null;
        }

        if ($old) {
            Storage::disk('public')->delete('products/' . $old);
        }

        $file = $request->file('image');
        $name = Str::random(24) . '.' . strtolower($file->getClientOriginalExtension());
        $file->storeAs('products', $name, 'public');

        return $name;
    }
}
