@extends('frontend.app')

@section('title', 'My Sales — Campus Bazar')

@section('content')
<div class="cb-page cb-sales">
    <div class="container">

        {{-- Hero --}}
        <section class="cb-sl-hero">
            <span class="cb-sl-hero-grid"></span>
            <span class="cb-sl-hero-glow"></span>
            <div class="cb-sl-hero-inner">
                <div class="cb-sl-hero-copy">
                    <div class="cb-sl-crumb">
                        <a href="{{ url('/') }}">Home</a>
                        <i class="bi bi-chevron-right"></i>
                        <span>My sales</span>
                    </div>
                    <span class="cb-sl-kicker"><i class="bi bi-graph-up-arrow"></i> Seller dashboard</span>
                    <h1 class="cb-sl-h1">My <span>sales</span></h1>
                    <p class="cb-sl-sub">Items other students bought from you.</p>
                    <div class="cb-sl-stats">
                        <span><i class="bi bi-bag"></i> <b>{{ $items->total() }}</b> sale(s)</span>
                        <span><i class="bi bi-patch-check-fill"></i> <b>{{ $soldCount }}</b> sold</span>
                        <span><i class="bi bi-hourglass-split"></i> <b>{{ $awaitingCount }}</b> awaiting confirmation</span>
                        <span><i class="bi bi-cash-coin"></i> ৳ <b>{{ number_format($earnings) }}</b> earned</span>
                    </div>
                </div>

                <div class="cb-sl-hero-actions">
                    <a href="{{ route('seller.products') }}" class="cb-sl-btn cb-sl-btn--glass">
                        <span class="cb-sl-btn-ico"><i class="bi bi-tags"></i></span>
                        <span>My listings</span>
                    </a>
                    <a href="{{ route('seller.create') }}" class="cb-sl-btn cb-sl-btn--amber">
                        <span class="cb-sl-btn-ico"><i class="bi bi-plus-lg"></i></span>
                        <span>List a new item</span>
                        <i class="bi bi-arrow-right cb-sl-btn-arrow"></i>
                    </a>
                </div>
            </div>
        </section>

        @include('frontend.partials.flash')

        @if ($items->isEmpty())
            <div class="cb-sl-empty">
                <span class="cb-sl-empty-icon"><i class="bi bi-graph-up"></i></span>
                <h3>No sales yet</h3>
                <p>List your used books to start selling.</p>
                <a href="{{ route('seller.create') }}" class="cb-btn cb-btn-amber">
                    <i class="bi bi-plus-lg"></i> Sell an item
                </a>
            </div>
        @else
            <div class="cb-sl-note">
                <i class="bi bi-info-circle-fill"></i>
                <span>
                    An order does not mark your item as sold. Press <strong>Confirm sold</strong> when the product is really sold.
                    Then it is counted as sold and removed from the shop.
                </span>
            </div>

            <div class="cb-sl-head">
                <div>
                    <span class="cb-sl-head-kicker">Sales</span>
                    <h2>Your sales</h2>
                </div>
                <div class="cb-sl-head-right">
                    <p class="cb-sl-count">
                        @if ($items->firstItem() === $items->lastItem())
                            Showing <strong>{{ $items->total() }}</strong> {{ \Illuminate\Support\Str::plural('sale', $items->total()) }}
                        @else
                            Showing <strong>{{ $items->firstItem() }}–{{ $items->lastItem() }}</strong>
                            of <strong>{{ $items->total() }}</strong> sales
                        @endif
                    </p>
                    <a href="{{ route('orders.index') }}" class="cb-sl-link">
                        <i class="bi bi-receipt"></i> My purchases
                    </a>
                </div>
            </div>

            <div class="cb-sl-list">
                @foreach ($items as $item)
                    @php
                        $isCancelled = $item->order && $item->order->status === 'cancelled';
                        $isSold = $item->isSold();
                    @endphp
                    <article class="cb-sl-card">
                        <div class="cb-sl-main">
                            <span class="cb-sl-thumb">
                                @if ($item->product?->image_url)
                                    <img src="{{ $item->product->image_url }}" alt="{{ $item->title }}" loading="lazy">
                                @else
                                    <i class="bi {{ $item->product?->icon ?? 'bi-box' }}"></i>
                                @endif
                            </span>
                            <div class="cb-sl-info">
                                @if ($item->product)
                                    <a href="{{ route('shop.show', $item->product) }}" class="cb-sl-title">{{ $item->title }}</a>
                                @else
                                    <span class="cb-sl-title">{{ $item->title }}</span>
                                @endif
                                <div class="cb-sl-meta">
                                    @if ($item->order)
                                        <a href="{{ route('orders.show', $item->order) }}" class="cb-sl-meta-link">
                                            <i class="bi bi-receipt"></i> {{ $item->order->code }}
                                        </a>
                                    @endif
                                    <span><i class="bi bi-person"></i> {{ $item->order->buyer->name ?? '-' }}</span>
                                    <span><i class="bi bi-box"></i> Qty {{ $item->qty }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="cb-sl-side">
                            <div class="cb-sl-earn">
                                <small>{{ $isSold && ! $isCancelled ? 'Earned' : 'Earning' }}</small>
                                <strong>৳ {{ number_format($item->subtotal) }}</strong>
                            </div>

                            <div class="cb-sl-action">
                                @if ($isCancelled)
                                    <span class="cb-sl-sale cb-sl-sale--cancelled">
                                        <i class="bi bi-x-circle"></i> Order cancelled
                                    </span>
                                @elseif ($isSold)
                                    <span class="cb-sl-sale cb-sl-sale--sold">
                                        <i class="bi bi-patch-check-fill"></i> Sold
                                    </span>
                                    <small class="cb-sl-time">{{ $item->sold_at->format('d M, h:i A') }}</small>
                                @else
                                    <span class="cb-sl-sale cb-sl-sale--pending">
                                        <i class="bi bi-hourglass-split"></i> Awaiting confirmation
                                    </span>
                                    @if ($item->order)
                                        <form action="{{ route('sales.confirm', $item) }}" method="POST" class="cb-sl-confirm"
                                              data-title="{{ $item->title }}">
                                            @csrf
                                            <button type="submit" class="cb-sl-confirm-btn">
                                                <i class="bi bi-check2-circle"></i> Confirm sold
                                            </button>
                                        </form>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="cb-sl-pager">{{ $items->links() }}</div>
        @endif

    </div>
</div>

<style>
    .cb-page.cb-sales {
        padding: 1.35rem 0 3.25rem;
        background:
            radial-gradient(900px 320px at 12% 0%, rgba(204, 251, 241, 0.55), transparent 65%),
            #F8FAFC;
    }

    /* ---------- Hero ---------- */
    .cb-sl-hero {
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
    .cb-sl-hero-grid {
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
    .cb-sl-hero-glow {
        position: absolute;
        width: 260px;
        height: 260px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(94, 234, 212, 0.45), rgba(94, 234, 212, 0) 70%);
        bottom: -150px;
        left: 32%;
        pointer-events: none;
    }
    .cb-sl-hero-inner {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1.5rem;
        flex-wrap: wrap;
    }
    .cb-sl-hero-copy { min-width: 0; flex: 1 1 320px; }
    .cb-sl-crumb {
        display: flex;
        align-items: center;
        gap: 0.4rem;
        font-size: 0.76rem;
        color: rgba(255, 255, 255, 0.65);
        margin-bottom: 0.75rem;
    }
    .cb-sl-crumb a { color: #A7F3D0; text-decoration: none; }
    .cb-sl-crumb a:hover { color: #fff; }
    .cb-sl-crumb i { font-size: 0.6rem; opacity: 0.7; }
    .cb-sl-kicker {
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
    .cb-sl-kicker i { color: #F59E0B; font-size: 0.7rem; }
    .cb-page .cb-sl-h1 {
        font-size: clamp(1.7rem, 3.4vw, 2.45rem);
        font-weight: 800;
        line-height: 1.1;
        letter-spacing: -0.03em;
        margin: 0.75rem 0 0.55rem;
        color: #fff;
    }
    .cb-sl-h1 span { color: #FBBF24; }
    .cb-sl-sub {
        font-size: 0.9rem;
        line-height: 1.65;
        color: rgba(255, 255, 255, 0.78);
        margin: 0 0 1.05rem;
        max-width: 48ch;
    }
    .cb-sl-stats { display: flex; flex-wrap: wrap; gap: 0.4rem; }
    .cb-sl-stats span {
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
    .cb-sl-stats i { font-size: 0.68rem; color: #5EEAD4; }
    .cb-sl-stats b { color: #fff; font-weight: 800; }

    .cb-sl-hero-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.55rem;
        align-items: center;
    }
    .cb-sl-btn {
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
    .cb-sl-btn:hover { transform: translateY(-2px); }
    .cb-sl-btn-ico {
        width: 34px;
        height: 34px;
        display: grid;
        place-items: center;
        border-radius: 11px;
        font-size: 0.95rem;
        flex-shrink: 0;
        transition: transform 0.22s ease;
    }
    .cb-sl-btn:hover .cb-sl-btn-ico { transform: scale(1.06) rotate(-4deg); }
    .cb-sl-btn-arrow { font-size: 0.8rem; transition: transform 0.22s ease; }
    .cb-sl-btn:hover .cb-sl-btn-arrow { transform: translateX(3px); }
    .cb-page .cb-sl-btn--amber {
        background: linear-gradient(135deg, #FDE68A 0%, #FBBF24 45%, #F59E0B 100%);
        color: #0F172A;
        border: 1px solid rgba(255, 255, 255, 0.5);
        box-shadow: 0 12px 26px rgba(245, 158, 11, 0.42), inset 0 1px 0 rgba(255, 255, 255, 0.55);
    }
    .cb-sl-btn--amber::before {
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
    .cb-sl-btn--amber:hover::before { left: 130%; }
    .cb-sl-btn--amber .cb-sl-btn-ico { background: rgba(15, 23, 42, 0.12); color: #0F172A; }
    .cb-page .cb-sl-btn--amber:hover {
        color: #0F172A;
        filter: brightness(1.04);
        box-shadow: 0 16px 30px rgba(245, 158, 11, 0.5), inset 0 1px 0 rgba(255, 255, 255, 0.6);
    }
    .cb-page .cb-sl-btn--glass {
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.26);
        color: #fff;
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.18);
    }
    .cb-sl-btn--glass .cb-sl-btn-ico { background: rgba(255, 255, 255, 0.16); color: #FDE68A; }
    .cb-page .cb-sl-btn--glass:hover {
        background: rgba(255, 255, 255, 0.22);
        color: #fff;
        box-shadow: 0 10px 24px rgba(0, 0, 0, 0.22), inset 0 1px 0 rgba(255, 255, 255, 0.25);
    }

    /* ---------- Note + section head ---------- */
    .cb-sl-note {
        display: flex;
        align-items: flex-start;
        gap: 0.5rem;
        margin-top: 1.1rem;
        padding: 0.72rem 0.9rem;
        background: #F0FDFA;
        border: 1px solid #CCFBF1;
        border-radius: 14px;
        font-size: 0.78rem;
        line-height: 1.55;
        color: #0F766E;
    }
    .cb-sl-note i { margin-top: 2px; flex-shrink: 0; }
    .cb-sl-note strong { color: #0D5F5A; }

    .cb-sl-head {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 0.6rem 1rem;
        flex-wrap: wrap;
        margin: 1.35rem 0 0.85rem;
    }
    .cb-sl-head-kicker {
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
    .cb-sl-head h2 {
        font-size: clamp(1.2rem, 2.2vw, 1.55rem);
        font-weight: 800;
        margin: 0;
        color: #0B1220;
    }
    .cb-sl-head-right {
        display: flex;
        align-items: center;
        gap: 0.65rem;
        flex-wrap: wrap;
    }
    .cb-sl-count { margin: 0; font-size: 0.82rem; color: #64748B; }
    .cb-sl-count strong { color: #0F172A; font-weight: 700; }
    .cb-page .cb-sl-link {
        display: inline-flex;
        align-items: center;
        gap: 0.32rem;
        font-size: 0.76rem;
        font-weight: 700;
        color: #0F766E;
        text-decoration: none;
        background: #fff;
        border: 1px solid #E2E8F0;
        border-radius: 999px;
        padding: 0.36rem 0.75rem;
        transition: all 0.2s ease;
    }
    .cb-page .cb-sl-link:hover {
        border-color: #99F6E4;
        background: #F0FDFA;
        color: #0D5F5A;
        transform: translateY(-1px);
    }

    /* ---------- Sale cards ---------- */
    .cb-sl-list { display: flex; flex-direction: column; gap: 0.8rem; }
    .cb-sl-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.9rem;
        background: #fff;
        border: 1px solid #E2E8F0;
        border-radius: 20px;
        padding: 0.95rem 1.1rem;
        box-shadow: 0 12px 30px rgba(15, 23, 42, 0.05);
        transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease;
    }
    .cb-sl-card:hover {
        transform: translateY(-3px);
        border-color: #99F6E4;
        box-shadow: 0 18px 40px rgba(15, 118, 110, 0.12);
    }
    .cb-sl-main {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        min-width: 0;
        flex: 1 1 auto;
    }
    .cb-sl-thumb {
        width: 58px;
        height: 58px;
        border-radius: 14px;
        overflow: hidden;
        display: grid;
        place-items: center;
        background: linear-gradient(140deg, #F0FDFA, #CCFBF1);
        border: 1px solid #E2E8F0;
        color: #0F766E;
        font-size: 1.35rem;
        flex-shrink: 0;
    }
    .cb-sl-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .cb-sl-info { display: flex; flex-direction: column; gap: 0.28rem; min-width: 0; }
    .cb-page .cb-sl-title {
        font-size: 0.92rem;
        font-weight: 700;
        color: #0B1220;
        text-decoration: none;
        line-height: 1.35;
        overflow-wrap: anywhere;
    }
    .cb-page .cb-sl-title:hover { color: #0F766E; }
    .cb-sl-meta {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.3rem 0.6rem;
        font-size: 0.72rem;
        color: #64748B;
    }
    .cb-sl-meta > span,
    .cb-sl-meta > a {
        display: inline-flex;
        align-items: center;
        gap: 0.26rem;
        min-width: 0;
    }
    .cb-sl-meta i { font-size: 0.68rem; color: #94A3B8; }
    .cb-page .cb-sl-meta-link {
        color: #0F766E;
        font-weight: 700;
        text-decoration: none;
    }
    .cb-page .cb-sl-meta-link:hover { color: #0D5F5A; text-decoration: underline; }
    .cb-page .cb-sl-meta-link i { color: #0F766E; }

    .cb-sl-side {
        display: flex;
        align-items: center;
        gap: 0.9rem;
        flex-shrink: 0;
    }
    .cb-sl-earn {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        line-height: 1.2;
        padding-right: 0.85rem;
        border-right: 1px solid #F1F5F9;
    }
    .cb-sl-earn small {
        font-size: 0.58rem;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: #94A3B8;
    }
    .cb-sl-earn strong {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        font-size: 1.05rem;
        font-weight: 800;
        color: #0F766E;
        letter-spacing: -0.01em;
        white-space: nowrap;
    }
    .cb-sl-action {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 0.32rem;
        min-width: 154px;
    }
    .cb-sl-sale {
        display: inline-flex;
        align-items: center;
        gap: 0.28rem;
        font-size: 0.66rem;
        font-weight: 700;
        padding: 0.24rem 0.55rem;
        border-radius: 999px;
        white-space: nowrap;
        line-height: 1.3;
    }
    .cb-sl-sale i { font-size: 0.66rem; }
    .cb-sl-sale--sold { background: #DCFCE7; color: #15803D; border: 1px solid #BBF7D0; }
    .cb-sl-sale--cancelled { background: #FEE2E2; color: #B91C1C; border: 1px solid #FECACA; }
    .cb-sl-sale--pending { background: #FEF3C7; color: #92400E; border: 1px solid #FDE68A; }
    .cb-sl-time { font-size: 0.64rem; color: #94A3B8; white-space: nowrap; }
    .cb-sl-confirm { margin: 0; }
    .cb-sl-confirm-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.32rem;
        padding: 0.44rem 0.75rem;
        border: 0;
        border-radius: 10px;
        background: linear-gradient(135deg, #0F766E, #0D5F5A);
        color: #fff;
        font-size: 0.74rem;
        font-weight: 700;
        white-space: nowrap;
        cursor: pointer;
        box-shadow: 0 6px 14px rgba(15, 118, 110, 0.25);
        transition: all 0.2s ease;
    }
    .cb-sl-confirm-btn:hover { transform: translateY(-1px); filter: brightness(1.07); }

    /* ---------- Empty / pager ---------- */
    .cb-sl-empty {
        margin-top: 1.5rem;
        text-align: center;
        background: #fff;
        border: 1px dashed #CBD5E1;
        border-radius: 22px;
        padding: 3rem 1.25rem;
        box-shadow: 0 14px 34px rgba(15, 23, 42, 0.05);
    }
    .cb-sl-empty-icon {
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
    .cb-sl-empty h3 { font-size: 1.08rem; margin: 0 0 0.35rem; }
    .cb-sl-empty p { font-size: 0.88rem; color: #64748B; margin: 0 0 1.05rem; }
    .cb-sl-pager { margin-top: 1.6rem; }

    /* ---------- SweetAlert theme ---------- */
    .swal2-popup.cb-sl-swal {
        border-radius: 22px;
        padding: 1.5rem 1.4rem 1.3rem;
        font-family: 'Inter', sans-serif;
        box-shadow: 0 30px 60px rgba(15, 23, 42, 0.22);
    }
    .cb-sl-swal .swal2-icon.swal2-question {
        width: 4.2rem;
        height: 4.2rem;
        margin: 0.4rem auto 0.85rem;
    }
    .cb-sl-swal .swal2-title {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        font-size: 1.2rem;
        font-weight: 800;
        color: #0B1220;
        padding: 0 0.4rem;
    }
    .cb-sl-swal .swal2-html-container { font-size: 0.86rem; color: #475569; margin-top: 0.4rem; }
    .cb-sl-swal .swal2-actions { gap: 0.5rem; margin-top: 1.2rem; }
    .swal2-styled.cb-sl-swal-confirm,
    .swal2-styled.cb-sl-swal-cancel {
        border-radius: 11px;
        font-family: 'Inter', sans-serif;
        font-size: 0.82rem;
        font-weight: 700;
        padding: 0.62rem 1.15rem;
        box-shadow: none;
        margin: 0;
    }

    /* ---------- Responsive ---------- */
    @media (max-width: 991.98px) {
        .cb-sl-hero { padding: 1.6rem 1.5rem; border-radius: 20px; }
        .cb-sl-hero-actions { flex: 1 1 100%; }
    }
    @media (max-width: 767.98px) {
        .cb-page.cb-sales { padding: 0.9rem 0 2.5rem; }
        .cb-sales .container { padding-left: 1rem; padding-right: 1rem; }
        .cb-sl-hero { padding: 1.3rem 1.15rem; border-radius: 18px; }
        .cb-sl-h1 { font-size: 1.55rem; }
        .cb-sl-sub { font-size: 0.82rem; margin-bottom: 0.8rem; }
        .cb-sl-stats span { font-size: 0.66rem; padding: 0.26rem 0.55rem; }
        .cb-sl-note { font-size: 0.74rem; margin-top: 0.9rem; }
        .cb-sl-head { margin: 1.1rem 0 0.7rem; }
        .cb-sl-count { font-size: 0.76rem; }
        .cb-sl-card { flex-wrap: wrap; padding: 0.85rem 0.9rem; border-radius: 18px; gap: 0.65rem; }
        .cb-sl-side { width: 100%; justify-content: space-between; padding-top: 0.65rem; border-top: 1px solid #F1F5F9; }
        .cb-sl-earn { align-items: flex-start; padding-right: 0; border-right: 0; }
        .cb-sl-action { align-items: flex-end; min-width: 0; }
    }
    @media (max-width: 575.98px) {
        .cb-sales .container { padding-left: 1.1rem; padding-right: 1.1rem; }
        .cb-sl-stats span:nth-child(4) { display: none; }
        .cb-sl-btn { height: 42px; font-size: 0.78rem; padding: 0 0.7rem 0 0.4rem; border-radius: 13px; gap: 0.35rem; }
        .cb-sl-btn-ico { width: 30px; height: 30px; font-size: 0.84rem; border-radius: 9px; }
        .cb-sl-btn-arrow { display: none; }
        .cb-sl-hero-actions { gap: 0.45rem; }
        .cb-sl-hero-actions .cb-sl-btn { flex: 1 1 calc(50% - 0.25rem); }
        .cb-sl-card { padding: 0.8rem 0.8rem; border-radius: 16px; }
        .cb-sl-main { flex: 1 1 100%; gap: 0.6rem; }
        .cb-sl-thumb { width: 48px; height: 48px; border-radius: 12px; font-size: 1.15rem; }
        .cb-page .cb-sl-title { font-size: 0.84rem; }
        .cb-sl-meta { font-size: 0.66rem; gap: 0.25rem 0.5rem; }
        .cb-sl-earn strong { font-size: 0.96rem; }
        .cb-sl-sale { font-size: 0.6rem; padding: 0.22rem 0.48rem; }
        .cb-sl-confirm-btn { font-size: 0.7rem; padding: 0.38rem 0.62rem; }
        .cb-sl-head-right { gap: 0.45rem; }
        .cb-sl-link { font-size: 0.7rem; padding: 0.3rem 0.62rem; }
        .cb-sl-empty { padding: 2rem 1rem; border-radius: 18px; margin-top: 1rem; }
        .cb-sl-empty-icon { width: 52px; height: 52px; font-size: 1.3rem; border-radius: 15px; }
    }
</style>

<script>
    (function () {
        function escapeHtml(str) {
            return String(str).replace(/[&<>"']/g, function (c) {
                return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
            });
        }

        document.querySelectorAll('.cb-sl-confirm').forEach(function (form) {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                Swal.fire({
                    icon: 'question',
                    title: 'Confirm this sale?',
                    html: 'Mark <strong>' + escapeHtml(form.dataset.title || 'this item') + '</strong> as sold? It will be counted as sold and removed from the shop.',
                    showCancelButton: true,
                    confirmButtonText: '<i class="bi bi-check2-circle"></i> Confirm sold',
                    cancelButtonText: 'Not yet',
                    confirmButtonColor: '#0F766E',
                    cancelButtonColor: '#64748B',
                    reverseButtons: true,
                    customClass: {
                        popup: 'cb-sl-swal',
                        confirmButton: 'cb-sl-swal-confirm',
                        cancelButton: 'cb-sl-swal-cancel'
                    }
                }).then(function (result) {
                    if (result.isConfirmed) form.submit();
                });
            });
        });
    })();
</script>
@endsection
