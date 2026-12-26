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
                <p class="cb-page-sub">
                    Items other students bought from you.
                    @if ($awaitingCount > 0 || $soldCount > 0)
                        <strong style="color:#0F766E;">{{ $soldCount }} sold</strong>
                        @if ($awaitingCount > 0)
                            &middot; <strong style="color:#B45309;">{{ $awaitingCount }} awaiting your confirmation</strong>
                        @endif
                    @endif
                </p>
            </div>
            <div class="d-flex gap-2 flex-wrap">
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
            <div class="cb-alert" style="background:#F0FDFA;border-color:#CCFBF1;color:#0F766E;">
                <i class="bi bi-info-circle-fill" style="margin-top:2px;"></i>
                <span>
                    An order does not mark your item as sold. Press <strong>Confirm sold</strong> when the product is really sold.
                    Then it is counted as sold and removed from the shop.
                </span>
            </div>

            <div class="cb-table-wrap">
                <table class="cb-table">
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th>Order</th>
                            <th>Buyer</th>
                            <th>Qty</th>
                            <th>Earning</th>
                            <th>Sale</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $item)
                            <tr>
                                <td style="font-weight:600;">
                                    <div class="d-flex align-items-center gap-2">
                                        <span style="width:34px;height:34px;border-radius:9px;overflow:hidden;display:grid;place-items:center;background:#F0FDFA;color:#0F766E;flex-shrink:0;">
                                            @if($item->product?->image_url)
                                                <img src="{{ $item->product->image_url }}" alt="" style="width:100%;height:100%;object-fit:cover;">
                                            @else
                                                <i class="bi {{ $item->product?->icon ?? 'bi-box' }}"></i>
                                            @endif
                                        </span>
                                        <span>{{ $item->title }}</span>
                                    </div>
                                </td>
                                <td>
                                    @if ($item->order)
                                        <a href="{{ route('orders.show', $item->order) }}" style="color:#0F766E;text-decoration:none;font-weight:600;">
                                            {{ $item->order->code }}
                                        </a>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>{{ $item->order->buyer->name ?? '-' }}</td>
                                <td>{{ $item->qty }}</td>
                                <td>৳ {{ number_format($item->subtotal) }}</td>
                                <td>
                                    @if ($item->order && $item->order->status === 'cancelled')
                                        <span class="cb-pill cb-pill-cancelled">Order cancelled</span>
                                    @elseif ($item->isSold())
                                        <span class="cb-pill cb-pill-delivered"><i class="bi bi-patch-check-fill"></i> Sold</span>
                                    @else
                                        <span class="cb-pill cb-pill-pending">Awaiting confirmation</span>
                                    @endif
                                </td>
                                <td style="white-space:nowrap;">
                                    @if (! $item->isSold() && $item->order && $item->order->status !== 'cancelled')
                                        <form action="{{ route('sales.confirm', $item) }}" method="POST"
                                              onsubmit="return confirm('Confirm that this product is sold? It will be counted as sold and removed from the shop.')">
                                            @csrf
                                            <button type="submit" class="cb-btn cb-btn-primary cb-btn-sm">
                                                <i class="bi bi-check2-circle"></i> Confirm sold
                                            </button>
                                        </form>
                                    @elseif ($item->isSold())
                                        <small style="color:#64748B;">{{ $item->sold_at->format('d M, h:i A') }}</small>
                                    @else
                                        <span style="color:#94A3B8;">&mdash;</span>
                                    @endif
                                </td>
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
