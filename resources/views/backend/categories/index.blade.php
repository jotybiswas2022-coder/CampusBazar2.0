@extends('backend.app')

@section('title', 'Categories — Campus Bazar Admin')

@section('content')
<div class="ad-page">

    <div class="ad-head">
        <div>
            <h1 class="ad-title">Categories</h1>
            <p class="ad-sub">These groups show on the home page and the shop filter.</p>
        </div>
    </div>

    @include('backend.partials.flash')

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="ad-card">
                @if ($categories->isEmpty())
                    <div class="ad-empty"><i class="bi bi-tags"></i> No categories yet.</div>
                @else
                    <div class="ad-table-wrap">
                        <table class="ad-table">
                            <thead>
                                <tr><th>Name</th><th>Icon</th><th>Products</th><th style="min-width:250px;">Update</th><th></th></tr>
                            </thead>
                            <tbody>
                                @foreach ($categories as $category)
                                    <tr>
                                        <td style="font-weight:600;">{{ $category->name }}</td>
                                        <td><i class="bi {{ $category->icon }}"></i></td>
                                        <td>{{ $category->products_count }}</td>
                                        <td>
                                            <form action="{{ route('admin.categories.update', $category) }}" method="POST" class="d-flex gap-1">
                                                @csrf
                                                @method('PUT')
                                                <input type="text" name="name" value="{{ $category->name }}" class="ad-input" style="font-size:0.78rem;padding:0.3rem 0.5rem;">
                                                <input type="text" name="icon" value="{{ $category->icon }}" class="ad-input" style="font-size:0.78rem;padding:0.3rem 0.5rem;max-width:130px;">
                                                <button type="submit" class="ad-btn ad-btn-sm">Save</button>
                                            </form>
                                        </td>
                                        <td>
                                            <form action="{{ route('admin.categories.destroy', $category) }}" method="POST"
                                                  onsubmit="return confirm('Delete this category? Products stay, but lose the category.')">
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
                @endif
            </div>
        </div>

        <div class="col-lg-4">
            <div class="ad-card">
                <h2 class="ad-card-title mb-3">Add category</h2>
                <form action="{{ route('admin.categories.store') }}" method="POST">
                    @csrf
                    <div class="mb-2">
                        <label class="ad-label">Name</label>
                        <input type="text" name="name" class="ad-input" placeholder="e.g. Sports Gear" required>
                    </div>
                    <div class="mb-3">
                        <label class="ad-label">Bootstrap icon class</label>
                        <input type="text" name="icon" class="ad-input" value="bi-book" placeholder="bi-book">
                        <div style="font-size:0.72rem;color:#64748b;margin-top:0.3rem;">
                            Use any class from bootstrap-icons, for example bi-calculator.
                        </div>
                    </div>
                    <button type="submit" class="ad-btn ad-btn-primary w-100">Add category</button>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection
