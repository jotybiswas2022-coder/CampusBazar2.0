@extends('frontend.app')

@section('title', 'Cart — Campus Bazar')

@section('content')
@php
    $pieces = 0;
    foreach ($items as $it) {
        $pieces += $it['qty'];
    }
    $total = $subtotal + $delivery;
@endphp

<div class="cb-page cb-cart-page">
    <div class="container">

        {{-- Hero --}}
        <section class="cb-cart-hero">
            <span class="cb-cart-hero-grid"></span>
            <span class="cb-cart-hero-glow"></span>
            <div class="cb-cart-hero-inner">
                <div class="cb-cart-hero-copy">
                    <div class="cb-cart-crumb">
                        <a href="{{ url('/') }}">Home</a>
                        <i class="bi bi-chevron-right"></i>
                        <span>Cart</span>
                    </div>
                    <span class="cb-cart-kicker"><i class="bi bi-bag"></i> Your bag</span>
                    <h1 class="cb-cart-h1">Your <span>cart</span></h1>
                    <p class="cb-cart-sub">Review your items before checkout. Pay cash on delivery.</p>
                    <div class="cb-cart-stats">
                        <span><i class="bi bi-box-seam"></i> <b data-cart="pieces">{{ $pieces }}</b> <span data-cart="piece-word">{{ \Illuminate\Support\Str::plural('item', $pieces) }}</span></span>
                        <span><i class="bi bi-cash-stack"></i> ৳ <b data-cart="subtotal-num">{{ number_format($subtotal) }}</b> subtotal</span>
                        <span><i class="bi bi-truck"></i> <span data-cart="hero-delivery">{{ $delivery === 0 ? 'Free delivery' : '৳ ' . number_format($delivery) . ' delivery' }}</span></span>
                    </div>
                </div>

                <div class="cb-cart-hero-actions">
                    <a href="{{ route('shop.index') }}" class="cb-cart-cta cb-cart-cta--glass">
                        <span class="cb-cart-cta-ico"><i class="bi bi-shop"></i></span>
                        <span>Continue shopping</span>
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
                        customClass: { popup: 'cb-cart-swal-toast' }
                    });
                });
            </script>
        @endif

        @if (empty($items))
            <div class="cb-cart-empty">
                <span class="cb-cart-empty-icon"><i class="bi bi-bag"></i></span>
                <h3>Your cart is empty</h3>
                <p>Add books, notes or stationery from the shop.</p>
                <a href="{{ route('shop.index') }}" class="cb-btn cb-btn-amber">
                    <i class="bi bi-bag"></i> Go to shop
                </a>
            </div>
        @else
            <div class="cb-cart-head">
                <div>
                    <span class="cb-cart-head-kicker">Items</span>
                    <h2>Shopping bag</h2>
                </div>
                <p class="cb-cart-count">
                    <strong data-cart="pieces">{{ $pieces }}</strong> <span data-cart="piece-word">{{ \Illuminate\Support\Str::plural('item', $pieces) }}</span> in your cart
                </p>
            </div>

            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="cb-cart-list">
                        @foreach ($items as $item)
                            @php $product = $item['product']; @endphp
                            <article class="cb-cart-item">
                                <div class="cb-cart-item-main">
                                    <a href="{{ route('shop.show', $product) }}" class="cb-cart-thumb" aria-label="{{ $product->title }}">
                                        @if ($product->image_url)
                                            <img src="{{ $product->image_url }}" alt="{{ $product->title }}">
                                        @else
                                            <i class="bi {{ $product->icon }}"></i>
                                        @endif
                                    </a>
                                    <div class="cb-cart-info">
                                        <a href="{{ route('shop.show', $product) }}" class="cb-cart-title">{{ $product->title }}</a>
                                        <div class="cb-cart-meta">
                                            <span><i class="bi bi-person"></i> {{ $product->seller->name ?? 'Campus Bazar' }}</span>
                                            @if ($product->location)
                                                <span><i class="bi bi-geo-alt-fill"></i> {{ $product->location }}</span>
                                            @endif
                                        </div>
                                        <div class="cb-cart-unit">
                                            ৳ {{ number_format($product->price) }} <span>each</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="cb-cart-item-side">
                                    <form action="{{ route('cart.update', $product) }}" method="POST" class="cb-cart-qty-form"
                                          data-product="{{ $product->id }}" data-price="{{ $product->price }}">
                                        @csrf
                                        @method('PATCH')
                                        <div class="cb-cart-qty">
                                            <button type="button" data-step="down" aria-label="Decrease quantity">&minus;</button>
                                            <input type="number" name="qty" value="{{ $item['qty'] }}" min="1" max="{{ max(1, $product->stock) }}" aria-label="Quantity">
                                            <button type="button" data-step="up" aria-label="Increase quantity">+</button>
                                        </div>
                                    </form>

                                    <strong class="cb-cart-line" data-cart="line">৳ {{ number_format($item['line']) }}</strong>

                                    <form action="{{ route('cart.remove', $product) }}" method="POST" class="cb-cart-remove-form"
                                          data-title="{{ $product->title }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="cb-cart-remove" aria-label="Remove {{ $product->title }}">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <a href="{{ route('shop.index') }}" class="cb-cart-more">
                        <i class="bi bi-arrow-left"></i> Add more items
                    </a>
                </div>

                <div class="col-lg-4">
                    <aside class="cb-cart-summary">
                        <div class="cb-cart-summary-head">
                            <h2><i class="bi bi-receipt"></i> Order summary</h2>
                            <span class="cb-cart-cod-chip">COD</span>
                        </div>

                        <div class="cb-cart-row">
                            <span>Subtotal</span>
                            <strong data-cart="subtotal">৳ {{ number_format($subtotal) }}</strong>
                        </div>
                        <div class="cb-cart-row">
                            <span>Delivery</span>
                            <strong data-cart="delivery" class="{{ $delivery === 0 ? 'is-free' : '' }}">
                                {{ $delivery === 0 ? 'Free' : '৳ ' . number_format($delivery) }}
                            </strong>
                        </div>

                        <div class="cb-cart-free cb-cart-free--done" data-cart="free-note" @if ($delivery !== 0) style="display:none" @endif>
                            <i class="bi bi-check-circle-fill"></i>
                            You get free campus delivery on this order.
                        </div>

                        <div class="cb-cart-total">
                            <span>Total</span>
                            <strong data-cart="total">৳ {{ number_format($total) }}</strong>
                        </div>

                        <a href="{{ auth()->check() ? route('checkout.index') : route('login') }}"
                           class="cb-cart-checkout">
                            <span class="cb-cart-checkout-ico"><i class="bi bi-bag-check"></i></span>
                            <span>{{ auth()->check() ? 'Checkout' : 'Login to checkout' }}</span>
                            <i class="bi bi-arrow-right cb-cart-checkout-arrow"></i>
                        </a>

                        <div class="cb-cart-cod-note">
                            <i class="bi bi-cash-coin"></i>
                            <span>Cash on Delivery. Pay when you receive the item.</span>
                        </div>
                    </aside>
                </div>
            </div>
        @endif

    </div>
</div>

<style>
    .cb-page.cb-cart-page {
        padding: 1.35rem 0 3.25rem;
        background:
            radial-gradient(900px 320px at 12% 0%, rgba(204, 251, 241, 0.55), transparent 65%),
            #F8FAFC;
    }

    /* ---------- Hero ---------- */
    .cb-cart-hero {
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
    .cb-cart-hero-grid {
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
    .cb-cart-hero-glow {
        position: absolute;
        width: 260px;
        height: 260px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(94, 234, 212, 0.45), rgba(94, 234, 212, 0) 70%);
        bottom: -150px;
        left: 32%;
        pointer-events: none;
    }
    .cb-cart-hero-inner {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1.5rem;
        flex-wrap: wrap;
    }
    .cb-cart-hero-copy { min-width: 0; flex: 1 1 320px; }
    .cb-cart-crumb {
        display: flex;
        align-items: center;
        gap: 0.4rem;
        font-size: 0.76rem;
        color: rgba(255, 255, 255, 0.65);
        margin-bottom: 0.75rem;
    }
    .cb-cart-crumb a { color: #A7F3D0; text-decoration: none; }
    .cb-cart-crumb a:hover { color: #fff; }
    .cb-cart-crumb i { font-size: 0.6rem; opacity: 0.7; }
    .cb-cart-kicker {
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
    .cb-cart-kicker i { color: #F59E0B; font-size: 0.7rem; }
    .cb-page .cb-cart-h1 {
        font-size: clamp(1.7rem, 3.4vw, 2.45rem);
        font-weight: 800;
        line-height: 1.1;
        letter-spacing: -0.03em;
        margin: 0.75rem 0 0.55rem;
        color: #fff;
    }
    .cb-cart-h1 span { color: #FBBF24; }
    .cb-cart-sub {
        font-size: 0.9rem;
        line-height: 1.65;
        color: rgba(255, 255, 255, 0.78);
        margin: 0 0 1.05rem;
        max-width: 48ch;
    }
    .cb-cart-stats { display: flex; flex-wrap: wrap; gap: 0.4rem; }
    .cb-cart-stats > span {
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
    .cb-cart-stats > span > i { font-size: 0.68rem; color: #5EEAD4; }
    .cb-cart-stats > span > b { color: #fff; font-weight: 800; }

    .cb-cart-hero-actions { display: flex; flex-wrap: wrap; gap: 0.55rem; align-items: center; }
    .cb-cart-cta {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.45rem;
        height: 48px;
        padding: 0 1.05rem 0 0.55rem;
        border-radius: 15px;
        font-size: 0.86rem;
        font-weight: 800;
        text-decoration: none;
        white-space: nowrap;
        transition: transform 0.22s ease, box-shadow 0.22s ease, background 0.22s ease;
    }
    .cb-cart-cta:hover { transform: translateY(-2px); }
    .cb-cart-cta-ico {
        width: 34px;
        height: 34px;
        display: grid;
        place-items: center;
        border-radius: 11px;
        font-size: 0.95rem;
        flex-shrink: 0;
    }
    .cb-page .cb-cart-cta--glass {
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.26);
        color: #fff;
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.18);
    }
    .cb-cart-cta--glass .cb-cart-cta-ico { background: rgba(255, 255, 255, 0.16); color: #FDE68A; }
    .cb-page .cb-cart-cta--glass:hover {
        background: rgba(255, 255, 255, 0.22);
        color: #fff;
        box-shadow: 0 10px 24px rgba(0, 0, 0, 0.22), inset 0 1px 0 rgba(255, 255, 255, 0.25);
    }

    /* ---------- Section head ---------- */
    .cb-cart-head {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 0.6rem 1rem;
        flex-wrap: wrap;
        margin: 1.5rem 0 0.9rem;
    }
    .cb-cart-head-kicker {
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
    .cb-cart-head h2 {
        font-size: clamp(1.2rem, 2.2vw, 1.55rem);
        font-weight: 800;
        margin: 0;
        color: #0B1220;
    }
    .cb-cart-count { margin: 0; font-size: 0.82rem; color: #64748B; }
    .cb-cart-count strong { color: #0F172A; font-weight: 700; }

    /* ---------- Cart items ---------- */
    .cb-cart-list { display: flex; flex-direction: column; gap: 0.75rem; }
    .cb-cart-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.9rem;
        background: #fff;
        border: 1px solid #E2E8F0;
        border-radius: 20px;
        padding: 0.9rem 1.05rem;
        box-shadow: 0 12px 30px rgba(15, 23, 42, 0.05);
        transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease;
    }
    .cb-cart-item:hover {
        transform: translateY(-2px);
        border-color: #99F6E4;
        box-shadow: 0 16px 36px rgba(15, 118, 110, 0.1);
    }
    .cb-cart-item-main {
        display: flex;
        align-items: center;
        gap: 0.8rem;
        min-width: 0;
        flex: 1 1 auto;
    }
    .cb-page .cb-cart-thumb {
        width: 70px;
        height: 70px;
        border-radius: 15px;
        overflow: hidden;
        display: grid;
        place-items: center;
        background: linear-gradient(140deg, #F0FDFA, #CCFBF1);
        border: 1px solid #E2E8F0;
        color: #0F766E;
        font-size: 1.5rem;
        flex-shrink: 0;
        text-decoration: none;
    }
    .cb-cart-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .cb-cart-info { min-width: 0; display: flex; flex-direction: column; gap: 0.18rem; }
    .cb-page .cb-cart-title {
        font-size: 0.94rem;
        font-weight: 700;
        color: #0B1220;
        text-decoration: none;
        line-height: 1.35;
        overflow-wrap: anywhere;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .cb-page .cb-cart-title:hover { color: #0F766E; }
    .cb-cart-meta {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.25rem 0.6rem;
        font-size: 0.7rem;
        color: #64748B;
    }
    .cb-cart-meta span { display: inline-flex; align-items: center; gap: 0.24rem; }
    .cb-cart-meta i { font-size: 0.66rem; color: #94A3B8; }
    .cb-cart-meta span:last-child i { color: #14B8A6; }
    .cb-cart-unit {
        font-size: 0.78rem;
        font-weight: 700;
        color: #0F766E;
        margin-top: 0.15rem;
    }
    .cb-cart-unit span { font-weight: 500; color: #94A3B8; font-size: 0.68rem; margin-left: 0.15rem; }

    .cb-cart-item-side {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        flex-shrink: 0;
    }
    .cb-cart-qty-form { margin: 0; }
    .cb-cart-qty {
        display: inline-flex;
        align-items: stretch;
        border: 1px solid #E2E8F0;
        border-radius: 12px;
        background: #F8FAFC;
        overflow: hidden;
    }
    .cb-cart-qty button {
        width: 34px;
        border: 0;
        background: transparent;
        color: #0F766E;
        font-size: 1rem;
        font-weight: 700;
        line-height: 1;
        transition: background 0.15s ease;
        cursor: pointer;
    }
    .cb-cart-qty button:hover { background: #CCFBF1; }
    .cb-cart-qty input {
        width: 40px;
        border: 0;
        border-left: 1px solid #E2E8F0;
        border-right: 1px solid #E2E8F0;
        text-align: center;
        font-weight: 700;
        font-size: 0.84rem;
        color: #0F172A;
        background: #fff;
        -moz-appearance: textfield;
        appearance: textfield;
    }
    .cb-cart-qty input::-webkit-outer-spin-button,
    .cb-cart-qty input::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }
    .cb-cart-line {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        font-size: 1.08rem;
        font-weight: 800;
        color: #0F766E;
        letter-spacing: -0.01em;
        min-width: 78px;
        text-align: right;
        white-space: nowrap;
    }
    .cb-cart-remove-form { margin: 0; }
    .cb-cart-remove {
        width: 38px;
        height: 38px;
        display: grid;
        place-items: center;
        border-radius: 11px;
        border: 1px solid #FECACA;
        background: #FEF2F2;
        color: #DC2626;
        font-size: 0.9rem;
        cursor: pointer;
        transition: all 0.18s ease;
    }
    .cb-cart-remove:hover {
        background: #DC2626;
        border-color: #DC2626;
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 8px 18px rgba(220, 38, 38, 0.3);
    }

    .cb-page .cb-cart-more {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        margin-top: 0.85rem;
        font-size: 0.8rem;
        font-weight: 700;
        color: #0F766E;
        text-decoration: none;
        background: #fff;
        border: 1px solid #E2E8F0;
        border-radius: 999px;
        padding: 0.5rem 0.95rem;
        transition: all 0.2s ease;
    }
    .cb-page .cb-cart-more:hover {
        border-color: #99F6E4;
        background: #F0FDFA;
        color: #0D5F5A;
        transform: translateY(-1px);
    }

    /* ---------- Summary ---------- */
    .cb-cart-summary {
        position: sticky;
        top: 92px;
        background: #fff;
        border: 1px solid #E2E8F0;
        border-radius: 22px;
        padding: 1.15rem 1.2rem 1.2rem;
        box-shadow: 0 18px 40px rgba(15, 23, 42, 0.07);
    }
    .cb-cart-summary-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        margin-bottom: 0.85rem;
    }
    .cb-cart-summary-head h2 {
        display: flex;
        align-items: center;
        gap: 0.42rem;
        font-size: 0.98rem;
        font-weight: 800;
        margin: 0;
        color: #0B1220;
    }
    .cb-cart-summary-head h2 i { color: #0F766E; font-size: 0.95rem; }
    .cb-cart-cod-chip {
        font-size: 0.62rem;
        font-weight: 800;
        letter-spacing: 0.06em;
        color: #B45309;
        background: #FEF3C7;
        border: 1px solid #FDE68A;
        border-radius: 999px;
        padding: 0.2rem 0.5rem;
    }
    .cb-cart-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        font-size: 0.86rem;
        color: #64748B;
        padding: 0.3rem 0;
    }
    .cb-cart-row strong { color: #0F172A; font-weight: 700; }
    .cb-cart-row strong.is-free { color: #15803D; }

    .cb-cart-free--done {
        display: flex;
        align-items: center;
        gap: 0.4rem;
        margin: 0.55rem 0 0.3rem;
        padding: 0.6rem 0.7rem;
        background: #ECFDF5;
        border: 1px solid #BBF7D0;
        border-radius: 12px;
        font-size: 0.74rem;
        color: #15803D;
        font-weight: 600;
    }
    .cb-cart-free--done i { color: #16A34A; }

    .cb-cart-total {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        margin: 0.65rem 0 1rem;
        padding-top: 0.8rem;
        border-top: 1px dashed #E2E8F0;
        font-size: 0.92rem;
        font-weight: 700;
        color: #0F172A;
    }
    .cb-cart-total strong {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        font-size: 1.4rem;
        font-weight: 800;
        color: #0F766E;
        letter-spacing: -0.02em;
    }

    .cb-page .cb-cart-checkout {
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.45rem;
        width: 100%;
        min-height: 48px;
        padding: 0 0.85rem;
        border-radius: 14px;
        background: linear-gradient(135deg, #0F766E, #0D5F5A);
        color: #fff;
        font-size: 0.88rem;
        font-weight: 800;
        text-decoration: none;
        box-shadow: 0 12px 24px rgba(15, 118, 110, 0.28);
        transition: all 0.2s ease;
    }
    .cb-page .cb-cart-checkout:hover {
        color: #fff;
        filter: brightness(1.07);
        transform: translateY(-2px);
        box-shadow: 0 16px 30px rgba(15, 118, 110, 0.34);
    }
    .cb-cart-checkout-ico {
        width: 30px;
        height: 30px;
        display: grid;
        place-items: center;
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.18);
        font-size: 0.85rem;
        flex-shrink: 0;
    }
    .cb-cart-checkout-arrow { font-size: 0.78rem; margin-left: auto; transition: transform 0.2s ease; }
    .cb-cart-checkout:hover .cb-cart-checkout-arrow { transform: translateX(3px); }
    .cb-cart-cod-note {
        display: flex;
        align-items: flex-start;
        gap: 0.42rem;
        margin-top: 0.75rem;
        font-size: 0.74rem;
        line-height: 1.45;
        color: #64748B;
    }
    .cb-cart-cod-note i { color: #0F766E; margin-top: 2px; }

    /* ---------- Empty ---------- */
    .cb-cart-empty {
        margin-top: 1.5rem;
        text-align: center;
        background: #fff;
        border: 1px dashed #CBD5E1;
        border-radius: 22px;
        padding: 3rem 1.25rem;
        box-shadow: 0 14px 34px rgba(15, 23, 42, 0.05);
    }
    .cb-cart-empty-icon {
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
    .cb-cart-empty h3 { font-size: 1.08rem; margin: 0 0 0.35rem; }
    .cb-cart-empty p { font-size: 0.88rem; color: #64748B; margin: 0 0 1.05rem; }

    /* ---------- SweetAlert theme ---------- */
    .swal2-popup.cb-cart-swal {
        border-radius: 22px;
        padding: 1.5rem 1.4rem 1.3rem;
        font-family: 'Inter', sans-serif;
        box-shadow: 0 30px 60px rgba(15, 23, 42, 0.22);
    }
    .cb-cart-swal .swal2-icon.swal2-warning {
        width: 4.2rem;
        height: 4.2rem;
        margin: 0.4rem auto 0.85rem;
        border-color: #FCD34D;
        color: #F59E0B;
    }
    .cb-cart-swal .swal2-title {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        font-size: 1.2rem;
        font-weight: 800;
        color: #0B1220;
        padding: 0 0.4rem;
    }
    .cb-cart-swal .swal2-html-container { font-size: 0.86rem; color: #475569; margin-top: 0.4rem; }
    .cb-cart-swal .swal2-actions { gap: 0.5rem; margin-top: 1.2rem; }
    .swal2-styled.cb-cart-swal-confirm,
    .swal2-styled.cb-cart-swal-cancel {
        border-radius: 11px;
        font-family: 'Inter', sans-serif;
        font-size: 0.82rem;
        font-weight: 700;
        padding: 0.62rem 1.15rem;
        box-shadow: none;
        margin: 0;
    }
    .swal2-popup.cb-cart-swal-toast {
        border-radius: 14px;
        font-family: 'Inter', sans-serif;
        font-size: 0.82rem;
        padding: 0.65rem 0.85rem;
        box-shadow: 0 16px 36px rgba(15, 23, 42, 0.18);
    }
    .cb-cart-swal-toast .swal2-title { font-size: 0.82rem; font-weight: 600; color: #0F172A; }

    /* ---------- Responsive ---------- */
    @media (max-width: 991.98px) {
        .cb-cart-hero { padding: 1.6rem 1.5rem; border-radius: 20px; }
        .cb-cart-summary { position: static; }
    }
    @media (max-width: 767.98px) {
        .cb-page.cb-cart-page { padding: 0.9rem 0 2.5rem; }
        .cb-cart-page .container { padding-left: 1rem; padding-right: 1rem; }
        .cb-cart-hero { padding: 1.3rem 1.15rem; border-radius: 18px; }
        .cb-cart-h1 { font-size: 1.55rem; }
        .cb-cart-sub { font-size: 0.82rem; margin-bottom: 0.8rem; }
        .cb-cart-stats > span { font-size: 0.66rem; padding: 0.26rem 0.55rem; }
        .cb-cart-head { margin: 1.15rem 0 0.75rem; }
        .cb-cart-count { font-size: 0.76rem; }
        .cb-cart-item { padding: 0.8rem 0.85rem; border-radius: 18px; flex-wrap: wrap; gap: 0.6rem; }
        .cb-cart-item-side {
            width: 100%;
            justify-content: space-between;
            padding-top: 0.65rem;
            border-top: 1px solid #F1F5F9;
            gap: 0.5rem;
        }
        .cb-cart-line { margin-left: auto; min-width: 0; }
        .cb-cart-summary { border-radius: 18px; padding: 1rem; }
    }
    @media (max-width: 575.98px) {
        .cb-cart-page .container { padding-left: 1.1rem; padding-right: 1.1rem; }
        .cb-cart-stats > span:nth-child(3) { display: none; }
        .cb-cart-cta { height: 42px; font-size: 0.78rem; padding: 0 0.75rem 0 0.4rem; border-radius: 13px; gap: 0.35rem; }
        .cb-cart-cta-ico { width: 30px; height: 30px; font-size: 0.84rem; border-radius: 9px; }
        .cb-cart-item { padding: 0.75rem 0.8rem; border-radius: 16px; }
        .cb-cart-thumb { width: 58px; height: 58px; border-radius: 13px; font-size: 1.3rem; }
        .cb-page .cb-cart-title { font-size: 0.86rem; }
        .cb-cart-meta { font-size: 0.64rem; gap: 0.2rem 0.45rem; }
        .cb-cart-unit { font-size: 0.74rem; }
        .cb-cart-qty button { width: 30px; font-size: 0.92rem; }
        .cb-cart-qty input { width: 34px; font-size: 0.8rem; }
        .cb-cart-line { font-size: 0.96rem; }
        .cb-cart-remove { width: 34px; height: 34px; font-size: 0.82rem; border-radius: 10px; }
        .cb-cart-summary { padding: 0.92rem 0.9rem 0.95rem; }
        .cb-cart-total strong { font-size: 1.25rem; }
        .cb-page .cb-cart-checkout { min-height: 44px; font-size: 0.84rem; }
        .cb-cart-empty { padding: 2rem 1rem; border-radius: 18px; margin-top: 1rem; }
        .cb-cart-empty-icon { width: 52px; height: 52px; font-size: 1.3rem; border-radius: 15px; }
    }
</style>

<script>
    (function () {
        function escapeHtml(str) {
            return String(str).replace(/[&<>"']/g, function (c) {
                return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
            });
        }

        function money(n) {
            return '৳ ' + Number(n).toLocaleString('en-US');
        }

        function toast(type, title) {
            if (!window.Swal) return;
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: type,
                title: title,
                showConfirmButton: false,
                timer: 2600,
                timerProgressBar: true,
                customClass: { popup: 'cb-cart-swal-toast' }
            });
        }

        // Update all cart totals on the page from the JSON response
        function applyCart(data, form) {
            var item = form.closest('.cb-cart-item');
            if (item) {
                var line = item.querySelector('[data-cart="line"]');
                if (line) line.textContent = money(data.line);
            }
            var pieceWord = data.pieces === 1 ? 'item' : 'items';
            document.querySelectorAll('[data-cart="pieces"]').forEach(function (el) { el.textContent = data.pieces; });
            document.querySelectorAll('[data-cart="piece-word"]').forEach(function (el) { el.textContent = pieceWord; });
            document.querySelectorAll('[data-cart="subtotal-num"]').forEach(function (el) {
                el.textContent = Number(data.subtotal).toLocaleString('en-US');
            });
            document.querySelectorAll('[data-cart="subtotal"]').forEach(function (el) { el.textContent = money(data.subtotal); });
            document.querySelectorAll('[data-cart="total"]').forEach(function (el) { el.textContent = money(data.total); });
            document.querySelectorAll('[data-cart="delivery"]').forEach(function (el) {
                el.textContent = data.delivery === 0 ? 'Free' : money(data.delivery);
                el.classList.toggle('is-free', data.delivery === 0);
            });
            document.querySelectorAll('[data-cart="hero-delivery"]').forEach(function (el) {
                el.textContent = data.delivery === 0 ? 'Free delivery' : money(data.delivery) + ' delivery';
            });
            document.querySelectorAll('[data-cart="free-note"]').forEach(function (el) {
                el.style.display = data.delivery === 0 ? 'flex' : 'none';
            });
            document.querySelectorAll('.cb-cart-btn .cb-cart-count, .nav-link .cb-cart-count:not(.cb-unread-count)').forEach(function (el) {
                el.textContent = data.pieces;
                el.style.display = data.pieces > 0 ? '' : 'none';
            });
        }

        // Quantity stepper: updates the cart in place (no page reload)
        document.querySelectorAll('.cb-cart-qty-form').forEach(function (form) {
            var input = form.querySelector('input[name="qty"]');
            if (!input) return;
            var buttons = form.querySelectorAll('button[data-step]');
            var busy = false;
            var saved = input.value;

            function getMax() { return parseInt(input.max, 10) || 99; }

            function update(next) {
                var max = getMax();
                next = Math.min(max, Math.max(1, next));
                if (busy) return;

                if (String(next) === String(saved)) {
                    if ((parseInt(saved, 10) || 1) >= max) {
                        toast('info', 'Only ' + max + ' in stock.');
                    } else {
                        toast('info', 'Minimum quantity is 1.');
                    }
                    input.value = saved;
                    return;
                }

                busy = true;
                buttons.forEach(function (b) { b.disabled = true; });

                fetch(form.action, {
                    method: 'PATCH',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: new URLSearchParams({ qty: next }),
                    credentials: 'same-origin'
                })
                .then(function (res) {
                    if (!res.ok) throw new Error('HTTP ' + res.status);
                    return res.json();
                })
                .then(function (data) {
                    saved = String(data.qty);
                    input.value = saved;
                    input.max = data.max;
                    applyCart(data, form);
                    toast(data.message_type || 'success', data.message || 'Cart updated.');
                })
                .catch(function () {
                    input.value = saved;
                    toast('error', 'Could not update the cart. Refresh the page and try again.');
                })
                .finally(function () {
                    busy = false;
                    buttons.forEach(function (b) { b.disabled = false; });
                });
            }

            buttons.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var current = parseInt(input.value, 10) || 1;
                    update(current + (btn.dataset.step === 'up' ? 1 : -1));
                });
            });

            input.addEventListener('change', function () {
                update(parseInt(input.value, 10) || 1);
            });
        });

        // Remove item with SweetAlert confirm
        document.querySelectorAll('.cb-cart-remove-form').forEach(function (form) {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Remove this item?',
                    html: '<strong>' + escapeHtml(form.dataset.title || 'This item') + '</strong> will be removed from your cart.',
                    showCancelButton: true,
                    confirmButtonText: '<i class="bi bi-trash"></i> Remove',
                    cancelButtonText: 'Keep it',
                    confirmButtonColor: '#DC2626',
                    cancelButtonColor: '#64748B',
                    reverseButtons: true,
                    focusCancel: true,
                    customClass: {
                        popup: 'cb-cart-swal',
                        confirmButton: 'cb-cart-swal-confirm',
                        cancelButton: 'cb-cart-swal-cancel'
                    }
                }).then(function (result) {
                    if (result.isConfirmed) form.submit();
                });
            });
        });
    })();
</script>
@endsection
