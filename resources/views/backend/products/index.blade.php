@extends('backend.app')

@section('title', 'Products — Campus Bazar Admin')

@section('content')
<div class="ad-page">

    <div class="ad-head">
        <div>
            <h1 class="ad-title">Products</h1>
            <p class="ad-sub">Approve, hide or remove any listing on the site.</p>
        </div>
    </div>

    @include('backend.partials.flash')

    <form method="GET" class="d-flex flex-wrap gap-2 mb-3">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Search title..." class="ad-input" style="max-width:260px;">
        <select name="status" class="ad-select" style="max-width:180px;">
            <option value="">All statuses</option>
            @foreach (['pending', 'active', 'inactive', 'sold'] as $status)
                <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
            @endforeach
        </select>
        <button type="submit" class="ad-btn ad-btn-primary">Filter</button>
        <a href="{{ route('admin.products.index') }}" class="ad-btn">Clear</a>
    </form>

    <div class="ad-card">
        @if ($products->isEmpty())
            <div class="ad-empty"><i class="bi bi-box"></i> No products found.</div>
        @else
            <div class="ad-table-wrap">
                <table class="ad-table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Seller</th>
                            <th>Category</th>
                            <th>Location</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Status</th>
                            <th style="min-width:210px;">Change status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($products as $product)
                            <tr>
                                <td>
                                    <div style="display:flex;align-items:center;gap:8px;">
                                        <span style="width:36px;height:36px;border-radius:9px;overflow:hidden;display:grid;place-items:center;background:#0f3d3a;color:#5eead4;flex-shrink:0;">
                                            @if($product->image_url)
                                                <img src="{{ $product->image_url }}" alt="" style="width:100%;height:100%;object-fit:cover;">
                                            @else
                                                <i class="bi {{ $product->icon }}"></i>
                                            @endif
                                        </span>
                                        <span>
                                            <a href="{{ route('shop.show', $product) }}">{{ $product->title }}</a>
                                            <div style="font-size:0.72rem;color:#64748b;">{{ ucfirst($product->condition) }}</div>
                                        </span>
                                    </div>
                                </td>
                                <td>{{ $product->seller->name ?? '-' }}</td>
                                <td>{{ $product->category->name ?? '-' }}</td>
                                <td>{{ $product->location ?? '-' }}</td>
                                <td>৳ {{ number_format($product->price) }}</td>
                                <td>{{ $product->stock }}</td>
                                <td><span class="ad-pill ad-pill-{{ $product->status }}">{{ $product->status }}</span></td>
                                <td>
                                    <form action="{{ route('admin.products.status', $product) }}" method="POST" class="d-flex gap-1">
                                        @csrf
                                        <select name="status" class="ad-select" style="font-size:0.75rem;padding:0.3rem 0.5rem;">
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
                                        <button type="submit" class="ad-btn ad-btn-danger ad-btn-sm"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-3">{{ $products->links() }}</div>
        @endif
    </div>

</div>
@endsection
