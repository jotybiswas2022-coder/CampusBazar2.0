@extends('backend.app')

@section('title', 'Dashboard — Campus Bazar Admin')

@section('content')
<div class="ad-page">

    <div class="ad-head">
        <div>
            <h1 class="ad-title">Dashboard</h1>
            <p class="ad-sub">Control products, orders, users and chats from here.</p>
        </div>
        <a href="{{ route('admin.products.index', ['status' => 'pending']) }}" class="ad-btn ad-btn-primary">
            <i class="bi bi-inbox"></i> Review {{ $stats['pending_products'] }} pending product(s)
        </a>
    </div>

    @include('backend.partials.flash')

    <div class="ad-grid mb-3">
        <div class="ad-stat">
            <div class="ad-stat-label"><i class="bi bi-box-seam"></i> Products</div>
            <div class="ad-stat-value">{{ $stats['products'] }}</div>
            <div class="ad-stat-note">{{ $stats['pending_products'] }} waiting for approval · {{ $stats['sold_products'] }} sold</div>
        </div>
        <div class="ad-stat">
            <div class="ad-stat-label"><i class="bi bi-receipt"></i> Orders</div>
            <div class="ad-stat-value">{{ $stats['orders'] }}</div>
            <div class="ad-stat-note">{{ $stats['pending_orders'] }} pending</div>
        </div>
        <div class="ad-stat">
            <div class="ad-stat-label"><i class="bi bi-cash-stack"></i> Delivered sales</div>
            <div class="ad-stat-value">৳ {{ number_format($stats['revenue']) }}</div>
            <div class="ad-stat-note">Cash on delivery only</div>
        </div>
        <div class="ad-stat">
            <div class="ad-stat-label"><i class="bi bi-people"></i> Users</div>
            <div class="ad-stat-value">{{ $stats['users'] }}</div>
            <div class="ad-stat-note">Students with accounts</div>
        </div>
        <div class="ad-stat">
            <div class="ad-stat-label"><i class="bi bi-chat-dots"></i> Chat messages</div>
            <div class="ad-stat-value">{{ $stats['messages'] }}</div>
            <div class="ad-stat-note">{{ $stats['contacts'] }} contact form messages</div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-6">
            <div class="ad-card h-100">
                <div class="ad-card-head">
                    <div>
                        <h2 class="ad-card-title">Recent orders</h2>
                        <p class="ad-card-sub">Latest checkouts on the site.</p>
                    </div>
                    <a href="{{ route('admin.orders.index') }}" class="ad-btn ad-btn-sm">All orders</a>
                </div>

                @if ($recentOrders->isEmpty())
                    <div class="ad-empty"><i class="bi bi-receipt"></i> No orders yet.</div>
                @else
                    <div class="ad-table-wrap">
                        <table class="ad-table">
                            <thead>
                                <tr><th>Code</th><th>Buyer</th><th>Total</th><th>Status</th></tr>
                            </thead>
                            <tbody>
                                @foreach ($recentOrders as $order)
                                    <tr>
                                        <td><a href="{{ route('admin.orders.show', $order) }}">{{ $order->code }}</a></td>
                                        <td>{{ $order->buyer->name ?? '-' }}</td>
                                        <td>৳ {{ number_format($order->total) }}</td>
                                        <td><span class="ad-pill ad-pill-{{ $order->status }}">{{ $order->status }}</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        <div class="col-lg-6">
            <div class="ad-card h-100">
                <div class="ad-card-head">
                    <div>
                        <h2 class="ad-card-title">Newest products</h2>
                        <p class="ad-card-sub">Approve or reject seller listings.</p>
                    </div>
                    <a href="{{ route('admin.products.index') }}" class="ad-btn ad-btn-sm">All products</a>
                </div>

                @if ($recentProducts->isEmpty())
                    <div class="ad-empty"><i class="bi bi-box"></i> No products yet.</div>
                @else
                    <div class="ad-table-wrap">
                        <table class="ad-table">
                            <thead>
                                <tr><th>Title</th><th>Seller</th><th>Price</th><th>Status</th></tr>
                            </thead>
                            <tbody>
                                @foreach ($recentProducts as $product)
                                    <tr>
                                        <td>
                                            <div style="display:flex;align-items:center;gap:8px;">
                                                <span style="width:30px;height:30px;border-radius:8px;overflow:hidden;display:grid;place-items:center;background:#0f3d3a;color:#5eead4;flex-shrink:0;">
                                                    @if($product->image_url)
                                                        <img src="{{ $product->image_url }}" alt="" style="width:100%;height:100%;object-fit:cover;">
                                                    @else
                                                        <i class="bi {{ $product->icon }}"></i>
                                                    @endif
                                                </span>
                                                <a href="{{ route('shop.show', $product) }}">{{ Str::limit($product->title, 26) }}</a>
                                            </div>
                                        </td>
                                        <td>{{ $product->seller->name ?? '-' }}</td>
                                        <td>৳ {{ number_format($product->price) }}</td>
                                        <td><span class="ad-pill ad-pill-{{ $product->status }}">{{ $product->status }}</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="ad-card mt-3">
        <div class="ad-card-head">
            <div>
                <h2 class="ad-card-title">Recent contact messages</h2>
                <p class="ad-card-sub">From the public contact form.</p>
            </div>
            <a href="{{ route('admin.contacts.index') }}" class="ad-btn ad-btn-sm">View all</a>
        </div>

        @if ($recentContacts->isEmpty())
            <div class="ad-empty"><i class="bi bi-inbox"></i> No messages yet.</div>
        @else
            <div class="ad-table-wrap">
                <table class="ad-table">
                    <thead><tr><th>Name</th><th>Email</th><th>Message</th><th>Date</th></tr></thead>
                    <tbody>
                        @foreach ($recentContacts as $contact)
                            <tr>
                                <td>{{ $contact->name }}</td>
                                <td>{{ $contact->email }}</td>
                                <td>{{ Str::limit($contact->message, 60) }}</td>
                                <td>{{ $contact->created_at->format('d M Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

</div>
@endsection
