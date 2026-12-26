@extends('frontend.app')

@section('title', 'Order ' . $order->code . ' — Campus Bazar')

@section('content')
<div class="cb-page">
    <div class="container">

        <div class="cb-page-head">
            <div>
                <div class="cb-crumb">
                    <a href="{{ url('/') }}">Home</a> <i class="bi bi-chevron-right"></i>
                    <a href="{{ route('orders.index') }}">My orders</a> <i class="bi bi-chevron-right"></i>
                    <span>{{ $order->code }}</span>
                </div>
                <h1 class="cb-page-title">Order {{ $order->code }}</h1>
                <p class="cb-page-sub">Placed {{ $order->created_at->format('d M Y, h:i A') }}</p>
            </div>
            <span class="cb-pill cb-pill-{{ $order->status }}" style="font-size:0.85rem;">{{ $order->status }}</span>
        </div>

        @include('frontend.partials.flash')

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="cb-table-wrap mb-4">
                    <table class="cb-table">
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th>Seller</th>
                                <th>Price</th>
                                <th>Qty</th>
                                <th>Total</th>
                                <th>Sale</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($order->items as $item)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <span style="width:38px;height:38px;border-radius:10px;overflow:hidden;display:grid;place-items:center;background:#F0FDFA;color:#0F766E;flex-shrink:0;">
                                                @if($item->product?->image_url)
                                                    <img src="{{ $item->product->image_url }}" alt="" style="width:100%;height:100%;object-fit:cover;">
                                                @else
                                                    <i class="bi {{ $item->product?->icon ?? 'bi-box' }}"></i>
                                                @endif
                                            </span>
                                            <span>
                                            @if ($item->product)
                                                <a href="{{ route('shop.show', $item->product) }}" style="color:#0B1220;text-decoration:none;font-weight:600;">
                                                    {{ $item->title }}
                                                </a>
                                            @else
                                                <span style="font-weight:600;">{{ $item->title }}</span>
                                            @endif
                                            </span>
                                        </div>
                                    </td>
                                    <td>{{ $item->seller->name ?? 'Campus Bazar' }}</td>
                                    <td>৳ {{ number_format($item->price) }}</td>
                                    <td>{{ $item->qty }}</td>
                                    <td style="font-weight:700;">৳ {{ number_format($item->subtotal) }}</td>
                                    <td style="white-space:nowrap;">
                                        @if ($order->status === 'cancelled')
                                            <span class="cb-pill cb-pill-cancelled">Cancelled</span>
                                        @elseif ($item->isSold())
                                            <span class="cb-pill cb-pill-delivered"><i class="bi bi-patch-check-fill"></i> Sold</span>
                                        @else
                                            <span class="cb-pill cb-pill-pending">Pending</span>
                                            @if (auth()->id() === $item->seller_id)
                                                <form action="{{ route('sales.confirm', $item) }}" method="POST" class="mt-2"
                                                      onsubmit="return confirm('Confirm that this product is sold? It will be counted as sold and removed from the shop.')">
                                                    @csrf
                                                    <button type="submit" class="cb-btn cb-btn-primary cb-btn-sm">
                                                        <i class="bi bi-check2-circle"></i> Confirm sold
                                                    </button>
                                                </form>
                                            @else
                                                <div style="font-size:0.7rem;color:#64748B;margin-top:3px;">Waiting for seller confirmation</div>
                                            @endif
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="cb-panel">
                    <h2 class="cb-panel-title">Delivery details</h2>
                    <div class="row" style="font-size:0.88rem;">
                        <div class="col-md-6 mb-2"><span style="color:#64748B;">Name:</span> {{ $order->receiver_name }}</div>
                        <div class="col-md-6 mb-2"><span style="color:#64748B;">Phone:</span> {{ $order->phone }}</div>
                        <div class="col-md-6 mb-2"><span style="color:#64748B;">Campus:</span> {{ $order->campus }}</div>
                        <div class="col-md-6 mb-2"><span style="color:#64748B;">Address:</span> {{ $order->address }}</div>
                        @if ($order->note)
                            <div class="col-12 mb-2"><span style="color:#64748B;">Note:</span> {{ $order->note }}</div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="cb-panel mb-3">
                    <h2 class="cb-panel-title">Payment</h2>
                    <div class="d-flex justify-content-between mb-2" style="font-size:0.88rem;">
                        <span style="color:#64748B;">Subtotal</span><strong>৳ {{ number_format($order->subtotal) }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2" style="font-size:0.88rem;">
                        <span style="color:#64748B;">Delivery</span>
                        <strong>{{ $order->delivery_fee === 0 ? 'Free' : '৳ ' . number_format($order->delivery_fee) }}</strong>
                    </div>
                    <div class="d-flex justify-content-between pt-2" style="border-top:1px solid #E2E8F0;">
                        <span style="font-weight:600;">Total</span>
                        <strong style="font-size:1.15rem;">৳ {{ number_format($order->total) }}</strong>
                    </div>
                    <div class="cb-alert cb-alert-success mt-3 mb-0">
                        <i class="bi bi-cash-coin"></i>
                        <span>Cash on Delivery. Pay when the item arrives.</span>
                    </div>
                </div>

                @if ($isBuyer && in_array($order->status, ['pending', 'confirmed']))
                    <form action="{{ route('orders.cancel', $order) }}" method="POST">
                        @csrf
                        <button type="submit" class="cb-btn cb-btn-danger w-100"
                                onclick="return confirm('Cancel this order?')">Cancel order</button>
                    </form>
                @endif

                <a href="{{ route('orders.index') }}" class="cb-btn cb-btn-line w-100 mt-3">Back to my orders</a>
            </div>
        </div>

    </div>
</div>
@endsection
