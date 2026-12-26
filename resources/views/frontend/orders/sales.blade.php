@extends('frontend.app')

@section('title', 'My Sales — Campus Bazar')

@section('content')
<div class="cb-page">
    <div class="container">

        <div class="cb-page-head">
            <div>
                <div class="cb-crumb">
                    <a href="{{ url('/') }}">Home</a> <i class="bi bi-chevron-right"></i> <span>My sales</span>
                </div>
                <h1 class="cb-page-title">My sales</h1>
                <p class="cb-page-sub">Items other students bought from you.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('orders.index') }}" class="cb-btn cb-btn-line">My purchases</a>
                <a href="{{ route('seller.products') }}" class="cb-btn cb-btn-dark">My listings</a>
            </div>
        </div>

        @include('frontend.partials.flash')

        @if ($items->isEmpty())
            <div class="cb-empty">
                <i class="bi bi-graph-up"></i>
                <h3>No sales yet</h3>
                <p>List your used books to start selling.</p>
                <a href="{{ route('seller.create') }}" class="cb-btn cb-btn-primary">Sell an item</a>
            </div>
        @else
            <div class="cb-table-wrap">
                <table class="cb-table">
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th>Order</th>
                            <th>Buyer</th>
                            <th>Qty</th>
                            <th>Earning</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $item)
                            <tr>
                                <td style="font-weight:600;">{{ $item->title }}</td>
                                <td>{{ $item->order->code ?? '-' }}</td>
                                <td>{{ $item->order->buyer->name ?? '-' }}</td>
                                <td>{{ $item->qty }}</td>
                                <td>৳ {{ number_format($item->subtotal) }}</td>
                                <td><span class="cb-pill cb-pill-{{ $item->order->status ?? 'pending' }}">{{ $item->order->status ?? 'pending' }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $items->links() }}</div>
        @endif

    </div>
</div>
@endsection
