@extends('frontend.app')

@section('title', 'My Orders — Campus Bazar')

@section('content')
<div class="cb-page">
    <div class="container">

        <div class="cb-page-head">
            <div>
                <div class="cb-crumb">
                    <a href="{{ url('/') }}">Home</a> <i class="bi bi-chevron-right"></i> <span>My orders</span>
                </div>
                <h1 class="cb-page-title">My orders</h1>
                <p class="cb-page-sub">Items you bought. Payment is cash on delivery.</p>
            </div>
            <a href="{{ route('orders.sales') }}" class="cb-btn cb-btn-line">
                <i class="bi bi-graph-up"></i> My sales
            </a>
        </div>

        @include('frontend.partials.flash')

        @if ($orders->isEmpty())
            <div class="cb-empty">
                <i class="bi bi-receipt"></i>
                <h3>No orders yet</h3>
                <p>Your orders will appear here after checkout.</p>
                <a href="{{ route('shop.index') }}" class="cb-btn cb-btn-primary">Start shopping</a>
            </div>
        @else
            <div class="cb-table-wrap">
                <table class="cb-table">
                    <thead>
                        <tr>
                            <th>Order</th>
                            <th>Date</th>
                            <th>Items</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
                            <tr>
                                <td style="font-weight:700;">{{ $order->code }}</td>
                                <td>{{ $order->created_at->format('d M Y') }}</td>
                                <td>{{ $order->items_count }}</td>
                                <td>৳ {{ number_format($order->total) }}</td>
                                <td>
                                    <span class="cb-pill cb-pill-{{ $order->status }}">{{ $order->status }}</span>
                                </td>
                                <td>
                                    <a href="{{ route('orders.show', $order) }}" class="cb-btn cb-btn-line cb-btn-sm">View</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $orders->links() }}</div>
        @endif

    </div>
</div>
@endsection
