@extends('frontend.app')

@section('title', $product->title . ' — Campus Bazar')

@section('content')
<div class="cb-page">
    <div class="container">

        @include('frontend.partials.flash')

        <div class="cb-crumb">
            <a href="{{ url('/') }}">Home</a> <i class="bi bi-chevron-right"></i>
            <a href="{{ route('shop.index') }}">Shop</a> <i class="bi bi-chevron-right"></i>
            <span>{{ $product->title }}</span>
        </div>

        <div class="row g-4">
            <div class="col-lg-5">
                <div class="cb-panel d-flex align-items-center justify-content-center"
                     style="background: linear-gradient(140deg, #F0FDFA, #CCFBF1); min-height: 340px; border-radius: 20px; overflow: hidden; padding: 0;">
                    @if($product->image_url)
                        <img src="{{ $product->image_url }}" alt="{{ $product->title }}"
                             style="width: 100%; height: 100%; max-height: 460px; min-height: 340px; object-fit: cover; display: block;">
                    @else
                        <i class="bi {{ $product->icon }}" style="font-size: 7rem; color: #0F766E;"></i>
                    @endif
                </div>
            </div>

            <div class="col-lg-7">
                <span class="cb-pill {{ $product->condition === 'used' ? 'cb-pill-pending' : 'cb-pill-active' }}">
                    {{ $product->condition === 'used' ? 'Used item' : 'New item' }}
                </span>
                <span class="cb-pill">{{ $product->category->name ?? 'General' }}</span>

                <h1 class="cb-page-title mt-3">{{ $product->title }}</h1>

                <div class="d-flex align-items-center gap-2 mt-2 mb-3" style="font-size: 0.86rem; color: #64748B;">
                    <i class="bi bi-person-circle"></i>
                    <span>Sold by <strong style="color:#0B1220;">{{ $product->seller->name ?? 'Campus Bazar' }}</strong></span>
                    <span>&middot;</span>
                    <span>{{ $product->created_at->diffForHumans() }}</span>
                </div>

                <div class="d-flex align-items-baseline gap-3 mb-3">
                    <span style="font-family:'Plus Jakarta Sans'; font-size: 2rem; font-weight: 800; color:#0B1220;">
                        ৳ {{ number_format($product->price) }}
                    </span>
                    @if ($product->old_price && $product->old_price > $product->price)
                        <s style="color:#94A3B8;">৳ {{ number_format($product->old_price) }}</s>
                        <span class="cb-pill cb-pill-cancelled">-{{ round(100 - ($product->price / $product->old_price * 100)) }}%</span>
                    @endif
                </div>

                <p style="color:#475569; line-height:1.75;">{{ $product->description }}</p>

                <div class="d-flex flex-wrap gap-3 mb-3" style="font-size:0.85rem; color:#64748B;">
                    <span><i class="bi bi-geo-alt"></i> {{ $product->location ?? 'Bangladesh' }}</span>
                    <span><i class="bi bi-box-seam"></i> {{ $product->stock }} in stock</span>
                    <span><i class="bi bi-truck"></i> {{ $product->price >= 1000 ? 'Free' : '৳ 60' }} campus delivery</span>
                    <span><i class="bi bi-cash-coin"></i> Cash on delivery</span>
                </div>

                @if ($product->status === 'active' && $product->stock > 0)
                    <form action="{{ route('cart.add', $product) }}" method="POST" class="d-flex flex-wrap gap-2 mb-3">
                        @csrf
                        <input type="number" name="qty" value="1" min="1" max="{{ $product->stock }}"
                               style="width: 90px; border:1px solid #E2E8F0; border-radius:10px; padding:0.62rem 0.7rem;">
                        <button type="submit" name="buy_now" value="1" class="cb-btn cb-btn-primary">
                            <i class="bi bi-lightning-charge"></i> Buy now
                        </button>
                        <button type="submit" class="cb-btn cb-btn-line">
                            <i class="bi bi-bag-plus"></i> Add to cart
                        </button>
                    </form>
                @else
                    <div class="cb-alert cb-alert-error">
                        <i class="bi bi-info-circle-fill"></i>
                        <span>This item is not available right now.</span>
                    </div>
                @endif

                @auth
                    @if ($product->seller_id !== auth()->id())
                        <form action="{{ route('chat.start', $product) }}" method="POST">
                            @csrf
                            <button type="submit" class="cb-btn cb-btn-soft">
                                <i class="bi bi-chat-dots"></i> Chat with the seller
                            </button>
                        </form>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="cb-btn cb-btn-soft">
                        <i class="bi bi-chat-dots"></i> Login to chat with the seller
                    </a>
                @endauth
            </div>
        </div>

        @if ($related->isNotEmpty())
            <h2 class="cb-page-title mt-5 mb-3" style="font-size:1.3rem;">More from this category</h2>
            <div class="row g-3 g-lg-4">
                @foreach ($related as $item)
                    <div class="col-6 col-md-3">
                        <a href="{{ route('shop.show', $item) }}" class="cb-item">
                            <div class="cb-item-media">
                                @if($item->image_url)
                                    <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="cb-item-img">
                                @else
                                    <i class="bi {{ $item->icon }}"></i>
                                @endif
                            </div>
                            <div class="cb-item-body">
                                <span class="cb-item-cat">{{ $item->category->name ?? 'General' }}</span>
                                <h3 class="cb-item-title">{{ $item->title }}</h3>
                                <div class="cb-item-price"><strong>৳ {{ number_format($item->price) }}</strong></div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        @endif

    </div>
</div>
@endsection
