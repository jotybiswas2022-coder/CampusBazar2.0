@extends('frontend.app')

@section('title', 'Cart — Campus Bazar')

@section('content')
<div class="cb-page">
    <div class="container">

        <div class="cb-page-head">
            <div>
                <div class="cb-crumb">
                    <a href="{{ url('/') }}">Home</a> <i class="bi bi-chevron-right"></i> <span>Cart</span>
                </div>
                <h1 class="cb-page-title">Your cart</h1>
            </div>
            <a href="{{ route('shop.index') }}" class="cb-btn cb-btn-line">Continue shopping</a>
        </div>

        @include('frontend.partials.flash')

        @if (empty($items))
            <div class="cb-empty">
                <i class="bi bi-bag"></i>
                <h3>Your cart is empty</h3>
                <p>Add books, notes or stationery from the shop.</p>
                <a href="{{ route('shop.index') }}" class="cb-btn cb-btn-primary">Go to shop</a>
            </div>
        @else
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="cb-table-wrap">
                        <table class="cb-table">
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th>Price</th>
                                    <th>Qty</th>
                                    <th>Total</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($items as $item)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                <div style="width:44px;height:44px;border-radius:12px;overflow:hidden;display:grid;place-items:center;background:#F0FDFA;color:#0F766E;flex-shrink:0;">
                                                    @if($item['product']->image_url)
                                                        <img src="{{ $item['product']->image_url }}" alt="{{ $item['product']->title }}" style="width:100%;height:100%;object-fit:cover;">
                                                    @else
                                                        <i class="bi {{ $item['product']->icon }}"></i>
                                                    @endif
                                                </div>
                                                <div>
                                                    <a href="{{ route('shop.show', $item['product']) }}" style="text-decoration:none;color:#0B1220;font-weight:600;">
                                                        {{ $item['product']->title }}
                                                    </a>
                                                    <div style="font-size:0.75rem;color:#94A3B8;">
                                                        Seller: {{ $item['product']->seller->name ?? 'Campus Bazar' }}
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>৳ {{ number_format($item['product']->price) }}</td>
                                        <td>
                                            <form action="{{ route('cart.update', $item['product']) }}" method="POST" class="d-flex gap-1">
                                                @csrf
                                                @method('PATCH')
                                                <input type="number" name="qty" value="{{ $item['qty'] }}" min="1"
                                                       max="{{ $item['product']->stock }}"
                                                       style="width:64px;border:1px solid #E2E8F0;border-radius:8px;padding:0.3rem 0.45rem;font-size:0.82rem;">
                                                <button type="submit" class="cb-btn cb-btn-line cb-btn-sm" title="Update">
                                                    <i class="bi bi-arrow-repeat"></i>
                                                </button>
                                            </form>
                                        </td>
                                        <td style="font-weight:700;">৳ {{ number_format($item['line']) }}</td>
                                        <td>
                                            <form action="{{ route('cart.remove', $item['product']) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="cb-btn cb-btn-danger cb-btn-sm" title="Remove">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="cb-panel">
                        <h2 class="cb-panel-title">Order summary</h2>
                        <div class="d-flex justify-content-between mb-2" style="font-size:0.9rem;">
                            <span style="color:#64748B;">Subtotal</span>
                            <strong>৳ {{ number_format($subtotal) }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2" style="font-size:0.9rem;">
                            <span style="color:#64748B;">Delivery</span>
                            <strong>{{ $delivery === 0 ? 'Free' : '৳ ' . number_format($delivery) }}</strong>
                        </div>
                        @if ($delivery > 0)
                            <div style="font-size:0.76rem;color:#64748B;margin-bottom:0.75rem;">
                                Add ৳ {{ number_format(1000 - $subtotal) }} more for free delivery.
                            </div>
                        @endif
                        <hr style="border-color:#E2E8F0;">
                        <div class="d-flex justify-content-between mb-3">
                            <span style="font-weight:600;">Total</span>
                            <strong style="font-size:1.15rem;">৳ {{ number_format($subtotal + $delivery) }}</strong>
                        </div>
                        <a href="{{ auth()->check() ? route('checkout.index') : route('login') }}"
                           class="cb-btn cb-btn-primary w-100">
                            {{ auth()->check() ? 'Checkout (Cash on Delivery)' : 'Login to checkout' }}
                        </a>
                        <p style="font-size:0.75rem;color:#64748B;margin:0.75rem 0 0;">
                            <i class="bi bi-cash-coin"></i> Pay cash when you receive the item.
                        </p>
                    </div>
                </div>
            </div>
        @endif

    </div>
</div>
@endsection
