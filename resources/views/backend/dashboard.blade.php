@extends('backend.app')

@section('title', 'Dashboard — Campus Bazar Admin')

@section('content')
<div class="ad-page dash-page">

    {{-- Hero --}}
    <section class="dash-hero">
        <span class="dash-hero-grid"></span>
        <span class="dash-hero-glow"></span>
        <div class="dash-hero-inner">
            <div class="dash-hero-copy">
                <span class="dash-hero-kicker"><span class="dash-dot"></span> Admin overview</span>
                <h1 class="dash-hero-title">
                    Welcome back, <span>{{ auth()->user()->name ?? 'Admin' }}</span>
                </h1>
                <p class="dash-hero-sub">Control products, orders, users and chats from here.</p>
                <div class="dash-hero-stats">
                    <span><i class="bi bi-box-seam"></i> {{ $stats['products'] }} products</span>
                    <span><i class="bi bi-receipt"></i> {{ $stats['orders'] }} orders</span>
                    <span><i class="bi bi-people"></i> {{ $stats['users'] }} users</span>
                </div>
            </div>
            <div class="dash-hero-actions">
                <a href="{{ route('admin.products.index', ['status' => 'pending']) }}" class="dash-hero-btn dash-hero-btn-primary">
                    <i class="bi bi-inbox"></i>
                    Review {{ $stats['pending_products'] }} pending
                </a>
                <a href="{{ route('admin.orders.index') }}" class="dash-hero-btn">
                    <i class="bi bi-receipt"></i>
                    Orders
                </a>
            </div>
        </div>
    </section>

    @include('backend.partials.flash')

    {{-- Stat cards --}}
    <div class="dash-stats">
        <div class="dash-stat" style="--accent:#2DD4BF;--accent-bg:rgba(45,212,191,0.12);">
            <span class="dash-stat-icon"><i class="bi bi-box-seam"></i></span>
            <div class="dash-stat-info">
                <span class="dash-stat-label">Products</span>
                <span class="dash-stat-value">{{ $stats['products'] }}</span>
                <span class="dash-stat-note">{{ $stats['pending_products'] }} pending · {{ $stats['sold_products'] }} sold</span>
            </div>
        </div>
        <div class="dash-stat" style="--accent:#60A5FA;--accent-bg:rgba(96,165,250,0.12);">
            <span class="dash-stat-icon"><i class="bi bi-receipt"></i></span>
            <div class="dash-stat-info">
                <span class="dash-stat-label">Orders</span>
                <span class="dash-stat-value">{{ $stats['orders'] }}</span>
                <span class="dash-stat-note">{{ $stats['pending_orders'] }} pending</span>
            </div>
        </div>
        <div class="dash-stat" style="--accent:#FBBF24;--accent-bg:rgba(251,191,36,0.12);">
            <span class="dash-stat-icon"><i class="bi bi-cash-stack"></i></span>
            <div class="dash-stat-info">
                <span class="dash-stat-label">Delivered sales</span>
                <span class="dash-stat-value">৳ {{ number_format($stats['revenue']) }}</span>
                <span class="dash-stat-note">Cash on delivery only</span>
            </div>
        </div>
        <div class="dash-stat" style="--accent:#A78BFA;--accent-bg:rgba(167,139,250,0.12);">
            <span class="dash-stat-icon"><i class="bi bi-people"></i></span>
            <div class="dash-stat-info">
                <span class="dash-stat-label">Users</span>
                <span class="dash-stat-value">{{ $stats['users'] }}</span>
                <span class="dash-stat-note">Students with accounts</span>
            </div>
        </div>
        <div class="dash-stat" style="--accent:#F472B6;--accent-bg:rgba(244,114,182,0.12);">
            <span class="dash-stat-icon"><i class="bi bi-chat-dots"></i></span>
            <div class="dash-stat-info">
                <span class="dash-stat-label">Chat messages</span>
                <span class="dash-stat-value">{{ $stats['messages'] }}</span>
                <span class="dash-stat-note">{{ $stats['contacts'] }} contact messages</span>
            </div>
        </div>
    </div>

    {{-- Recent orders + newest products --}}
    <div class="dash-cols">
        <div class="ad-card dash-card">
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
                    <table class="ad-table dash-table">
                        <thead>
                            <tr><th>Code</th><th class="dash-hide-sm">Buyer</th><th>Total</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                            @foreach ($recentOrders as $order)
                                <tr>
                                    <td><a href="{{ route('admin.orders.show', $order) }}">{{ $order->code }}</a></td>
                                    <td class="dash-hide-sm">{{ $order->buyer->name ?? '-' }}</td>
                                    <td>৳ {{ number_format($order->total) }}</td>
                                    <td><span class="ad-pill ad-pill-{{ $order->status }}">{{ $order->status }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div class="ad-card dash-card">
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
                    <table class="ad-table dash-table">
                        <thead>
                            <tr><th>Title</th><th class="dash-hide-sm">Seller</th><th>Price</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                            @foreach ($recentProducts as $product)
                                <tr>
                                    <td>
                                        <div class="dash-product-cell">
                                            <span class="dash-product-thumb">
                                                @if($product->image_url)
                                                    <img src="{{ $product->image_url }}" alt="">
                                                @else
                                                    <i class="bi {{ $product->icon }}"></i>
                                                @endif
                                            </span>
                                            <a href="{{ route('shop.show', $product) }}">{{ Str::limit($product->title, 26) }}</a>
                                        </div>
                                    </td>
                                    <td class="dash-hide-sm">{{ $product->seller->name ?? '-' }}</td>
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

    {{-- Recent contact messages --}}
    <div class="ad-card dash-card">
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
                <table class="ad-table dash-table">
                    <thead><tr><th>Name</th><th class="dash-hide-sm">Email</th><th>Message</th><th class="dash-hide-sm">Date</th></tr></thead>
                    <tbody>
                        @foreach ($recentContacts as $contact)
                            <tr>
                                <td>{{ $contact->name }}</td>
                                <td class="dash-hide-sm">{{ $contact->email }}</td>
                                <td>{{ Str::limit($contact->message, 60) }}</td>
                                <td class="dash-hide-sm">{{ $contact->created_at->format('d M Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

</div>
@endsection

<style>
/* ========== Dashboard ========== */
.dash-page { max-width: 1400px; margin: 0 auto; }

/* ---------- Hero ---------- */
.dash-hero {
    position: relative;
    overflow: hidden;
    border-radius: 20px;
    padding: 1.8rem 2rem;
    margin-bottom: 1.25rem;
    color: #fff;
    background:
        radial-gradient(520px 220px at 88% -30%, rgba(245, 158, 11, 0.3), transparent 65%),
        linear-gradient(135deg, #0F766E 0%, #0B504B 55%, #072A27 100%);
    border: 1px solid rgba(255, 255, 255, 0.12);
    box-shadow: 0 18px 40px rgba(7, 42, 39, 0.25);
}
.dash-hero-grid {
    position: absolute;
    inset: 0;
    background-image:
        linear-gradient(rgba(255,255,255,0.05) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,0.05) 1px, transparent 1px);
    background-size: 44px 44px;
    mask-image: radial-gradient(circle at 75% 20%, #000, transparent 72%);
    -webkit-mask-image: radial-gradient(circle at 75% 20%, #000, transparent 72%);
    pointer-events: none;
}
.dash-hero-glow {
    position: absolute;
    width: 240px;
    height: 240px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(94,234,212,0.4), rgba(94,234,212,0) 70%);
    bottom: -140px;
    left: 30%;
    pointer-events: none;
}
.dash-hero-inner {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1.25rem;
    flex-wrap: wrap;
}
.dash-hero-copy { min-width: 0; flex: 1 1 300px; }
.dash-hero-kicker {
    display: inline-flex;
    align-items: center;
    gap: 0.45rem;
    font-size: 0.68rem;
    font-weight: 800;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: #FDE68A;
    background: rgba(255,255,255,0.1);
    border: 1px solid rgba(255,255,255,0.16);
    padding: 0.25rem 0.65rem;
    border-radius: 999px;
    margin-bottom: 0.65rem;
}
.dash-dot {
    width: 6px; height: 6px;
    border-radius: 50%;
    background: #4ADE80;
    box-shadow: 0 0 0 3px rgba(74,222,128,0.25);
}
.dash-hero-title {
    font-size: 1.6rem;
    font-weight: 800;
    letter-spacing: -0.02em;
    color: #fff;
    margin: 0 0 0.3rem;
    line-height: 1.2;
}
.dash-hero-title span { color: #5EEAD4; }
.dash-hero-sub {
    font-size: 0.9rem;
    color: rgba(255,255,255,0.78);
    margin: 0 0 0.85rem;
}
.dash-hero-stats {
    display: flex;
    flex-wrap: wrap;
    gap: 0.4rem 1rem;
    font-size: 0.78rem;
    color: rgba(255,255,255,0.85);
}
.dash-hero-stats span { display: inline-flex; align-items: center; gap: 0.35rem; }
.dash-hero-stats i { color: #FCD34D; }

.dash-hero-actions { display: flex; flex-wrap: wrap; gap: 0.6rem; }
.dash-hero-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.45rem;
    padding: 0.62rem 1.05rem;
    border-radius: 11px;
    font-size: 0.83rem;
    font-weight: 700;
    color: #fff;
    text-decoration: none;
    border: 1px solid rgba(255,255,255,0.24);
    background: rgba(255,255,255,0.08);
    transition: all 0.2s ease;
    white-space: nowrap;
}
.dash-hero-btn:hover {
    background: rgba(255,255,255,0.16);
    color: #fff;
    transform: translateY(-1px);
}
.dash-hero-btn-primary {
    background: linear-gradient(135deg, #FBBF24 0%, #D97706 100%);
    border-color: rgba(255,255,255,0.25);
    color: #0F172A;
    box-shadow: 0 6px 16px rgba(245,158,11,0.35);
}
.dash-hero-btn-primary:hover { color: #0F172A; filter: brightness(1.05); }

/* ---------- Stat cards ---------- */
.dash-stats {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 1rem;
    margin-bottom: 1.25rem;
}
.dash-stat {
    display: flex;
    align-items: center;
    gap: 0.85rem;
    background: linear-gradient(160deg, #16213c, #111a2e);
    border: 1px solid rgba(255,255,255,0.07);
    border-radius: 16px;
    padding: 1.05rem 1.1rem;
    position: relative;
    overflow: hidden;
    transition: all 0.25s ease;
    min-width: 0;
}
.dash-stat::before {
    content: '';
    position: absolute;
    inset: 0 auto 0 0;
    width: 3px;
    background: var(--accent);
    border-radius: 0 3px 3px 0;
}
.dash-stat:hover {
    transform: translateY(-3px);
    border-color: var(--accent);
    box-shadow: 0 12px 28px rgba(0,0,0,0.25);
}
.dash-stat-icon {
    width: 44px;
    height: 44px;
    display: grid;
    place-items: center;
    border-radius: 12px;
    background: var(--accent-bg);
    color: var(--accent);
    font-size: 1.2rem;
    flex-shrink: 0;
}
.dash-stat-info { display: flex; flex-direction: column; min-width: 0; }
.dash-stat-label {
    font-size: 0.68rem;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: #94a3b8;
    font-weight: 700;
}
.dash-stat-value {
    font-size: 1.4rem;
    font-weight: 800;
    color: #f8fafc;
    line-height: 1.15;
    letter-spacing: -0.02em;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.dash-stat-note { font-size: 0.72rem; color: #64748b; margin-top: 0.15rem; }

/* ---------- Cards ---------- */
.dash-cols {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 1.25rem;
    margin-bottom: 1.25rem;
}
.dash-card { margin-bottom: 0; min-width: 0; }
.dash-cols .dash-card { margin-bottom: 0; }

.dash-product-cell { display: flex; align-items: center; gap: 8px; }
.dash-product-thumb {
    width: 30px;
    height: 30px;
    border-radius: 8px;
    overflow: hidden;
    display: grid;
    place-items: center;
    background: #0f3d3a;
    color: #5eead4;
    flex-shrink: 0;
}
.dash-product-thumb img { width: 100%; height: 100%; object-fit: cover; }

.dash-table td { white-space: nowrap; }
.dash-table td:last-child { white-space: normal; }

/* ---------- Responsive ---------- */
@media (max-width: 1200px) {
    .dash-stats { grid-template-columns: repeat(3, 1fr); }
}
@media (max-width: 991.98px) {
    .dash-cols { grid-template-columns: 1fr; }
    .dash-hero-inner { align-items: flex-start; }
}
@media (max-width: 767.98px) {
    .dash-stats { grid-template-columns: repeat(2, 1fr); gap: 0.75rem; }
    .dash-hero { padding: 1.35rem 1.25rem; border-radius: 16px; }
    .dash-hero-title { font-size: 1.3rem; }
    .dash-hero-actions { width: 100%; }
    .dash-hero-actions .dash-hero-btn { flex: 1 1 auto; justify-content: center; }
    .dash-hide-sm { display: none; }
    .dash-stat { padding: 0.9rem; }
    .dash-stat-icon { width: 38px; height: 38px; font-size: 1.05rem; }
    .dash-stat-value { font-size: 1.2rem; }
}
@media (max-width: 420px) {
    .dash-stats { grid-template-columns: 1fr; }
}
</style>
