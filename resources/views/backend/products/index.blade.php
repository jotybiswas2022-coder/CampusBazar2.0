@extends('backend.app')

@section('title', 'Products — Campus Bazar Admin')

@section('content')
<div class="ad-page prod-page">

    {{-- Hero --}}
    <section class="prod-hero">
        <span class="prod-hero-grid"></span>
        <span class="prod-hero-glow"></span>
        <div class="prod-hero-inner">
            <div class="prod-hero-copy">
                <span class="prod-hero-kicker"><span class="prod-dot"></span> Listings management</span>
                <h1 class="prod-hero-title">
                    Products <span>{{ $statusCounts[''] }}</span>
                </h1>
                <p class="prod-hero-sub">Approve, hide or remove any listing on the site.</p>
                <div class="prod-hero-stats">
                    <span><i class="bi bi-hourglass-split"></i> {{ $statusCounts['pending'] }} pending</span>
                    <span><i class="bi bi-check-circle"></i> {{ $statusCounts['active'] }} active</span>
                    <span><i class="bi bi-x-circle"></i> {{ $statusCounts['inactive'] }} inactive</span>
                    <span><i class="bi bi-bag-check"></i> {{ $statusCounts['sold'] }} sold</span>
                </div>
            </div>
            <div class="prod-hero-actions">
                <a href="{{ route('admin.products.index', ['status' => 'pending']) }}" class="prod-hero-btn prod-hero-btn-primary">
                    <i class="bi bi-inbox"></i>
                    Review {{ $statusCounts['pending'] }} pending
                </a>
                <a href="{{ route('admin.products.index') }}" class="prod-hero-btn">
                    <i class="bi bi-arrow-clockwise"></i>
                    All products
                </a>
            </div>
        </div>
    </section>

    @include('backend.partials.flash')

    {{-- Status tabs --}}
    <div class="prod-tabs">
        @php
            $tabs = [
                '' => ['label' => 'All', 'icon' => 'bi-grid'],
                'pending' => ['label' => 'Pending', 'icon' => 'bi-hourglass-split'],
                'active' => ['label' => 'Active', 'icon' => 'bi-check-circle'],
                'inactive' => ['label' => 'Inactive', 'icon' => 'bi-x-circle'],
                'sold' => ['label' => 'Sold', 'icon' => 'bi-bag-check'],
            ];
        @endphp
        @foreach ($tabs as $value => $tab)
            <a href="{{ route('admin.products.index', array_filter(['status' => $value, 'q' => request('q')])) }}"
               class="prod-tab {{ request('status', '') === $value ? 'prod-tab-active' : '' }}">
                <i class="bi {{ $tab['icon'] }}"></i>
                <span>{{ $tab['label'] }}</span>
                <span class="prod-tab-count">{{ $statusCounts[$value] }}</span>
            </a>
        @endforeach
    </div>

    {{-- Filter bar --}}
    <div class="ad-card prod-filter-card">
        <form method="GET" class="prod-filter-form">
            <div class="prod-filter-search">
                <i class="bi bi-search"></i>
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Search title..." class="ad-input prod-search-input">
            </div>
            <select name="status" class="ad-select prod-status-select">
                <option value="">All statuses</option>
                @foreach (['pending', 'active', 'inactive', 'sold'] as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
            <button type="submit" class="ad-btn ad-btn-primary"><i class="bi bi-funnel"></i> Filter</button>
            <a href="{{ route('admin.products.index') }}" class="ad-btn"><i class="bi bi-x-lg"></i> Clear</a>
        </form>
    </div>

    {{-- Table card --}}
    <div class="ad-card prod-table-card">
        @if ($products->isEmpty())
            <div class="ad-empty"><i class="bi bi-box"></i> No products found.</div>
        @else
            <div class="ad-table-wrap">
                <table class="ad-table prod-table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Seller</th>
                            <th class="prod-hide-md">Category</th>
                            <th class="prod-hide-md">Location</th>
                            <th>Price</th>
                            <th class="prod-hide-sm">Stock</th>
                            <th>Status</th>
                            <th style="min-width:190px;">Change status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($products as $product)
                            <tr>
                                <td>
                                    <div class="prod-product-cell">
                                        <span class="prod-thumb">
                                            @if($product->image_url)
                                                <img src="{{ $product->image_url }}" alt="">
                                            @else
                                                <i class="bi {{ $product->icon }}"></i>
                                            @endif
                                        </span>
                                        <span class="prod-product-info">
                                            <a href="{{ route('shop.show', $product) }}" class="prod-product-title">{{ $product->title }}</a>
                                            <span class="prod-product-sub">{{ ucfirst($product->condition) }}</span>
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <span class="prod-seller">{{ $product->seller->name ?? '-' }}</span>
                                </td>
                                <td class="prod-hide-md">{{ $product->category->name ?? '-' }}</td>
                                <td class="prod-hide-md">{{ $product->location ?? '-' }}</td>
                                <td class="prod-price">৳ {{ number_format($product->price) }}</td>
                                <td class="prod-hide-sm">{{ $product->stock }}</td>
                                <td><span class="ad-pill ad-pill-{{ $product->status }}">{{ $product->status }}</span></td>
                                <td>
                                    <form action="{{ route('admin.products.status', $product) }}" method="POST" class="prod-status-form">
                                        @csrf
                                        <select name="status" class="ad-select prod-status-select-sm">
                                            @foreach (['pending', 'active', 'inactive', 'sold'] as $status)
                                                <option value="{{ $status }}" @selected($product->status === $status)>{{ ucfirst($status) }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="ad-btn ad-btn-sm">Save</button>
                                    </form>
                                </td>
                                <td>
                                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST"
                                          onsubmit="return confirm('Delete this product?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="ad-btn ad-btn-danger ad-btn-sm" title="Delete"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="prod-pagination">{{ $products->links() }}</div>
        @endif
    </div>

</div>
@endsection

<style>
/* ========== Products admin ========== */
.prod-page { max-width: 1400px; margin: 0 auto; }

/* ---------- Hero ---------- */
.prod-hero {
    position: relative;
    overflow: hidden;
    border-radius: 20px;
    padding: 1.8rem 2rem;
    margin-bottom: 1.25rem;
    color: #fff;
    background:
        radial-gradient(520px 220px at 88% -30%, rgba(245, 158, 11, 0.3), transparent 65%),
        linear-gradient(135deg, #0F766E 0%, #0B504B 55%, #072A27 100%);
    border: 1px solid rgba(255, 255, 255, 0.12);
    box-shadow: 0 18px 40px rgba(7, 42, 39, 0.25);
}
.prod-hero-grid {
    position: absolute; inset: 0;
    background-image:
        linear-gradient(rgba(255,255,255,0.05) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,0.05) 1px, transparent 1px);
    background-size: 44px 44px;
    mask-image: radial-gradient(circle at 75% 20%, #000, transparent 72%);
    -webkit-mask-image: radial-gradient(circle at 75% 20%, #000, transparent 72%);
    pointer-events: none;
}
.prod-hero-glow {
    position: absolute;
    width: 240px; height: 240px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(94,234,212,0.4), rgba(94,234,212,0) 70%);
    bottom: -140px; left: 30%;
    pointer-events: none;
}
.prod-hero-inner {
    position: relative;
    display: flex; align-items: center; justify-content: space-between;
    gap: 1.25rem; flex-wrap: wrap;
}
.prod-hero-copy { min-width: 0; flex: 1 1 300px; }
.prod-hero-kicker {
    display: inline-flex; align-items: center; gap: 0.45rem;
    font-size: 0.68rem; font-weight: 800; letter-spacing: 0.12em; text-transform: uppercase;
    color: #FDE68A;
    background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.16);
    padding: 0.25rem 0.65rem; border-radius: 999px; margin-bottom: 0.65rem;
}
.prod-dot {
    width: 6px; height: 6px; border-radius: 50%;
    background: #4ADE80; box-shadow: 0 0 0 3px rgba(74,222,128,0.25);
}
.prod-hero-title {
    font-size: 1.6rem; font-weight: 800; letter-spacing: -0.02em;
    color: #fff; margin: 0 0 0.3rem; line-height: 1.2;
}
.prod-hero-title span { color: #5EEAD4; }
.prod-hero-sub { font-size: 0.9rem; color: rgba(255,255,255,0.78); margin: 0 0 0.85rem; }
.prod-hero-stats {
    display: flex; flex-wrap: wrap; gap: 0.4rem 1rem;
    font-size: 0.78rem; color: rgba(255,255,255,0.85);
}
.prod-hero-stats span { display: inline-flex; align-items: center; gap: 0.35rem; }
.prod-hero-stats i { color: #FCD34D; }
.prod-hero-actions { display: flex; flex-wrap: wrap; gap: 0.6rem; }
.prod-hero-btn {
    display: inline-flex; align-items: center; gap: 0.45rem;
    padding: 0.62rem 1.05rem; border-radius: 11px; font-size: 0.83rem; font-weight: 700;
    color: #fff; text-decoration: none;
    border: 1px solid rgba(255,255,255,0.24); background: rgba(255,255,255,0.08);
    transition: all 0.2s ease; white-space: nowrap;
}
.prod-hero-btn:hover { background: rgba(255,255,255,0.16); color: #fff; transform: translateY(-1px); }
.prod-hero-btn-primary {
    background: linear-gradient(135deg, #FBBF24 0%, #D97706 100%);
    border-color: rgba(255,255,255,0.25); color: #0F172A;
    box-shadow: 0 6px 16px rgba(245,158,11,0.35);
}
.prod-hero-btn-primary:hover { color: #0F172A; filter: brightness(1.05); }

/* ---------- Status tabs ---------- */
.prod-tabs {
    display: flex; flex-wrap: wrap; gap: 0.5rem; margin-bottom: 1.25rem;
}
.prod-tab {
    display: inline-flex; align-items: center; gap: 0.4rem;
    padding: 0.5rem 0.85rem; border-radius: 10px; font-size: 0.8rem; font-weight: 600;
    color: #cbd5e1; text-decoration: none;
    border: 1px solid rgba(255,255,255,0.1); background: rgba(255,255,255,0.03);
    transition: all 0.15s ease;
}
.prod-tab:hover { background: rgba(15,118,110,0.12); border-color: rgba(96,165,250,0.4); color: #CCFBF1; }
.prod-tab-active {
    background: linear-gradient(135deg, #0F766E, #0D5F5A);
    border-color: transparent; color: #fff;
}
.prod-tab-count {
    font-size: 0.7rem; font-weight: 700;
    padding: 0.05rem 0.45rem; border-radius: 999px;
    background: rgba(0,0,0,0.25); color: inherit;
}

/* ---------- Filter card ---------- */
.prod-filter-card { margin-bottom: 1.25rem; }
.prod-filter-form {
    display: flex; flex-wrap: wrap; gap: 0.6rem; align-items: center;
}
.prod-filter-search {
    position: relative; flex: 1 1 260px; min-width: 200px;
}
.prod-filter-search i {
    position: absolute; left: 0.7rem; top: 50%; transform: translateY(-50%);
    color: #64748b; font-size: 0.85rem;
}
.prod-search-input { padding-left: 2rem; }
.prod-status-select { max-width: 180px; flex: 0 0 auto; }

/* ---------- Table ---------- */
.prod-table-card { padding: 0; overflow: hidden; }
.prod-table-card .ad-table-wrap { border-radius: 0; }
.prod-table th, .prod-table td { white-space: nowrap; }
.prod-product-cell { display: flex; align-items: center; gap: 10px; min-width: 0; }
.prod-thumb {
    width: 40px; height: 40px; border-radius: 10px; overflow: hidden;
    display: grid; place-items: center; flex-shrink: 0;
    background: #0f3d3a; color: #5eead4; font-size: 1rem;
}
.prod-thumb img { width: 100%; height: 100%; object-fit: cover; }
.prod-product-info { display: flex; flex-direction: column; min-width: 0; }
.prod-product-title { font-weight: 600; color: #5EEAD4; text-decoration: none; }
.prod-product-title:hover { text-decoration: underline; }
.prod-product-sub { font-size: 0.72rem; color: #64748b; }
.prod-seller { color: #cbd5e1; }
.prod-price { font-weight: 700; color: #f8fafc; white-space: nowrap; }
.prod-status-form { display: flex; gap: 0.4rem; align-items: center; }
.prod-status-select-sm { font-size: 0.75rem; padding: 0.3rem 0.5rem; max-width: 110px; }
.prod-pagination { padding: 0.9rem 1.25rem; }

/* ---------- Responsive ---------- */
@media (max-width: 1024px) {
    .prod-hide-md { display: none; }
}
@media (max-width: 767.98px) {
    .prod-hero { padding: 1.35rem 1.25rem; border-radius: 16px; }
    .prod-hero-title { font-size: 1.3rem; }
    .prod-hero-actions { width: 100%; }
    .prod-hero-actions .prod-hero-btn { flex: 1 1 auto; justify-content: center; }
    .prod-tabs { gap: 0.4rem; }
    .prod-tab { padding: 0.4rem 0.65rem; font-size: 0.75rem; }
    .prod-tab span { display: none; }
    .prod-filter-form { flex-direction: column; align-items: stretch; }
    .prod-status-select { max-width: none; }
    .prod-filter-search { min-width: 0; }
    .prod-hide-sm { display: none; }
    .prod-table { font-size: 0.78rem; }
    .prod-table th, .prod-table td { padding: 0.55rem 0.5rem; }
    .prod-thumb { width: 34px; height: 34px; }
}
@media (max-width: 480px) {
    .prod-hero { padding: 1.1rem 1rem; }
    .prod-hero-title { font-size: 1.15rem; }
    .prod-status-form { flex-direction: column; align-items: stretch; }
    .prod-status-select-sm { max-width: none; }
}
</style>
