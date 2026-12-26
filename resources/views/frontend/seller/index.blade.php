@extends('frontend.app')

@section('title', 'My Listings — Campus Bazar')

@section('content')
<div class="cb-page">
    <div class="container">

        <div class="cb-page-head">
            <div>
                <div class="cb-crumb">
                    <a href="{{ url('/') }}">Home</a> <i class="bi bi-chevron-right"></i> <span>My listings</span>
                </div>
                <h1 class="cb-page-title">My listings</h1>
                <p class="cb-page-sub">Sell your old books, notes and extra gear.</p>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                @php $awaitingSales = auth()->user()->awaitingSalesCount(); @endphp
                <a href="{{ route('orders.sales') }}" class="cb-btn cb-btn-line">
                    <i class="bi bi-bag-check"></i> My sales
                    @if($awaitingSales > 0)
                        <span class="cb-cart-count cb-unread-count">{{ $awaitingSales }}</span>
                    @endif
                </a>
                <a href="{{ route('seller.create') }}" class="cb-btn cb-btn-amber">
                    <i class="bi bi-plus-lg"></i> List a new item
                </a>
            </div>
        </div>

        @include('frontend.partials.flash')

        @if ($products->isEmpty())
            <div class="cb-empty">
                <i class="bi bi-tag"></i>
                <h3>No listings yet</h3>
                <p>Put your used textbook or calculator on sale in one minute.</p>
                <a href="{{ route('seller.create') }}" class="cb-btn cb-btn-amber">Add your first item</a>
            </div>
        @else
            <div class="cb-table-wrap">
                <table class="cb-table">
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($products as $product)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <div style="width:40px;height:40px;border-radius:11px;overflow:hidden;display:grid;place-items:center;background:#F0FDFA;color:#0F766E;flex-shrink:0;">
                                            @if($product->image_url)
                                                <img src="{{ $product->image_url }}" alt="{{ $product->title }}" style="width:100%;height:100%;object-fit:cover;">
                                            @else
                                                <i class="bi {{ $product->icon }}"></i>
                                            @endif
                                        </div>
                                        <a href="{{ route('shop.show', $product) }}" style="color:#0B1220;text-decoration:none;font-weight:600;">
                                            {{ $product->title }}
                                        </a>
                                    </div>
                                </td>
                                <td>{{ $product->category->name ?? 'General' }}</td>
                                <td>৳ {{ number_format($product->price) }}</td>
                                <td>{{ $product->stock }}</td>
                                <td><span class="cb-pill cb-pill-{{ $product->status }}">{{ $product->status }}</span></td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('seller.edit', $product) }}" class="cb-btn cb-btn-line cb-btn-sm">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('seller.destroy', $product) }}" method="POST"
                                              onsubmit="return confirm('Delete this listing?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="cb-btn cb-btn-danger cb-btn-sm"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $products->links() }}</div>

            @if (! auth()->user()->is_admin)
                <p style="font-size:0.78rem;color:#64748B;margin-top:0.75rem;">
                    <i class="bi bi-info-circle"></i> New and edited listings wait for admin approval before they appear in the shop.
                </p>
            @endif
        @endif

    </div>
</div>
@endsection
