@extends('frontend.app')

@section('title', 'Checkout — Campus Bazar')

@section('content')
@php
    $pieces = 0;
    foreach ($items as $it) {
        $pieces += $it['qty'];
    }
@endphp

<div class="cb-page cb-checkout-page">
    <div class="container">

        {{-- Hero --}}
        <section class="cb-co-hero">
            <span class="cb-co-hero-grid"></span>
            <span class="cb-co-hero-glow"></span>
            <div class="cb-co-hero-inner">
                <div class="cb-co-hero-copy">
                    <div class="cb-co-crumb">
                        <a href="{{ url('/') }}">Home</a>
                        <i class="bi bi-chevron-right"></i>
                        <a href="{{ route('cart.index') }}">Cart</a>
                        <i class="bi bi-chevron-right"></i>
                        <span>Checkout</span>
                    </div>
                    <span class="cb-co-kicker"><i class="bi bi-bag-check"></i> Checkout</span>
                    <h1 class="cb-co-h1">Almost <span>done</span></h1>
                    <p class="cb-co-sub">Confirm your delivery details. The seller delivers the item and you pay cash.</p>
                    <div class="cb-co-stats">
                        <span><i class="bi bi-box-seam"></i> <b>{{ $pieces }}</b> {{ \Illuminate\Support\Str::plural('item', $pieces) }}</span>
                        <span><i class="bi bi-cash-stack"></i> ৳ <b>{{ number_format($total) }}</b> total</span>
                        <span><i class="bi bi-cash-coin"></i> Cash on delivery</span>
                    </div>
                </div>

                <div class="cb-co-hero-actions">
                    <a href="{{ route('cart.index') }}" class="cb-co-btn cb-co-btn--glass">
                        <span class="cb-co-btn-ico"><i class="bi bi-arrow-left"></i></span>
                        <span>Back to cart</span>
                    </a>
                </div>
            </div>
        </section>

        @include('frontend.partials.flash')

        <div class="row g-4 cb-co-row">
            <div class="col-lg-7">
                <div class="cb-co-card">
                    <div class="cb-co-card-head">
                        <span class="cb-co-step"><i class="bi bi-geo-alt"></i></span>
                        <div>
                            <h2>Delivery details</h2>
                            <p>Where should the seller hand over your item?</p>
                        </div>
                    </div>

                    <form action="{{ route('checkout.store') }}" method="POST" id="checkoutForm">
                        @csrf

                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="cb-field">
                                    <label for="receiver_name">Full name</label>
                                    <div class="cb-co-input-icon">
                                        <i class="bi bi-person"></i>
                                        <input type="text" id="receiver_name" name="receiver_name"
                                               value="{{ old('receiver_name', auth()->user()->name) }}"
                                               placeholder="Your full name" maxlength="255" required>
                                    </div>
                                    @error('receiver_name') <span class="cb-error">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="cb-field">
                                    <label for="phone">Phone number</label>
                                    <div class="cb-co-input-icon">
                                        <i class="bi bi-telephone"></i>
                                        <input type="text" id="phone" name="phone" value="{{ old('phone') }}"
                                               placeholder="01XXXXXXXXX" maxlength="20" required>
                                    </div>
                                    @error('phone') <span class="cb-error">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="cb-field">
                                    <label for="campus">Campus / Hall</label>
                                    <div class="cb-co-input-icon">
                                        <i class="bi bi-mortarboard"></i>
                                        <input type="text" id="campus" name="campus" value="{{ old('campus') }}"
                                               placeholder="e.g. BUET, Titumir Hall" maxlength="255" required>
                                    </div>
                                    @error('campus') <span class="cb-error">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="cb-field">
                                    <label for="address">Delivery address</label>
                                    <div class="cb-co-input-icon">
                                        <i class="bi bi-house-door"></i>
                                        <input type="text" id="address" name="address" value="{{ old('address') }}"
                                               placeholder="Department gate, room number..." maxlength="255" required>
                                    </div>
                                    @error('address') <span class="cb-error">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="cb-field">
                                    <label for="note">Note (optional)</label>
                                    <div class="cb-co-input-icon">
                                        <i class="bi bi-sticky"></i>
                                        <input type="text" id="note" name="note" value="{{ old('note') }}"
                                               placeholder="Call before delivery" maxlength="255">
                                    </div>
                                    @error('note') <span class="cb-error">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        <div class="cb-co-divider"></div>

                        <div class="cb-co-card-head cb-co-card-head--tight">
                            <span class="cb-co-step"><i class="bi bi-wallet2"></i></span>
                            <div>
                                <h2>Payment method</h2>
                                <p>Only one method is available right now.</p>
                            </div>
                        </div>

                        <div class="cb-co-cod">
                            <span class="cb-co-cod-radio"><i class="bi bi-check-lg"></i></span>
                            <div class="cb-co-cod-body">
                                <strong>Cash on Delivery</strong>
                                <span>Pay the full amount in cash when the seller hands over the item.</span>
                            </div>
                            <span class="cb-co-cod-chip">COD</span>
                        </div>

                        <div class="cb-co-share">
                            <i class="bi bi-send-check"></i>
                            <span>
                                Your name, phone, campus and address are sent to the seller in chat.
                                The seller contacts you and delivers the item.
                            </span>
                        </div>

                        <button type="submit" class="cb-co-submit" id="checkoutSubmitBtn">
                            <i class="bi bi-check2-circle"></i>
                            <span>Place order (COD)</span>
                            <i class="bi bi-arrow-right cb-co-submit-arrow"></i>
                        </button>
                    </form>
                </div>
            </div>

            <div class="col-lg-5">
                <aside class="cb-co-summary">
                    <div class="cb-co-summary-head">
                        <h2><i class="bi bi-bag"></i> Order summary</h2>
                        <span class="cb-co-chip">{{ $pieces }} {{ \Illuminate\Support\Str::plural('item', $pieces) }}</span>
                    </div>

                    <div class="cb-co-items">
                        @foreach ($items as $item)
                            @php $product = $item['product']; @endphp
                            <div class="cb-co-item">
                                <span class="cb-co-thumb">
                                    @if ($product->image_url)
                                        <img src="{{ $product->image_url }}" alt="{{ $product->title }}">
                                    @else
                                        <i class="bi {{ $product->icon }}"></i>
                                    @endif
                                </span>
                                <div class="cb-co-item-info">
                                    <strong>{{ $product->title }}</strong>
                                    <small>
                                        <i class="bi bi-person"></i> {{ $product->seller->name ?? 'Campus Bazar' }}
                                        &middot; {{ $item['qty'] }} &times; ৳ {{ number_format($product->price) }}
                                    </small>
                                </div>
                                <span class="cb-co-item-line">৳ {{ number_format($item['line']) }}</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="cb-co-total-row">
                        <span>Subtotal</span>
                        <strong>৳ {{ number_format($subtotal) }}</strong>
                    </div>
                    <div class="cb-co-total-row">
                        <span>Delivery</span>
                        <strong class="{{ $delivery === 0 ? 'is-free' : '' }}">
                            {{ $delivery === 0 ? 'Free' : '৳ ' . number_format($delivery) }}
                        </strong>
                    </div>
                    <div class="cb-co-total-row cb-co-total-row--grand">
                        <span>Total</span>
                        <strong>৳ {{ number_format($total) }}</strong>
                    </div>

                    <div class="cb-co-note">
                        <i class="bi bi-people"></i>
                        <span>
                            <strong>Sellers deliver their own items.</strong>
                            Campus Bazar only connects buyer and seller. The seller brings the product and takes cash.
                        </span>
                    </div>
                </aside>
            </div>
        </div>

    </div>
</div>

<style>
    .cb-page.cb-checkout-page {
        padding: 1.35rem 0 3.25rem;
        background:
            radial-gradient(900px 320px at 12% 0%, rgba(204, 251, 241, 0.55), transparent 65%),
            #F8FAFC;
    }

    /* ---------- Hero ---------- */
    .cb-co-hero {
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
    .cb-co-hero-grid {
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
    .cb-co-hero-glow {
        position: absolute;
        width: 260px;
        height: 260px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(94, 234, 212, 0.45), rgba(94, 234, 212, 0) 70%);
        bottom: -150px;
        left: 32%;
        pointer-events: none;
    }
    .cb-co-hero-inner {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1.5rem;
        flex-wrap: wrap;
    }
    .cb-co-hero-copy { min-width: 0; flex: 1 1 320px; }
    .cb-co-crumb {
        display: flex;
        align-items: center;
        gap: 0.4rem;
        flex-wrap: wrap;
        font-size: 0.76rem;
        color: rgba(255, 255, 255, 0.65);
        margin-bottom: 0.75rem;
    }
    .cb-co-crumb a { color: #A7F3D0; text-decoration: none; }
    .cb-co-crumb a:hover { color: #fff; }
    .cb-co-crumb i { font-size: 0.6rem; opacity: 0.7; }
    .cb-co-crumb span { color: #fff; font-weight: 600; }
    .cb-co-kicker {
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
    .cb-co-kicker i { color: #F59E0B; font-size: 0.7rem; }
    .cb-page .cb-co-h1 {
        font-size: clamp(1.7rem, 3.4vw, 2.45rem);
        font-weight: 800;
        line-height: 1.1;
        letter-spacing: -0.03em;
        margin: 0.75rem 0 0.55rem;
        color: #fff;
    }
    .cb-co-h1 span { color: #FBBF24; }
    .cb-co-sub {
        font-size: 0.9rem;
        line-height: 1.65;
        color: rgba(255, 255, 255, 0.78);
        margin: 0 0 1.05rem;
        max-width: 52ch;
    }
    .cb-co-stats { display: flex; flex-wrap: wrap; gap: 0.4rem; }
    .cb-co-stats span {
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
    .cb-co-stats i { font-size: 0.68rem; color: #5EEAD4; }
    .cb-co-stats b { color: #fff; font-weight: 800; }

    .cb-co-hero-actions { display: flex; flex-wrap: wrap; gap: 0.55rem; align-items: center; }
    .cb-co-btn {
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
    .cb-co-btn:hover { transform: translateY(-2px); }
    .cb-co-btn-ico {
        width: 34px;
        height: 34px;
        display: grid;
        place-items: center;
        border-radius: 11px;
        font-size: 0.95rem;
        flex-shrink: 0;
    }
    .cb-page .cb-co-btn--glass {
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.26);
        color: #fff;
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.18);
    }
    .cb-co-btn--glass .cb-co-btn-ico { background: rgba(255, 255, 255, 0.16); color: #FDE68A; }
    .cb-page .cb-co-btn--glass:hover {
        background: rgba(255, 255, 255, 0.22);
        color: #fff;
        box-shadow: 0 10px 24px rgba(0, 0, 0, 0.22), inset 0 1px 0 rgba(255, 255, 255, 0.25);
    }

    /* ---------- Layout ---------- */
    .cb-co-row { margin-top: 1.25rem; }

    .cb-co-card {
        background: #fff;
        border: 1px solid #E2E8F0;
        border-radius: 24px;
        padding: 1.4rem 1.5rem 1.5rem;
        box-shadow: 0 18px 40px rgba(15, 23, 42, 0.07);
    }
    .cb-co-card-head {
        display: flex;
        align-items: flex-start;
        gap: 0.65rem;
        margin-bottom: 0.95rem;
    }
    .cb-co-card-head--tight { margin-bottom: 0.75rem; }
    .cb-co-step {
        width: 34px;
        height: 34px;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        border-radius: 11px;
        background: linear-gradient(135deg, #0F766E, #0D5F5A);
        color: #fff;
        font-size: 0.9rem;
        box-shadow: 0 6px 14px rgba(15, 118, 110, 0.25);
    }
    .cb-co-card-head h2 {
        font-size: 1.05rem;
        font-weight: 800;
        margin: 0;
        color: #0B1220;
        line-height: 1.3;
    }
    .cb-co-card-head p {
        margin: 0.15rem 0 0;
        font-size: 0.78rem;
        color: #64748B;
    }
    .cb-co-card .row.g-3 { --bs-gutter-y: 0; }
    .cb-co-card .cb-field { margin-bottom: 0.85rem; }
    .cb-co-card .cb-field label {
        font-size: 0.74rem;
        font-weight: 700;
        letter-spacing: 0.02em;
        color: #334155;
        margin-bottom: 0.4rem;
    }
    .cb-page.cb-checkout-page .cb-co-card .cb-field input {
        border: 1px solid #E2E8F0;
        border-radius: 12px;
        padding: 0.68rem 0.85rem 0.68rem 2.05rem;
        font-size: 0.9rem;
        background: #F8FAFC;
        transition: border-color 0.15s ease, box-shadow 0.15s ease, background 0.15s ease;
    }
    .cb-page.cb-checkout-page .cb-co-card .cb-field input:focus {
        outline: none;
        background: #fff;
        border-color: #14B8A6;
        box-shadow: 0 0 0 4px rgba(20, 184, 166, 0.12);
    }
    .cb-co-input-icon { position: relative; }
    .cb-co-input-icon > i {
        position: absolute;
        left: 0.8rem;
        top: 50%;
        transform: translateY(-50%);
        font-size: 0.86rem;
        color: #0F766E;
        pointer-events: none;
        z-index: 1;
    }
    .cb-co-divider {
        height: 1px;
        background: #F1F5F9;
        margin: 1.15rem 0;
    }

    .cb-co-cod {
        display: flex;
        align-items: center;
        gap: 0.65rem;
        padding: 0.8rem 0.9rem;
        border: 1.5px solid #0F766E;
        background: #F0FDFA;
        border-radius: 15px;
    }
    .cb-co-cod-radio {
        width: 26px;
        height: 26px;
        border-radius: 50%;
        display: grid;
        place-items: center;
        background: #0F766E;
        color: #fff;
        font-size: 0.8rem;
        flex-shrink: 0;
        box-shadow: 0 4px 10px rgba(15, 118, 110, 0.25);
    }
    .cb-co-cod-body { flex: 1; min-width: 0; display: flex; flex-direction: column; gap: 0.1rem; }
    .cb-co-cod-body strong { font-size: 0.88rem; font-weight: 700; color: #0B1220; }
    .cb-co-cod-body span { font-size: 0.76rem; line-height: 1.5; color: #475569; }
    .cb-co-cod-chip {
        font-size: 0.6rem;
        font-weight: 800;
        letter-spacing: 0.06em;
        color: #B45309;
        background: #FEF3C7;
        border: 1px solid #FDE68A;
        border-radius: 999px;
        padding: 0.2rem 0.5rem;
        flex-shrink: 0;
    }

    .cb-co-share {
        display: flex;
        align-items: flex-start;
        gap: 0.45rem;
        margin-top: 0.75rem;
        padding: 0.65rem 0.8rem;
        background: #ECFDF5;
        border: 1px solid #BBF7D0;
        border-radius: 13px;
        font-size: 0.75rem;
        line-height: 1.5;
        color: #15803D;
        font-weight: 500;
    }
    .cb-co-share i { margin-top: 2px; flex-shrink: 0; }

    .cb-co-submit {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.45rem;
        width: 100%;
        min-height: 48px;
        margin-top: 1rem;
        padding: 0 1rem;
        border: 0;
        border-radius: 14px;
        background: linear-gradient(135deg, #0F766E, #0D5F5A);
        color: #fff;
        font-size: 0.9rem;
        font-weight: 800;
        cursor: pointer;
        box-shadow: 0 12px 24px rgba(15, 118, 110, 0.28);
        transition: all 0.2s ease;
    }
    .cb-co-submit:hover:not(:disabled) {
        filter: brightness(1.07);
        transform: translateY(-2px);
        box-shadow: 0 16px 30px rgba(15, 118, 110, 0.34);
    }
    .cb-co-submit:disabled { opacity: 0.65; cursor: not-allowed; }
    .cb-co-submit-arrow { margin-left: auto; font-size: 0.78rem; }
    .cb-co-submit i:first-child { margin-right: 0; }

    /* ---------- Summary ---------- */
    .cb-co-summary {
        position: sticky;
        top: 92px;
        background: #fff;
        border: 1px solid #E2E8F0;
        border-radius: 22px;
        padding: 1.15rem 1.2rem 1.2rem;
        box-shadow: 0 18px 40px rgba(15, 23, 42, 0.07);
    }
    .cb-co-summary-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        margin-bottom: 0.85rem;
    }
    .cb-co-summary-head h2 {
        display: flex;
        align-items: center;
        gap: 0.42rem;
        font-size: 0.98rem;
        font-weight: 800;
        margin: 0;
        color: #0B1220;
    }
    .cb-co-summary-head h2 i { color: #0F766E; font-size: 0.95rem; }
    .cb-co-chip {
        font-size: 0.66rem;
        font-weight: 700;
        color: #0F766E;
        background: #F0FDFA;
        border: 1px solid #CCFBF1;
        border-radius: 999px;
        padding: 0.22rem 0.58rem;
        white-space: nowrap;
    }
    .cb-co-items {
        display: flex;
        flex-direction: column;
        gap: 0.65rem;
        padding-bottom: 0.8rem;
        border-bottom: 1px dashed #E2E8F0;
    }
    .cb-co-item {
        display: flex;
        align-items: center;
        gap: 0.55rem;
        min-width: 0;
    }
    .cb-co-thumb {
        width: 44px;
        height: 44px;
        border-radius: 11px;
        overflow: hidden;
        display: grid;
        place-items: center;
        background: linear-gradient(140deg, #F0FDFA, #CCFBF1);
        border: 1px solid #E2E8F0;
        color: #0F766E;
        font-size: 1.05rem;
        flex-shrink: 0;
    }
    .cb-co-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .cb-co-item-info { flex: 1; min-width: 0; display: flex; flex-direction: column; gap: 0.1rem; }
    .cb-co-item-info strong {
        font-size: 0.8rem;
        font-weight: 700;
        color: #0B1220;
        line-height: 1.35;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .cb-co-item-info small {
        display: flex;
        align-items: center;
        gap: 0.22rem;
        font-size: 0.66rem;
        color: #64748B;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .cb-co-item-info small i { color: #94A3B8; flex-shrink: 0; }
    .cb-co-item-line {
        font-size: 0.82rem;
        font-weight: 800;
        color: #0F766E;
        white-space: nowrap;
        flex-shrink: 0;
    }
    .cb-co-total-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        font-size: 0.84rem;
        color: #64748B;
        padding: 0.28rem 0;
    }
    .cb-co-total-row strong { color: #0F172A; font-weight: 700; }
    .cb-co-total-row strong.is-free { color: #15803D; }
    .cb-co-total-row--grand {
        margin-top: 0.4rem;
        padding-top: 0.75rem;
        border-top: 1px dashed #E2E8F0;
        font-size: 0.92rem;
        font-weight: 700;
        color: #0F172A;
    }
    .cb-co-total-row--grand strong {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        font-size: 1.4rem;
        font-weight: 800;
        color: #0F766E;
        letter-spacing: -0.02em;
    }
    .cb-co-note {
        display: flex;
        align-items: flex-start;
        gap: 0.45rem;
        margin-top: 0.85rem;
        padding: 0.65rem 0.75rem;
        background: #FFFBEB;
        border: 1px solid #FDE68A;
        border-radius: 13px;
        font-size: 0.74rem;
        line-height: 1.5;
        color: #92400E;
    }
    .cb-co-note i { margin-top: 2px; flex-shrink: 0; color: #F59E0B; }
    .cb-co-note strong { font-weight: 800; color: #78350F; }

    /* ---------- Responsive ---------- */
    @media (max-width: 991.98px) {
        .cb-co-hero { padding: 1.6rem 1.5rem; border-radius: 20px; }
        .cb-co-summary { position: static; }
    }
    @media (max-width: 767.98px) {
        .cb-page.cb-checkout-page { padding: 0.9rem 0 2.5rem; }
        .cb-checkout-page .container { padding-left: 1rem; padding-right: 1rem; }
        .cb-co-hero { padding: 1.3rem 1.15rem; border-radius: 18px; }
        .cb-co-h1 { font-size: 1.55rem; }
        .cb-co-sub { font-size: 0.82rem; margin-bottom: 0.8rem; }
        .cb-co-stats span { font-size: 0.66rem; padding: 0.26rem 0.55rem; }
        .cb-co-row { margin-top: 1rem; }
        .cb-co-card { padding: 1.05rem 1rem 1.15rem; border-radius: 18px; }
        .cb-co-card .row.g-3 { --bs-gutter-y: 0; }
        .cb-co-summary { border-radius: 18px; padding: 1rem; }
    }
    @media (max-width: 575.98px) {
        .cb-checkout-page .container { padding-left: 1.1rem; padding-right: 1.1rem; }
        .cb-co-stats span:nth-child(3) { display: none; }
        .cb-co-btn { height: 42px; font-size: 0.78rem; padding: 0 0.75rem 0 0.4rem; border-radius: 13px; gap: 0.35rem; }
        .cb-co-btn-ico { width: 30px; height: 30px; font-size: 0.84rem; border-radius: 9px; }
        .cb-co-card-head { gap: 0.5rem; margin-bottom: 0.8rem; }
        .cb-co-step { width: 30px; height: 30px; font-size: 0.8rem; border-radius: 9px; }
        .cb-co-card-head h2 { font-size: 0.96rem; }
        .cb-page.cb-checkout-page .cb-co-card .cb-field input { font-size: 16px; padding: 0.62rem 0.75rem 0.62rem 1.9rem; }
        .cb-co-cod { padding: 0.7rem 0.75rem; border-radius: 13px; gap: 0.5rem; }
        .cb-co-cod-radio { width: 22px; height: 22px; font-size: 0.7rem; }
        .cb-co-cod-body strong { font-size: 0.82rem; }
        .cb-co-cod-body span { font-size: 0.7rem; }
        .cb-co-share { font-size: 0.7rem; padding: 0.58rem 0.7rem; }
        .cb-co-submit { min-height: 44px; font-size: 0.84rem; }
        .cb-co-item-info strong { font-size: 0.76rem; }
        .cb-co-item-info small { font-size: 0.62rem; }
        .cb-co-item-line { font-size: 0.78rem; }
        .cb-co-total-row--grand strong { font-size: 1.25rem; }
        .cb-co-note { font-size: 0.7rem; }
    }
</style>

<script>
    (function () {
        var form = document.getElementById('checkoutForm');
        var btn = document.getElementById('checkoutSubmitBtn');
        if (!form || !btn) return;

        form.addEventListener('submit', function () {
            btn.disabled = true;
            btn.innerHTML = '<i class="bi bi-check2-circle"></i><span>Placing order...</span>';
        });
    })();
</script>
@endsection
