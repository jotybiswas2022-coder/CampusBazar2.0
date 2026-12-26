@extends('frontend.app')

@section('title', $product->title . ' — Campus Bazar')

@section('content')
@php
    $discount = ($product->old_price && $product->old_price > $product->price)
        ? round((1 - $product->price / $product->old_price) * 100)
        : 0;
    $isUsed = $product->condition === 'used';
    $available = $product->status === 'active' && $product->stock > 0;
    $seller = $product->seller;
    $sellerName = $seller->name ?? 'Campus Bazar';
    $sellerInitial = mb_strtoupper(mb_substr($sellerName, 0, 1));
    $deliveryFee = $product->price >= 1000 ? 0 : 60;
    $categoryUrl = $product->category
        ? route('shop.index', ['category' => $product->category->slug])
        : route('shop.index');
@endphp

<div class="cb-page cb-product">
    <div class="container">

        <div class="cb-pd-topbar">
            <nav class="cb-pd-crumb" aria-label="Breadcrumb">
                <a href="{{ url('/') }}"><i class="bi bi-house-door"></i> Home</a>
                <i class="bi bi-chevron-right"></i>
                <a href="{{ route('shop.index') }}">Shop</a>
                <i class="bi bi-chevron-right"></i>
                <span>{{ $product->title }}</span>
            </nav>
            <a href="{{ route('shop.index') }}" class="cb-pd-back">
                <i class="bi bi-arrow-left"></i> Back to shop
            </a>
        </div>

        @include('frontend.partials.flash')

        <div class="row g-4">
            <div class="col-lg-6">
                <div class="cb-pd-gallery">
                    <div class="cb-pd-media {{ $product->image_url ? '' : 'is-icon' }}">
                        @if ($product->image_url)
                            <img src="{{ $product->image_url }}" alt="{{ $product->title }}">
                        @else
                            <i class="bi {{ $product->icon }}"></i>
                        @endif

                        <div class="cb-pd-badges">
                            <span class="cb-pd-badge {{ $isUsed ? 'is-used' : 'is-new' }}">
                                {{ $isUsed ? 'Used item' : 'New item' }}
                            </span>
                            @if ($discount > 0)
                                <span class="cb-pd-badge is-off">-{{ $discount }}%</span>
                            @endif
                        </div>

                        @if (! $available)
                            <span class="cb-pd-ribbon">{{ $product->status === 'sold' ? 'Sold' : 'Unavailable' }}</span>
                        @endif
                    </div>

                    <div class="cb-pd-perks">
                        <span><i class="bi bi-shield-check"></i> Checked listing</span>
                        <span><i class="bi bi-cash-coin"></i> Cash on delivery</span>
                        <span>
                            <i class="bi bi-truck"></i>
                            {{ $deliveryFee === 0 ? 'Free campus delivery' : '৳ 60 campus delivery' }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="cb-pd-info">
                    <div class="cb-pd-tags">
                        <span class="cb-pd-tag">
                            <i class="bi bi-grid"></i> {{ $product->category->name ?? 'General' }}
                        </span>
                        <span class="cb-pd-tag cb-pd-tag--loc">
                            <i class="bi bi-geo-alt-fill"></i> {{ $product->location ?? 'Bangladesh' }}
                        </span>
                        @if ($available)
                            <span class="cb-pd-stock"><i class="bi bi-check-circle-fill"></i> {{ $product->stock }} in stock</span>
                        @else
                            <span class="cb-pd-stock is-out"><i class="bi bi-x-circle-fill"></i> Not available</span>
                        @endif
                    </div>

                    <h1 class="cb-pd-title">{{ $product->title }}</h1>

                    <div class="cb-pd-seller-line">
                        <span class="cb-pd-avatar">{{ $sellerInitial }}</span>
                        <span class="cb-pd-sold-label">Sold by</span>
                        <strong>{{ $sellerName }}</strong>
                        <span class="cb-pd-dot">&middot;</span>
                        <span class="cb-pd-time"><i class="bi bi-clock"></i> {{ $product->created_at->diffForHumans() }}</span>
                    </div>

                    <div class="cb-pd-pricebox">
                        <div class="cb-pd-price-row">
                            <div class="cb-pd-price">
                                <strong>৳ {{ number_format($product->price) }}</strong>
                                @if ($discount > 0)
                                    <div class="cb-pd-price-old">
                                        <s>৳ {{ number_format($product->old_price) }}</s>
                                        <span class="cb-pd-save">You save ৳ {{ number_format($product->old_price - $product->price) }}</span>
                                    </div>
                                @endif
                            </div>
                            @if ($discount > 0)
                                <span class="cb-pd-off">-{{ $discount }}%</span>
                            @endif
                        </div>
                        <p class="cb-pd-price-note">
                            <i class="bi bi-info-circle"></i> Pay cash when the item reaches your campus.
                        </p>
                    </div>

                    <div class="cb-pd-desc">
                        <h2>About this item</h2>
                        <p>{{ $product->description }}</p>
                    </div>

                    <div class="cb-pd-meta">
                        <div class="cb-pd-meta-item">
                            <span class="cb-pd-meta-icon"><i class="bi bi-geo-alt"></i></span>
                            <div>
                                <small>Location</small>
                                <strong>{{ $product->location ?? 'Bangladesh' }}</strong>
                            </div>
                        </div>
                        <div class="cb-pd-meta-item">
                            <span class="cb-pd-meta-icon"><i class="bi bi-box-seam"></i></span>
                            <div>
                                <small>Availability</small>
                                <strong>{{ $available ? $product->stock . ' in stock' : 'Not available' }}</strong>
                            </div>
                        </div>
                        <div class="cb-pd-meta-item">
                            <span class="cb-pd-meta-icon"><i class="bi bi-truck"></i></span>
                            <div>
                                <small>Delivery</small>
                                <strong>{{ $deliveryFee === 0 ? 'Free campus delivery' : '৳ 60 campus delivery' }}</strong>
                            </div>
                        </div>
                        <div class="cb-pd-meta-item">
                            <span class="cb-pd-meta-icon"><i class="bi bi-patch-check"></i></span>
                            <div>
                                <small>Condition</small>
                                <strong>{{ $isUsed ? 'Used item' : 'New item' }}</strong>
                            </div>
                        </div>
                    </div>

                    @if ($available)
                        <form action="{{ route('cart.add', $product) }}" method="POST" class="cb-pd-buy">
                            @csrf
                            <div class="cb-pd-buy-row">
                                <div class="cb-pd-qty">
                                    <button type="button" data-step="down" aria-label="Decrease quantity">&minus;</button>
                                    <input type="number" name="qty" value="1" min="1" max="{{ $product->stock }}" aria-label="Quantity">
                                    <button type="button" data-step="up" aria-label="Increase quantity">+</button>
                                </div>
                                <button type="submit" name="buy_now" value="1" class="cb-btn cb-pd-buy-now">
                                    <i class="bi bi-lightning-charge-fill"></i> Buy now
                                </button>
                            </div>
                            <button type="submit" class="cb-btn cb-pd-add">
                                <i class="bi bi-bag-plus"></i> Add to cart
                            </button>
                        </form>
                    @else
                        <div class="cb-pd-unavailable">
                            <i class="bi bi-info-circle-fill"></i>
                            <div>
                                <strong>This item is not available right now.</strong>
                                <span>It may already be sold. Check similar items below.</span>
                            </div>
                        </div>
                    @endif

                    <div class="cb-pd-seller-card">
                        <span class="cb-pd-avatar cb-pd-avatar--lg">{{ $sellerInitial }}</span>
                        <div class="cb-pd-seller-info">
                            <small>Seller</small>
                            <strong>{{ $sellerName }}</strong>
                            <span class="cb-pd-verified"><i class="bi bi-patch-check-fill"></i> Campus student</span>
                        </div>
                        @auth
                            @if ($product->seller_id !== auth()->id())
                                <form action="{{ route('chat.start', $product) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="cb-pd-chat">
                                        <i class="bi bi-chat-dots"></i> Chat with seller
                                    </button>
                                </form>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="cb-pd-chat">
                                <i class="bi bi-chat-dots"></i> Login to chat
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>

        @if ($related->isNotEmpty())
            <section class="cb-pd-related">
                <div class="cb-pd-related-head">
                    <div>
                        <span class="cb-pd-kicker">Keep browsing</span>
                        <h2>More from this category</h2>
                    </div>
                    <a href="{{ $categoryUrl }}" class="cb-pd-more">
                        View all <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

                <div class="row g-2 g-md-3 g-xl-4">
                    @foreach ($related as $item)
                        @php
                            $rDiscount = ($item->old_price && $item->old_price > $item->price)
                                ? round((1 - $item->price / $item->old_price) * 100)
                                : 0;
                            $rUsed = $item->condition === 'used';
                            $rSeller = $item->seller->name ?? 'Campus Bazar';
                        @endphp
                        <div class="col-6 col-md-4 col-lg-3">
                            <article class="cb-pd-card">
                                <a href="{{ route('shop.show', $item) }}" class="cb-pd-card-media {{ $item->image_url ? '' : 'is-icon' }}" aria-label="{{ $item->title }}">
                                    @if ($item->image_url)
                                        <img src="{{ $item->image_url }}" alt="{{ $item->title }}" loading="lazy">
                                    @else
                                        <i class="bi {{ $item->icon }}"></i>
                                    @endif
                                    <span class="cb-pd-badge {{ $rUsed ? 'is-used' : 'is-new' }}">
                                        {{ $rUsed ? 'Used' : 'New' }}
                                    </span>
                                    @if ($rDiscount > 0)
                                        <span class="cb-pd-badge is-off cb-pd-card-off">-{{ $rDiscount }}%</span>
                                    @endif
                                </a>
                                <div class="cb-pd-card-body">
                                    <div class="cb-pd-card-tags">
                                        <span class="cb-pd-card-cat">{{ $item->category->name ?? 'General' }}</span>
                                        <span class="cb-pd-card-loc"><i class="bi bi-geo-alt-fill"></i> {{ $item->location ?? 'Bangladesh' }}</span>
                                    </div>
                                    <h3 class="cb-pd-card-title">
                                        <a href="{{ route('shop.show', $item) }}">{{ $item->title }}</a>
                                    </h3>
                                    <div class="cb-pd-card-seller">
                                        <span class="cb-pd-avatar">{{ mb_strtoupper(mb_substr($rSeller, 0, 1)) }}</span>
                                        <span>{{ $rSeller }}</span>
                                    </div>
                                    <div class="cb-pd-card-foot">
                                        <div class="cb-pd-card-price">
                                            <strong>৳ {{ number_format($item->price) }}</strong>
                                            @if ($item->old_price)
                                                <s>৳ {{ number_format($item->old_price) }}</s>
                                            @endif
                                        </div>
                                        <form action="{{ route('cart.add', $item) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="cb-pd-card-add" aria-label="Add {{ $item->title }} to cart">
                                                <i class="bi bi-bag-plus"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

    </div>
</div>

<style>
    .cb-page.cb-product {
        padding: 1.35rem 0 3.25rem;
        background:
            radial-gradient(900px 380px at 88% 0%, rgba(204, 251, 241, 0.55), transparent 65%),
            radial-gradient(720px 320px at 4% 35%, rgba(254, 243, 199, 0.4), transparent 65%),
            #F8FAFC;
    }

    /* ---------- Top bar ---------- */
    .cb-pd-topbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.6rem 1rem;
        flex-wrap: wrap;
        margin-bottom: 1rem;
    }
    .cb-pd-crumb {
        display: flex;
        align-items: center;
        gap: 0.4rem;
        flex-wrap: wrap;
        font-size: 0.78rem;
        color: #64748B;
        margin: 0;
        min-width: 0;
    }
    .cb-pd-crumb a {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        color: #64748B;
        text-decoration: none;
    }
    .cb-pd-crumb a:hover { color: #0F766E; }
    .cb-pd-crumb i { font-size: 0.6rem; opacity: 0.65; }
    .cb-pd-crumb span {
        color: #0F172A;
        font-weight: 600;
        max-width: 230px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .cb-pd-back {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        font-size: 0.78rem;
        font-weight: 700;
        color: #0F766E;
        text-decoration: none;
        background: #fff;
        border: 1px solid #E2E8F0;
        border-radius: 999px;
        padding: 0.4rem 0.85rem;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.04);
        transition: all 0.2s ease;
    }
    .cb-pd-back:hover {
        border-color: #99F6E4;
        background: #F0FDFA;
        color: #0D5F5A;
        transform: translateY(-1px);
    }

    /* ---------- Gallery ---------- */
    .cb-pd-gallery {
        background: #fff;
        border: 1px solid #E2E8F0;
        border-radius: 24px;
        padding: 0.7rem;
        box-shadow: 0 18px 40px rgba(15, 23, 42, 0.07);
        position: sticky;
        top: 92px;
    }
    .cb-pd-media {
        position: relative;
        aspect-ratio: 1 / 1;
        max-height: 520px;
        width: 100%;
        border-radius: 18px;
        overflow: hidden;
        background: linear-gradient(140deg, #F0FDFA, #CCFBF1);
        display: grid;
        place-items: center;
    }
    .cb-pd-media img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        display: block;
        background: #F0FDFA;
    }
    .cb-pd-media.is-icon i {
        font-size: 7.5rem;
        color: #0F766E;
        opacity: 0.75;
    }
    .cb-pd-badges {
        position: absolute;
        top: 0.8rem;
        left: 0.8rem;
        z-index: 2;
        display: flex;
        flex-wrap: wrap;
        gap: 0.4rem;
    }
    .cb-pd-badge {
        display: inline-flex;
        align-items: center;
        font-size: 0.68rem;
        font-weight: 800;
        letter-spacing: 0.02em;
        padding: 0.3rem 0.65rem;
        border-radius: 999px;
        box-shadow: 0 6px 14px rgba(15, 23, 42, 0.18);
        white-space: nowrap;
    }
    .cb-pd-badge.is-used { background: linear-gradient(135deg, #F59E0B, #D97706); color: #0F172A; }
    .cb-pd-badge.is-new { background: #0F766E; color: #fff; }
    .cb-pd-badge.is-off { background: #0F172A; color: #FDE68A; }
    .cb-pd-ribbon {
        position: absolute;
        top: 0.8rem;
        right: 0.8rem;
        z-index: 2;
        font-size: 0.66rem;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        padding: 0.3rem 0.7rem;
        border-radius: 999px;
        background: rgba(15, 23, 42, 0.85);
        color: #fff;
    }
    .cb-pd-perks {
        display: flex;
        flex-wrap: wrap;
        gap: 0.4rem;
        padding: 0.7rem 0.3rem 0.2rem;
    }
    .cb-pd-perks span {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        font-size: 0.7rem;
        font-weight: 600;
        color: #475569;
        background: #F8FAFC;
        border: 1px solid #E2E8F0;
        border-radius: 999px;
        padding: 0.3rem 0.62rem;
    }
    .cb-pd-perks i { color: #0F766E; font-size: 0.72rem; }

    /* ---------- Info card ---------- */
    .cb-pd-info {
        background: #fff;
        border: 1px solid #E2E8F0;
        border-radius: 24px;
        padding: 1.35rem 1.45rem 1.45rem;
        box-shadow: 0 18px 40px rgba(15, 23, 42, 0.07);
    }
    .cb-pd-tags {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.4rem;
        margin-bottom: 0.75rem;
    }
    .cb-pd-tag {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        font-size: 0.64rem;
        font-weight: 800;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        padding: 0.28rem 0.6rem;
        border-radius: 8px;
        background: #F0FDFA;
        color: #0F766E;
        border: 1px solid #CCFBF1;
    }
    .cb-pd-tag i { font-size: 0.68rem; }
    .cb-pd-tag--loc {
        background: #F8FAFC;
        color: #64748B;
        border-color: #E2E8F0;
        letter-spacing: 0;
        text-transform: none;
        font-size: 0.7rem;
        font-weight: 600;
    }
    .cb-pd-tag--loc i { color: #14B8A6; font-size: 0.64rem; }
    .cb-pd-stock {
        margin-left: auto;
        display: inline-flex;
        align-items: center;
        gap: 0.28rem;
        font-size: 0.7rem;
        font-weight: 700;
        color: #15803D;
        background: #F0FDF4;
        border: 1px solid #BBF7D0;
        border-radius: 999px;
        padding: 0.26rem 0.62rem;
        white-space: nowrap;
    }
    .cb-pd-stock.is-out {
        color: #B91C1C;
        background: #FEF2F2;
        border-color: #FECACA;
    }
    .cb-pd-title {
        font-size: clamp(1.5rem, 2.6vw, 2.05rem);
        font-weight: 800;
        line-height: 1.15;
        margin: 0 0 0.65rem;
        color: #0B1220;
        overflow-wrap: anywhere;
    }
    .cb-pd-seller-line {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.45rem;
        font-size: 0.8rem;
        color: #64748B;
        margin-bottom: 0.95rem;
    }
    .cb-pd-seller-line strong { color: #0F172A; font-weight: 700; }
    .cb-pd-avatar {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        display: grid;
        place-items: center;
        background: linear-gradient(135deg, #14B8A6, #0D5F5A);
        color: #fff;
        font-size: 0.72rem;
        font-weight: 800;
        flex-shrink: 0;
        box-shadow: 0 4px 10px rgba(15, 118, 110, 0.24);
    }
    .cb-pd-avatar--lg {
        width: 46px;
        height: 46px;
        font-size: 1.05rem;
    }
    .cb-pd-sold-label { color: #64748B; }
    .cb-pd-dot { color: #CBD5E1; }
    .cb-pd-time { display: inline-flex; align-items: center; gap: 0.28rem; font-size: 0.76rem; }
    .cb-pd-time i { color: #94A3B8; }

    .cb-pd-pricebox {
        background: linear-gradient(135deg, #F0FDFA 0%, #ECFDF5 60%, #FFFBEB 100%);
        border: 1px solid #CCFBF1;
        border-radius: 18px;
        padding: 0.95rem 1.05rem;
        margin-bottom: 1rem;
    }
    .cb-pd-price-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        flex-wrap: wrap;
    }
    .cb-pd-price {
        display: flex;
        align-items: baseline;
        gap: 0.65rem;
        flex-wrap: wrap;
        min-width: 0;
    }
    .cb-pd-price strong {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        font-size: 2rem;
        font-weight: 800;
        color: #0F766E;
        letter-spacing: -0.02em;
        line-height: 1;
    }
    .cb-pd-price-old {
        display: flex;
        align-items: center;
        gap: 0.45rem;
        flex-wrap: wrap;
    }
    .cb-pd-price-old s { font-size: 0.86rem; color: #94A3B8; }
    .cb-pd-save {
        font-size: 0.68rem;
        font-weight: 800;
        color: #B45309;
        background: #FEF3C7;
        border-radius: 999px;
        padding: 0.16rem 0.5rem;
    }
    .cb-pd-off {
        font-size: 0.78rem;
        font-weight: 800;
        color: #0F172A;
        background: linear-gradient(135deg, #FBBF24, #F59E0B);
        border-radius: 999px;
        padding: 0.3rem 0.68rem;
        box-shadow: 0 6px 14px rgba(245, 158, 11, 0.3);
    }
    .cb-pd-price-note {
        display: flex;
        align-items: center;
        gap: 0.35rem;
        margin: 0.55rem 0 0;
        font-size: 0.74rem;
        color: #0F766E;
        font-weight: 500;
    }
    .cb-pd-price-note i { font-size: 0.78rem; }

    .cb-pd-desc { margin-bottom: 1rem; }
    .cb-pd-desc h2 {
        font-size: 0.72rem;
        font-weight: 800;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        color: #64748B;
        margin: 0 0 0.35rem;
    }
    .cb-pd-desc p {
        color: #475569;
        line-height: 1.75;
        font-size: 0.9rem;
        margin: 0;
        overflow-wrap: anywhere;
        white-space: pre-line;
    }

    .cb-pd-meta {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.5rem;
        margin-bottom: 1.1rem;
    }
    .cb-pd-meta-item {
        display: flex;
        align-items: center;
        gap: 0.55rem;
        background: #F8FAFC;
        border: 1px solid #EEF2F7;
        border-radius: 13px;
        padding: 0.55rem 0.65rem;
        min-width: 0;
    }
    .cb-pd-meta-icon {
        width: 32px;
        height: 32px;
        border-radius: 10px;
        display: grid;
        place-items: center;
        background: #F0FDFA;
        border: 1px solid #CCFBF1;
        color: #0F766E;
        font-size: 0.86rem;
        flex-shrink: 0;
    }
    .cb-pd-meta-item div { min-width: 0; display: flex; flex-direction: column; }
    .cb-pd-meta-item small {
        font-size: 0.62rem;
        font-weight: 700;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        color: #94A3B8;
        line-height: 1.2;
    }
    .cb-pd-meta-item strong {
        font-size: 0.78rem;
        font-weight: 700;
        color: #0F172A;
        line-height: 1.3;
        overflow-wrap: anywhere;
    }

    /* ---------- Buy box ---------- */
    .cb-pd-buy { display: flex; flex-direction: column; gap: 0.55rem; margin-bottom: 1rem; }
    .cb-pd-buy-row { display: flex; align-items: stretch; gap: 0.55rem; }
    .cb-pd-qty {
        display: inline-flex;
        align-items: stretch;
        border: 1px solid #E2E8F0;
        border-radius: 13px;
        background: #fff;
        overflow: hidden;
        flex-shrink: 0;
    }
    .cb-pd-qty button {
        width: 38px;
        border: 0;
        background: #F8FAFC;
        color: #0F766E;
        font-size: 1.05rem;
        font-weight: 700;
        line-height: 1;
        transition: background 0.15s ease;
    }
    .cb-pd-qty button:hover { background: #CCFBF1; }
    .cb-pd-qty input {
        width: 46px;
        border: 0;
        text-align: center;
        font-weight: 700;
        font-size: 0.9rem;
        color: #0F172A;
        background: #fff;
        -moz-appearance: textfield;
        appearance: textfield;
    }
    .cb-pd-qty input::-webkit-outer-spin-button,
    .cb-pd-qty input::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }
    .cb-page .cb-pd-buy-now {
        flex: 1;
        min-height: 46px;
        border-radius: 13px;
        background: linear-gradient(135deg, #0F766E, #0D5F5A);
        color: #fff;
        font-weight: 800;
        font-size: 0.9rem;
        box-shadow: 0 10px 22px rgba(15, 118, 110, 0.28);
    }
    .cb-page .cb-pd-buy-now:hover {
        color: #fff;
        transform: translateY(-1px);
        filter: brightness(1.07);
    }
    .cb-page .cb-pd-add {
        width: 100%;
        min-height: 46px;
        border-radius: 13px;
        background: #fff;
        border: 1px solid #99F6E4;
        color: #0F766E;
        font-weight: 700;
        font-size: 0.88rem;
        box-shadow: 0 6px 16px rgba(15, 118, 110, 0.08);
    }
    .cb-page .cb-pd-add:hover {
        background: #F0FDFA;
        border-color: #5EEAD4;
        color: #0D5F5A;
        transform: translateY(-1px);
    }
    .cb-pd-unavailable {
        display: flex;
        align-items: flex-start;
        gap: 0.55rem;
        background: #FEF2F2;
        border: 1px solid #FECACA;
        border-radius: 14px;
        padding: 0.8rem 0.9rem;
        color: #991B1B;
        margin-bottom: 1rem;
    }
    .cb-pd-unavailable i { margin-top: 2px; }
    .cb-pd-unavailable div { display: flex; flex-direction: column; gap: 0.15rem; }
    .cb-pd-unavailable strong { font-size: 0.85rem; font-weight: 700; }
    .cb-pd-unavailable span { font-size: 0.78rem; color: #B91C1C; }

    /* ---------- Seller card ---------- */
    .cb-pd-seller-card {
        display: flex;
        align-items: center;
        gap: 0.7rem;
        flex-wrap: wrap;
        background: #F8FAFC;
        border: 1px solid #E2E8F0;
        border-radius: 16px;
        padding: 0.75rem 0.85rem;
    }
    .cb-pd-seller-info {
        display: flex;
        flex-direction: column;
        min-width: 0;
        flex: 1 1 140px;
    }
    .cb-pd-seller-info small {
        font-size: 0.62rem;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: #94A3B8;
    }
    .cb-pd-seller-info strong {
        font-size: 0.88rem;
        font-weight: 700;
        color: #0F172A;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .cb-pd-verified {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        font-size: 0.68rem;
        font-weight: 600;
        color: #0F766E;
        margin-top: 1px;
    }
    .cb-pd-chat {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.35rem;
        padding: 0.5rem 0.85rem;
        border-radius: 11px;
        border: 1px solid #99F6E4;
        background: #fff;
        color: #0F766E;
        font-size: 0.78rem;
        font-weight: 700;
        text-decoration: none;
        white-space: nowrap;
        transition: all 0.2s ease;
        cursor: pointer;
    }
    .cb-pd-chat:hover {
        background: #F0FDFA;
        color: #0D5F5A;
        border-color: #5EEAD4;
        transform: translateY(-1px);
    }

    /* ---------- Related ---------- */
    .cb-pd-related { margin-top: 2.4rem; }
    .cb-pd-related-head {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 0.75rem 1rem;
        flex-wrap: wrap;
        margin-bottom: 1rem;
    }
    .cb-pd-kicker {
        display: inline-flex;
        align-items: center;
        font-size: 0.66rem;
        font-weight: 800;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: #0F766E;
        background: #F0FDFA;
        border: 1px solid #CCFBF1;
        border-radius: 999px;
        padding: 0.24rem 0.62rem;
        margin-bottom: 0.4rem;
    }
    .cb-pd-related-head h2 {
        font-size: clamp(1.2rem, 2.2vw, 1.55rem);
        font-weight: 800;
        margin: 0;
        color: #0B1220;
    }
    .cb-pd-more {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        font-size: 0.8rem;
        font-weight: 700;
        color: #0F766E;
        text-decoration: none;
        background: #fff;
        border: 1px solid #E2E8F0;
        border-radius: 999px;
        padding: 0.42rem 0.85rem;
        transition: all 0.2s ease;
    }
    .cb-pd-more:hover {
        border-color: #99F6E4;
        background: #F0FDFA;
        color: #0D5F5A;
        transform: translateY(-1px);
    }

    .cb-pd-card {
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
    .cb-pd-card:hover {
        transform: translateY(-5px);
        border-color: #99F6E4;
        box-shadow: 0 20px 42px rgba(15, 118, 110, 0.13);
    }
    .cb-pd-card-media {
        position: relative;
        display: block;
        aspect-ratio: 4 / 3;
        background: linear-gradient(140deg, #F0FDFA, #CCFBF1);
        overflow: hidden;
    }
    .cb-pd-card-media img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 0.5s ease;
    }
    .cb-pd-card:hover .cb-pd-card-media img { transform: scale(1.06); }
    .cb-pd-card-media.is-icon { display: grid; place-items: center; }
    .cb-pd-card-media.is-icon i { font-size: 3.1rem; color: #0F766E; opacity: 0.78; }
    .cb-pd-card-media .cb-pd-badge {
        position: absolute;
        top: 0.55rem;
        left: 0.55rem;
        z-index: 2;
        font-size: 0.6rem;
        padding: 0.22rem 0.5rem;
        box-shadow: 0 4px 10px rgba(15, 23, 42, 0.16);
    }
    .cb-pd-card-media .cb-pd-badge.cb-pd-card-off {
        left: auto;
        right: 0.55rem;
        background: #0F172A;
        color: #FDE68A;
    }
    .cb-pd-card-body {
        padding: 0.82rem 0.9rem 0.92rem;
        display: flex;
        flex-direction: column;
        gap: 0.42rem;
        flex: 1;
        min-width: 0;
    }
    .cb-pd-card-tags {
        display: flex;
        align-items: center;
        gap: 0.32rem;
        flex-wrap: wrap;
        min-width: 0;
    }
    .cb-pd-card-cat {
        font-size: 0.58rem;
        font-weight: 800;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: #0F766E;
        background: #F0FDFA;
        border: 1px solid #CCFBF1;
        border-radius: 6px;
        padding: 0.16rem 0.4rem;
        white-space: nowrap;
    }
    .cb-pd-card-loc {
        display: inline-flex;
        align-items: center;
        gap: 0.2rem;
        font-size: 0.66rem;
        color: #64748B;
        min-width: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .cb-pd-card-loc i { color: #14B8A6; font-size: 0.62rem; flex-shrink: 0; }
    .cb-pd-card-title {
        font-size: 0.88rem;
        font-weight: 700;
        line-height: 1.35;
        margin: 0;
        min-height: 2.7em;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .cb-pd-card-title a { color: #0F172A; text-decoration: none; }
    .cb-pd-card-title a:hover { color: #0F766E; }
    .cb-pd-card-seller {
        display: flex;
        align-items: center;
        gap: 0.38rem;
        min-width: 0;
        font-size: 0.7rem;
        color: #64748B;
    }
    .cb-pd-card-seller .cb-pd-avatar {
        width: 21px;
        height: 21px;
        font-size: 0.58rem;
        box-shadow: 0 3px 8px rgba(15, 118, 110, 0.2);
    }
    .cb-pd-card-seller > span:last-child {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        min-width: 0;
    }
    .cb-pd-card-foot {
        margin-top: auto;
        padding-top: 0.6rem;
        border-top: 1px solid #F1F5F9;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.45rem;
    }
    .cb-pd-card-price {
        display: flex;
        align-items: baseline;
        gap: 0.32rem;
        flex-wrap: wrap;
        min-width: 0;
    }
    .cb-pd-card-price strong {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        font-size: 1rem;
        font-weight: 800;
        color: #0F766E;
        letter-spacing: -0.01em;
    }
    .cb-pd-card-price s { font-size: 0.68rem; color: #94A3B8; }
    .cb-pd-card-add {
        width: 34px;
        height: 34px;
        border-radius: 11px;
        border: 0;
        display: grid;
        place-items: center;
        background: linear-gradient(135deg, #0F766E, #0D5F5A);
        color: #fff;
        font-size: 0.9rem;
        box-shadow: 0 6px 14px rgba(15, 118, 110, 0.28);
        transition: all 0.2s ease;
        flex-shrink: 0;
    }
    .cb-pd-card-add:hover {
        background: linear-gradient(135deg, #F59E0B, #D97706);
        color: #0F172A;
        transform: translateY(-2px);
        box-shadow: 0 8px 16px rgba(245, 158, 11, 0.35);
    }

    /* ---------- Responsive ---------- */
    @media (max-width: 991.98px) {
        .cb-pd-gallery { position: static; border-radius: 20px; }
        .cb-pd-media { aspect-ratio: 16 / 10; max-height: 420px; }
        .cb-pd-info { border-radius: 20px; }
    }
    @media (max-width: 767.98px) {
        .cb-page.cb-product { padding: 0.9rem 0 2.5rem; }
        .cb-product .container { padding-left: 1rem; padding-right: 1rem; }
        .cb-pd-topbar { margin-bottom: 0.75rem; gap: 0.45rem; }
        .cb-pd-crumb { font-size: 0.72rem; }
        .cb-pd-crumb span { max-width: 130px; }
        .cb-pd-back { font-size: 0.72rem; padding: 0.34rem 0.7rem; }
        .cb-pd-gallery { padding: 0.55rem; border-radius: 18px; }
        .cb-pd-media { border-radius: 14px; aspect-ratio: 4 / 3; }
        .cb-pd-perks { padding: 0.55rem 0.15rem 0.1rem; gap: 0.32rem; }
        .cb-pd-perks span { font-size: 0.64rem; padding: 0.26rem 0.5rem; }
        .cb-pd-info { padding: 1.05rem 1rem 1.1rem; border-radius: 18px; }
        .cb-pd-title { font-size: 1.38rem; margin-bottom: 0.55rem; }
        .cb-pd-pricebox { padding: 0.8rem 0.85rem; border-radius: 15px; margin-bottom: 0.85rem; }
        .cb-pd-price strong { font-size: 1.65rem; }
        .cb-pd-desc p { font-size: 0.85rem; line-height: 1.7; }
        .cb-pd-related { margin-top: 1.8rem; }
        .cb-pd-related-head { margin-bottom: 0.75rem; }
    }
    @media (max-width: 575.98px) {
        .cb-product .container { padding-left: 1.1rem; padding-right: 1.1rem; }
        .cb-product .row.g-4 { --bs-gutter-y: 0.85rem; }
        .cb-pd-crumb a[href*="shop"] + i,
        .cb-pd-crumb span { max-width: 110px; }
        .cb-pd-media.is-icon i { font-size: 5.2rem; }
        .cb-pd-badges { top: 0.55rem; left: 0.55rem; gap: 0.3rem; }
        .cb-pd-badge { font-size: 0.58rem; padding: 0.24rem 0.5rem; }
        .cb-pd-ribbon { top: 0.55rem; right: 0.55rem; font-size: 0.56rem; padding: 0.24rem 0.52rem; }
        .cb-pd-perks span:nth-child(3) { display: none; }
        .cb-pd-tags { gap: 0.32rem; margin-bottom: 0.6rem; }
        .cb-pd-tag { font-size: 0.56rem; padding: 0.24rem 0.45rem; }
        .cb-pd-tag--loc { font-size: 0.62rem; }
        .cb-pd-stock { font-size: 0.62rem; padding: 0.22rem 0.5rem; margin-left: 0; }
        .cb-pd-title { font-size: 1.22rem; }
        .cb-pd-seller-line { font-size: 0.74rem; gap: 0.35rem; margin-bottom: 0.8rem; }
        .cb-pd-price strong { font-size: 1.5rem; }
        .cb-pd-price-old s { font-size: 0.76rem; }
        .cb-pd-save { font-size: 0.6rem; }
        .cb-pd-off { font-size: 0.7rem; padding: 0.24rem 0.55rem; }
        .cb-pd-price-note { font-size: 0.68rem; }
        .cb-pd-desc h2 { font-size: 0.66rem; }
        .cb-pd-desc p { font-size: 0.82rem; }
        .cb-pd-meta { gap: 0.4rem; margin-bottom: 0.9rem; }
        .cb-pd-meta-item { padding: 0.45rem 0.5rem; gap: 0.42rem; border-radius: 11px; }
        .cb-pd-meta-icon { width: 26px; height: 26px; font-size: 0.76rem; border-radius: 8px; }
        .cb-pd-meta-item small { font-size: 0.55rem; }
        .cb-pd-meta-item strong { font-size: 0.7rem; }
        .cb-pd-buy-row { gap: 0.45rem; }
        .cb-pd-qty button { width: 32px; font-size: 0.95rem; }
        .cb-pd-qty input { width: 36px; font-size: 0.84rem; }
        .cb-page .cb-pd-buy-now { font-size: 0.84rem; min-height: 44px; }
        .cb-page .cb-pd-add { min-height: 44px; font-size: 0.82rem; }
        .cb-pd-seller-card { padding: 0.62rem 0.65rem; gap: 0.55rem; border-radius: 14px; }
        .cb-pd-avatar--lg { width: 38px; height: 38px; font-size: 0.88rem; }
        .cb-pd-seller-info strong { font-size: 0.82rem; }
        .cb-pd-chat { font-size: 0.72rem; padding: 0.44rem 0.65rem; }
        .cb-pd-seller-card form,
        .cb-pd-seller-card > a.cb-pd-chat { width: 100%; }
        .cb-pd-seller-card .cb-pd-chat { width: 100%; }
        .cb-pd-more { font-size: 0.72rem; padding: 0.34rem 0.68rem; }
        .cb-pd-card { border-radius: 16px; }
        .cb-pd-card-body { padding: 0.62rem 0.65rem 0.72rem; gap: 0.35rem; }
        .cb-pd-card-media .cb-pd-badge { top: 0.42rem; font-size: 0.54rem; padding: 0.2rem 0.44rem; }
        .cb-pd-card-media .cb-pd-badge:not(.cb-pd-card-off) { left: 0.42rem; }
        .cb-pd-card-media .cb-pd-badge.cb-pd-card-off { right: 0.42rem; }
        .cb-pd-card-media.is-icon i { font-size: 2.2rem; }
        .cb-pd-card-cat { font-size: 0.52rem; padding: 0.14rem 0.34rem; }
        .cb-pd-card-loc { font-size: 0.6rem; }
        .cb-pd-card-title { font-size: 0.76rem; }
        .cb-pd-card-seller { font-size: 0.64rem; gap: 0.3rem; }
        .cb-pd-card-seller .cb-pd-avatar { width: 18px; height: 18px; font-size: 0.5rem; }
        .cb-pd-card-foot { padding-top: 0.48rem; gap: 0.28rem; }
        .cb-pd-card-price strong { font-size: 0.86rem; }
        .cb-pd-card-price s { font-size: 0.6rem; }
        .cb-pd-card-add { width: 30px; height: 30px; font-size: 0.8rem; border-radius: 9px; }
    }
</style>

<script>
    (function () {
        var box = document.querySelector('.cb-pd-qty');
        if (!box) return;
        var input = box.querySelector('input');
        var clamp = function (value) {
            var max = parseInt(input.max, 10) || 1;
            return Math.min(max, Math.max(1, value));
        };
        box.querySelectorAll('button[data-step]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var current = parseInt(input.value, 10) || 1;
                input.value = clamp(current + (btn.dataset.step === 'up' ? 1 : -1));
            });
        });
        input.addEventListener('change', function () {
            input.value = clamp(parseInt(input.value, 10) || 1);
        });
    })();
</script>
@endsection
