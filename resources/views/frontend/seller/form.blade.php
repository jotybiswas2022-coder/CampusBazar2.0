@extends('frontend.app')

@section('title', $product->exists ? 'Edit Listing — Campus Bazar' : 'Sell an Item — Campus Bazar')

@section('content')
@php
    $editing = $product->exists;
    $statusLabels = [
        'active' => 'Live in shop',
        'pending' => 'Pending approval',
        'sold' => 'Sold',
        'inactive' => 'Inactive',
    ];
    $initialTitle = old('title', $product->title) ?: 'Your item title';
    $initialPrice = old('price', $product->price) ?: 0;
    $initialOldPrice = old('old_price', $product->old_price) ?: 0;
    $initialStock = old('stock', $product->stock ?: 1);
    $initialLocation = old('location', $product->location) ?: 'Location';
    $initialCategory = optional($categories->firstWhere('id', old('category_id', $product->category_id)))->name ?: 'Category';
    $initialCondition = old('condition', $product->condition) === 'used' ? 'used' : 'new';
    $initialIcon = old('icon', $product->icon ?: 'bi-book');
    $initialDesc = old('description', $product->description) ?: '';
@endphp

<div class="cb-page cb-listing">
    <div class="container">

        <section class="cb-lf-hero">
            <span class="cb-lf-hero-grid"></span>
            <span class="cb-lf-hero-glow"></span>
            <div class="cb-lf-hero-inner">
                <div class="cb-lf-hero-copy">
                    <div class="cb-lf-crumb">
                        <a href="{{ url('/') }}">Home</a>
                        <i class="bi bi-chevron-right"></i>
                        <a href="{{ route('seller.products') }}">My listings</a>
                        <i class="bi bi-chevron-right"></i>
                        <span>{{ $editing ? 'Edit' : 'New listing' }}</span>
                    </div>
                    <span class="cb-lf-kicker"><i class="bi bi-pencil-square"></i> {{ $editing ? 'Edit listing' : 'New listing' }}</span>
                    <h1 class="cb-lf-h1">
                        {{ $editing ? 'Edit' : 'Sell' }} <span>{{ $editing ? 'your listing' : 'an item' }}</span>
                    </h1>
                    <p class="cb-lf-sub">Give clear details so buyers know exactly what they get.</p>
                </div>

                <div class="cb-lf-hero-actions">
                    @if ($editing)
                        <span class="cb-lf-status cb-lf-status--{{ $product->status }}">
                            <i class="bi {{ $product->status === 'active' ? 'bi-check-circle-fill' : ($product->status === 'pending' ? 'bi-hourglass-split' : ($product->status === 'sold' ? 'bi-patch-check-fill' : 'bi-dash-circle')) }}"></i>
                            {{ $statusLabels[$product->status] ?? ucfirst($product->status) }}
                        </span>
                    @endif
                    <a href="{{ route('seller.products') }}" class="cb-lf-btn cb-lf-btn--glass">
                        <i class="bi bi-arrow-left"></i> My listings
                    </a>
                </div>
            </div>
        </section>

        @include('frontend.partials.flash')

        <form action="{{ $editing ? route('seller.update', $product) : route('seller.store') }}"
              method="POST" enctype="multipart/form-data" class="row g-4 cb-lf-row">
            @csrf
            @if ($editing)
                @method('PUT')
            @endif

            <div class="col-lg-8">
                <div class="cb-lf-card">

                    {{-- Step 1 --}}
                    <div class="cb-lf-card-head">
                        <span class="cb-lf-step">1</span>
                        <div>
                            <h2>Basic details</h2>
                            <p>Name, category, condition and where the item is.</p>
                        </div>
                    </div>

                    <div class="cb-field">
                        <label for="title">Item title</label>
                        <input type="text" id="title" name="title" value="{{ old('title', $product->title) }}"
                               placeholder="e.g. Organic Chemistry 9th Edition" maxlength="255" required>
                    </div>

                    <div class="row g-3">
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

                    <div class="cb-lf-divider"></div>

                    {{-- Step 2 --}}
                    <div class="cb-lf-card-head">
                        <span class="cb-lf-step">2</span>
                        <div>
                            <h2>Price &amp; stock</h2>
                            <p>Set your price. Add an old price to show a discount badge.</p>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="cb-field">
                                <label for="price">Price (৳)</label>
                                <div class="cb-lf-input-icon">
                                    <span>৳</span>
                                    <input type="number" id="price" name="price" min="1" max="1000000"
                                           value="{{ old('price', $product->price) }}" required>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="cb-field">
                                <label for="old_price">Old price (৳, optional)</label>
                                <div class="cb-lf-input-icon">
                                    <span>৳</span>
                                    <input type="number" id="old_price" name="old_price" min="1" max="1000000"
                                           value="{{ old('old_price', $product->old_price) }}"
                                           placeholder="Original price">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="cb-field">
                                <label for="stock">Quantity in stock</label>
                                <div class="cb-lf-input-icon">
                                    <i class="bi bi-box-seam"></i>
                                    <input type="number" id="stock" name="stock" min="1" max="10000"
                                           value="{{ old('stock', $product->stock ?: 1) }}" required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="cb-lf-divider"></div>

                    {{-- Step 3 --}}
                    <div class="cb-lf-card-head">
                        <span class="cb-lf-step">3</span>
                        <div>
                            <h2>Photo &amp; icon</h2>
                            <p>A real photo sells faster. The icon shows when there is no photo.</p>
                        </div>
                    </div>

                    <div class="cb-field">
                        <label for="image">Product photo</label>
                        <div class="cb-upload">
                            <div class="cb-upload-preview" id="cbUploadPreview">
                                @if ($product->image_url)
                                    <img src="{{ $product->image_url }}" alt="{{ $product->title }}">
                                @else
                                    <i class="bi {{ $initialIcon }}"></i>
                                @endif
                            </div>
                            <div class="cb-upload-body">
                                <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" class="cb-upload-input">
                                <label for="image" class="cb-upload-btn"><i class="bi bi-cloud-arrow-up"></i> Choose photo</label>
                                <div class="cb-upload-hint">
                                    JPG, PNG or WEBP, max 2 MB. Square photo looks best.
                                    @if ($editing && $product->image)
                                        Upload a new photo to replace the current one.
                                    @endif
                                </div>
                                <div class="cb-upload-name" id="cbUploadName">{{ $product->image ? 'Current: ' . $product->image : 'No photo selected' }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="cb-field">
                        <label for="icon">Icon (used when there is no photo)</label>
                        <select id="icon" name="icon">
                            @foreach (['bi-book' => 'Book', 'bi-journal-text' => 'Notebook', 'bi-calculator' => 'Calculator', 'bi-pencil' => 'Pen / Stationery', 'bi-ruler' => 'Geometry set', 'bi-lamp' => 'Lamp / Hostel item', 'bi-pc-display' => 'Device', 'bi-box' => 'Other'] as $icon => $label)
                                <option value="{{ $icon }}" @selected($initialIcon === $icon)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="cb-lf-divider"></div>

                    {{-- Step 4 --}}
                    <div class="cb-lf-card-head">
                        <span class="cb-lf-step">4</span>
                        <div>
                            <h2>Description</h2>
                            <p>Edition, condition, any marks or missing pages.</p>
                        </div>
                    </div>

                    <div class="cb-field">
                        <label for="description">About this item</label>
                        <textarea id="description" name="description" rows="5" maxlength="2000"
                                  placeholder="Edition, condition, any marks or missing pages..." required>{{ old('description', $product->description) }}</textarea>
                        <div class="cb-lf-counter"><span id="cbLfChar">{{ mb_strlen($initialDesc) }}</span> / 2000</div>
                    </div>

                    <div class="cb-lf-actions">
                        <button type="submit" class="cb-btn cb-btn-primary cb-lf-submit">
                            <i class="bi {{ $editing ? 'bi-check2-circle' : 'bi-cloud-upload' }}"></i>
                            {{ $editing ? 'Save changes' : 'Publish listing' }}
                        </button>
                        <a href="{{ route('seller.products') }}" class="cb-btn cb-btn-line cb-lf-cancel">Cancel</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="cb-lf-side">
                    <div class="cb-lf-preview">
                        <span class="cb-lf-preview-label"><i class="bi bi-eye"></i> Live preview</span>
                        <div class="cb-lf-preview-card">
                            <div class="cb-lf-preview-media" id="cbLfPreviewMedia">
                                @if ($product->image_url)
                                    <img id="cbLfPreviewImg" src="{{ $product->image_url }}" alt="Preview">
                                @else
                                    <img id="cbLfPreviewImg" alt="Preview" style="display:none;">
                                    <i id="cbLfPreviewIcon" class="bi {{ $initialIcon }}"></i>
                                @endif
                                <span class="cb-lf-cond {{ $initialCondition === 'used' ? 'is-used' : 'is-new' }}" id="cbLfPreviewCond">
                                    {{ $initialCondition === 'used' ? 'Used' : 'New' }}
                                </span>
                                <span class="cb-lf-off" id="cbLfPreviewOff" style="display:none;">-0%</span>
                            </div>
                            <div class="cb-lf-preview-body">
                                <div class="cb-lf-preview-tags">
                                    <span class="cb-lf-pcat" id="cbLfPreviewCat">{{ $initialCategory }}</span>
                                    <span class="cb-lf-ploc"><i class="bi bi-geo-alt-fill"></i> <span id="cbLfPreviewLoc">{{ $initialLocation }}</span></span>
                                </div>
                                <h3 class="cb-lf-ptitle" id="cbLfPreviewTitle">{{ $initialTitle }}</h3>
                                <div class="cb-lf-pmeta">
                                    <div class="cb-lf-pprice">
                                        <strong id="cbLfPreviewPrice">৳ {{ number_format((int) $initialPrice) }}</strong>
                                        <s id="cbLfPreviewOld" style="{{ (int) $initialOldPrice > (int) $initialPrice ? '' : 'display:none;' }}">৳ {{ number_format((int) $initialOldPrice) }}</s>
                                    </div>
                                    <span class="cb-lf-pstock"><i class="bi bi-box-seam"></i> <span id="cbLfPreviewStock">{{ $initialStock }}</span> in stock</span>
                                </div>
                            </div>
                        </div>
                        <p class="cb-lf-preview-note">
                            <i class="bi bi-info-circle"></i> This is how buyers see your card in the shop.
                        </p>
                    </div>

                    <div class="cb-lf-tips">
                        <h2><i class="bi bi-lightbulb"></i> Selling tips</h2>
                        <ul>
                            <li>Write the exact edition and course name.</li>
                            <li>Say if pages have marks or highlighting.</li>
                            <li>Used books sell fast at 40–60% of the cover price.</li>
                            <li>Deliver inside campus to keep the fee free.</li>
                        </ul>
                    </div>

                    <div class="cb-lf-note cb-lf-note--cod">
                        <i class="bi bi-cash-coin"></i>
                        <span>Buyers pay cash on delivery. You get paid after the handover.</span>
                    </div>

                    @if ($editing && ! auth()->user()->is_admin)
                        <div class="cb-lf-note">
                            <i class="bi bi-shield-check"></i>
                            <span>Saving changes sends the listing for admin approval again.</span>
                        </div>
                    @endif
                </div>
            </div>
        </form>

    </div>
</div>

<style>
    .cb-page.cb-listing {
        padding: 1.35rem 0 3.25rem;
        background:
            radial-gradient(900px 320px at 12% 0%, rgba(204, 251, 241, 0.55), transparent 65%),
            #F8FAFC;
    }

    /* ---------- Hero ---------- */
    .cb-lf-hero {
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
    .cb-lf-hero-grid {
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
    .cb-lf-hero-glow {
        position: absolute;
        width: 260px;
        height: 260px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(94, 234, 212, 0.45), rgba(94, 234, 212, 0) 70%);
        bottom: -150px;
        left: 32%;
        pointer-events: none;
    }
    .cb-lf-hero-inner {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1.5rem;
        flex-wrap: wrap;
    }
    .cb-lf-hero-copy { min-width: 0; flex: 1 1 320px; }
    .cb-lf-crumb {
        display: flex;
        align-items: center;
        gap: 0.4rem;
        flex-wrap: wrap;
        font-size: 0.76rem;
        color: rgba(255, 255, 255, 0.65);
        margin-bottom: 0.75rem;
    }
    .cb-lf-crumb a { color: #A7F3D0; text-decoration: none; }
    .cb-lf-crumb a:hover { color: #fff; }
    .cb-lf-crumb i { font-size: 0.6rem; opacity: 0.7; }
    .cb-lf-crumb span { color: #fff; font-weight: 600; }
    .cb-lf-kicker {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        font-size: 0.66rem;
        font-weight: 800;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: #FDE68A;
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.16);
        border-radius: 999px;
        padding: 0.3rem 0.75rem;
    }
    .cb-lf-kicker i { color: #F59E0B; font-size: 0.7rem; }
    .cb-page .cb-lf-h1 {
        font-size: clamp(1.7rem, 3.4vw, 2.45rem);
        font-weight: 800;
        line-height: 1.1;
        letter-spacing: -0.03em;
        margin: 0.75rem 0 0.55rem;
        color: #fff;
    }
    .cb-lf-h1 span { color: #FBBF24; white-space: nowrap; }
    .cb-lf-sub {
        font-size: 0.9rem;
        line-height: 1.65;
        color: rgba(255, 255, 255, 0.78);
        margin: 0;
        max-width: 48ch;
    }
    .cb-lf-hero-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.5rem;
    }
    .cb-lf-status {
        display: inline-flex;
        align-items: center;
        gap: 0.32rem;
        font-size: 0.7rem;
        font-weight: 800;
        padding: 0.4rem 0.75rem;
        border-radius: 999px;
        white-space: nowrap;
    }
    .cb-lf-status i { font-size: 0.7rem; }
    .cb-lf-status--active { background: #fff; color: #0F766E; }
    .cb-lf-status--pending { background: #FEF3C7; color: #B45309; }
    .cb-lf-status--sold { background: #0F172A; color: #FDE68A; }
    .cb-lf-status--inactive { background: #F1F5F9; color: #475569; }
    .cb-page .cb-lf-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.4rem;
        height: 42px;
        padding: 0 1.05rem;
        border-radius: 13px;
        font-size: 0.82rem;
        font-weight: 700;
        text-decoration: none;
        white-space: nowrap;
        transition: transform 0.2s ease, background 0.2s ease;
    }
    .cb-page .cb-lf-btn--glass {
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.24);
        color: #fff;
    }
    .cb-page .cb-lf-btn--glass:hover { background: rgba(255, 255, 255, 0.2); color: #fff; transform: translateY(-2px); }

    /* ---------- Form layout ---------- */
    .cb-lf-row { margin-top: 1.25rem; }
    .cb-lf-card {
        background: #fff;
        border: 1px solid #E2E8F0;
        border-radius: 24px;
        padding: 1.4rem 1.5rem 1.5rem;
        box-shadow: 0 18px 40px rgba(15, 23, 42, 0.07);
    }
    .cb-lf-card-head {
        display: flex;
        align-items: flex-start;
        gap: 0.65rem;
        margin-bottom: 0.95rem;
    }
    .cb-lf-step {
        width: 30px;
        height: 30px;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        border-radius: 10px;
        background: linear-gradient(135deg, #0F766E, #0D5F5A);
        color: #fff;
        font-size: 0.8rem;
        font-weight: 800;
        box-shadow: 0 6px 14px rgba(15, 118, 110, 0.25);
    }
    .cb-lf-card-head h2 {
        font-size: 1.02rem;
        font-weight: 800;
        margin: 0;
        color: #0B1220;
        line-height: 1.3;
    }
    .cb-lf-card-head p {
        margin: 0.15rem 0 0;
        font-size: 0.78rem;
        color: #64748B;
        line-height: 1.45;
    }
    .cb-lf-divider {
        height: 1px;
        background: #F1F5F9;
        margin: 1.15rem 0;
    }
    .cb-lf-card .cb-field { margin-bottom: 0.9rem; }
    .cb-lf-card .row.g-3 { --bs-gutter-y: 0; }
    .cb-lf-card .cb-field label {
        font-size: 0.74rem;
        font-weight: 700;
        letter-spacing: 0.02em;
        color: #334155;
        margin-bottom: 0.4rem;
    }
    .cb-page.cb-listing .cb-lf-card .cb-field input,
    .cb-page.cb-listing .cb-lf-card .cb-field select,
    .cb-page.cb-listing .cb-lf-card .cb-field textarea {
        border: 1px solid #E2E8F0;
        border-radius: 12px;
        padding: 0.68rem 0.85rem;
        font-size: 0.9rem;
        background: #F8FAFC;
        transition: border-color 0.15s ease, box-shadow 0.15s ease, background 0.15s ease;
    }
    .cb-page.cb-listing .cb-lf-card .cb-field input:focus,
    .cb-page.cb-listing .cb-lf-card .cb-field select:focus,
    .cb-page.cb-listing .cb-lf-card .cb-field textarea:focus {
        outline: none;
        background: #fff;
        border-color: #14B8A6;
        box-shadow: 0 0 0 4px rgba(20, 184, 166, 0.12);
    }
    .cb-page.cb-listing .cb-lf-card .cb-field textarea { min-height: 128px; line-height: 1.65; }

    .cb-lf-input-icon { position: relative; }
    .cb-lf-input-icon > span,
    .cb-lf-input-icon > i {
        position: absolute;
        left: 0.8rem;
        top: 50%;
        transform: translateY(-50%);
        font-size: 0.85rem;
        font-weight: 700;
        color: #0F766E;
        pointer-events: none;
        z-index: 1;
    }
    .cb-lf-input-icon > i { font-size: 0.9rem; font-weight: 400; }
    .cb-page.cb-listing .cb-lf-card .cb-lf-input-icon input { padding-left: 2rem; }

    .cb-lf-counter {
        text-align: right;
        font-size: 0.7rem;
        color: #94A3B8;
        margin-top: 0.35rem;
    }

    /* Upload */
    .cb-upload {
        display: flex;
        gap: 1rem;
        align-items: center;
        padding: 0.85rem;
        border: 1.5px dashed #CBD5E1;
        border-radius: 16px;
        background: #F8FAFC;
        transition: border-color 0.2s ease, background 0.2s ease;
    }
    .cb-upload:hover { border-color: #0F766E; background: #F0FDFA; }
    .cb-upload-preview {
        width: 86px;
        height: 86px;
        border-radius: 14px;
        overflow: hidden;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        background: linear-gradient(140deg, #F0FDFA, #CCFBF1);
        color: #0F766E;
        font-size: 2rem;
        border: 1px solid #E2E8F0;
    }
    .cb-upload-preview img { width: 100%; height: 100%; object-fit: cover; }
    .cb-upload-body { min-width: 0; }
    .cb-page .cb-lf-card .cb-field .cb-upload-input { display: none !important; }
    .cb-upload-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        cursor: pointer;
        padding: 0.5rem 0.95rem;
        border-radius: 11px;
        border: 1.5px solid #0F766E;
        color: #0F766E !important;
        background: #fff;
        font-size: 0.82rem;
        font-weight: 700;
        transition: all 0.2s ease;
        margin: 0 !important;
    }
    .cb-lf-card .cb-field label.cb-upload-btn {
        display: inline-flex;
        width: auto;
        margin: 0 !important;
        font-size: 0.82rem;
        letter-spacing: 0;
        color: #0F766E;
    }
    .cb-lf-card .cb-field label.cb-upload-btn:hover { background: #0F766E; color: #fff !important; }
    .cb-upload-hint { font-size: 0.74rem; color: #64748B; margin-top: 0.45rem; line-height: 1.45; }
    .cb-upload-name {
        font-size: 0.72rem;
        color: #0F766E;
        font-weight: 600;
        margin-top: 0.3rem;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    /* Actions */
    .cb-lf-actions {
        display: flex;
        align-items: center;
        gap: 0.55rem;
        flex-wrap: wrap;
        margin-top: 1.3rem;
        padding-top: 1.15rem;
        border-top: 1px solid #F1F5F9;
    }
    .cb-page .cb-lf-submit {
        min-width: 170px;
        min-height: 46px;
        border-radius: 13px;
        font-weight: 800;
        font-size: 0.88rem;
        background: linear-gradient(135deg, #0F766E, #0D5F5A);
        color: #fff;
        box-shadow: 0 10px 22px rgba(15, 118, 110, 0.28);
    }
    .cb-page .cb-lf-submit:hover { color: #fff; filter: brightness(1.07); transform: translateY(-1px); }
    .cb-page .cb-lf-cancel {
        min-height: 46px;
        border-radius: 13px;
        font-size: 0.85rem;
        font-weight: 600;
        padding: 0 1.2rem;
    }

    /* ---------- Sidebar ---------- */
    .cb-lf-side {
        position: sticky;
        top: 92px;
        display: flex;
        flex-direction: column;
        gap: 0.9rem;
    }
    .cb-lf-preview {
        background: #fff;
        border: 1px solid #E2E8F0;
        border-radius: 22px;
        padding: 0.9rem;
        box-shadow: 0 18px 40px rgba(15, 23, 42, 0.07);
    }
    .cb-lf-preview-label {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        font-size: 0.64rem;
        font-weight: 800;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        color: #0F766E;
        background: #F0FDFA;
        border: 1px solid #CCFBF1;
        border-radius: 999px;
        padding: 0.24rem 0.6rem;
        margin-bottom: 0.65rem;
    }
    .cb-lf-preview-card {
        border: 1px solid #E2E8F0;
        border-radius: 16px;
        overflow: hidden;
        background: #fff;
    }
    .cb-lf-preview-media {
        position: relative;
        aspect-ratio: 4 / 3;
        background: linear-gradient(140deg, #F0FDFA, #CCFBF1);
        display: grid;
        place-items: center;
        overflow: hidden;
    }
    .cb-lf-preview-media img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .cb-lf-preview-media > i { font-size: 3rem; color: #0F766E; opacity: 0.78; }
    .cb-lf-cond {
        position: absolute;
        top: 0.5rem;
        left: 0.5rem;
        font-size: 0.58rem;
        font-weight: 800;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        padding: 0.22rem 0.5rem;
        border-radius: 999px;
        box-shadow: 0 4px 10px rgba(15, 23, 42, 0.16);
    }
    .cb-lf-cond.is-used { background: linear-gradient(135deg, #F59E0B, #D97706); color: #0F172A; }
    .cb-lf-cond.is-new { background: #0F766E; color: #fff; }
    .cb-lf-off {
        position: absolute;
        top: 0.5rem;
        right: 0.5rem;
        font-size: 0.58rem;
        font-weight: 800;
        padding: 0.22rem 0.48rem;
        border-radius: 999px;
        background: #0F172A;
        color: #FDE68A;
    }
    .cb-lf-preview-body { padding: 0.75rem 0.8rem 0.85rem; display: flex; flex-direction: column; gap: 0.42rem; }
    .cb-lf-preview-tags { display: flex; align-items: center; gap: 0.32rem; flex-wrap: wrap; }
    .cb-lf-pcat {
        font-size: 0.56rem;
        font-weight: 800;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: #0F766E;
        background: #F0FDFA;
        border: 1px solid #CCFBF1;
        border-radius: 6px;
        padding: 0.14rem 0.38rem;
        white-space: nowrap;
    }
    .cb-lf-ploc {
        display: inline-flex;
        align-items: center;
        gap: 0.2rem;
        font-size: 0.64rem;
        color: #64748B;
        min-width: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .cb-lf-ploc i { color: #14B8A6; font-size: 0.6rem; flex-shrink: 0; }
    .cb-page .cb-lf-ptitle {
        font-size: 0.9rem;
        font-weight: 700;
        line-height: 1.35;
        margin: 0;
        color: #0F172A;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        min-height: 2.7em;
        overflow-wrap: anywhere;
    }
    .cb-lf-pmeta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.4rem;
        flex-wrap: wrap;
        padding-top: 0.55rem;
        border-top: 1px solid #F1F5F9;
    }
    .cb-lf-pprice { display: flex; align-items: baseline; gap: 0.3rem; flex-wrap: wrap; }
    .cb-lf-pprice strong {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        font-size: 1rem;
        font-weight: 800;
        color: #0F766E;
        letter-spacing: -0.01em;
    }
    .cb-lf-pprice s { font-size: 0.64rem; color: #94A3B8; }
    .cb-lf-pstock {
        display: inline-flex;
        align-items: center;
        gap: 0.22rem;
        font-size: 0.62rem;
        font-weight: 600;
        color: #475569;
        background: #F8FAFC;
        border: 1px solid #E2E8F0;
        border-radius: 999px;
        padding: 0.2rem 0.48rem;
        white-space: nowrap;
    }
    .cb-lf-pstock i { color: #0F766E; font-size: 0.62rem; }
    .cb-lf-preview-note {
        display: flex;
        align-items: center;
        gap: 0.32rem;
        margin: 0.6rem 0 0;
        font-size: 0.68rem;
        color: #64748B;
    }

    .cb-lf-tips {
        background: #fff;
        border: 1px solid #E2E8F0;
        border-radius: 18px;
        padding: 0.95rem 1.05rem;
        box-shadow: 0 10px 26px rgba(15, 23, 42, 0.05);
    }
    .cb-lf-tips h2 {
        display: flex;
        align-items: center;
        gap: 0.4rem;
        font-size: 0.86rem;
        font-weight: 800;
        margin: 0 0 0.5rem;
        color: #0B1220;
    }
    .cb-lf-tips h2 i { color: #F59E0B; }
    .cb-lf-tips ul {
        margin: 0;
        padding-left: 1.05rem;
        font-size: 0.78rem;
        color: #475569;
        line-height: 1.75;
    }
    .cb-lf-tips li::marker { color: #0F766E; }
    .cb-lf-note {
        display: flex;
        align-items: flex-start;
        gap: 0.5rem;
        padding: 0.7rem 0.85rem;
        background: #F0FDFA;
        border: 1px solid #CCFBF1;
        border-radius: 13px;
        font-size: 0.76rem;
        line-height: 1.5;
        color: #0F766E;
    }
    .cb-lf-note i { margin-top: 2px; flex-shrink: 0; }
    .cb-lf-note--cod { background: #ECFDF5; border-color: #BBF7D0; color: #15803D; }

    /* ---------- Responsive ---------- */
    @media (max-width: 991.98px) {
        .cb-lf-hero { padding: 1.6rem 1.5rem; border-radius: 20px; }
        .cb-lf-side { position: static; }
        .cb-lf-preview { order: 3; }
        .cb-lf-tips { order: 1; }
        .cb-lf-note { order: 2; }
    }
    @media (max-width: 767.98px) {
        .cb-page.cb-listing { padding: 0.9rem 0 2.5rem; }
        .cb-listing .container { padding-left: 1rem; padding-right: 1rem; }
        .cb-lf-hero { padding: 1.3rem 1.15rem; border-radius: 18px; }
        .cb-lf-h1 { font-size: 1.55rem; }
        .cb-lf-sub { font-size: 0.82rem; }
        .cb-lf-card { padding: 1.05rem 1rem 1.15rem; border-radius: 18px; }
        .cb-lf-row { margin-top: 1rem; }
        .cb-lf-card .row.g-3 { --bs-gutter-y: 0rem; }
        .cb-lf-divider { margin: 1rem 0; }
    }
    @media (max-width: 575.98px) {
        .cb-listing .container { padding-left: 1.1rem; padding-right: 1.1rem; }
        .cb-lf-hero-actions { width: 100%; }
        .cb-page .cb-lf-btn { height: 40px; font-size: 0.78rem; flex: 1 1 auto; }
        .cb-lf-status { font-size: 0.64rem; padding: 0.34rem 0.62rem; }
        .cb-lf-card-head { gap: 0.5rem; margin-bottom: 0.75rem; }
        .cb-lf-step { width: 26px; height: 26px; font-size: 0.72rem; border-radius: 8px; }
        .cb-lf-card-head h2 { font-size: 0.94rem; }
        .cb-lf-card-head p { font-size: 0.72rem; }
        .cb-page.cb-listing .cb-lf-card .cb-field input,
        .cb-page.cb-listing .cb-lf-card .cb-field select,
        .cb-page.cb-listing .cb-lf-card .cb-field textarea { font-size: 16px; padding: 0.62rem 0.75rem; }
        .cb-page.cb-listing .cb-lf-card .cb-lf-input-icon input { padding-left: 1.85rem; }
        .cb-upload { align-items: flex-start; padding: 0.7rem; gap: 0.7rem; border-radius: 14px; }
        .cb-upload-preview { width: 64px; height: 64px; font-size: 1.5rem; border-radius: 11px; }
        .cb-upload-hint { font-size: 0.68rem; }
        .cb-upload-btn { font-size: 0.76rem; padding: 0.45rem 0.8rem; }
        .cb-lf-actions { gap: 0.45rem; margin-top: 1rem; padding-top: 0.95rem; }
        .cb-page .cb-lf-submit { flex: 1 1 100%; min-height: 44px; font-size: 0.84rem; }
        .cb-page .cb-lf-cancel { flex: 1 1 100%; min-height: 42px; font-size: 0.8rem; }
        .cb-lf-preview { padding: 0.75rem; border-radius: 18px; }
        .cb-lf-tips { padding: 0.85rem 0.9rem; }
        .cb-lf-tips ul { font-size: 0.74rem; }
        .cb-lf-note { font-size: 0.72rem; }
    }
</style>

<script>
    (function () {
        var byId = function (id) { return document.getElementById(id); };
        var title = byId('title'), price = byId('price'), oldPrice = byId('old_price');
        var stock = byId('stock'), location = byId('location'), category = byId('category_id');
        var condition = byId('condition'), icon = byId('icon'), description = byId('description');
        var fileInput = byId('image'), previewThumb = byId('cbUploadPreview'), nameEl = byId('cbUploadName');

        var money = function (n) { return '৳ ' + Number(n || 0).toLocaleString('en-US'); };

        function refresh() {
            var titleVal = (title.value || '').trim();
            byId('cbLfPreviewTitle').textContent = titleVal || 'Your item title';

            var p = parseInt(price.value, 10) || 0;
            var op = parseInt(oldPrice.value, 10) || 0;
            byId('cbLfPreviewPrice').textContent = money(p);

            var oldEl = byId('cbLfPreviewOld');
            var offEl = byId('cbLfPreviewOff');
            if (op > p && p > 0) {
                oldEl.textContent = money(op);
                oldEl.style.display = '';
                offEl.textContent = '-' + Math.round((1 - p / op) * 100) + '%';
                offEl.style.display = '';
            } else {
                oldEl.style.display = 'none';
                offEl.style.display = 'none';
            }

            var s = parseInt(stock.value, 10) || 0;
            byId('cbLfPreviewStock').textContent = s > 0 ? s : 0;

            byId('cbLfPreviewLoc').textContent = location.value || 'Location';
            var catOpt = category.options[category.selectedIndex];
            byId('cbLfPreviewCat').textContent = (catOpt && catOpt.value) ? catOpt.text : 'Category';

            var condEl = byId('cbLfPreviewCond');
            var isUsed = condition.value === 'used';
            condEl.textContent = isUsed ? 'Used' : 'New';
            condEl.className = 'cb-lf-cond ' + (isUsed ? 'is-used' : 'is-new');

            var iconEl = byId('cbLfPreviewIcon');
            if (iconEl) iconEl.className = 'bi ' + (icon.value || 'bi-book');
        }

        [title, price, oldPrice, stock, location, category, condition, icon].forEach(function (el) {
            if (el) el.addEventListener('input', refresh);
            if (el) el.addEventListener('change', refresh);
        });
        refresh();

        if (description) {
            var counter = byId('cbLfChar');
            description.addEventListener('input', function () {
                counter.textContent = description.value.length;
            });
        }

        if (fileInput) {
            fileInput.addEventListener('change', function () {
                var file = fileInput.files && fileInput.files[0];
                if (!file) return;
                nameEl.textContent = file.name;
                var reader = new FileReader();
                reader.onload = function (e) {
                    previewThumb.innerHTML = '<img src="' + e.target.result + '" alt="Preview">';
                    var media = byId('cbLfPreviewMedia');
                    var img = byId('cbLfPreviewImg');
                    if (!img) {
                        img = document.createElement('img');
                        img.id = 'cbLfPreviewImg';
                        img.alt = 'Preview';
                        media.insertBefore(img, media.firstChild);
                    }
                    var iconInMedia = byId('cbLfPreviewIcon');
                    if (iconInMedia) iconInMedia.style.display = 'none';
                    img.src = e.target.result;
                    img.style.display = '';
                };
                reader.readAsDataURL(file);
            });
        }
    })();
</script>
@endsection
