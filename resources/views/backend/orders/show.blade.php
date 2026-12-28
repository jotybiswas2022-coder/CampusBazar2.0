@extends('backend.app')

@section('title', 'Order ' . $order->code . ' — Campus Bazar Admin')

@section('content')
<div class="ad-page ord-show-page">

    {{-- Hero header --}}
    <section class="ord-show-hero">
        <span class="ord-show-hero-grid"></span>
        <div class="ord-show-hero-inner">
            <div class="ord-show-hero-copy">
                <a href="{{ route('admin.orders.index') }}" class="ord-back-link"><i class="bi bi-arrow-left"></i> All orders</a>
                <span class="ord-show-kicker"><span class="ord-dot"></span> Order detail</span>
                <h1 class="ord-show-title">Order {{ $order->code }}</h1>
                <p class="ord-show-sub">
                    Placed {{ $order->created_at->format('d M Y, h:i A') }} by {{ $order->buyer->name ?? 'deleted user' }}
                </p>
                <div class="ord-show-stats">
                    <span><i class="bi bi-box-seam"></i> {{ $order->items->count() }} item(s)</span>
                    <span><i class="bi bi-geo-alt"></i> {{ $order->campus }}</span>
                    <span><i class="bi bi-cash"></i> ৳ {{ number_format($order->total) }}</span>
                </div>
            </div>
            <div class="ord-show-actions">
                <span class="ad-pill ad-pill-{{ $order->status }}" style="font-size:0.85rem;padding:0.4rem 0.9rem;">{{ $order->status }}</span>
            </div>
        </div>
    </section>

    @include('backend.partials.flash')

    <div class="ord-show-grid">
        <div class="ord-show-main">
            {{-- Items card --}}
            <div class="ad-card">
                <div class="ad-card-head">
                    <div>
                        <h2 class="ad-card-title">Items</h2>
                        <p class="ad-card-sub">Products included in this order.</p>
                    </div>
                </div>
                <div class="ad-table-wrap">
                    <table class="ad-table ord-items-table">
                        <thead>
                            <tr><th>Item</th><th class="ord-hide-sm">Seller</th><th>Price</th><th>Qty</th><th>Total</th><th>Sale</th></tr>
                        </thead>
                        <tbody>
                            @foreach ($order->items as $item)
                                <tr>
                                    <td>
                                        <div class="ord-item-cell">
                                            <span class="ord-item-thumb">
                                                @if($item->product?->image_url)
                                                    <img src="{{ $item->product->image_url }}" alt="">
                                                @else
                                                    <i class="bi {{ $item->product?->icon ?? 'bi-box' }}"></i>
                                                @endif
                                            </span>
                                            <span class="ord-item-title">{{ $item->title }}</span>
                                        </div>
                                    </td>
                                    <td class="ord-hide-sm">{{ $item->seller->name ?? '-' }}</td>
                                    <td>৳ {{ number_format($item->price) }}</td>
                                    <td>{{ $item->qty }}</td>
                                    <td style="font-weight:700;">৳ {{ number_format($item->subtotal) }}</td>
                                    <td>
                                        @if ($item->isSold())
                                            <span class="ad-pill ad-pill-delivered">Sold</span>
                                        @elseif ($order->status === 'cancelled')
                                            <span class="ad-pill ad-pill-cancelled">Cancelled</span>
                                        @else
                                            <span class="ad-pill ad-pill-pending">Seller pending</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="ord-totals">
                    <span>Subtotal: ৳ {{ number_format($order->subtotal) }}</span>
                    <span>Delivery: {{ $order->delivery_fee === 0 ? 'Free' : '৳ ' . number_format($order->delivery_fee) }}</span>
                    <span class="ord-total">Total: ৳ {{ number_format($order->total) }}</span>
                </div>
            </div>

            {{-- Delivery details card --}}
            <div class="ad-card">
                <div class="ad-card-head">
                    <div>
                        <h2 class="ad-card-title">Delivery details</h2>
                        <p class="ad-card-sub">Where to send this order.</p>
                    </div>
                </div>
                <div class="ord-details-grid">
                    <div class="ord-detail"><span class="ord-detail-label">Name</span><span class="ord-detail-value">{{ $order->receiver_name }}</span></div>
                    <div class="ord-detail"><span class="ord-detail-label">Phone</span><span class="ord-detail-value">{{ $order->phone }}</span></div>
                    <div class="ord-detail"><span class="ord-detail-label">Campus</span><span class="ord-detail-value">{{ $order->campus }}</span></div>
                    <div class="ord-detail"><span class="ord-detail-label">Address</span><span class="ord-detail-value">{{ $order->address }}</span></div>
                    @if ($order->note)
                        <div class="ord-detail ord-detail-full"><span class="ord-detail-label">Note</span><span class="ord-detail-value">{{ $order->note }}</span></div>
                    @endif
                    <div class="ord-detail"><span class="ord-detail-label">Payment</span><span class="ord-detail-value">Cash on Delivery</span></div>
                </div>
            </div>
        </div>

        <div class="ord-show-side">
            <div class="ad-card">
                <div class="ad-card-head">
                    <div>
                        <h2 class="ad-card-title">Change status</h2>
                        <p class="ad-card-sub">Update the order state.</p>
                    </div>
                </div>
                <form action="{{ route('admin.orders.status', $order) }}" method="POST" class="ord-status-form">
                    @csrf
                    <select name="status" class="ad-select mb-2">
                        @foreach (\App\Models\Order::STATUSES as $status)
                            <option value="{{ $status }}" @selected($order->status === $status)>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="ad-btn ad-btn-primary w-100">Update order</button>
                </form>
                <p class="ord-status-note">
                    A product becomes sold after its seller confirms the sale. Cancelling an order puts confirmed stock back to the seller.
                </p>
            </div>

            <a href="{{ route('admin.orders.index') }}" class="ad-btn w-100 ord-back-btn"><i class="bi bi-arrow-left"></i> Back to orders</a>
        </div>
    </div>

</div>
@endsection

<style>
/* ========== Order detail admin ========== */
.ord-show-page { max-width: 1200px; margin: 0 auto; }

.ord-show-hero {
    position: relative;
    overflow: hidden;
    border-radius: 20px;
    padding: 1.6rem 2rem;
    margin-bottom: 1.25rem;
    color: #fff;
    background:
        radial-gradient(520px 220px at 88% -30%, rgba(245, 158, 11, 0.3), transparent 65%),
        linear-gradient(135deg, #0F766E 0%, #0B504B 55%, #072A27 100%);
    border: 1px solid rgba(255, 255, 255, 0.12);
    box-shadow: 0 18px 40px rgba(7, 42, 39, 0.25);
}
.ord-show-hero-grid {
    position: absolute; inset: 0;
    background-image:
        linear-gradient(rgba(255,255,255,0.05) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,0.05) 1px, transparent 1px);
    background-size: 44px 44px;
    mask-image: radial-gradient(circle at 75% 20%, #000, transparent 72%);
    -webkit-mask-image: radial-gradient(circle at 75% 20%, #000, transparent 72%);
    pointer-events: none;
}
.ord-show-hero-inner {
    position: relative;
    display: flex; align-items: center; justify-content: space-between;
    gap: 1.25rem; flex-wrap: wrap;
}
.ord-back-link {
    display: inline-flex; align-items: center; gap: 0.35rem;
    font-size: 0.78rem; color: rgba(255,255,255,0.75);
    text-decoration: none; margin-bottom: 0.5rem;
}
.ord-back-link:hover { color: #fff; }
.ord-show-kicker {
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
.ord-show-title {
    font-size: 1.6rem; font-weight: 800; letter-spacing: -0.02em;
    color: #fff; margin: 0 0 0.3rem; line-height: 1.2;
}
.ord-show-sub { font-size: 0.9rem; color: rgba(255,255,255,0.78); margin: 0 0 0.85rem; }
.ord-show-stats {
    display: flex; flex-wrap: wrap; gap: 0.4rem 1rem;
    font-size: 0.78rem; color: rgba(255,255,255,0.85);
}
.ord-show-stats span { display: inline-flex; align-items: center; gap: 0.35rem; }
.ord-show-stats i { color: #FCD34D; }
.ord-show-actions { display: flex; flex-wrap: wrap; gap: 0.6rem; align-items: center; }

.ord-show-grid {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 320px;
    gap: 1.25rem;
    align-items: start;
}
.ord-show-main { min-width: 0; }
.ord-show-side { min-width: 0; }

.ord-items-table th, .ord-items-table td { white-space: nowrap; }
.ord-item-cell { display: flex; align-items: center; gap: 8px; min-width: 0; }
.ord-item-thumb {
    width: 32px; height: 32px; border-radius: 8px; overflow: hidden;
    display: grid; place-items: center; flex-shrink: 0;
    background: #0f3d3a; color: #5eead4; font-size: 0.9rem;
}
.ord-item-thumb img { width: 100%; height: 100%; object-fit: cover; }
.ord-item-title { font-weight: 600; color: #e2e8f0; }

.ord-totals {
    display: flex; flex-wrap: wrap; gap: 1rem;
    justify-content: flex-end; margin-top: 0.85rem;
    font-size: 0.85rem; color: #94a3b8;
    padding-top: 0.85rem; border-top: 1px solid rgba(255,255,255,0.06);
}
.ord-total { color: #f8fafc; font-weight: 700; }

.ord-details-grid {
    display: grid; grid-template-columns: repeat(2, 1fr); gap: 0.75rem 1rem;
}
.ord-detail { display: flex; flex-direction: column; gap: 0.15rem; }
.ord-detail-full { grid-column: 1 / -1; }
.ord-detail-label { font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.07em; color: #94a3b8; font-weight: 700; }
.ord-detail-value { font-size: 0.88rem; color: #e2e8f0; }

.ord-status-form { display: flex; flex-direction: column; gap: 0.5rem; }
.ord-status-note { font-size: 0.75rem; color: #64748b; margin: 0.75rem 0 0; }
.ord-back-btn { justify-content: center; }

/* ---------- Responsive ---------- */
@media (max-width: 991.98px) {
    .ord-show-grid { grid-template-columns: 1fr; }
    .ord-show-hero-inner { align-items: flex-start; }
}
@media (max-width: 767.98px) {
    .ord-show-hero { padding: 1.35rem 1.25rem; border-radius: 16px; }
    .ord-show-title { font-size: 1.3rem; }
    .ord-hide-sm { display: none; }
    .ord-details-grid { grid-template-columns: 1fr; }
    .ord-items-table { font-size: 0.78rem; }
    .ord-items-table th, .ord-items-table td { padding: 0.55rem 0.5rem; }
    .ord-totals { flex-direction: column; gap: 0.35rem; align-items: flex-start; }
}
@media (max-width: 480px) {
    .ord-show-hero { padding: 1.1rem 1rem; }
    .ord-show-title { font-size: 1.15rem; }
}
</style>
