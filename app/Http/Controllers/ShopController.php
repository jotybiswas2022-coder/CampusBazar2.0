<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::active()->with('seller', 'category');

        if ($request->filled('q')) {
            $term = $request->input('q');
            $query->where(function ($q) use ($term) {
                $q->where('title', 'like', "%{$term}%")
                    ->orWhere('description', 'like', "%{$term}%");
            });
        }

        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->input('category'))
                    ->orWhere('id', $request->input('category'));
            });
        }

        if ($request->filled('location')) {
            $query->where('location', $request->input('location'));
        }

        match ($request->input('sort')) {
            'price_low' => $query->orderBy('price'),
            'price_high' => $query->orderByDesc('price'),
            default => $query->latest(),
        };

        $products = $query->paginate(12)->withQueryString();
        $categories = Category::withCount('products')->orderBy('name')->get();
        $locations = \App\Support\BangladeshLocations::all();
        $selectedLocation = $request->input('location');
        $totalProducts = Product::active()->count();

        return view('frontend.shop.index', compact('products', 'categories', 'locations', 'selectedLocation', 'totalProducts'));
    }

    public function show(Product $product)
    {
        abort_if($product->status === 'inactive', 404);

        $product->load('seller', 'category');

        $related = Product::active()
            ->where('id', '!=', $product->id)
            ->when($product->category_id, fn ($q) => $q->where('category_id', $product->category_id))
            ->take(4)
            ->get();

        return view('frontend.shop.show', compact('product', 'related'));
    }
}
