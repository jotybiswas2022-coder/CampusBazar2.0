@extends('frontend.app')

@section('title', 'Shop — Campus Bazar')

@section('content')
<div class="cb-page">
    <div class="container">

        <div class="cb-page-head">
            <div>
                <div class="cb-crumb">
                    <a href="{{ url('/') }}">Home</a> <i class="bi bi-chevron-right"></i> <span>Shop</span>
                </div>
                <h1 class="cb-page-title">Study gear from fellow students</h1>
                <p class="cb-page-sub">
                    @if (request('q') || request('category'))
                        {{ $products->total() }} result(s) found
                    @else
                        {{ $products->total() }} item(s) on sale
                    @endif
                </p>
            </div>
            <a href="{{ route('seller.create') }}" class="cb-btn cb-btn-amber">
                <i class="bi bi-plus-lg"></i> Sell an item
            </a>
        </div>

        @include('frontend.partials.flash')

        <form method="GET" action="{{ route('shop.index') }}" class="mb-4">
            <div class="row g-2">
                <div class="col-lg-4">
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Search products..."
                           class="form-control" style="border-radius:10px; padding:0.65rem 0.9rem; border-color:#E2E8F0;">
                </div>
                <div class="col-6 col-lg-2">
                    <select name="category" class="form-select" style="border-radius:10px; padding:0.65rem 0.9rem; border-color:#E2E8F0;">
                        <option value="">All categories</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->slug }}" @selected(request('category') === $cat->slug)>
                                {{ $cat->name }} ({{ $cat->products_count }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-lg-2">
                    <select name="location" class="form-select" style="border-radius:10px; padding:0.65rem 0.9rem; border-color:#E2E8F0;">
                        <option value="">All locations</option>
                        @foreach ($locations as $loc)
                            <option value="{{ $loc }}" @selected($selectedLocation === $loc)>{{ $loc }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-lg-2">
                    <select name="sort" class="form-select" style="border-radius:10px; padding:0.65rem 0.9rem; border-color:#E2E8F0;">
                        <option value="">Newest</option>
                        <option value="price_low" @selected(request('sort') === 'price_low')>Price: low to high</option>
                        <option value="price_high" @selected(request('sort') === 'price_high')>Price: high to low</option>
                    </select>
                </div>
                <div class="col-lg-2 d-flex gap-2">
                    <button type="submit" class="cb-btn cb-btn-primary flex-grow-1">Filter</button>
                    <a href="{{ route('shop.index') }}" class="cb-btn cb-btn-line" title="Clear"><i class="bi bi-x-lg"></i></a>
                </div>
            </div>
        </form>

        @if ($products->isEmpty())
            <div class="cb-empty">
                <i class="bi bi-search"></i>
                <h3>No products found</h3>
                <p>Try a different search or category.</p>
                <a href="{{ route('shop.index') }}" class="cb-btn cb-btn-primary">Show all products</a>
            </div>
        @else
            <div class="row g-3 g-lg-4">
                @foreach ($products as $product)
                    <div class="col-6 col-md-4 col-xl-3">
                        <a href="{{ route('shop.show', $product) }}" class="cb-item">
                            <div class="cb-item-media">
                                <span class="cb-item-badge">{{ $product->condition === 'used' ? 'Used' : 'New' }}</span>
                                @if($product->image_url)
                                    <img src="{{ $product->image_url }}" alt="{{ $product->title }}" class="cb-item-img">
                                @else
                                    <i class="bi {{ $product->icon }}"></i>
                                @endif
                            </div>
                            <div class="cb-item-body">
                                <span class="cb-item-cat">{{ $product->category->name ?? 'General' }}</span>
                                <h3 class="cb-item-title">{{ $product->title }}</h3>
                                <div class="cb-item-meta">
                                    <i class="bi bi-geo-alt"></i> {{ $product->location ?? 'Bangladesh' }}
                                    &middot; <i class="bi bi-person"></i> {{ $product->seller->name ?? 'Campus Bazar' }}
                                </div>
                                <div class="cb-item-price">
                                    <strong>৳ {{ number_format($product->price) }}</strong>
                                    @if ($product->old_price)
                                        <s>৳ {{ number_format($product->old_price) }}</s>
                                    @endif
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>

            <div class="mt-4">
                {{ $products->links() }}
            </div>
        @endif

    </div>
</div>
@endsection
