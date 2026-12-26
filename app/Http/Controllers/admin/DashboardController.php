<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'products' => Product::count(),
            'pending_products' => Product::where('status', 'pending')->count(),
            'sold_products' => Product::where('status', 'sold')->count(),
            'orders' => Order::count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'revenue' => Order::where('status', 'delivered')->sum('total'),
            'users' => User::count(),
            'messages' => Message::count(),
            'contacts' => Contact::count(),
        ];

        $recentOrders = Order::with('buyer')->latest()->take(6)->get();
        $recentProducts = Product::with('seller')->latest()->take(6)->get();
        $recentContacts = Contact::latest()->take(5)->get();

        return view('backend.dashboard', compact('stats', 'recentOrders', 'recentProducts', 'recentContacts'));
    }
}
