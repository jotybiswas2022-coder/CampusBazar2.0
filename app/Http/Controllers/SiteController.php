<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function index()
    {
        $categories = Category::withCount(['products' => function ($q) {
            $q->where('status', 'active');
        }])->orderBy('id')->get();

        $products = Product::active()
            ->with('seller', 'category')
            ->latest()
            ->take(8)
            ->get();

        return view('frontend.index', compact('categories', 'products'));
    }

    public function contact()
    {
        $account = \App\Models\User::where('is_admin', 1)->orderByDesc('id')->first();

        return view('frontend.contact', compact('account'));
    }

    public function contactSubmit(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        \App\Models\Contact::create($data);

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Your message was sent successfully!']);
        }

        return redirect()->route('contact.page')->with('success', 'Your message was sent successfully!');
    }
}
