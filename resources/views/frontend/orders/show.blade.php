@extends('frontend.app')

@section('title', 'Order ' . $order->code . ' — Campus Bazar')

@section('content')
@php
    $statusMeta = [
        'pending' => ['label' => 'Pending', 'icon' => 'bi-hourglass-split'],
        'confirmed' => ['label' => 'Confirmed', 'icon' => 'bi-check2-circle'],
        'shipped' => ['label' => 'Shipped', 'icon' => 'bi-truck'],
        'delivered' => ['label' => 'Delivered', 'icon' => 'bi-patch-check-fill'],
        'cancelled' => ['label' => 'Cancelled', 'icon' => 'bi-x-circle'],
    ];
    $status = $statusMeta[$order->status] ?? ['label' => ucfirst($order->status), 'icon' => 'bi-circle'];
    $itemCount = $order->items->count();
@endphp

<div class="cb-page cb-order-show">
    <div class="container">

        {{-- Hero --}}
        <section class="cb-od-hero">
            <span class="cb-od-hero-grid"></span>
            <span class="cb-od-hero-glow"></span>
            <div class="cb-od-hero-inner">
                <div class="cb-od-hero-copy">
                    <div class="cb-od-crumb">
                        <a href="{{ url('/') }}">Home</a>
                        <i class="bi bi-chevron-right"></i>
                        <a href="{{ route('orders.index') }}">My orders</a>
                        <i class="bi bi-chevron-right"></i>
                        <span>{{ $order->code }}</span>
                    </div>
                    <span class="cb-od-kicker"><i class="bi bi-receipt"></i> Order details</span>
                    <h1 class="cb-od-h1">Order <span>{{ $order->code }}</span></h1>
                    <p class="cb-od-sub">
                        <i class="bi bi-clock"></i> Placed {{ $order->created_at->format('d M Y, h:i A') }}
                    </p>
                </div>

                <div class="cb-od-hero-actions">
                    <span class="cb-od-status cb-od-status--{{ $order->status }}">
                        <i class="bi {{ $status['icon'] }}"></i> {{ $status['label'] }}
                    </span>
                    <a href="{{ route('orders.index') }}" class="cb-od-btn cb-od-btn--glass">
                        <i class="bi bi-arrow-left"></i> My orders
                    </a>
                </div>
            </div>
        </section>

        @include('frontend.partials.flash')

        <div class="row g-4 cb-od-row">
            <div class="col-lg-8">

                {{-- Items --}}
                <div class="cb-od-card mb-3">
                    <div class="cb-od-card-head">
                        <h2><i class="bi bi-bag"></i> Items in this order</h2>
                        <span class="cb-od-chip">{{ $itemCount }} {{ \Illuminate\Support\Str::plural('item', $itemCount) }}</span>
                    </div>

                    <div class="cb-od-items">
                        @foreach ($order->items as $item)
                            <div class="cb-od-item">
                                <div class="cb-od-item-main">
                                    <span class="cb-od-thumb">
                                        @if ($item->product?->image_url)
                                            <img src="{{ $item->product->image_url }}" alt="{{ $item->title }}">
                                        @else
                                            <i class="bi {{ $item->product?->icon ?? 'bi-box' }}"></i>
                                        @endif
                                    </span>
                                    <div class="cb-od-item-info">
                                        @if ($item->product)
                                            <a href="{{ route('shop.show', $item->product) }}" class="cb-od-item-title">{{ $item->title }}</a>
                                        @else
                                            <span class="cb-od-item-title">{{ $item->title }}</span>
                                        @endif
                                        <span class="cb-od-seller">
                                            <i class="bi bi-person-circle"></i> {{ $item->seller->name ?? 'Campus Bazar' }}
                                        </span>
                                        <span class="cb-od-unit">
                                            ৳ {{ number_format($item->price) }} <span>&times;</span> {{ $item->qty }}
                                        </span>
                                    </div>
                                </div>

                                <div class="cb-od-item-side">
                                    <strong class="cb-od-item-total">৳ {{ number_format($item->subtotal) }}</strong>

                                    @if ($order->status === 'cancelled')
                                        <span class="cb-od-sale cb-od-sale--cancelled">
                                            <i class="bi bi-x-circle"></i> Cancelled
                                        </span>
                                    @elseif ($item->isSold())
                                        <span class="cb-od-sale cb-od-sale--sold">
                                            <i class="bi bi-patch-check-fill"></i> Sold
                                        </span>
                                    @elseif (auth()->id() === $item->seller_id)
                                        <form action="{{ route('sales.confirm', $item) }}" method="POST" class="cb-od-confirm"
                                              data-title="{{ $item->title }}">
                                            @csrf
                                            <button type="submit" class="cb-od-confirm-btn">
                                                <i class="bi bi-check2-circle"></i> Confirm sold
                                            </button>
                                        </form>
                                    @else
                                        <span class="cb-od-sale cb-od-sale--pending">
                                            <i class="bi bi-hourglass-split"></i> Waiting for seller confirmation
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Delivery --}}
                <div class="cb-od-card">
                    <div class="cb-od-card-head">
                        <h2><i class="bi bi-geo-alt"></i> Delivery details</h2>
                    </div>
                    <div class="cb-od-details">
                        <div class="cb-od-detail">
                            <span class="cb-od-detail-ico"><i class="bi bi-person"></i></span>
                            <div>
                                <small>Receiver</small>
                                <strong>{{ $order->receiver_name }}</strong>
                            </div>
                        </div>
                        <div class="cb-od-detail">
                            <span class="cb-od-detail-ico"><i class="bi bi-telephone"></i></span>
                            <div>
                                <small>Phone</small>
                                <strong>{{ $order->phone }}</strong>
                            </div>
                        </div>
                        <div class="cb-od-detail">
                            <span class="cb-od-detail-ico"><i class="bi bi-mortarboard"></i></span>
                            <div>
                                <small>Campus</small>
                                <strong>{{ $order->campus }}</strong>
                            </div>
                        </div>
                        <div class="cb-od-detail cb-od-detail--wide">
                            <span class="cb-od-detail-ico"><i class="bi bi-house-door"></i></span>
                            <div>
                                <small>Address</small>
                                <strong>{{ $order->address }}</strong>
                            </div>
                        </div>
                        @if ($order->note)
                            <div class="cb-od-detail cb-od-detail--wide">
                                <span class="cb-od-detail-ico"><i class="bi bi-sticky"></i></span>
                                <div>
                                    <small>Note</small>
                                    <strong>{{ $order->note }}</strong>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="cb-od-side">
                    {{-- Payment --}}
                    <div class="cb-od-card cb-od-pay">
                        <div class="cb-od-card-head">
                            <h2><i class="bi bi-wallet2"></i> Payment</h2>
                            <span class="cb-od-chip cb-od-chip--amber">COD</span>
                        </div>
                        <div class="cb-od-pay-row">
                            <span>Subtotal</span>
                            <strong>৳ {{ number_format($order->subtotal) }}</strong>
                        </div>
                        <div class="cb-od-pay-row">
                            <span>Delivery</span>
                            <strong>{{ $order->delivery_fee === 0 ? 'Free' : '৳ ' . number_format($order->delivery_fee) }}</strong>
                        </div>
                        <div class="cb-od-pay-row cb-od-pay-total">
                            <span>Total</span>
                            <strong>৳ {{ number_format($order->total) }}</strong>
                        </div>
                        <div class="cb-od-cod">
                            <i class="bi bi-cash-coin"></i>
                            <span>Cash on Delivery. Pay when the item arrives.</span>
                        </div>
                    </div>

                    @if ($isBuyer && in_array($order->status, ['pending', 'confirmed']))
                        <form action="{{ route('orders.cancel', $order) }}" method="POST" class="cb-od-cancel-form"
                              data-code="{{ $order->code }}">
                            @csrf
                            <button type="submit" class="cb-od-cancel">
                                <i class="bi bi-x-circle"></i> Cancel order
                            </button>
                        </form>
                    @endif

                    <a href="{{ route('orders.index') }}" class="cb-od-back">
                        <i class="bi bi-arrow-left"></i> Back to my orders
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>

<style>
    .cb-page.cb-order-show {
        padding: 1.35rem 0 3.25rem;
        background:
            radial-gradient(900px 320px at 12% 0%, rgba(204, 251, 241, 0.55), transparent 65%),
            #F8FAFC;
    }

    /* ---------- Hero ---------- */
    .cb-od-hero {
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
    .cb-od-hero-grid {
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
    .cb-od-hero-glow {
        position: absolute;
        width: 260px;
        height: 260px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(94, 234, 212, 0.45), rgba(94, 234, 212, 0) 70%);
        bottom: -150px;
        left: 32%;
        pointer-events: none;
    }
    .cb-od-hero-inner {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1.5rem;
        flex-wrap: wrap;
    }
    .cb-od-hero-copy { min-width: 0; flex: 1 1 320px; }
    .cb-od-crumb {
        display: flex;
        align-items: center;
        gap: 0.4rem;
        flex-wrap: wrap;
        font-size: 0.76rem;
        color: rgba(255, 255, 255, 0.65);
        margin-bottom: 0.75rem;
    }
    .cb-od-crumb a { color: #A7F3D0; text-decoration: none; }
    .cb-od-crumb a:hover { color: #fff; }
    .cb-od-crumb i { font-size: 0.6rem; opacity: 0.7; }
    .cb-od-crumb span { color: #fff; font-weight: 600; }
    .cb-od-kicker {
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
    .cb-od-kicker i { color: #F59E0B; font-size: 0.7rem; }
    .cb-page .cb-od-h1 {
        font-size: clamp(1.55rem, 3.2vw, 2.3rem);
        font-weight: 800;
        line-height: 1.1;
        letter-spacing: -0.03em;
        margin: 0.75rem 0 0.55rem;
        color: #fff;
        overflow-wrap: anywhere;
    }
    .cb-od-h1 span { color: #FBBF24; }
    .cb-od-sub {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        font-size: 0.84rem;
        color: rgba(255, 255, 255, 0.78);
        margin: 0;
    }
    .cb-od-sub i { color: #5EEAD4; }
    .cb-od-hero-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.5rem;
    }
    .cb-od-status {
        display: inline-flex;
        align-items: center;
        gap: 0.32rem;
        font-size: 0.72rem;
        font-weight: 800;
        padding: 0.4rem 0.78rem;
        border-radius: 999px;
        white-space: nowrap;
    }
    .cb-od-status i { font-size: 0.72rem; }
    .cb-od-status--pending { background: #FEF3C7; color: #92400E; border: 1px solid #FDE68A; }
    .cb-od-status--confirmed { background: #fff; color: #0F766E; }
    .cb-od-status--shipped { background: #E0E7FF; color: #4338CA; border: 1px solid #C7D2FE; }
    .cb-od-status--delivered { background: #DCFCE7; color: #15803D; border: 1px solid #BBF7D0; }
    .cb-od-status--cancelled { background: #FEE2E2; color: #B91C1C; border: 1px solid #FECACA; }
    .cb-page .cb-od-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.4rem;
        height: 42px;
        padding: 0 1.05rem;
        border-radius: 13px;
        font-size: 0.82rem;
        font-weight: 700;
        text-decoration: none;
        white-space: nowrap;
        transition: transform 0.2s ease, background 0.2s ease;
    }
    .cb-page .cb-od-btn--glass {
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.24);
        color: #fff;
    }
    .cb-page .cb-od-btn--glass:hover { background: rgba(255, 255, 255, 0.2); color: #fff; transform: translateY(-2px); }

    /* ---------- Cards ---------- */
    .cb-od-row { margin-top: 1.25rem; }
    .cb-od-card {
        background: #fff;
        border: 1px solid #E2E8F0;
        border-radius: 20px;
        padding: 1.15rem 1.25rem;
        box-shadow: 0 14px 34px rgba(15, 23, 42, 0.06);
    }
    .cb-od-card-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        flex-wrap: wrap;
        margin-bottom: 0.85rem;
    }
    .cb-od-card-head h2 {
        display: flex;
        align-items: center;
        gap: 0.45rem;
        font-size: 0.98rem;
        font-weight: 800;
        margin: 0;
        color: #0B1220;
    }
    .cb-od-card-head h2 i { color: #0F766E; font-size: 0.95rem; }
    .cb-od-chip {
        font-size: 0.68rem;
        font-weight: 700;
        color: #0F766E;
        background: #F0FDFA;
        border: 1px solid #CCFBF1;
        border-radius: 999px;
        padding: 0.24rem 0.6rem;
        white-space: nowrap;
    }
    .cb-od-chip--amber {
        color: #B45309;
        background: #FEF3C7;
        border-color: #FDE68A;
        letter-spacing: 0.06em;
        font-weight: 800;
    }

    /* ---------- Items ---------- */
    .cb-od-items { display: flex; flex-direction: column; }
    .cb-od-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.9rem;
        padding: 0.85rem 0;
        border-top: 1px solid #F1F5F9;
    }
    .cb-od-item:first-child { border-top: 0; padding-top: 0.15rem; }
    .cb-od-item:last-child { padding-bottom: 0.1rem; }
    .cb-od-item-main {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        min-width: 0;
        flex: 1 1 auto;
    }
    .cb-od-thumb {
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
    .cb-od-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .cb-od-item-info { display: flex; flex-direction: column; gap: 0.15rem; min-width: 0; }
    .cb-page .cb-od-item-title {
        font-size: 0.92rem;
        font-weight: 700;
        color: #0B1220;
        text-decoration: none;
        line-height: 1.35;
        overflow-wrap: anywhere;
    }
    .cb-page .cb-od-item-title:hover { color: #0F766E; }
    .cb-od-seller {
        display: inline-flex;
        align-items: center;
        gap: 0.28rem;
        font-size: 0.72rem;
        color: #64748B;
    }
    .cb-od-seller i { color: #94A3B8; }
    .cb-od-unit { font-size: 0.72rem; color: #94A3B8; }
    .cb-od-unit span { margin: 0 0.1rem; }

    .cb-od-item-side {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 0.4rem;
        flex-shrink: 0;
        max-width: 48%;
    }
    .cb-od-item-total {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        font-size: 1.02rem;
        font-weight: 800;
        color: #0F766E;
        letter-spacing: -0.01em;
        white-space: nowrap;
    }
    .cb-od-sale {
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
    .cb-od-sale i { font-size: 0.66rem; }
    .cb-od-sale--sold { background: #DCFCE7; color: #15803D; border: 1px solid #BBF7D0; }
    .cb-od-sale--cancelled { background: #FEE2E2; color: #B91C1C; border: 1px solid #FECACA; }
    .cb-od-sale--pending { background: #FEF3C7; color: #92400E; border: 1px solid #FDE68A; white-space: normal; text-align: right; }
    .cb-od-confirm { margin: 0; }
    .cb-od-confirm-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.32rem;
        padding: 0.42rem 0.72rem;
        border: 0;
        border-radius: 10px;
        background: linear-gradient(135deg, #0F766E, #0D5F5A);
        color: #fff;
        font-size: 0.72rem;
        font-weight: 700;
        white-space: nowrap;
        cursor: pointer;
        box-shadow: 0 6px 14px rgba(15, 118, 110, 0.25);
        transition: all 0.2s ease;
    }
    .cb-od-confirm-btn:hover { transform: translateY(-1px); filter: brightness(1.07); }

    /* ---------- Delivery ---------- */
    .cb-od-details {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.5rem;
    }
    .cb-od-detail {
        display: flex;
        align-items: center;
        gap: 0.55rem;
        background: #F8FAFC;
        border: 1px solid #EEF2F7;
        border-radius: 13px;
        padding: 0.55rem 0.65rem;
        min-width: 0;
    }
    .cb-od-detail--wide { grid-column: 1 / -1; }
    .cb-od-detail-ico {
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
    .cb-od-detail > div { min-width: 0; display: flex; flex-direction: column; }
    .cb-od-detail small {
        font-size: 0.6rem;
        font-weight: 700;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        color: #94A3B8;
        line-height: 1.25;
    }
    .cb-od-detail strong {
        font-size: 0.8rem;
        font-weight: 700;
        color: #0F172A;
        line-height: 1.35;
        overflow-wrap: anywhere;
    }

    /* ---------- Sidebar ---------- */
    .cb-od-side {
        position: sticky;
        top: 92px;
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }
    .cb-od-pay-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        font-size: 0.84rem;
        color: #64748B;
        padding: 0.28rem 0;
    }
    .cb-od-pay-row strong { color: #0F172A; font-weight: 700; }
    .cb-od-pay-total {
        margin-top: 0.35rem;
        padding-top: 0.7rem;
        border-top: 1px dashed #E2E8F0;
        font-size: 0.9rem;
        color: #0F172A;
        font-weight: 700;
    }
    .cb-od-pay-total strong {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        font-size: 1.35rem;
        font-weight: 800;
        color: #0F766E;
        letter-spacing: -0.02em;
    }
    .cb-od-cod {
        display: flex;
        align-items: flex-start;
        gap: 0.45rem;
        margin-top: 0.8rem;
        padding: 0.6rem 0.7rem;
        background: #ECFDF5;
        border: 1px solid #BBF7D0;
        border-radius: 12px;
        font-size: 0.74rem;
        line-height: 1.45;
        color: #15803D;
        font-weight: 500;
    }
    .cb-od-cod i { margin-top: 2px; flex-shrink: 0; }

    .cb-od-cancel-form { margin: 0; }
    .cb-od-cancel {
        width: 100%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.4rem;
        height: 44px;
        border-radius: 13px;
        border: 1px solid #FECACA;
        background: #FEF2F2;
        color: #DC2626;
        font-size: 0.84rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .cb-od-cancel:hover {
        background: #DC2626;
        border-color: #DC2626;
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 10px 20px rgba(220, 38, 38, 0.26);
    }
    .cb-page .cb-od-back {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.4rem;
        height: 44px;
        border-radius: 13px;
        border: 1px solid #E2E8F0;
        background: #fff;
        color: #0F172A;
        font-size: 0.84rem;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.2s ease;
    }
    .cb-page .cb-od-back:hover {
        border-color: #99F6E4;
        background: #F0FDFA;
        color: #0F766E;
        transform: translateY(-1px);
    }

    /* ---------- SweetAlert theme ---------- */
    .swal2-popup.cb-od-swal {
        border-radius: 22px;
        padding: 1.5rem 1.4rem 1.3rem;
        font-family: 'Inter', sans-serif;
        box-shadow: 0 30px 60px rgba(15, 23, 42, 0.22);
    }
    .cb-od-swal .swal2-icon.swal2-warning,
    .cb-od-swal .swal2-icon.swal2-question {
        width: 4.2rem;
        height: 4.2rem;
        margin: 0.4rem auto 0.85rem;
    }
    .cb-od-swal .swal2-title {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        font-size: 1.2rem;
        font-weight: 800;
        color: #0B1220;
        padding: 0 0.4rem;
    }
    .cb-od-swal .swal2-html-container { font-size: 0.86rem; color: #475569; margin-top: 0.4rem; }
    .cb-od-swal .swal2-actions { gap: 0.5rem; margin-top: 1.2rem; }
    .swal2-styled.cb-od-swal-confirm,
    .swal2-styled.cb-od-swal-cancel {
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
        .cb-od-hero { padding: 1.6rem 1.5rem; border-radius: 20px; }
        .cb-od-side { position: static; }
    }
    @media (max-width: 767.98px) {
        .cb-page.cb-order-show { padding: 0.9rem 0 2.5rem; }
        .cb-order-show .container { padding-left: 1rem; padding-right: 1rem; }
        .cb-od-hero { padding: 1.3rem 1.15rem; border-radius: 18px; }
        .cb-od-h1 { font-size: 1.4rem; }
        .cb-od-sub { font-size: 0.76rem; }
        .cb-od-row { margin-top: 1rem; }
        .cb-od-card { padding: 0.95rem 1rem; border-radius: 18px; }
    }
    @media (max-width: 575.98px) {
        .cb-order-show .container { padding-left: 1.1rem; padding-right: 1.1rem; }
        .cb-od-hero-actions { width: 100%; }
        .cb-od-hero-actions .cb-od-btn { flex: 1 1 auto; height: 40px; font-size: 0.78rem; }
        .cb-od-status { font-size: 0.66rem; padding: 0.34rem 0.64rem; }
        .cb-od-card-head h2 { font-size: 0.9rem; }
        .cb-od-item { flex-wrap: wrap; gap: 0.5rem; padding: 0.75rem 0; }
        .cb-od-item-main { flex: 1 1 100%; gap: 0.6rem; }
        .cb-od-thumb { width: 48px; height: 48px; border-radius: 12px; font-size: 1.15rem; }
        .cb-page .cb-od-item-title { font-size: 0.84rem; }
        .cb-od-seller, .cb-od-unit { font-size: 0.68rem; }
        .cb-od-item-side {
            flex-direction: row;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            max-width: none;
            padding-left: calc(48px + 0.6rem);
            gap: 0.5rem;
        }
        .cb-od-item-total { font-size: 0.94rem; }
        .cb-od-sale { font-size: 0.6rem; padding: 0.22rem 0.48rem; white-space: normal; text-align: left; }
        .cb-od-confirm-btn { font-size: 0.68rem; padding: 0.38rem 0.6rem; }
        .cb-od-details { grid-template-columns: 1fr; gap: 0.4rem; }
        .cb-od-detail { padding: 0.5rem 0.55rem; gap: 0.45rem; border-radius: 11px; }
        .cb-od-detail-ico { width: 28px; height: 28px; font-size: 0.78rem; border-radius: 8px; }
        .cb-od-detail small { font-size: 0.55rem; }
        .cb-od-detail strong { font-size: 0.74rem; }
        .cb-od-pay-row { font-size: 0.8rem; }
        .cb-od-pay-total strong { font-size: 1.2rem; }
        .cb-od-cancel, .cb-od-back { height: 42px; font-size: 0.8rem; }
    }
</style>

<script>
    (function () {
        var swalClass = {
            popup: 'cb-od-swal',
            confirmButton: 'cb-od-swal-confirm',
            cancelButton: 'cb-od-swal-cancel'
        };

        document.querySelectorAll('.cb-od-confirm').forEach(function (form) {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                Swal.fire({
                    icon: 'question',
                    title: 'Confirm this sale?',
                    html: 'Mark <strong>' + (form.dataset.title || 'this item').replace(/[&<>"']/g, function (c) {
                        return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
                    }) + '</strong> as sold? It will be counted as sold and removed from the shop.',
                    showCancelButton: true,
                    confirmButtonText: '<i class="bi bi-check2-circle"></i> Confirm sold',
                    cancelButtonText: 'Not yet',
                    confirmButtonColor: '#0F766E',
                    cancelButtonColor: '#64748B',
                    reverseButtons: true,
                    customClass: swalClass
                }).then(function (result) {
                    if (result.isConfirmed) form.submit();
                });
            });
        });

        document.querySelectorAll('.cb-od-cancel-form').forEach(function (form) {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Cancel this order?',
                    html: 'Order <strong>' + (form.dataset.code || '') + '</strong> will be cancelled.',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, cancel',
                    cancelButtonText: 'Keep order',
                    confirmButtonColor: '#DC2626',
                    cancelButtonColor: '#64748B',
                    reverseButtons: true,
                    focusCancel: true,
                    customClass: swalClass
                }).then(function (result) {
                    if (result.isConfirmed) form.submit();
                });
            });
        });
    })();
</script>
@endsection
