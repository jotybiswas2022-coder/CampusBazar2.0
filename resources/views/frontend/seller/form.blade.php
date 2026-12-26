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
                    <form action="{{ $editing ? route('seller.update', $product) : route('seller.store') }}" method="POST" enctype="multipart/form-data">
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
                            <label for="image">Product photo</label>
                            <div class="cb-upload">
                                <div class="cb-upload-preview" id="cbUploadPreview">
                                    @if($product->image_url)
                                        <img src="{{ $product->image_url }}" alt="{{ $product->title }}">
                                    @else
                                        <i class="bi bi-image"></i>
                                    @endif
                                </div>
                                <div class="cb-upload-body">
                                    <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" class="cb-upload-input">
                                    <label for="image" class="cb-upload-btn"><i class="bi bi-cloud-arrow-up"></i> Choose photo</label>
                                    <div class="cb-upload-hint">
                                        JPG, PNG or WEBP, max 2 MB. Square photo looks best.
                                        @if($editing && $product->image)
                                            Upload a new photo to replace the current one.
                                        @endif
                                    </div>
                                    <div class="cb-upload-name" id="cbUploadName">{{ $product->image ? 'Current: ' . $product->image : 'No photo selected' }}</div>
                                </div>
                            </div>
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

<style>
    .cb-upload {
        display: flex;
        gap: 1rem;
        align-items: center;
        padding: 0.9rem;
        border: 1.5px dashed #CBD5E1;
        border-radius: 14px;
        background: #F8FAFC;
        transition: border-color 0.2s ease, background 0.2s ease;
    }
    .cb-upload:hover { border-color: #0F766E; background: #F0FDFA; }
    .cb-upload-preview {
        width: 84px;
        height: 84px;
        border-radius: 12px;
        overflow: hidden;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        background: #CCFBF1;
        color: #0F766E;
        font-size: 2rem;
        border: 1px solid #E2E8F0;
    }
    .cb-upload-preview img { width: 100%; height: 100%; object-fit: cover; }
    .cb-upload-body { min-width: 0; }
    .cb-page .cb-field .cb-upload-input { display: none !important; }
    .cb-upload-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        cursor: pointer;
        padding: 0.55rem 1rem;
        border-radius: 10px;
        border: 1.5px solid #0F766E;
        color: #0F766E;
        background: #fff;
        font-size: 0.85rem;
        font-weight: 600;
        transition: all 0.2s ease;
        margin: 0 !important;
    }
    .cb-upload-btn:hover { background: #0F766E; color: #fff; }
    .cb-upload-hint { font-size: 0.76rem; color: #64748B; margin-top: 0.45rem; line-height: 1.4; }
    .cb-upload-name { font-size: 0.74rem; color: #0F766E; font-weight: 600; margin-top: 0.3rem; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    @media (max-width: 575.98px) {
        .cb-upload { align-items: flex-start; }
        .cb-upload-preview { width: 68px; height: 68px; font-size: 1.6rem; }
    }
</style>

<script>
    (function () {
        var input = document.getElementById('image');
        var preview = document.getElementById('cbUploadPreview');
        var nameEl = document.getElementById('cbUploadName');
        if (!input) return;
        input.addEventListener('change', function () {
            var file = input.files && input.files[0];
            if (!file) return;
            nameEl.textContent = file.name;
            var reader = new FileReader();
            reader.onload = function (e) {
                preview.innerHTML = '<img src="' + e.target.result + '" alt="Preview">';
            };
            reader.readAsDataURL(file);
        });
    })();
</script>
@endsection
