@extends('backend.app')

@section('title', 'Order ' . $order->code . ' — Campus Bazar Admin')

@section('content')
<div class="ad-page">

    <div class="ad-head">
        <div>
            <h1 class="ad-title">Order {{ $order->code }}</h1>
            <p class="ad-sub">Placed {{ $order->created_at->format('d M Y, h:i A') }} by {{ $order->buyer->name ?? 'deleted user' }}</p>
        </div>
        <span class="ad-pill ad-pill-{{ $order->status }}">{{ $order->status }}</span>
    </div>

    @include('backend.partials.flash')

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="ad-card">
                <h2 class="ad-card-title mb-3">Items</h2>
                <div class="ad-table-wrap">
                    <table class="ad-table">
                        <thead>
                            <tr><th>Item</th><th>Seller</th><th>Price</th><th>Qty</th><th>Total</th><th>Sale</th></tr>
                        </thead>
                        <tbody>
                            @foreach ($order->items as $item)
                                <tr>
                                    <td>
                                        <div style="display:flex;align-items:center;gap:8px;">
                                            <span style="width:32px;height:32px;border-radius:8px;overflow:hidden;display:grid;place-items:center;background:#0f3d3a;color:#5eead4;flex-shrink:0;">
                                                @if($item->product?->image_url)
                                                    <img src="{{ $item->product->image_url }}" alt="" style="width:100%;height:100%;object-fit:cover;">
                                                @else
                                                    <i class="bi {{ $item->product?->icon ?? 'bi-box' }}"></i>
                                                @endif
                                            </span>
                                            <span>{{ $item->title }}</span>
                                        </div>
                                    </td>
                                    <td>{{ $item->seller->name ?? '-' }}</td>
                                    <td>৳ {{ number_format($item->price) }}</td>
                                    <td>{{ $item->qty }}</td>
                                    <td>৳ {{ number_format($item->subtotal) }}</td>
                                    <td>
                                        @if ($item->isSold())
                                            <span class="ad-pill ad-pill-delivered">Sold</span>
                                        @elseif ($order->status === 'cancelled')
                                            <span class="ad-pill ad-pill-cancelled">Cancelled</span>
                                        @else
                                            <span class="ad-pill ad-pill-pending">Seller pending</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-end gap-4 mt-3" style="font-size:0.85rem;color:#94a3b8;">
                    <span>Subtotal: ৳ {{ number_format($order->subtotal) }}</span>
                    <span>Delivery: {{ $order->delivery_fee === 0 ? 'Free' : '৳ ' . number_format($order->delivery_fee) }}</span>
                    <span style="color:#f8fafc;font-weight:700;">Total: ৳ {{ number_format($order->total) }}</span>
                </div>
            </div>

            <div class="ad-card">
                <h2 class="ad-card-title mb-3">Delivery details</h2>
                <div class="row" style="font-size:0.85rem;color:#cbd5e1;">
                    <div class="col-md-6 mb-2">Name: {{ $order->receiver_name }}</div>
                    <div class="col-md-6 mb-2">Phone: {{ $order->phone }}</div>
                    <div class="col-md-6 mb-2">Campus: {{ $order->campus }}</div>
                    <div class="col-md-6 mb-2">Address: {{ $order->address }}</div>
                    @if ($order->note)
                        <div class="col-12 mb-2">Note: {{ $order->note }}</div>
                    @endif
                    <div class="col-12">Payment: Cash on Delivery</div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="ad-card">
                <h2 class="ad-card-title mb-3">Change status</h2>
                <form action="{{ route('admin.orders.status', $order) }}" method="POST">
                    @csrf
                    <select name="status" class="ad-select mb-2">
                        @foreach (\App\Models\Order::STATUSES as $status)
                            <option value="{{ $status }}" @selected($order->status === $status)>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="ad-btn ad-btn-primary w-100">Update order</button>
                </form>
                <p style="font-size:0.75rem;color:#64748b;margin:0.75rem 0 0;">
                    A product becomes sold after its seller confirms the sale. Cancelling an order puts confirmed stock back to the seller.
                </p>
            </div>

            <a href="{{ route('admin.orders.index') }}" class="ad-btn w-100">Back to orders</a>
        </div>
    </div>

</div>
@endsection
