@extends('frontend.app')

@section('title', 'Checkout — Campus Bazar')

@section('content')
<div class="cb-page">
    <div class="container">

        <div class="cb-crumb">
            <a href="{{ url('/') }}">Home</a> <i class="bi bi-chevron-right"></i>
            <a href="{{ route('cart.index') }}">Cart</a> <i class="bi bi-chevron-right"></i>
            <span>Checkout</span>
        </div>
        <h1 class="cb-page-title mb-4">Checkout</h1>

        @include('frontend.partials.flash')

        <div class="row g-4">
            <div class="col-lg-7">
                <div class="cb-panel">
                    <h2 class="cb-panel-title">Delivery details</h2>

                    <form action="{{ route('checkout.store') }}" method="POST">
                        @csrf

                        <div class="row">
                            <div class="col-md-6">
                                <div class="cb-field">
                                    <label for="receiver_name">Full name</label>
                                    <input type="text" id="receiver_name" name="receiver_name" value="{{ old('receiver_name', auth()->user()->name) }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="cb-field">
                                    <label for="phone">Phone number</label>
                                    <input type="text" id="phone" name="phone" value="{{ old('phone') }}" placeholder="01XXXXXXXXX" required>
                                </div>
                            </div>
                        </div>

                        <div class="cb-field">
                            <label for="campus">Campus / Hall</label>
                            <input type="text" id="campus" name="campus" value="{{ old('campus') }}" placeholder="e.g. BUET, Titumir Hall" required>
                        </div>

                        <div class="cb-field">
                            <label for="address">Delivery address</label>
                            <input type="text" id="address" name="address" value="{{ old('address') }}" placeholder="Department gate, room number..." required>
                        </div>

                        <div class="cb-field">
                            <label for="note">Note (optional)</label>
                            <input type="text" id="note" name="note" value="{{ old('note') }}" placeholder="Call before delivery">
                        </div>

                        <h2 class="cb-panel-title mt-3">Payment method</h2>
                        <div style="border:1.5px solid #0F766E;background:#F0FDFA;border-radius:12px;padding:0.85rem 1rem;display:flex;gap:0.7rem;align-items:flex-start;">
                            <i class="bi bi-cash-coin" style="color:#0F766E;font-size:1.2rem;"></i>
                            <div>
                                <strong style="font-size:0.9rem;color:#0B1220;">Cash on Delivery</strong>
                                <div style="font-size:0.8rem;color:#475569;">Pay the full amount in cash when the item reaches you. This is the only payment method.</div>
                            </div>
                        </div>

                        <button type="submit" class="cb-btn cb-btn-primary w-100 mt-4">
                            <i class="bi bi-check2-circle"></i> Place order (COD)
                        </button>
                    </form>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="cb-panel">
                    <h2 class="cb-panel-title">Your items</h2>
                    @foreach ($items as $item)
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-3" style="font-size:0.88rem;">
                            <div class="d-flex align-items-start gap-2">
                                <span style="width:40px;height:40px;border-radius:10px;overflow:hidden;display:grid;place-items:center;background:#F0FDFA;color:#0F766E;flex-shrink:0;">
                                    @if($item['product']->image_url)
                                        <img src="{{ $item['product']->image_url }}" alt="" style="width:100%;height:100%;object-fit:cover;">
                                    @else
                                        <i class="bi {{ $item['product']->icon }}"></i>
                                    @endif
                                </span>
                                <span>
                                    <div style="font-weight:600;color:#0B1220;">{{ $item['product']->title }}</div>
                                    <div style="font-size:0.76rem;color:#94A3B8;">{{ $item['qty'] }} x ৳ {{ number_format($item['product']->price) }}</div>
                                </span>
                            </div>
                            <strong>৳ {{ number_format($item['line']) }}</strong>
                        </div>
                    @endforeach

                    <hr style="border-color:#E2E8F0;">
                    <div class="d-flex justify-content-between mb-2" style="font-size:0.88rem;">
                        <span style="color:#64748B;">Subtotal</span><strong>৳ {{ number_format($subtotal) }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2" style="font-size:0.88rem;">
                        <span style="color:#64748B;">Delivery</span><strong>{{ $delivery === 0 ? 'Free' : '৳ ' . number_format($delivery) }}</strong>
                    </div>
                    <div class="d-flex justify-content-between pt-2" style="border-top:1px solid #E2E8F0;">
                        <span style="font-weight:600;">Total</span>
                        <strong style="font-size:1.15rem;">৳ {{ number_format($total) }}</strong>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
