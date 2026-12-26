@extends('frontend.app')

@section('title', 'My Orders — Campus Bazar')

@section('content')
@php
    $awaitingSales = auth()->user()->awaitingSalesCount();
    $statusMeta = [
        'pending' => ['label' => 'Pending', 'icon' => 'bi-hourglass-split'],
        'confirmed' => ['label' => 'Confirmed', 'icon' => 'bi-check2-circle'],
        'shipped' => ['label' => 'Shipped', 'icon' => 'bi-truck'],
        'delivered' => ['label' => 'Delivered', 'icon' => 'bi-patch-check-fill'],
        'cancelled' => ['label' => 'Cancelled', 'icon' => 'bi-x-circle'],
    ];
@endphp

<div class="cb-page cb-orders">
    <div class="container">

        {{-- Hero --}}
        <section class="cb-ord-hero">
            <span class="cb-ord-hero-grid"></span>
            <span class="cb-ord-hero-glow"></span>
            <div class="cb-ord-hero-inner">
                <div class="cb-ord-hero-copy">
                    <div class="cb-ord-crumb">
                        <a href="{{ url('/') }}">Home</a>
                        <i class="bi bi-chevron-right"></i>
                        <span>My orders</span>
                    </div>
                    <span class="cb-ord-kicker"><i class="bi bi-receipt"></i> Order history</span>
                    <h1 class="cb-ord-h1">My <span>orders</span></h1>
                    <p class="cb-ord-sub">Items you bought. Payment is cash on delivery.</p>
                    <div class="cb-ord-stats">
                        <span><i class="bi bi-bag"></i> <b>{{ $stats['total'] }}</b> order(s)</span>
                        <span><i class="bi bi-hourglass-split"></i> <b>{{ $stats['active'] }}</b> in progress</span>
                        <span><i class="bi bi-patch-check-fill"></i> <b>{{ $stats['delivered'] }}</b> delivered</span>
                        <span><i class="bi bi-cash-coin"></i> ৳ <b>{{ number_format($stats['spent']) }}</b> spent</span>
                    </div>
                </div>

                <div class="cb-ord-hero-actions">
                    <a href="{{ route('orders.sales') }}" class="cb-ord-btn cb-ord-btn--glass">
                        <span class="cb-ord-btn-ico"><i class="bi bi-graph-up-arrow"></i></span>
                        <span>My sales</span>
                        @if ($awaitingSales > 0)
                            <span class="cb-ord-count-badge">{{ $awaitingSales }}</span>
                        @endif
                    </a>
                    <a href="{{ route('shop.index') }}" class="cb-ord-btn cb-ord-btn--amber">
                        <span class="cb-ord-btn-ico"><i class="bi bi-bag-plus"></i></span>
                        <span>Start shopping</span>
                        <i class="bi bi-arrow-right cb-ord-btn-arrow"></i>
                    </a>
                </div>
            </div>
        </section>

        @include('frontend.partials.flash')

        @if ($orders->isEmpty())
            <div class="cb-ord-empty">
                <span class="cb-ord-empty-icon"><i class="bi bi-receipt"></i></span>
                <h3>No orders yet</h3>
                <p>Your orders will appear here after checkout.</p>
                <a href="{{ route('shop.index') }}" class="cb-btn cb-btn-amber">
                    <i class="bi bi-bag"></i> Start shopping
                </a>
            </div>
        @else
            <div class="cb-ord-head">
                <div>
                    <span class="cb-ord-head-kicker">Purchases</span>
                    <h2>Your orders</h2>
                </div>
                <p class="cb-ord-count">
                    @if ($orders->firstItem() === $orders->lastItem())
                        Showing <strong>{{ $orders->total() }}</strong> {{ \Illuminate\Support\Str::plural('order', $orders->total()) }}
                    @else
                        Showing <strong>{{ $orders->firstItem() }}–{{ $orders->lastItem() }}</strong>
                        of <strong>{{ $orders->total() }}</strong> orders
                    @endif
                </p>
            </div>

            <div class="cb-ord-list">
                @foreach ($orders as $order)
                    @php
                        $status = $statusMeta[$order->status] ?? ['label' => ucfirst($order->status), 'icon' => 'bi-circle'];
                        $items = $order->items;
                        $first = $items->first();
                        $extra = max(0, $items->count() - 1);
                    @endphp
                    <article class="cb-ord-card">
                        <div class="cb-ord-top">
                            <div class="cb-ord-code-wrap">
                                <span class="cb-ord-code-ico"><i class="bi bi-receipt"></i></span>
                                <div>
                                    <span class="cb-ord-code">{{ $order->code }}</span>
                                    <span class="cb-ord-date">
                                        <i class="bi bi-clock"></i> {{ $order->created_at->format('d M Y, h:i A') }}
                                    </span>
                                </div>
                            </div>
                            <span class="cb-ord-status cb-ord-status--{{ $order->status }}">
                                <i class="bi {{ $status['icon'] }}"></i> {{ $status['label'] }}
                            </span>
                        </div>

                        <div class="cb-ord-mid">
                            <div class="cb-ord-thumbs">
                                @foreach ($items->take(4) as $item)
                                    <span class="cb-ord-thumb">
                                        @if ($item->product?->image_url)
                                            <img src="{{ $item->product->image_url }}" alt="{{ $item->title }}" loading="lazy">
                                        @else
                                            <i class="bi {{ $item->product?->icon ?? 'bi-box' }}"></i>
                                        @endif
                                    </span>
                                @endforeach
                                @if ($items->count() > 4)
                                    <span class="cb-ord-thumb cb-ord-thumb--more">+{{ $items->count() - 4 }}</span>
                                @endif
                            </div>
                            <div class="cb-ord-names">
                                <strong>{{ $first->title ?? 'Order items' }}</strong>
                                @if ($extra > 0)
                                    <small>+ {{ $extra }} more {{ \Illuminate\Support\Str::plural('item', $extra) }}</small>
                                @endif
                            </div>
                        </div>

                        <div class="cb-ord-foot">
                            <div class="cb-ord-facts">
                                <span>
                                    <small>Items</small>
                                    <strong>{{ $order->items_count }}</strong>
                                </span>
                                <span>
                                    <small>Payment</small>
                                    <strong>Cash on delivery</strong>
                                </span>
                                <span>
                                    <small>Total</small>
                                    <strong class="is-total">৳ {{ number_format($order->total) }}</strong>
                                </span>
                            </div>
                            <a href="{{ route('orders.show', $order) }}" class="cb-ord-view">
                                <span class="cb-ord-view-ico"><i class="bi bi-eye"></i></span>
                                View order
                                <i class="bi bi-arrow-right cb-ord-view-arrow"></i>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="cb-ord-pager">{{ $orders->links() }}</div>
        @endif

    </div>
</div>

<style>
    .cb-page.cb-orders {
        padding: 1.35rem 0 3.25rem;
        background:
            radial-gradient(900px 320px at 12% 0%, rgba(204, 251, 241, 0.55), transparent 65%),
            #F8FAFC;
    }

    /* ---------- Hero ---------- */
    .cb-ord-hero {
        position: relative;
        overflow: hidden;
        border-radius: 24px;
        padding: 1.9rem 2rem;
        color: #fff;
        background:
            radial-gradient(520px 200px at 88% -30%, rgba(245, 158, 11, 0.32), transparent 65%),
            linear-gradient(135deg, #0F766E 0%, #0B504B 55%, #072A27 100%);
        border: 1px solid rgba(255, 255, 255, 0.12);
        box-shadow: 0 22px 46px rgba(7, 42, 39, 0.22);
    }
    .cb-ord-hero-grid {
        position: absolute;
        inset: 0;
        background-image:
            linear-gradient(rgba(255, 255, 255, 0.05) 1px, transparent 1px),
            linear-gradient(90deg, rgba(255, 255, 255, 0.05) 1px, transparent 1px);
        background-size: 44px 44px;
        mask-image: radial-gradient(circle at 75% 20%, #000, transparent 72%);
        -webkit-mask-image: radial-gradient(circle at 75% 20%, #000, transparent 72%);
        pointer-events: none;
    }
    .cb-ord-hero-glow {
        position: absolute;
        width: 260px;
        height: 260px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(94, 234, 212, 0.45), rgba(94, 234, 212, 0) 70%);
        bottom: -150px;
        left: 32%;
        pointer-events: none;
    }
    .cb-ord-hero-inner {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1.5rem;
        flex-wrap: wrap;
    }
    .cb-ord-hero-copy { min-width: 0; flex: 1 1 320px; }
    .cb-ord-crumb {
        display: flex;
        align-items: center;
        gap: 0.4rem;
        font-size: 0.76rem;
        color: rgba(255, 255, 255, 0.65);
        margin-bottom: 0.75rem;
    }
    .cb-ord-crumb a { color: #A7F3D0; text-decoration: none; }
    .cb-ord-crumb a:hover { color: #fff; }
    .cb-ord-crumb i { font-size: 0.6rem; opacity: 0.7; }
    .cb-ord-kicker {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        font-size: 0.66rem;
        font-weight: 800;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: #FDE68A;
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.16);
        border-radius: 999px;
        padding: 0.3rem 0.75rem;
    }
    .cb-ord-kicker i { color: #F59E0B; font-size: 0.7rem; }
    .cb-page .cb-ord-h1 {
        font-size: clamp(1.7rem, 3.4vw, 2.45rem);
        font-weight: 800;
        line-height: 1.1;
        letter-spacing: -0.03em;
        margin: 0.75rem 0 0.55rem;
        color: #fff;
    }
    .cb-ord-h1 span { color: #FBBF24; }
    .cb-ord-sub {
        font-size: 0.9rem;
        line-height: 1.65;
        color: rgba(255, 255, 255, 0.78);
        margin: 0 0 1.05rem;
        max-width: 48ch;
    }
    .cb-ord-stats { display: flex; flex-wrap: wrap; gap: 0.4rem; }
    .cb-ord-stats span {
        display: inline-flex;
        align-items: center;
        gap: 0.32rem;
        font-size: 0.72rem;
        font-weight: 600;
        color: #D1FAE5;
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.16);
        border-radius: 999px;
        padding: 0.3rem 0.68rem;
        white-space: nowrap;
    }
    .cb-ord-stats i { font-size: 0.68rem; color: #5EEAD4; }
    .cb-ord-stats b { color: #fff; font-weight: 800; }

    .cb-ord-hero-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.55rem;
        align-items: center;
    }
    .cb-ord-btn {
        position: relative;
        overflow: hidden;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.45rem;
        height: 48px;
        padding: 0 0.9rem 0 0.55rem;
        border-radius: 15px;
        font-size: 0.86rem;
        font-weight: 800;
        letter-spacing: -0.01em;
        text-decoration: none;
        white-space: nowrap;
        transition: transform 0.22s ease, box-shadow 0.22s ease, filter 0.22s ease, background 0.22s ease;
    }
    .cb-ord-btn:hover { transform: translateY(-2px); }
    .cb-ord-btn-ico {
        width: 34px;
        height: 34px;
        display: grid;
        place-items: center;
        border-radius: 11px;
        font-size: 0.95rem;
        flex-shrink: 0;
        transition: transform 0.22s ease;
    }
    .cb-ord-btn:hover .cb-ord-btn-ico { transform: scale(1.06) rotate(-4deg); }
    .cb-ord-btn-arrow { font-size: 0.8rem; transition: transform 0.22s ease; }
    .cb-ord-btn:hover .cb-ord-btn-arrow { transform: translateX(3px); }
    .cb-page .cb-ord-btn--amber {
        background: linear-gradient(135deg, #FDE68A 0%, #FBBF24 45%, #F59E0B 100%);
        color: #0F172A;
        border: 1px solid rgba(255, 255, 255, 0.5);
        box-shadow: 0 12px 26px rgba(245, 158, 11, 0.42), inset 0 1px 0 rgba(255, 255, 255, 0.55);
    }
    .cb-ord-btn--amber::before {
        content: '';
        position: absolute;
        top: 0;
        left: -70%;
        width: 45%;
        height: 100%;
        background: linear-gradient(100deg, transparent, rgba(255, 255, 255, 0.6), transparent);
        transform: skewX(-18deg);
        transition: left 0.55s ease;
        pointer-events: none;
    }
    .cb-ord-btn--amber:hover::before { left: 130%; }
    .cb-ord-btn--amber .cb-ord-btn-ico { background: rgba(15, 23, 42, 0.12); color: #0F172A; }
    .cb-page .cb-ord-btn--amber:hover {
        color: #0F172A;
        filter: brightness(1.04);
        box-shadow: 0 16px 30px rgba(245, 158, 11, 0.5), inset 0 1px 0 rgba(255, 255, 255, 0.6);
    }
    .cb-page .cb-ord-btn--glass {
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.26);
        color: #fff;
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.18);
    }
    .cb-ord-btn--glass .cb-ord-btn-ico { background: rgba(255, 255, 255, 0.16); color: #FDE68A; }
    .cb-page .cb-ord-btn--glass:hover {
        background: rgba(255, 255, 255, 0.22);
        color: #fff;
        box-shadow: 0 10px 24px rgba(0, 0, 0, 0.22), inset 0 1px 0 rgba(255, 255, 255, 0.25);
    }
    .cb-ord-count-badge {
        display: inline-grid;
        place-items: center;
        min-width: 20px;
        height: 20px;
        padding: 0 6px;
        border-radius: 999px;
        background: #EF4444;
        color: #fff;
        font-size: 0.66rem;
        font-weight: 800;
        box-shadow: 0 0 0 2px rgba(255, 255, 255, 0.18);
    }

    /* ---------- Section head ---------- */
    .cb-ord-head {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 0.6rem 1rem;
        flex-wrap: wrap;
        margin: 1.6rem 0 0.9rem;
    }
    .cb-ord-head-kicker {
        display: inline-flex;
        font-size: 0.64rem;
        font-weight: 800;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: #0F766E;
        background: #F0FDFA;
        border: 1px solid #CCFBF1;
        border-radius: 999px;
        padding: 0.22rem 0.6rem;
        margin-bottom: 0.35rem;
    }
    .cb-ord-head h2 {
        font-size: clamp(1.2rem, 2.2vw, 1.55rem);
        font-weight: 800;
        margin: 0;
        color: #0B1220;
    }
    .cb-ord-count { margin: 0; font-size: 0.82rem; color: #64748B; }
    .cb-ord-count strong { color: #0F172A; font-weight: 700; }

    /* ---------- Order cards ---------- */
    .cb-ord-list { display: flex; flex-direction: column; gap: 0.85rem; }
    .cb-ord-card {
        background: #fff;
        border: 1px solid #E2E8F0;
        border-radius: 20px;
        padding: 1rem 1.15rem;
        box-shadow: 0 12px 30px rgba(15, 23, 42, 0.05);
        transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease;
    }
    .cb-ord-card:hover {
        transform: translateY(-3px);
        border-color: #99F6E4;
        box-shadow: 0 18px 40px rgba(15, 118, 110, 0.12);
    }
    .cb-ord-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.6rem;
        flex-wrap: wrap;
        padding-bottom: 0.8rem;
        border-bottom: 1px solid #F1F5F9;
    }
    .cb-ord-code-wrap {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        min-width: 0;
    }
    .cb-ord-code-ico {
        width: 38px;
        height: 38px;
        display: grid;
        place-items: center;
        border-radius: 12px;
        background: linear-gradient(135deg, #F0FDFA, #CCFBF1);
        border: 1px solid #99F6E4;
        color: #0F766E;
        font-size: 1rem;
        flex-shrink: 0;
    }
    .cb-ord-code-wrap > div { display: flex; flex-direction: column; min-width: 0; }
    .cb-ord-code {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        font-size: 1rem;
        font-weight: 800;
        color: #0B1220;
        letter-spacing: -0.01em;
        line-height: 1.25;
    }
    .cb-ord-date {
        display: inline-flex;
        align-items: center;
        gap: 0.28rem;
        font-size: 0.72rem;
        color: #64748B;
    }
    .cb-ord-date i { color: #94A3B8; font-size: 0.7rem; }

    .cb-ord-status {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        font-size: 0.7rem;
        font-weight: 800;
        letter-spacing: 0.02em;
        padding: 0.34rem 0.7rem;
        border-radius: 999px;
        white-space: nowrap;
    }
    .cb-ord-status i { font-size: 0.7rem; }
    .cb-ord-status--pending { background: #FEF3C7; color: #92400E; border: 1px solid #FDE68A; }
    .cb-ord-status--confirmed { background: #CCFBF1; color: #0F766E; border: 1px solid #99F6E4; }
    .cb-ord-status--shipped { background: #E0E7FF; color: #4338CA; border: 1px solid #C7D2FE; }
    .cb-ord-status--delivered { background: #DCFCE7; color: #15803D; border: 1px solid #BBF7D0; }
    .cb-ord-status--cancelled { background: #FEE2E2; color: #B91C1C; border: 1px solid #FECACA; }

    .cb-ord-mid {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.8rem 0;
        min-width: 0;
    }
    .cb-ord-thumbs { display: flex; align-items: center; flex-shrink: 0; }
    .cb-ord-thumb {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        overflow: hidden;
        display: grid;
        place-items: center;
        background: linear-gradient(140deg, #F0FDFA, #CCFBF1);
        border: 2px solid #fff;
        box-shadow: 0 4px 10px rgba(15, 23, 42, 0.12);
        color: #0F766E;
        font-size: 1.05rem;
        flex-shrink: 0;
    }
    .cb-ord-thumb + .cb-ord-thumb { margin-left: -10px; }
    .cb-ord-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .cb-ord-thumb--more {
        background: #0F172A;
        color: #FDE68A;
        font-size: 0.66rem;
        font-weight: 800;
    }
    .cb-ord-names { min-width: 0; display: flex; flex-direction: column; }
    .cb-ord-names strong {
        font-size: 0.9rem;
        font-weight: 700;
        color: #0F172A;
        line-height: 1.35;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .cb-ord-names small { font-size: 0.72rem; color: #64748B; }

    .cb-ord-foot {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        flex-wrap: wrap;
        padding-top: 0.8rem;
        border-top: 1px solid #F1F5F9;
    }
    .cb-ord-facts {
        display: flex;
        flex-wrap: wrap;
        gap: 0.4rem;
        min-width: 0;
    }
    .cb-ord-facts > span {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        background: #F8FAFC;
        border: 1px solid #EEF2F7;
        border-radius: 10px;
        padding: 0.35rem 0.6rem;
        white-space: nowrap;
    }
    .cb-ord-facts small {
        font-size: 0.6rem;
        font-weight: 700;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        color: #94A3B8;
    }
    .cb-ord-facts strong { font-size: 0.76rem; font-weight: 700; color: #0F172A; }
    .cb-ord-facts .is-total {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        font-size: 0.95rem;
        font-weight: 800;
        color: #0F766E;
    }

    .cb-page .cb-ord-view {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.35rem;
        height: 40px;
        padding: 0 0.75rem 0 0.5rem;
        border-radius: 11px;
        background: linear-gradient(135deg, #0F766E, #0D5F5A);
        color: #fff;
        font-size: 0.8rem;
        font-weight: 700;
        text-decoration: none;
        white-space: nowrap;
        box-shadow: 0 8px 18px rgba(15, 118, 110, 0.26);
        transition: all 0.2s ease;
        flex-shrink: 0;
    }
    .cb-ord-view-ico {
        width: 24px;
        height: 24px;
        display: grid;
        place-items: center;
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.18);
        font-size: 0.76rem;
    }
    .cb-ord-view-arrow { font-size: 0.72rem; transition: transform 0.2s ease; }
    .cb-page .cb-ord-view:hover {
        color: #fff;
        filter: brightness(1.08);
        transform: translateY(-2px);
        box-shadow: 0 12px 24px rgba(15, 118, 110, 0.34);
    }
    .cb-ord-view:hover .cb-ord-view-arrow { transform: translateX(3px); }

    /* ---------- Empty / pager ---------- */
    .cb-ord-empty {
        margin-top: 1.5rem;
        text-align: center;
        background: #fff;
        border: 1px dashed #CBD5E1;
        border-radius: 22px;
        padding: 3rem 1.25rem;
        box-shadow: 0 14px 34px rgba(15, 23, 42, 0.05);
    }
    .cb-ord-empty-icon {
        width: 64px;
        height: 64px;
        margin: 0 auto 0.9rem;
        display: grid;
        place-items: center;
        border-radius: 18px;
        background: linear-gradient(135deg, #F0FDFA, #CCFBF1);
        color: #0F766E;
        font-size: 1.6rem;
        border: 1px solid #99F6E4;
    }
    .cb-ord-empty h3 { font-size: 1.08rem; margin: 0 0 0.35rem; }
    .cb-ord-empty p { font-size: 0.88rem; color: #64748B; margin: 0 0 1.05rem; }
    .cb-ord-pager { margin-top: 1.6rem; }

    /* ---------- Responsive ---------- */
    @media (max-width: 991.98px) {
        .cb-ord-hero { padding: 1.6rem 1.5rem; border-radius: 20px; }
        .cb-ord-hero-actions { flex: 1 1 100%; }
    }
    @media (max-width: 767.98px) {
        .cb-page.cb-orders { padding: 0.9rem 0 2.5rem; }
        .cb-orders .container { padding-left: 1rem; padding-right: 1rem; }
        .cb-ord-hero { padding: 1.3rem 1.15rem; border-radius: 18px; }
        .cb-ord-h1 { font-size: 1.55rem; }
        .cb-ord-sub { font-size: 0.82rem; margin-bottom: 0.8rem; }
        .cb-ord-stats span { font-size: 0.66rem; padding: 0.26rem 0.55rem; }
        .cb-ord-head { margin: 1.2rem 0 0.7rem; }
        .cb-ord-count { font-size: 0.76rem; }
        .cb-ord-card { padding: 0.85rem 0.9rem; border-radius: 18px; }
    }
    @media (max-width: 575.98px) {
        .cb-orders .container { padding-left: 1.1rem; padding-right: 1.1rem; }
        .cb-ord-stats span:nth-child(3) { display: none; }
        .cb-ord-btn { height: 42px; font-size: 0.78rem; padding: 0 0.7rem 0 0.4rem; border-radius: 13px; gap: 0.35rem; }
        .cb-ord-btn-ico { width: 30px; height: 30px; font-size: 0.84rem; border-radius: 9px; }
        .cb-ord-btn-arrow { display: none; }
        .cb-ord-hero-actions { gap: 0.45rem; }
        .cb-ord-hero-actions .cb-ord-btn { flex: 1 1 calc(50% - 0.25rem); }
        .cb-ord-card { padding: 0.8rem 0.8rem; border-radius: 16px; }
        .cb-ord-code-ico { width: 34px; height: 34px; font-size: 0.9rem; border-radius: 10px; }
        .cb-ord-code { font-size: 0.9rem; }
        .cb-ord-date { font-size: 0.66rem; }
        .cb-ord-status { font-size: 0.62rem; padding: 0.28rem 0.56rem; gap: 0.24rem; }
        .cb-ord-status i { font-size: 0.62rem; }
        .cb-ord-mid { gap: 0.55rem; padding: 0.7rem 0; }
        .cb-ord-thumb { width: 36px; height: 36px; border-radius: 10px; font-size: 0.9rem; }
        .cb-ord-names strong { font-size: 0.82rem; }
        .cb-ord-names small { font-size: 0.66rem; }
        .cb-ord-foot { gap: 0.55rem; padding-top: 0.7rem; }
        .cb-ord-facts { width: 100%; gap: 0.32rem; }
        .cb-ord-facts > span { flex: 1 1 auto; justify-content: center; padding: 0.3rem 0.45rem; gap: 0.28rem; border-radius: 8px; }
        .cb-ord-facts > span:nth-child(2) { display: none; }
        .cb-ord-facts small { font-size: 0.54rem; }
        .cb-ord-facts strong { font-size: 0.7rem; }
        .cb-ord-facts .is-total { font-size: 0.86rem; }
        .cb-page .cb-ord-view { width: 100%; height: 38px; font-size: 0.76rem; }
        .cb-ord-empty { padding: 2rem 1rem; border-radius: 18px; margin-top: 1rem; }
        .cb-ord-empty-icon { width: 52px; height: 52px; font-size: 1.3rem; border-radius: 15px; }
    }
</style>
@endsection
