@extends('frontend.app')

@section('title', 'Shop — Campus Bazar')

@section('content')
@php
    $baseParams = array_filter([
        'q' => request('q'),
        'category' => request('category'),
        'location' => request('location'),
        'sort' => request('sort'),
    ], fn ($v) => $v !== null && $v !== '');

    $shopUrl = function (array $overrides = []) use ($baseParams) {
        return route('shop.index', array_filter(array_merge($baseParams, $overrides), fn ($v) => $v !== null && $v !== ''));
    };

    $activeCategory = $categories->firstWhere('slug', request('category'))
        ?? $categories->firstWhere('id', request('category'));

    $sortLabels = [
        '' => 'Newest first',
        'price_low' => 'Price: low to high',
        'price_high' => 'Price: high to low',
    ];

    $hasFilters = request()->filled('q') || request()->filled('category') || request()->filled('location') || request()->filled('sort');
    $pillCategories = $categories->filter(fn ($c) => $c->products_count > 0);
@endphp

<div class="cb-page cb-shop">
    <div class="container">

        {{-- Hero --}}
        <section class="cb-shop-hero">
            <span class="cb-shop-hero-grid"></span>
            <span class="cb-shop-hero-glow"></span>
            <div class="cb-shop-hero-inner">
                <div class="cb-shop-hero-copy">
                    <div class="cb-shop-crumb">
                        <a href="{{ url('/') }}">Home</a>
                        <i class="bi bi-chevron-right"></i>
                        <span>Shop</span>
                    </div>
                    <span class="cb-shop-kicker"><i class="bi bi-shop"></i> Campus shop</span>
                    <h1 class="cb-shop-h1">Study gear from <span>fellow students</span></h1>
                    <p class="cb-shop-sub">
                        @if (request('q') || request('category') || request('location'))
                            {{ $products->total() }} result(s) found
                        @else
                            {{ $totalProducts }} item(s) on sale
                        @endif
                        &middot; Cash on delivery on campus
                    </p>
                    <div class="cb-shop-hero-stats">
                        <span><i class="bi bi-grid"></i> {{ $pillCategories->count() }} categories</span>
                        <span><i class="bi bi-geo-alt"></i> {{ count($locations) }} districts</span>
                        <span><i class="bi bi-shield-check"></i> Checked before delivery</span>
                    </div>
                </div>
                <div class="cb-shop-hero-actions">
                    <a href="{{ route('seller.create') }}" class="cb-shop-sell">
                        <i class="bi bi-plus-lg"></i> Sell an item
                    </a>
                </div>
            </div>
        </section>

        @include('frontend.partials.flash')

        {{-- Filter toolbar --}}
        <form method="GET" action="{{ route('shop.index') }}" class="cb-shop-toolbar">
            <input type="hidden" name="category" value="{{ request('category') }}">

            <div class="cb-shop-controls">
                <div class="cb-shop-search">
                    <i class="bi bi-search"></i>
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Search books, notes, calculators..." aria-label="Search products">
                </div>

                <select name="location" class="form-select cb-shop-select" aria-label="Location">
                    <option value="">All locations</option>
                    @foreach ($locations as $loc)
                        <option value="{{ $loc }}" @selected($selectedLocation === $loc)>{{ $loc }}</option>
                    @endforeach
                </select>

                <select name="sort" class="form-select cb-shop-select" aria-label="Sort">
                    <option value="">Newest first</option>
                    <option value="price_low" @selected(request('sort') === 'price_low')>Price: low to high</option>
                    <option value="price_high" @selected(request('sort') === 'price_high')>Price: high to low</option>
                </select>

                <button type="submit" class="cb-shop-filter-btn">
                    <i class="bi bi-sliders"></i> Filter
                </button>

                @if ($hasFilters)
                    <a href="{{ route('shop.index') }}" class="cb-shop-reset" title="Clear all filters" aria-label="Clear all filters">
                        <i class="bi bi-x-lg"></i>
                    </a>
                @endif
            </div>

            <div class="cb-shop-pills">
                <a href="{{ $shopUrl(['category' => null]) }}" class="cb-shop-pill {{ ! request('category') ? 'is-active' : '' }}">
                    All <b>{{ $totalProducts }}</b>
                </a>
                @foreach ($pillCategories as $cat)
                    <a href="{{ $shopUrl(['category' => $cat->slug]) }}"
                       class="cb-shop-pill {{ (request('category') === $cat->slug || request('category') == $cat->id) ? 'is-active' : '' }}">
                        {{ $cat->name }} <b>{{ $cat->products_count }}</b>
                    </a>
                @endforeach
            </div>
        </form>

        {{-- Active filter chips --}}
        @if ($hasFilters)
            <div class="cb-shop-active">
                <span class="cb-shop-active-label">Active</span>
                @if (request()->filled('q'))
                    <a href="{{ $shopUrl(['q' => null]) }}" class="cb-shop-chip" title="Remove search">
                        <i class="bi bi-search"></i> {{ \Illuminate\Support\Str::limit(request('q'), 24) }} <i class="bi bi-x"></i>
                    </a>
                @endif
                @if ($activeCategory)
                    <a href="{{ $shopUrl(['category' => null]) }}" class="cb-shop-chip" title="Remove category">
                        <i class="bi bi-grid"></i> {{ $activeCategory->name }} <i class="bi bi-x"></i>
                    </a>
                @endif
                @if (request()->filled('location'))
                    <a href="{{ $shopUrl(['location' => null]) }}" class="cb-shop-chip" title="Remove location">
                        <i class="bi bi-geo-alt"></i> {{ request('location') }} <i class="bi bi-x"></i>
                    </a>
                @endif
                @if (request()->filled('sort'))
                    <a href="{{ $shopUrl(['sort' => null]) }}" class="cb-shop-chip" title="Remove sort">
                        <i class="bi bi-sort-down"></i> {{ $sortLabels[request('sort')] ?? request('sort') }} <i class="bi bi-x"></i>
                    </a>
                @endif
                <a href="{{ route('shop.index') }}" class="cb-shop-chip-reset">Clear all</a>
            </div>
        @endif

        {{-- Results --}}
        @if ($products->isEmpty())
            <div class="cb-shop-empty">
                <span class="cb-shop-empty-icon"><i class="bi bi-search"></i></span>
                <h3>No products found</h3>
                <p>Try a different search, category or location.</p>
                <a href="{{ route('shop.index') }}" class="cb-btn cb-btn-primary">Show all products</a>
            </div>
        @else
            <div class="cb-shop-results">
                <p class="cb-shop-count">
                    @if ($products->firstItem() === $products->lastItem())
                        Showing <strong>{{ $products->total() }}</strong> {{ \Illuminate\Support\Str::plural('item', $products->total()) }}
                    @else
                        Showing <strong>{{ $products->firstItem() }}–{{ $products->lastItem() }}</strong>
                        of <strong>{{ $products->total() }}</strong> items
                    @endif
                </p>
                @if (request()->filled('sort'))
                    <span class="cb-shop-sortnote"><i class="bi bi-sort-down"></i> {{ $sortLabels[request('sort')] ?? '' }}</span>
                @endif
            </div>

            <div class="row g-2 g-md-3 g-xl-4">
                @foreach ($products as $product)
                    @php
                        $discount = ($product->old_price && $product->old_price > $product->price)
                            ? round((1 - $product->price / $product->old_price) * 100)
                            : 0;
                        $isUsed = $product->condition === 'used';
                    @endphp
                    <div class="col-6 col-md-4 col-lg-3">
                        <article class="cb-shop-card">
                            <a href="{{ route('shop.show', $product) }}" class="cb-shop-media {{ $product->image_url ? '' : 'is-icon' }}" aria-label="{{ $product->title }}">
                                @if ($product->image_url)
                                    <img src="{{ $product->image_url }}" alt="{{ $product->title }}" loading="lazy">
                                @else
                                    <i class="bi {{ $product->icon }}"></i>
                                @endif
                                <span class="cb-shop-badge {{ $isUsed ? 'cb-shop-badge--used' : 'cb-shop-badge--new' }}">
                                    {{ $isUsed ? 'Used' : 'New' }}
                                </span>
                                @if ($discount > 0)
                                    <span class="cb-shop-off">-{{ $discount }}%</span>
                                @endif
                            </a>

                            <div class="cb-shop-body">
                                <div class="cb-shop-tags">
                                    <span class="cb-shop-cat">{{ $product->category->name ?? 'General' }}</span>
                                    <span class="cb-shop-loc"><i class="bi bi-geo-alt-fill"></i> {{ $product->location ?? 'Bangladesh' }}</span>
                                </div>
                                <h3 class="cb-shop-title">
                                    <a href="{{ route('shop.show', $product) }}">{{ $product->title }}</a>
                                </h3>
                                <div class="cb-shop-seller">
                                    <span class="cb-shop-avatar">{{ mb_strtoupper(mb_substr($product->seller->name ?? 'Campus Bazar', 0, 1)) }}</span>
                                    <span class="cb-shop-seller-name">{{ $product->seller->name ?? 'Campus Bazar' }}</span>
                                </div>
                                <div class="cb-shop-foot">
                                    <div class="cb-shop-price">
                                        <strong>৳ {{ number_format($product->price) }}</strong>
                                        @if ($product->old_price)
                                            <s>৳ {{ number_format($product->old_price) }}</s>
                                        @endif
                                    </div>
                                    <form action="{{ route('cart.add', $product) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="cb-shop-add" aria-label="Add {{ $product->title }} to cart">
                                            <i class="bi bi-bag-plus"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>

            <div class="cb-shop-pager">
                {{ $products->links() }}
            </div>
        @endif

    </div>
</div>

<style>
    .cb-page.cb-shop {
        padding: 1.35rem 0 3.25rem;
        background:
            radial-gradient(900px 320px at 12% 0%, rgba(204, 251, 241, 0.55), transparent 65%),
            #F8FAFC;
    }

    /* ---------- Hero ---------- */
    .cb-shop-hero {
        position: relative;
        overflow: hidden;
        border-radius: 24px;
        padding: 1.9rem 2rem;
        color: #fff;
        background:
            radial-gradient(520px 200px at 88% -30%, rgba(245, 158, 11, 0.32), transparent 65%),
            linear-gradient(135deg, #0F766E 0%, #0B504B 55%, #072A27 100%);
        border: 1px solid rgba(255, 255, 255, 0.12);
        box-shadow: 0 22px 46px rgba(7, 42, 39, 0.22);
    }
    .cb-shop-hero-grid {
        position: absolute;
        inset: 0;
        background-image:
            linear-gradient(rgba(255, 255, 255, 0.05) 1px, transparent 1px),
            linear-gradient(90deg, rgba(255, 255, 255, 0.05) 1px, transparent 1px);
        background-size: 44px 44px;
        mask-image: radial-gradient(circle at 75% 20%, #000, transparent 72%);
        -webkit-mask-image: radial-gradient(circle at 75% 20%, #000, transparent 72%);
        pointer-events: none;
    }
    .cb-shop-hero-glow {
        position: absolute;
        width: 260px;
        height: 260px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(94, 234, 212, 0.45), rgba(94, 234, 212, 0) 70%);
        bottom: -150px;
        left: 32%;
        pointer-events: none;
    }
    .cb-shop-hero-inner {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1.5rem;
        flex-wrap: wrap;
    }
    .cb-shop-hero-copy { min-width: 0; flex: 1 1 320px; }
    .cb-shop-crumb {
        display: flex;
        align-items: center;
        gap: 0.4rem;
        font-size: 0.76rem;
        color: rgba(255, 255, 255, 0.65);
        margin-bottom: 0.75rem;
    }
    .cb-shop .cb-shop-crumb a { color: #A7F3D0; text-decoration: none; }
    .cb-shop .cb-shop-crumb a:hover { color: #fff; }
    .cb-shop-crumb i { font-size: 0.6rem; opacity: 0.7; }
    .cb-shop-kicker {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        font-size: 0.68rem;
        font-weight: 800;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: #FDE68A;
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.16);
        border-radius: 999px;
        padding: 0.3rem 0.75rem;
    }
    .cb-shop-kicker i { color: #F59E0B; font-size: 0.72rem; }
    .cb-page .cb-shop-h1 {
        color: #fff;
        font-size: clamp(1.55rem, 2.9vw, 2.2rem);
        font-weight: 800;
        letter-spacing: -0.03em;
        line-height: 1.15;
        margin: 0.7rem 0 0.5rem;
    }
    .cb-shop-h1 span {
        background: linear-gradient(100deg, #FDE68A 0%, #F59E0B 55%, #FCD34D 100%);
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
        color: #F59E0B;
    }
    .cb-shop-sub {
        font-size: 0.9rem;
        color: rgba(255, 255, 255, 0.78);
        margin: 0 0 0.95rem;
    }
    .cb-shop-hero-stats {
        display: flex;
        flex-wrap: wrap;
        gap: 0.45rem 0.5rem;
    }
    .cb-shop-hero-stats span {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        font-size: 0.72rem;
        font-weight: 600;
        color: rgba(255, 255, 255, 0.86);
        background: rgba(255, 255, 255, 0.09);
        border: 1px solid rgba(255, 255, 255, 0.14);
        border-radius: 999px;
        padding: 0.3rem 0.65rem;
    }
    .cb-shop-hero-stats i { color: #5EEAD4; font-size: 0.74rem; }
    .cb-shop-hero-actions { flex-shrink: 0; }
    .cb-shop .cb-shop-sell {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.72rem 1.25rem;
        border-radius: 13px;
        background: linear-gradient(135deg, #F59E0B, #D97706);
        color: #0F172A;
        font-weight: 800;
        font-size: 0.86rem;
        text-decoration: none;
        border: 1px solid rgba(255, 255, 255, 0.25);
        box-shadow: 0 12px 24px rgba(245, 158, 11, 0.35);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .cb-shop .cb-shop-sell:hover {
        color: #0F172A;
        transform: translateY(-2px);
        box-shadow: 0 16px 30px rgba(245, 158, 11, 0.45);
    }

    /* ---------- Toolbar ---------- */
    .cb-shop-toolbar {
        background: #fff;
        border: 1px solid #E2E8F0;
        border-radius: 20px;
        padding: 1rem 1.05rem;
        margin-top: 1.15rem;
        box-shadow: 0 14px 34px rgba(15, 23, 42, 0.06);
    }
    .cb-shop-controls {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.55rem;
    }
    .cb-shop-search {
        position: relative;
        flex: 1 1 260px;
        min-width: 0;
    }
    .cb-shop-search > i {
        position: absolute;
        left: 0.9rem;
        top: 50%;
        transform: translateY(-50%);
        color: #64748B;
        font-size: 0.92rem;
        pointer-events: none;
    }
    .cb-shop-search input {
        width: 100%;
        height: 46px;
        border-radius: 13px;
        border: 1px solid #E2E8F0;
        background: #F8FAFC;
        padding: 0 0.9rem 0 2.4rem;
        font-size: 0.88rem;
        color: #0F172A;
        transition: border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
    }
    .cb-shop-search input::placeholder { color: #94A3B8; }
    .cb-shop-search input:focus {
        outline: none;
        border-color: #14B8A6;
        background: #fff;
        box-shadow: 0 0 0 4px rgba(20, 184, 166, 0.12);
    }
    .cb-shop-select {
        height: 46px;
        flex: 1 1 170px;
        max-width: 210px;
        border-radius: 13px;
        border: 1px solid #E2E8F0;
        background-color: #F8FAFC;
        font-size: 0.84rem;
        color: #334155;
        padding-top: 0;
        padding-bottom: 0;
        padding-left: 0.85rem;
        box-shadow: none;
    }
    .cb-shop-select:focus {
        border-color: #14B8A6;
        background-color: #fff;
        box-shadow: 0 0 0 4px rgba(20, 184, 166, 0.12);
    }
    .cb-shop-filter-btn {
        height: 46px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.4rem;
        padding: 0 1.15rem;
        border: 0;
        border-radius: 13px;
        background: linear-gradient(135deg, #0F766E, #0D5F5A);
        color: #fff;
        font-weight: 700;
        font-size: 0.85rem;
        box-shadow: 0 8px 18px rgba(15, 118, 110, 0.28);
        transition: transform 0.2s ease, filter 0.2s ease;
        flex-shrink: 0;
    }
    .cb-shop-filter-btn:hover { transform: translateY(-1px); filter: brightness(1.07); }
    .cb-shop .cb-shop-reset {
        width: 46px;
        height: 46px;
        display: grid;
        place-items: center;
        border-radius: 13px;
        border: 1px solid #E2E8F0;
        background: #fff;
        color: #64748B;
        text-decoration: none;
        flex-shrink: 0;
        transition: all 0.2s ease;
    }
    .cb-shop .cb-shop-reset:hover { border-color: #FCA5A5; color: #DC2626; background: #FEF2F2; }

    .cb-shop-pills {
        display: flex;
        gap: 0.45rem;
        overflow-x: auto;
        padding-top: 0.9rem;
        margin-top: 0.9rem;
        border-top: 1px solid #F1F5F9;
        scrollbar-width: none;
        -ms-overflow-style: none;
    }
    .cb-shop-pills::-webkit-scrollbar { display: none; }
    .cb-shop .cb-shop-pill {
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        gap: 0.38rem;
        padding: 0.45rem 0.8rem;
        border-radius: 999px;
        background: #F1F5F9;
        border: 1px solid transparent;
        color: #475569;
        font-size: 0.8rem;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
        transition: all 0.2s ease;
    }
    .cb-shop-pill b {
        font-size: 0.66rem;
        font-weight: 800;
        background: rgba(15, 23, 42, 0.07);
        color: inherit;
        border-radius: 999px;
        padding: 0.1rem 0.42rem;
    }
    .cb-shop .cb-shop-pill:hover { color: #0F766E; background: #F0FDFA; border-color: #99F6E4; }
    .cb-shop .cb-shop-pill.is-active {
        background: linear-gradient(135deg, #0F766E, #0D5F5A);
        border-color: transparent;
        color: #fff;
        box-shadow: 0 6px 14px rgba(15, 118, 110, 0.28);
    }
    .cb-shop .cb-shop-pill.is-active b { background: rgba(255, 255, 255, 0.22); color: #fff; }

    /* ---------- Active chips ---------- */
    .cb-shop-active {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.45rem;
        margin-top: 0.9rem;
    }
    .cb-shop-active-label {
        font-size: 0.72rem;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #64748B;
        margin-right: 0.15rem;
    }
    .cb-shop .cb-shop-chip {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.3rem 0.62rem;
        border-radius: 999px;
        background: #F0FDFA;
        border: 1px solid #99F6E4;
        color: #0F766E;
        font-size: 0.75rem;
        font-weight: 600;
        text-decoration: none;
        max-width: 100%;
        transition: background 0.2s ease;
    }
    .cb-shop .cb-shop-chip:hover { background: #CCFBF1; color: #0F766E; }
    .cb-shop-chip i { font-size: 0.66rem; }
    .cb-shop .cb-shop-chip-reset {
        font-size: 0.76rem;
        font-weight: 700;
        color: #DC2626;
        text-decoration: none;
        margin-left: 0.2rem;
    }
    .cb-shop .cb-shop-chip-reset:hover { color: #991B1B; text-decoration: underline; }

    /* ---------- Results bar ---------- */
    .cb-shop-results {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        flex-wrap: wrap;
        margin: 1.3rem 0 0.85rem;
    }
    .cb-shop-count {
        margin: 0;
        font-size: 0.84rem;
        color: #64748B;
    }
    .cb-shop-count strong { color: #0F172A; font-weight: 700; }
    .cb-shop-sortnote {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        font-size: 0.76rem;
        font-weight: 600;
        color: #0F766E;
        background: #F0FDFA;
        border: 1px solid #CCFBF1;
        border-radius: 999px;
        padding: 0.26rem 0.65rem;
    }

    /* ---------- Product cards ---------- */
    .cb-shop-card {
        position: relative;
        display: flex;
        flex-direction: column;
        height: 100%;
        background: #fff;
        border: 1px solid #E2E8F0;
        border-radius: 20px;
        overflow: hidden;
        transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
    }
    .cb-shop-card:hover {
        transform: translateY(-5px);
        border-color: #99F6E4;
        box-shadow: 0 20px 42px rgba(15, 118, 110, 0.13);
    }
    .cb-shop-media {
        position: relative;
        display: block;
        aspect-ratio: 4 / 3;
        background: linear-gradient(140deg, #F0FDFA, #CCFBF1);
        overflow: hidden;
    }
    .cb-shop-media img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 0.5s ease;
    }
    .cb-shop-card:hover .cb-shop-media img { transform: scale(1.06); }
    .cb-shop-media.is-icon { display: grid; place-items: center; }
    .cb-shop-media.is-icon i { font-size: 3.1rem; color: #0F766E; opacity: 0.78; }
    .cb-shop-badge {
        position: absolute;
        top: 0.65rem;
        left: 0.65rem;
        z-index: 2;
        font-size: 0.62rem;
        font-weight: 800;
        letter-spacing: 0.03em;
        padding: 0.24rem 0.55rem;
        border-radius: 999px;
        box-shadow: 0 4px 10px rgba(15, 23, 42, 0.16);
    }
    .cb-shop-badge--new { background: #0F766E; color: #fff; }
    .cb-shop-badge--used { background: linear-gradient(135deg, #F59E0B, #D97706); color: #0F172A; }
    .cb-shop-off {
        position: absolute;
        top: 0.65rem;
        right: 0.65rem;
        z-index: 2;
        font-size: 0.62rem;
        font-weight: 800;
        padding: 0.24rem 0.55rem;
        border-radius: 999px;
        background: #0F172A;
        color: #FDE68A;
        box-shadow: 0 4px 10px rgba(15, 23, 42, 0.2);
    }

    .cb-shop-body {
        padding: 0.85rem 0.95rem 0.95rem;
        display: flex;
        flex-direction: column;
        gap: 0.45rem;
        flex: 1;
        min-width: 0;
    }
    .cb-shop-tags {
        display: flex;
        align-items: center;
        gap: 0.35rem;
        flex-wrap: wrap;
        min-width: 0;
    }
    .cb-shop-cat {
        font-size: 0.6rem;
        font-weight: 800;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: #0F766E;
        background: #F0FDFA;
        border: 1px solid #CCFBF1;
        border-radius: 6px;
        padding: 0.16rem 0.42rem;
        white-space: nowrap;
    }
    .cb-shop-loc {
        display: inline-flex;
        align-items: center;
        gap: 0.2rem;
        font-size: 0.68rem;
        color: #64748B;
        min-width: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .cb-shop-loc i { color: #14B8A6; font-size: 0.64rem; flex-shrink: 0; }
    .cb-page .cb-shop-title {
        font-size: 0.9rem;
        font-weight: 700;
        line-height: 1.35;
        margin: 0;
        min-height: 2.7em;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .cb-shop .cb-shop-title a { color: #0F172A; text-decoration: none; }
    .cb-shop .cb-shop-title a:hover { color: #0F766E; }
    .cb-shop-seller {
        display: flex;
        align-items: center;
        gap: 0.4rem;
        min-width: 0;
        font-size: 0.72rem;
        color: #64748B;
    }
    .cb-shop-avatar {
        width: 22px;
        height: 22px;
        border-radius: 50%;
        display: grid;
        place-items: center;
        background: linear-gradient(135deg, #14B8A6, #0D5F5A);
        color: #fff;
        font-size: 0.62rem;
        font-weight: 800;
        flex-shrink: 0;
        box-shadow: 0 3px 8px rgba(15, 118, 110, 0.22);
    }
    .cb-shop-seller-name {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        min-width: 0;
    }
    .cb-shop-foot {
        margin-top: auto;
        padding-top: 0.65rem;
        border-top: 1px solid #F1F5F9;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
    }
    .cb-shop-price {
        display: flex;
        align-items: baseline;
        gap: 0.35rem;
        flex-wrap: wrap;
        min-width: 0;
    }
    .cb-shop-price strong {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 1.02rem;
        font-weight: 800;
        color: #0F766E;
        letter-spacing: -0.01em;
    }
    .cb-shop-price s { font-size: 0.7rem; color: #94A3B8; }
    .cb-shop-add {
        width: 36px;
        height: 36px;
        border-radius: 11px;
        border: 0;
        display: grid;
        place-items: center;
        background: linear-gradient(135deg, #0F766E, #0D5F5A);
        color: #fff;
        font-size: 0.95rem;
        box-shadow: 0 6px 14px rgba(15, 118, 110, 0.28);
        transition: all 0.2s ease;
        flex-shrink: 0;
    }
    .cb-shop-add:hover {
        background: linear-gradient(135deg, #F59E0B, #D97706);
        color: #0F172A;
        transform: translateY(-2px);
        box-shadow: 0 8px 16px rgba(245, 158, 11, 0.35);
    }

    /* ---------- Empty + pager ---------- */
    .cb-shop-empty {
        margin-top: 1.5rem;
        text-align: center;
        background: #fff;
        border: 1px dashed #CBD5E1;
        border-radius: 22px;
        padding: 3rem 1.25rem;
        box-shadow: 0 14px 34px rgba(15, 23, 42, 0.05);
    }
    .cb-shop-empty-icon {
        width: 64px;
        height: 64px;
        margin: 0 auto 0.9rem;
        display: grid;
        place-items: center;
        border-radius: 18px;
        background: linear-gradient(135deg, #F0FDFA, #CCFBF1);
        color: #0F766E;
        font-size: 1.6rem;
        border: 1px solid #99F6E4;
    }
    .cb-shop-empty h3 { font-size: 1.08rem; margin: 0 0 0.35rem; }
    .cb-shop-empty p { font-size: 0.88rem; color: #64748B; margin: 0 0 1.05rem; }
    .cb-shop-pager { margin-top: 1.6rem; }

    /* ---------- Responsive ---------- */
    @media (max-width: 991.98px) {
        .cb-shop-hero { padding: 1.6rem 1.5rem; border-radius: 20px; }
        .cb-shop-hero-actions { flex: 1 1 100%; }
        .cb-shop .cb-shop-sell { padding: 0.62rem 1.05rem; font-size: 0.82rem; }
    }
    @media (max-width: 767.98px) {
        .cb-page.cb-shop { padding: 0.9rem 0 2.5rem; }
        .cb-shop .container { padding-left: 1rem; padding-right: 1rem; }
        .cb-shop-hero { padding: 1.3rem 1.15rem; border-radius: 18px; }
        .cb-shop .cb-shop-h1 { font-size: 1.55rem; }
        .cb-shop-sub { font-size: 0.82rem; margin-bottom: 0.8rem; }
        .cb-shop-hero-stats span { font-size: 0.68rem; padding: 0.26rem 0.55rem; }
        .cb-shop-toolbar { padding: 0.8rem; border-radius: 16px; margin-top: 0.9rem; }
        .cb-shop-search { flex: 1 1 100%; }
        .cb-shop-select { flex: 1 1 calc(50% - 0.3rem); max-width: none; }
        .cb-shop-filter-btn { flex: 1 1 auto; }
        .cb-shop-pills { padding-top: 0.75rem; margin-top: 0.75rem; }
        .cb-shop-results { margin: 1rem 0 0.65rem; }
        .cb-shop-count { font-size: 0.78rem; }
    }
    @media (max-width: 575.98px) {
        .cb-shop .container { padding-left: 1.1rem; padding-right: 1.1rem; }
        .cb-shop-hero-stats span:nth-child(3) { display: none; }
        .cb-shop .cb-shop-sell { width: 100%; justify-content: center; height: 42px; }
        .cb-shop-body { padding: 0.62rem 0.65rem 0.72rem; gap: 0.35rem; }
        .cb-shop-badge, .cb-shop-off { top: 0.45rem; font-size: 0.56rem; padding: 0.2rem 0.45rem; }
        .cb-shop-badge { left: 0.45rem; }
        .cb-shop-off { right: 0.45rem; }
        .cb-page .cb-shop-title { font-size: 0.78rem; min-height: 2.7em; }
        .cb-shop-cat { font-size: 0.54rem; padding: 0.14rem 0.36rem; }
        .cb-shop-loc { font-size: 0.62rem; }
        .cb-shop-seller { font-size: 0.66rem; gap: 0.32rem; }
        .cb-shop-avatar { width: 18px; height: 18px; font-size: 0.52rem; }
        .cb-shop-media.is-icon i { font-size: 2.2rem; }
        .cb-shop-foot { padding-top: 0.5rem; gap: 0.3rem; }
        .cb-shop-price { gap: 0.25rem; }
        .cb-shop-price strong { font-size: 0.88rem; }
        .cb-shop-price s { font-size: 0.62rem; }
        .cb-shop-add { width: 30px; height: 30px; font-size: 0.82rem; border-radius: 9px; }
        .cb-shop-empty { padding: 2rem 1rem; border-radius: 18px; margin-top: 1rem; }
        .cb-shop-empty-icon { width: 52px; height: 52px; font-size: 1.3rem; border-radius: 15px; }
    }
</style>

<script>
    (function () {
        var pills = document.querySelector('.cb-shop-pills');
        var active = pills && pills.querySelector('.cb-shop-pill.is-active');
        if (pills && active) {
            var target = active.offsetLeft - (pills.clientWidth - active.offsetWidth) / 2;
            pills.scrollLeft = Math.max(0, target);
        }
    })();
</script>
@endsection
