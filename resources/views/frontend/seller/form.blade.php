@extends('frontend.app')

@section('title', $product->exists ? 'Edit Listing — Campus Bazar' : 'Sell an Item — Campus Bazar')

@section('content')
@php $editing = $product->exists; @endphp

<div class="cb-page">
    <div class="container">

        <div class="cb-crumb">
            <a href="{{ url('/') }}">Home</a> <i class="bi bi-chevron-right"></i>
            <a href="{{ route('seller.products') }}">My listings</a> <i class="bi bi-chevron-right"></i>
            <span>{{ $editing ? 'Edit' : 'New listing' }}</span>
        </div>

        <div class="cb-page-head">
            <div>
                <h1 class="cb-page-title">{{ $editing ? 'Edit listing' : 'Sell an item' }}</h1>
                <p class="cb-page-sub">Give clear details so buyers know exactly what they get.</p>
            </div>
        </div>

        @include('frontend.partials.flash')

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="cb-panel">
                    <form action="{{ $editing ? route('seller.update', $product) : route('seller.store') }}" method="POST">
                        @csrf
                        @if ($editing)
                            @method('PUT')
                        @endif

                        <div class="cb-field">
                            <label for="title">Item title</label>
                            <input type="text" id="title" name="title" value="{{ old('title', $product->title) }}"
                                   placeholder="e.g. Organic Chemistry 9th Edition" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="cb-field">
                                    <label for="category_id">Category</label>
                                    <select id="category_id" name="category_id" required>
                                        <option value="">Choose a category</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="cb-field">
                                    <label for="condition">Condition</label>
                                    <select id="condition" name="condition" required>
                                        <option value="new" @selected(old('condition', $product->condition) === 'new')>New</option>
                                        <option value="used" @selected(old('condition', $product->condition) === 'used')>Used</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="cb-field">
                                    <label for="location">Location (Bangladesh)</label>
                                    <select id="location" name="location" required>
                                        <option value="">Choose your district</option>
                                        @foreach (\App\Support\BangladeshLocations::all() as $loc)
                                            <option value="{{ $loc }}" @selected(old('location', $product->location) === $loc)>{{ $loc }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="cb-field">
                                    <label for="price">Price (৳)</label>
                                    <input type="number" id="price" name="price" min="1" value="{{ old('price', $product->price) }}" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="cb-field">
                                    <label for="old_price">Old price (৳, optional)</label>
                                    <input type="number" id="old_price" name="old_price" min="1" value="{{ old('old_price', $product->old_price) }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="cb-field">
                                    <label for="stock">Quantity in stock</label>
                                    <input type="number" id="stock" name="stock" min="1" value="{{ old('stock', $product->stock ?: 1) }}" required>
                                </div>
                            </div>
                        </div>

                        <div class="cb-field">
                            <label for="icon">Icon</label>
                            <select id="icon" name="icon">
                                @foreach (['bi-book' => 'Book', 'bi-journal-text' => 'Notebook', 'bi-calculator' => 'Calculator', 'bi-pencil' => 'Pen / Stationery', 'bi-ruler' => 'Geometry set', 'bi-lamp' => 'Lamp / Hostel item', 'bi-pc-display' => 'Device', 'bi-box' => 'Other'] as $icon => $label)
                                    <option value="{{ $icon }}" @selected(old('icon', $product->icon ?: 'bi-book') === $icon)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="cb-field">
                            <label for="description">Description</label>
                            <textarea id="description" name="description" rows="5"
                                      placeholder="Edition, condition, any marks or missing pages..." required>{{ old('description', $product->description) }}</textarea>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="cb-btn cb-btn-primary">
                                {{ $editing ? 'Save changes' : 'Publish listing' }}
                            </button>
                            <a href="{{ route('seller.products') }}" class="cb-btn cb-btn-line">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="cb-panel">
                    <h2 class="cb-panel-title">Selling tips</h2>
                    <ul style="font-size:0.85rem;color:#475569;line-height:1.8;padding-left:1.1rem;margin:0;">
                        <li>Write the exact edition and course name.</li>
                        <li>Say if pages have marks or highlighting.</li>
                        <li>Used books sell fast at 40–60% of the cover price.</li>
                        <li>Deliver inside campus to keep the fee free.</li>
                    </ul>
                </div>
                <div class="cb-alert cb-alert-success mt-3">
                    <i class="bi bi-cash-coin"></i>
                    <span>Buyers pay cash on delivery. You get paid after the handover.</span>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
