@extends('backend.app')

@section('title', 'Orders — Campus Bazar Admin')

@section('content')
@php
    $totalOrders = $statusCounts[''] ?? 0;
    $pendingOrders = $statusCounts['pending'] ?? 0;
    $deliveredOrders = $statusCounts['delivered'] ?? 0;
    $cancelledOrders = $statusCounts['cancelled'] ?? 0;
@endphp

<div class="ad-page ord-page">

    {{-- Hero --}}
    <section class="ord-hero">
        <span class="ord-hero-grid"></span>
        <span class="ord-hero-glow"></span>
        <div class="ord-hero-inner">
            <div class="ord-hero-copy">
                <span class="ord-hero-kicker"><span class="ord-dot"></span> Order management</span>
                <h1 class="ord-hero-title">
                    Orders <span>{{ $totalOrders }}</span>
                </h1>
                <p class="ord-hero-sub">All cash on delivery orders on the site.</p>
                <div class="ord-hero-stats">
                    <span><i class="bi bi-hourglass-split"></i> {{ $pendingOrders }} pending</span>
                    <span><i class="bi bi-truck"></i> {{ $statusCounts['shipped'] ?? 0 }} shipped</span>
                    <span><i class="bi bi-check-circle"></i> {{ $deliveredOrders }} delivered</span>
                    <span><i class="bi bi-x-circle"></i> {{ $cancelledOrders }} cancelled</span>
                </div>
            </div>
            <div class="ord-hero-actions">
                <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" class="ord-hero-btn ord-hero-btn-primary">
                    <i class="bi bi-inbox"></i>
                    Review {{ $pendingOrders }} pending
                </a>
                <a href="{{ route('admin.orders.index') }}" class="ord-hero-btn">
                    <i class="bi bi-arrow-clockwise"></i>
                    All orders
                </a>
            </div>
        </div>
    </section>

    @include('backend.partials.flash')

    {{-- Status tabs --}}
    <div class="ord-tabs">
        @php
            $tabs = [
                '' => ['label' => 'All', 'icon' => 'bi-grid'],
                'pending' => ['label' => 'Pending', 'icon' => 'bi-hourglass-split'],
                'confirmed' => ['label' => 'Confirmed', 'icon' => 'bi-check2-circle'],
                'shipped' => ['label' => 'Shipped', 'icon' => 'bi-truck'],
                'delivered' => ['label' => 'Delivered', 'icon' => 'bi-bag-check'],
                'cancelled' => ['label' => 'Cancelled', 'icon' => 'bi-x-circle'],
            ];
        @endphp
        @foreach ($tabs as $value => $tab)
            <a href="{{ route('admin.orders.index', array_filter(['status' => $value])) }}"
               class="ord-tab {{ request('status', '') === $value ? 'ord-tab-active' : '' }}">
                <i class="bi {{ $tab['icon'] }}"></i>
                <span>{{ $tab['label'] }}</span>
                <span class="ord-tab-count">{{ $statusCounts[$value] ?? 0 }}</span>
            </a>
        @endforeach
    </div>

    {{-- Filter bar --}}
    <div class="ad-card ord-filter-card">
        <form method="GET" class="ord-filter-form">
            <select name="status" class="ad-select ord-status-select">
                <option value="">All statuses</option>
                @foreach (\App\Models\Order::STATUSES as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
            <button type="submit" class="ad-btn ad-btn-primary"><i class="bi bi-funnel"></i> Filter</button>
            <a href="{{ route('admin.orders.index') }}" class="ad-btn"><i class="bi bi-x-lg"></i> Clear</a>
        </form>
    </div>

    {{-- Table card --}}
    <div class="ad-card ord-table-card">
        @if ($orders->isEmpty())
            <div class="ad-empty"><i class="bi bi-receipt"></i> No orders found.</div>
        @else
            <div class="ad-table-wrap">
                <table class="ad-table ord-table">
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Buyer</th>
                            <th class="ord-hide-md">Campus</th>
                            <th class="ord-hide-sm">Items</th>
                            <th>Total</th>
                            <th class="ord-hide-sm">Payment</th>
                            <th>Status</th>
                            <th class="ord-hide-md">Date</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
                            <tr>
                                <td style="font-weight:700;">{{ $order->code }}</td>
                                <td>{{ $order->buyer->name ?? '-' }}</td>
                                <td class="ord-hide-md">{{ $order->campus }}</td>
                                <td class="ord-hide-sm">{{ $order->items_count }}</td>
                                <td class="ord-price">৳ {{ number_format($order->total) }}</td>
                                <td class="ord-hide-sm"><span class="ad-pill">COD</span></td>
                                <td><span class="ad-pill ad-pill-{{ $order->status }}">{{ $order->status }}</span></td>
                                <td class="ord-hide-md">{{ $order->created_at->format('d M') }}</td>
                                <td>
                                    <a href="{{ route('admin.orders.show', $order) }}" class="ad-btn ad-btn-sm">Open</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="ord-pagination">{{ $orders->links() }}</div>
        @endif
    </div>

</div>
@endsection

<style>
/* ========== Orders admin ========== */
.ord-page { max-width: 1400px; margin: 0 auto; }

/* ---------- Hero ---------- */
.ord-hero {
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
.ord-hero-grid {
    position: absolute; inset: 0;
    background-image:
        linear-gradient(rgba(255,255,255,0.05) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,0.05) 1px, transparent 1px);
    background-size: 44px 44px;
    mask-image: radial-gradient(circle at 75% 20%, #000, transparent 72%);
    -webkit-mask-image: radial-gradient(circle at 75% 20%, #000, transparent 72%);
    pointer-events: none;
}
.ord-hero-glow {
    position: absolute;
    width: 240px; height: 240px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(94,234,212,0.4), rgba(94,234,212,0) 70%);
    bottom: -140px; left: 30%;
    pointer-events: none;
}
.ord-hero-inner {
    position: relative;
    display: flex; align-items: center; justify-content: space-between;
    gap: 1.25rem; flex-wrap: wrap;
}
.ord-hero-copy { min-width: 0; flex: 1 1 300px; }
.ord-hero-kicker {
    display: inline-flex; align-items: center; gap: 0.45rem;
    font-size: 0.68rem; font-weight: 800; letter-spacing: 0.12em; text-transform: uppercase;
    color: #FDE68A;
    background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.16);
    padding: 0.25rem 0.65rem; border-radius: 999px; margin-bottom: 0.65rem;
}
.ord-dot {
    width: 6px; height: 6px; border-radius: 50%;
    background: #4ADE80; box-shadow: 0 0 0 3px rgba(74,222,128,0.25);
}
.ord-hero-title {
    font-size: 1.6rem; font-weight: 800; letter-spacing: -0.02em;
    color: #fff; margin: 0 0 0.3rem; line-height: 1.2;
}
.ord-hero-title span { color: #5EEAD4; }
.ord-hero-sub { font-size: 0.9rem; color: rgba(255,255,255,0.78); margin: 0 0 0.85rem; }
.ord-hero-stats {
    display: flex; flex-wrap: wrap; gap: 0.4rem 1rem;
    font-size: 0.78rem; color: rgba(255,255,255,0.85);
}
.ord-hero-stats span { display: inline-flex; align-items: center; gap: 0.35rem; }
.ord-hero-stats i { color: #FCD34D; }
.ord-hero-actions { display: flex; flex-wrap: wrap; gap: 0.6rem; }
.ord-hero-btn {
    display: inline-flex; align-items: center; gap: 0.45rem;
    padding: 0.62rem 1.05rem; border-radius: 11px; font-size: 0.83rem; font-weight: 700;
    color: #fff; text-decoration: none;
    border: 1px solid rgba(255,255,255,0.24); background: rgba(255,255,255,0.08);
    transition: all 0.2s ease; white-space: nowrap;
}
.ord-hero-btn:hover { background: rgba(255,255,255,0.16); color: #fff; transform: translateY(-1px); }
.ord-hero-btn-primary {
    background: linear-gradient(135deg, #FBBF24 0%, #D97706 100%);
    border-color: rgba(255,255,255,0.25); color: #0F172A;
    box-shadow: 0 6px 16px rgba(245,158,11,0.35);
}
.ord-hero-btn-primary:hover { color: #0F172A; filter: brightness(1.05); }

/* ---------- Status tabs ---------- */
.ord-tabs {
    display: flex; flex-wrap: wrap; gap: 0.5rem; margin-bottom: 1.25rem;
}
.ord-tab {
    display: inline-flex; align-items: center; gap: 0.4rem;
    padding: 0.5rem 0.85rem; border-radius: 10px; font-size: 0.8rem; font-weight: 600;
    color: #cbd5e1; text-decoration: none;
    border: 1px solid rgba(255,255,255,0.1); background: rgba(255,255,255,0.03);
    transition: all 0.15s ease;
}
.ord-tab:hover { background: rgba(15,118,110,0.12); border-color: rgba(96,165,250,0.4); color: #CCFBF1; }
.ord-tab-active {
    background: linear-gradient(135deg, #0F766E, #0D5F5A);
    border-color: transparent; color: #fff;
}
.ord-tab-count {
    font-size: 0.7rem; font-weight: 700;
    padding: 0.05rem 0.45rem; border-radius: 999px;
    background: rgba(0,0,0,0.25); color: inherit;
}

/* ---------- Filter card ---------- */
.ord-filter-card { margin-bottom: 1.25rem; }
.ord-filter-form {
    display: flex; flex-wrap: wrap; gap: 0.6rem; align-items: center;
}
.ord-status-select { max-width: 220px; flex: 0 0 auto; }

/* ---------- Table ---------- */
.ord-table-card { padding: 0; overflow: hidden; }
.ord-table-card .ad-table-wrap { border-radius: 0; }
.ord-table th, .ord-table td { white-space: nowrap; }
.ord-price { font-weight: 700; color: #f8fafc; white-space: nowrap; }
.ord-pagination { padding: 0.9rem 1.25rem; }

/* ---------- Responsive ---------- */
@media (max-width: 1024px) {
    .ord-hide-md { display: none; }
}
@media (max-width: 767.98px) {
    .ord-hero { padding: 1.35rem 1.25rem; border-radius: 16px; }
    .ord-hero-title { font-size: 1.3rem; }
    .ord-hero-actions { width: 100%; }
    .ord-hero-actions .ord-hero-btn { flex: 1 1 auto; justify-content: center; }
    .ord-tabs { gap: 0.4rem; }
    .ord-tab { padding: 0.4rem 0.65rem; font-size: 0.75rem; }
    .ord-tab span { display: none; }
    .ord-filter-form { flex-direction: column; align-items: stretch; }
    .ord-status-select { max-width: none; }
    .ord-hide-sm { display: none; }
    .ord-table { font-size: 0.78rem; }
    .ord-table th, .ord-table td { padding: 0.55rem 0.5rem; }
}
@media (max-width: 480px) {
    .ord-hero { padding: 1.1rem 1rem; }
    .ord-hero-title { font-size: 1.15rem; }
}
</style>
