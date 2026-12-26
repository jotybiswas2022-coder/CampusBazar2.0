@extends('backend.app')

@section('title', 'Orders — Campus Bazar Admin')

@section('content')
<div class="ad-page">

    <div class="ad-head">
        <div>
            <h1 class="ad-title">Orders</h1>
            <p class="ad-sub">All cash on delivery orders.</p>
        </div>
    </div>

    @include('backend.partials.flash')

    <form method="GET" class="d-flex flex-wrap gap-2 mb-3">
        <select name="status" class="ad-select" style="max-width:220px;">
            <option value="">All statuses</option>
            @foreach (\App\Models\Order::STATUSES as $status)
                <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
            @endforeach
        </select>
        <button type="submit" class="ad-btn ad-btn-primary">Filter</button>
        <a href="{{ route('admin.orders.index') }}" class="ad-btn">Clear</a>
    </form>

    <div class="ad-card">
        @if ($orders->isEmpty())
            <div class="ad-empty"><i class="bi bi-receipt"></i> No orders found.</div>
        @else
            <div class="ad-table-wrap">
                <table class="ad-table">
                    <thead>
                        <tr>
                            <th>Code</th><th>Buyer</th><th>Campus</th><th>Items</th>
                            <th>Total</th><th>Payment</th><th>Status</th><th>Date</th><th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
                            <tr>
                                <td style="font-weight:700;">{{ $order->code }}</td>
                                <td>{{ $order->buyer->name ?? '-' }}</td>
                                <td>{{ $order->campus }}</td>
                                <td>{{ $order->items_count }}</td>
                                <td>৳ {{ number_format($order->total) }}</td>
                                <td><span class="ad-pill">COD</span></td>
                                <td><span class="ad-pill ad-pill-{{ $order->status }}">{{ $order->status }}</span></td>
                                <td>{{ $order->created_at->format('d M') }}</td>
                                <td><a href="{{ route('admin.orders.show', $order) }}" class="ad-btn ad-btn-sm">Open</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-3">{{ $orders->links() }}</div>
        @endif
    </div>

</div>
@endsection
