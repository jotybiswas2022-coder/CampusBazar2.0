<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('seller', 'category')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('q')) {
            $query->where('title', 'like', '%' . $request->input('q') . '%');
        }

        $products = $query->paginate(15)->withQueryString();
        $categories = Category::orderBy('name')->get();

        $statusCounts = [
            '' => Product::count(),
            'pending' => Product::where('status', 'pending')->count(),
            'active' => Product::where('status', 'active')->count(),
            'inactive' => Product::where('status', 'inactive')->count(),
            'sold' => Product::where('status', 'sold')->count(),
        ];

        return view('backend.products.index', compact('products', 'categories', 'statusCounts'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,active,inactive,sold'],
        ]);

        $product->update($data);

        return back()->with('success', 'Product status changed to ' . $data['status'] . '.');
    }

    public function destroy(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete('products/' . $product->image);
        }

        $product->delete();

        return back()->with('success', 'Product deleted.');
    }
}
