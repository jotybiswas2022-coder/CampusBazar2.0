@extends('frontend.app')

@section('title', 'My Listings — Campus Bazar')

@section('content')
@php
    $awaitingSales = auth()->user()->awaitingSalesCount();
    $statusLabels = [
        'active' => 'Live in shop',
        'pending' => 'Pending approval',
        'sold' => 'Sold',
        'inactive' => 'Inactive',
    ];
@endphp

<div class="cb-page cb-sell">
    <div class="container">

        {{-- Hero --}}
        <section class="cb-sell-hero">
            <span class="cb-sell-hero-grid"></span>
            <span class="cb-sell-hero-glow"></span>
            <div class="cb-sell-hero-inner">
                <div class="cb-sell-hero-copy">
                    <div class="cb-sell-crumb">
                        <a href="{{ url('/') }}">Home</a>
                        <i class="bi bi-chevron-right"></i>
                        <span>My listings</span>
                    </div>
                    <span class="cb-sell-kicker"><i class="bi bi-tag-fill"></i> Seller dashboard</span>
                    <h1 class="cb-sell-h1">Your <span>campus storefront</span></h1>
                    <p class="cb-sell-sub">
                        Sell your old books, notes and extra gear. Buyers pay cash on delivery.
                    </p>
                    <div class="cb-sell-stats">
                        <span><i class="bi bi-collection"></i> <b>{{ $stats['total'] }}</b> listing(s)</span>
                        <span><i class="bi bi-check-circle-fill"></i> <b>{{ $stats['active'] }}</b> live</span>
                        <span><i class="bi bi-hourglass-split"></i> <b>{{ $stats['pending'] }}</b> pending</span>
                        <span><i class="bi bi-patch-check-fill"></i> <b>{{ $stats['sold'] }}</b> sold</span>
                    </div>
                </div>

                <div class="cb-sell-hero-actions">
                    <a href="{{ route('orders.sales') }}" class="cb-sell-btn cb-sell-btn--glass">
                        <span class="cb-sell-btn-ico"><i class="bi bi-bag-check"></i></span>
                        <span>My sales</span>
                        @if ($awaitingSales > 0)
                            <span class="cb-sell-count-badge">{{ $awaitingSales }}</span>
                        @endif
                    </a>
                    <a href="{{ route('seller.create') }}" class="cb-sell-btn cb-sell-btn--amber">
                        <span class="cb-sell-btn-ico"><i class="bi bi-plus-lg"></i></span>
                        <span>List a new item</span>
                        <i class="bi bi-arrow-right cb-sell-btn-arrow"></i>
                    </a>
                </div>
            </div>
        </section>

        @include('frontend.partials.flash')

        @if (session('success') || session('error'))
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    var isError = @json((bool) session('error'));
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: isError ? 'error' : 'success',
                        title: @json(session('success') ?: session('error')),
                        showConfirmButton: false,
                        timer: 3200,
                        timerProgressBar: true,
                        customClass: { popup: 'cb-sell-swal-toast' }
                    });
                });
            </script>
        @endif

        @if ($products->isEmpty())
            <div class="cb-sell-empty">
                <span class="cb-sell-empty-icon"><i class="bi bi-tag"></i></span>
                <h3>No listings yet</h3>
                <p>Put your used textbook, calculator or lab gear on sale in one minute.</p>
                <a href="{{ route('seller.create') }}" class="cb-btn cb-btn-amber">
                    <i class="bi bi-plus-lg"></i> Add your first item
                </a>
            </div>
        @else
            <div class="cb-sell-head">
                <div>
                    <span class="cb-sell-head-kicker">Inventory</span>
                    <h2>My listings</h2>
                </div>
                <p class="cb-sell-count">
                    @if ($products->firstItem() === $products->lastItem())
                        Showing <strong>{{ $products->total() }}</strong> {{ \Illuminate\Support\Str::plural('listing', $products->total()) }}
                    @else
                        Showing <strong>{{ $products->firstItem() }}–{{ $products->lastItem() }}</strong>
                        of <strong>{{ $products->total() }}</strong> listings
                    @endif
                </p>
            </div>

            <div class="row g-2 g-md-3 g-xl-4">
                @foreach ($products as $product)
                    @php
                        $discount = ($product->old_price && $product->old_price > $product->price)
                            ? round((1 - $product->price / $product->old_price) * 100)
                            : 0;
                        $isUsed = $product->condition === 'used';
                    @endphp
                    <div class="col-12 col-md-6 col-xl-4">
                        <article class="cb-sell-card">
                            <a href="{{ route('shop.show', $product) }}" class="cb-sell-media {{ $product->image_url ? '' : 'is-icon' }}" aria-label="{{ $product->title }}">
                                @if ($product->image_url)
                                    <img src="{{ $product->image_url }}" alt="{{ $product->title }}" loading="lazy">
                                @else
                                    <i class="bi {{ $product->icon }}"></i>
                                @endif

                                <span class="cb-sell-status cb-sell-status--{{ $product->status }}">
                                    <i class="bi {{ $product->status === 'active' ? 'bi-check-circle-fill' : ($product->status === 'pending' ? 'bi-hourglass-split' : ($product->status === 'sold' ? 'bi-patch-check-fill' : 'bi-dash-circle')) }}"></i>
                                    {{ $statusLabels[$product->status] ?? ucfirst($product->status) }}
                                </span>

                                @if ($discount > 0 && $product->status !== 'sold')
                                    <span class="cb-sell-off">-{{ $discount }}%</span>
                                @endif

                                <span class="cb-sell-cond {{ $isUsed ? 'is-used' : 'is-new' }}">
                                    {{ $isUsed ? 'Used' : 'New' }}
                                </span>
                            </a>

                            <div class="cb-sell-body">
                                <div class="cb-sell-tags">
                                    <span class="cb-sell-cat">{{ $product->category->name ?? 'General' }}</span>
                                    <span class="cb-sell-loc"><i class="bi bi-geo-alt-fill"></i> {{ $product->location ?? 'Bangladesh' }}</span>
                                </div>

                                <h3 class="cb-sell-title">
                                    <a href="{{ route('shop.show', $product) }}">{{ $product->title }}</a>
                                </h3>

                                <div class="cb-sell-meta">
                                    <div class="cb-sell-price">
                                        <strong>৳ {{ number_format($product->price) }}</strong>
                                        @if ($product->old_price)
                                            <s>৳ {{ number_format($product->old_price) }}</s>
                                        @endif
                                    </div>
                                    <span class="cb-sell-stock"><i class="bi bi-box-seam"></i> {{ $product->stock }} in stock</span>
                                </div>

                                <div class="cb-sell-actions">
                                    <a href="{{ route('shop.show', $product) }}" class="cb-sell-act cb-sell-act--view">
                                        <span class="cb-sell-act-ico"><i class="bi bi-eye"></i></span> View
                                    </a>
                                    <a href="{{ route('seller.edit', $product) }}" class="cb-sell-act cb-sell-act--edit">
                                        <span class="cb-sell-act-ico"><i class="bi bi-pencil"></i></span> Edit
                                    </a>
                                    <form action="{{ route('seller.destroy', $product) }}" method="POST"
                                          class="cb-sell-del-form" data-title="{{ $product->title }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="cb-sell-act cb-sell-act--del" aria-label="Delete {{ $product->title }}">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>

            <div class="cb-sell-pager">{{ $products->links() }}</div>

            @if (! auth()->user()->is_admin)
                <div class="cb-sell-note">
                    <i class="bi bi-info-circle-fill"></i>
                    <span>New and edited listings wait for admin approval before they appear in the shop.</span>
                </div>
            @endif
        @endif

    </div>
</div>

<style>
    .cb-page.cb-sell {
        padding: 1.35rem 0 3.25rem;
        background:
            radial-gradient(900px 320px at 12% 0%, rgba(204, 251, 241, 0.55), transparent 65%),
            #F8FAFC;
    }

    /* ---------- Hero ---------- */
    .cb-sell-hero {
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
    .cb-sell-hero-grid {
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
    .cb-sell-hero-glow {
        position: absolute;
        width: 260px;
        height: 260px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(94, 234, 212, 0.45), rgba(94, 234, 212, 0) 70%);
        bottom: -150px;
        left: 32%;
        pointer-events: none;
    }
    .cb-sell-hero-inner {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1.5rem;
        flex-wrap: wrap;
    }
    .cb-sell-hero-copy { min-width: 0; flex: 1 1 320px; }
    .cb-sell-crumb {
        display: flex;
        align-items: center;
        gap: 0.4rem;
        font-size: 0.76rem;
        color: rgba(255, 255, 255, 0.65);
        margin-bottom: 0.75rem;
    }
    .cb-sell-crumb a { color: #A7F3D0; text-decoration: none; }
    .cb-sell-crumb a:hover { color: #fff; }
    .cb-sell-crumb i { font-size: 0.6rem; opacity: 0.7; }
    .cb-sell-kicker {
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
    .cb-sell-kicker i { color: #F59E0B; font-size: 0.7rem; }
    .cb-page .cb-sell-h1 {
        font-size: clamp(1.7rem, 3.4vw, 2.45rem);
        font-weight: 800;
        line-height: 1.1;
        letter-spacing: -0.03em;
        margin: 0.75rem 0 0.55rem;
        color: #fff;
    }
    .cb-sell-h1 span {
        color: #FBBF24;
        white-space: nowrap;
    }
    .cb-sell-sub {
        font-size: 0.9rem;
        line-height: 1.65;
        color: rgba(255, 255, 255, 0.78);
        margin: 0 0 1.05rem;
        max-width: 48ch;
    }
    .cb-sell-stats {
        display: flex;
        flex-wrap: wrap;
        gap: 0.4rem;
    }
    .cb-sell-stats span {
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
    .cb-sell-stats i { font-size: 0.68rem; color: #5EEAD4; }
    .cb-sell-stats b { color: #fff; font-weight: 800; }

    .cb-sell-hero-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.55rem;
        align-items: center;
    }
    .cb-sell-btn {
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
    .cb-sell-btn:hover { transform: translateY(-2px); }
    .cb-sell-btn-ico {
        width: 34px;
        height: 34px;
        display: grid;
        place-items: center;
        border-radius: 11px;
        font-size: 0.95rem;
        flex-shrink: 0;
        transition: transform 0.22s ease;
    }
    .cb-sell-btn:hover .cb-sell-btn-ico { transform: scale(1.06) rotate(-4deg); }
    .cb-sell-btn-arrow { font-size: 0.8rem; transition: transform 0.22s ease; }
    .cb-sell-btn:hover .cb-sell-btn-arrow { transform: translateX(3px); }

    .cb-page .cb-sell-btn--amber {
        background: linear-gradient(135deg, #FDE68A 0%, #FBBF24 45%, #F59E0B 100%);
        color: #0F172A;
        border: 1px solid rgba(255, 255, 255, 0.5);
        box-shadow: 0 12px 26px rgba(245, 158, 11, 0.42), inset 0 1px 0 rgba(255, 255, 255, 0.55);
    }
    .cb-sell-btn--amber::before {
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
    .cb-sell-btn--amber:hover::before { left: 130%; }
    .cb-sell-btn--amber .cb-sell-btn-ico {
        background: rgba(15, 23, 42, 0.12);
        color: #0F172A;
    }
    .cb-page .cb-sell-btn--amber:hover {
        color: #0F172A;
        filter: brightness(1.04);
        box-shadow: 0 16px 30px rgba(245, 158, 11, 0.5), inset 0 1px 0 rgba(255, 255, 255, 0.6);
    }
    .cb-page .cb-sell-btn--glass {
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.26);
        color: #fff;
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.18);
    }
    .cb-sell-btn--glass .cb-sell-btn-ico {
        background: rgba(255, 255, 255, 0.16);
        color: #FDE68A;
    }
    .cb-page .cb-sell-btn--glass:hover {
        background: rgba(255, 255, 255, 0.22);
        color: #fff;
        box-shadow: 0 10px 24px rgba(0, 0, 0, 0.22), inset 0 1px 0 rgba(255, 255, 255, 0.25);
    }
    .cb-sell-count-badge {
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
    .cb-sell-head {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 0.6rem 1rem;
        flex-wrap: wrap;
        margin: 1.6rem 0 0.9rem;
    }
    .cb-sell-head-kicker {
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
    .cb-sell-head h2 {
        font-size: clamp(1.2rem, 2.2vw, 1.55rem);
        font-weight: 800;
        margin: 0;
        color: #0B1220;
    }
    .cb-sell-count {
        margin: 0;
        font-size: 0.82rem;
        color: #64748B;
    }
    .cb-sell-count strong { color: #0F172A; font-weight: 700; }

    /* ---------- Listing cards ---------- */
    .cb-sell-card {
        position: relative;
        display: flex;
        flex-direction: column;
        height: 100%;
        background: #fff;
        border: 1px solid #E2E8F0;
        border-radius: 20px;
        overflow: hidden;
        transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
    }
    .cb-sell-card:hover {
        transform: translateY(-4px);
        border-color: #99F6E4;
        box-shadow: 0 20px 42px rgba(15, 118, 110, 0.12);
    }
    .cb-sell-media {
        position: relative;
        display: block;
        aspect-ratio: 16 / 10;
        background: linear-gradient(140deg, #F0FDFA, #CCFBF1);
        overflow: hidden;
    }
    .cb-sell-media img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 0.5s ease;
    }
    .cb-sell-card:hover .cb-sell-media img { transform: scale(1.05); }
    .cb-sell-media.is-icon { display: grid; place-items: center; }
    .cb-sell-media.is-icon > i { font-size: 3.1rem; color: #0F766E; opacity: 0.78; }

    .cb-sell-status {
        position: absolute;
        top: 0.62rem;
        left: 0.62rem;
        z-index: 2;
        display: inline-flex;
        align-items: center;
        gap: 0.28rem;
        font-size: 0.62rem;
        font-weight: 800;
        letter-spacing: 0.02em;
        padding: 0.26rem 0.58rem;
        border-radius: 999px;
        box-shadow: 0 6px 14px rgba(15, 23, 42, 0.18);
        white-space: nowrap;
    }
    .cb-sell-status i { font-size: 0.64rem; }
    .cb-sell-status--active { background: #0F766E; color: #fff; }
    .cb-sell-status--pending { background: #FEF3C7; color: #B45309; border: 1px solid #FDE68A; }
    .cb-sell-status--sold { background: #0F172A; color: #FDE68A; }
    .cb-sell-status--inactive { background: #F1F5F9; color: #475569; }
    .cb-sell-off {
        position: absolute;
        top: 0.62rem;
        right: 0.62rem;
        z-index: 2;
        font-size: 0.62rem;
        font-weight: 800;
        padding: 0.26rem 0.56rem;
        border-radius: 999px;
        background: #0F172A;
        color: #FDE68A;
        box-shadow: 0 4px 10px rgba(15, 23, 42, 0.2);
    }
    .cb-sell-cond {
        position: absolute;
        bottom: 0.62rem;
        left: 0.62rem;
        z-index: 2;
        font-size: 0.58rem;
        font-weight: 800;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        padding: 0.24rem 0.54rem;
        border-radius: 8px;
        backdrop-filter: blur(6px);
        -webkit-backdrop-filter: blur(6px);
    }
    .cb-sell-cond.is-used {
        background: linear-gradient(135deg, #F59E0B, #D97706);
        color: #0F172A;
        box-shadow: 0 4px 10px rgba(15, 23, 42, 0.16);
    }
    .cb-sell-cond.is-new {
        background: rgba(15, 23, 42, 0.78);
        color: #fff;
    }

    .cb-sell-body {
        padding: 0.9rem 1rem 1rem;
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
        flex: 1;
        min-width: 0;
    }
    .cb-sell-tags {
        display: flex;
        align-items: center;
        gap: 0.35rem;
        flex-wrap: wrap;
        min-width: 0;
    }
    .cb-sell-cat {
        font-size: 0.6rem;
        font-weight: 800;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: #0F766E;
        background: #F0FDFA;
        border: 1px solid #CCFBF1;
        border-radius: 6px;
        padding: 0.16rem 0.42rem;
        white-space: nowrap;
    }
    .cb-sell-loc {
        display: inline-flex;
        align-items: center;
        gap: 0.2rem;
        font-size: 0.68rem;
        color: #64748B;
        min-width: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .cb-sell-loc i { color: #14B8A6; font-size: 0.64rem; flex-shrink: 0; }
    .cb-sell-title {
        font-size: 1rem;
        font-weight: 700;
        line-height: 1.35;
        margin: 0;
        min-height: 2.7em;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .cb-sell-title a { color: #0F172A; text-decoration: none; }
    .cb-sell-title a:hover { color: #0F766E; }
    .cb-sell-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        flex-wrap: wrap;
        margin-top: auto;
    }
    .cb-sell-price {
        display: flex;
        align-items: baseline;
        gap: 0.35rem;
        flex-wrap: wrap;
        min-width: 0;
    }
    .cb-sell-price strong {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        font-size: 1.15rem;
        font-weight: 800;
        color: #0F766E;
        letter-spacing: -0.01em;
    }
    .cb-sell-price s { font-size: 0.72rem; color: #94A3B8; }
    .cb-sell-stock {
        display: inline-flex;
        align-items: center;
        gap: 0.26rem;
        font-size: 0.68rem;
        font-weight: 600;
        color: #475569;
        background: #F8FAFC;
        border: 1px solid #E2E8F0;
        border-radius: 999px;
        padding: 0.22rem 0.55rem;
        white-space: nowrap;
    }
    .cb-sell-stock i { color: #0F766E; font-size: 0.68rem; }

    .cb-sell-actions {
        display: flex;
        align-items: center;
        gap: 0.42rem;
        padding-top: 0.7rem;
        border-top: 1px solid #F1F5F9;
    }
    .cb-sell-actions form { display: flex; margin: 0; }
    .cb-page .cb-sell-act {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.32rem;
        flex: 1;
        height: 40px;
        padding: 0 0.65rem;
        border-radius: 11px;
        border: 1px solid #E2E8F0;
        background: #fff;
        color: #0F172A;
        font-size: 0.78rem;
        font-weight: 700;
        text-decoration: none;
        white-space: nowrap;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .cb-sell-act-ico {
        width: 22px;
        height: 22px;
        display: grid;
        place-items: center;
        border-radius: 7px;
        background: rgba(15, 23, 42, 0.05);
        font-size: 0.72rem;
        flex-shrink: 0;
        transition: background 0.2s ease, color 0.2s ease;
    }
    .cb-sell-act i { font-size: 0.78rem; }
    .cb-sell-act--view {
        border-color: #CCFBF1;
        background: #F0FDFA;
        color: #0F766E;
    }
    .cb-sell-act--view .cb-sell-act-ico { background: rgba(15, 118, 110, 0.12); color: #0F766E; }
    .cb-page .cb-sell-act--view:hover {
        border-color: #5EEAD4;
        background: linear-gradient(135deg, #0F766E, #0D5F5A);
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 8px 18px rgba(15, 118, 110, 0.28);
    }
    .cb-sell-act--view:hover .cb-sell-act-ico { background: rgba(255, 255, 255, 0.2); color: #fff; }
    .cb-sell-act--edit {
        border-color: #FDE68A;
        background: #FFFBEB;
        color: #B45309;
    }
    .cb-sell-act--edit .cb-sell-act-ico { background: rgba(245, 158, 11, 0.16); color: #B45309; }
    .cb-page .cb-sell-act--edit:hover {
        border-color: #F59E0B;
        background: linear-gradient(135deg, #FBBF24, #F59E0B);
        color: #0F172A;
        transform: translateY(-2px);
        box-shadow: 0 8px 18px rgba(245, 158, 11, 0.35);
    }
    .cb-sell-act--edit:hover .cb-sell-act-ico { background: rgba(15, 23, 42, 0.12); color: #0F172A; }
    .cb-page .cb-sell-act--del {
        flex: 0 0 auto;
        width: 40px;
        padding: 0;
        border-color: #FECACA;
        background: #FEF2F2;
        color: #DC2626;
    }
    .cb-page .cb-sell-act--del:hover {
        border-color: #DC2626;
        background: #DC2626;
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 8px 18px rgba(220, 38, 38, 0.3);
    }

    /* ---------- Empty / note / pager ---------- */
    .cb-sell-empty {
        margin-top: 1.5rem;
        text-align: center;
        background: #fff;
        border: 1px dashed #CBD5E1;
        border-radius: 22px;
        padding: 3rem 1.25rem;
        box-shadow: 0 14px 34px rgba(15, 23, 42, 0.05);
    }
    .cb-sell-empty-icon {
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
    .cb-sell-empty h3 { font-size: 1.08rem; margin: 0 0 0.35rem; }
    .cb-sell-empty p { font-size: 0.88rem; color: #64748B; margin: 0 0 1.05rem; }
    .cb-sell-pager { margin-top: 1.6rem; }
    .cb-sell-note {
        display: flex;
        align-items: flex-start;
        gap: 0.5rem;
        margin-top: 1rem;
        padding: 0.7rem 0.85rem;
        background: #F0FDFA;
        border: 1px solid #CCFBF1;
        border-radius: 12px;
        font-size: 0.78rem;
        color: #0F766E;
    }
    .cb-sell-note i { margin-top: 2px; }

    /* ---------- Responsive ---------- */
    @media (max-width: 991.98px) {
        .cb-sell-hero { padding: 1.6rem 1.5rem; border-radius: 20px; }
        .cb-sell-hero-actions { flex: 1 1 100%; }
    }
    @media (max-width: 767.98px) {
        .cb-page.cb-sell { padding: 0.9rem 0 2.5rem; }
        .cb-sell .container { padding-left: 1rem; padding-right: 1rem; }
        .cb-sell-hero { padding: 1.3rem 1.15rem; border-radius: 18px; }
        .cb-sell-h1 { font-size: 1.55rem; }
        .cb-sell-sub { font-size: 0.82rem; margin-bottom: 0.8rem; }
        .cb-sell-stats span { font-size: 0.66rem; padding: 0.26rem 0.55rem; }
        .cb-sell-head { margin: 1.2rem 0 0.7rem; }
        .cb-sell-count { font-size: 0.76rem; }
        .cb-sell-card { border-radius: 18px; }
    }
    @media (max-width: 575.98px) {
        .cb-sell .container { padding-left: 1.1rem; padding-right: 1.1rem; }
        .cb-sell .row.g-2 { --bs-gutter-y: 0.75rem; }
        .cb-sell-stats span:nth-child(4) { display: none; }
        .cb-sell-btn { height: 42px; font-size: 0.78rem; padding: 0 0.7rem 0 0.4rem; border-radius: 13px; gap: 0.35rem; }
        .cb-sell-btn-ico { width: 30px; height: 30px; font-size: 0.84rem; border-radius: 9px; }
        .cb-sell-btn-arrow { display: none; }
        .cb-sell-hero-actions { gap: 0.45rem; }
        .cb-sell-hero-actions .cb-sell-btn { flex: 1 1 calc(50% - 0.25rem); }
        .cb-sell-media { aspect-ratio: 16 / 9; }
        .cb-sell-media.is-icon > i { font-size: 2.6rem; }
        .cb-sell-status { top: 0.5rem; left: 0.5rem; font-size: 0.56rem; padding: 0.22rem 0.5rem; }
        .cb-sell-status i { font-size: 0.58rem; }
        .cb-sell-off { top: 0.5rem; right: 0.5rem; font-size: 0.56rem; padding: 0.22rem 0.48rem; }
        .cb-sell-cond { bottom: 0.5rem; left: 0.5rem; font-size: 0.54rem; padding: 0.2rem 0.46rem; }
        .cb-sell-body { padding: 0.75rem 0.8rem 0.85rem; gap: 0.42rem; }
        .cb-sell-cat { font-size: 0.54rem; padding: 0.14rem 0.36rem; }
        .cb-sell-loc { font-size: 0.62rem; }
        .cb-sell-title { font-size: 0.9rem; }
        .cb-sell-price strong { font-size: 1.02rem; }
        .cb-sell-price s { font-size: 0.64rem; }
        .cb-sell-stock { font-size: 0.62rem; padding: 0.2rem 0.48rem; }
        .cb-sell-actions { gap: 0.32rem; padding-top: 0.6rem; }
        .cb-page .cb-sell-act { height: 36px; font-size: 0.72rem; padding: 0 0.5rem; gap: 0.26rem; border-radius: 10px; }
        .cb-sell-act-ico { width: 20px; height: 20px; font-size: 0.66rem; border-radius: 6px; }
        .cb-page .cb-sell-act--del { width: 36px; padding: 0; }
        .cb-sell-empty { padding: 2rem 1rem; border-radius: 18px; margin-top: 1rem; }
        .cb-sell-empty-icon { width: 52px; height: 52px; font-size: 1.3rem; border-radius: 15px; }
    }

    /* ---------- SweetAlert theme ---------- */
    .swal2-popup.cb-sell-swal {
        border-radius: 22px;
        padding: 1.5rem 1.4rem 1.3rem;
        font-family: 'Inter', sans-serif;
        box-shadow: 0 30px 60px rgba(15, 23, 42, 0.22);
    }
    .cb-sell-swal .swal2-icon.swal2-warning {
        width: 4.2rem;
        height: 4.2rem;
        margin: 0.4rem auto 0.85rem;
        border-color: #FCD34D;
        color: #F59E0B;
    }
    .cb-sell-swal .swal2-title {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        font-size: 1.2rem;
        font-weight: 800;
        color: #0B1220;
        padding: 0 0.4rem;
    }
    .cb-sell-swal .swal2-html-container {
        font-size: 0.86rem;
        color: #475569;
        margin-top: 0.4rem;
    }
    .cb-sell-swal .swal2-html-container strong { color: #0B1220; }
    .cb-sell-swal .swal2-actions { gap: 0.5rem; margin-top: 1.2rem; }
    .swal2-styled.cb-sell-swal-confirm,
    .swal2-styled.cb-sell-swal-cancel {
        border-radius: 11px;
        font-family: 'Inter', sans-serif;
        font-size: 0.82rem;
        font-weight: 700;
        padding: 0.62rem 1.15rem;
        box-shadow: none;
        margin: 0;
    }
    .swal2-popup.cb-sell-swal-toast {
        border-radius: 14px;
        font-family: 'Inter', sans-serif;
        font-size: 0.82rem;
        padding: 0.65rem 0.85rem;
        box-shadow: 0 16px 36px rgba(15, 23, 42, 0.18);
    }
    .cb-sell-swal-toast .swal2-title { font-size: 0.82rem; font-weight: 600; color: #0F172A; }
</style>

<script>
    (function () {
        function escapeHtml(str) {
            return String(str).replace(/[&<>"']/g, function (c) {
                return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
            });
        }

        document.querySelectorAll('.cb-sell-del-form').forEach(function (form) {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                var title = escapeHtml(form.dataset.title || 'this listing');
                Swal.fire({
                    icon: 'warning',
                    title: 'Delete this listing?',
                    html: '<strong>' + title + '</strong> will be removed from your listings for good.',
                    showCancelButton: true,
                    confirmButtonText: '<i class="bi bi-trash"></i> Delete',
                    cancelButtonText: 'Keep it',
                    confirmButtonColor: '#DC2626',
                    cancelButtonColor: '#64748B',
                    reverseButtons: true,
                    focusCancel: true,
                    customClass: {
                        popup: 'cb-sell-swal',
                        confirmButton: 'cb-sell-swal-confirm',
                        cancelButton: 'cb-sell-swal-cancel'
                    }
                }).then(function (result) {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    })();
</script>
@endsection
