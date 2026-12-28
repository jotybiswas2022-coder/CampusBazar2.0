@extends('backend.app')

@section('title', 'Categories — Campus Bazar Admin')

@section('content')
@php
    $totalCategories = $categories->count();
    $totalProducts   = $categories->sum('products_count');
    $emptyCategories = $categories->where('products_count', 0)->count();
@endphp

<div class="ad-page cat-page">

    {{-- Hero --}}
    <section class="cat-hero">
        <span class="cat-hero-grid"></span>
        <span class="cat-hero-glow"></span>
        <div class="cat-hero-inner">
            <div class="cat-hero-copy">
                <span class="cat-hero-kicker"><span class="cat-dot"></span> Catalog management</span>
                <h1 class="cat-hero-title">
                    Categories <span>{{ $totalCategories }}</span>
                </h1>
                <p class="cat-hero-sub">Group products on the home page and the shop filter.</p>
                <div class="cat-hero-stats">
                    <span><i class="bi bi-tags"></i> {{ $totalCategories }} categories</span>
                    <span><i class="bi bi-box-seam"></i> {{ $totalProducts }} products</span>
                    <span><i class="bi bi-inbox"></i> {{ $emptyCategories }} empty</span>
                </div>
            </div>
            <div class="cat-hero-actions">
                <a href="#add-category-card" class="cat-hero-btn cat-hero-btn-primary">
                    <i class="bi bi-plus-lg"></i>
                    Add category
                </a>
                <a href="{{ route('shop.index') }}" class="cat-hero-btn">
                    <i class="bi bi-shop"></i>
                    View shop
                </a>
            </div>
        </div>
    </section>

    @include('backend.partials.flash')

    {{-- Add category card --}}
    <div class="ad-card cat-add-card" id="add-category-card">
        <div class="ad-card-head">
            <div>
                <h2 class="ad-card-title">Add category</h2>
                <p class="ad-card-sub">New groups show up on the home page and shop filter.</p>
            </div>
        </div>
        <form action="{{ route('admin.categories.store') }}" method="POST" class="cat-add-form">
            @csrf
            <div class="cat-add-field">
                <label class="ad-label">Name</label>
                <input type="text" name="name" class="ad-input" placeholder="e.g. Sports Gear" required>
            </div>
            <div class="cat-add-field">
                <label class="ad-label">Bootstrap icon class</label>
                <div class="icon-field">
                    <span class="icon-preview"><i class="bi bi-book"></i></span>
                    <input type="text" name="icon" class="ad-input" value="bi-book" placeholder="bi-book" data-preview>
                </div>
                <div class="cat-hint">Use any class from bootstrap-icons, for example bi-calculator.</div>
            </div>
            <div class="cat-add-submit">
                <button type="submit" class="ad-btn ad-btn-primary w-100"><i class="bi bi-plus-lg"></i> Add category</button>
            </div>
        </form>
    </div>

    {{-- Categories list --}}
    <div class="ad-card cat-list-card">
        <div class="ad-card-head">
            <div>
                <h2 class="ad-card-title">All categories</h2>
                <p class="ad-card-sub">{{ $totalCategories }} total · {{ $totalProducts }} products linked</p>
            </div>
        </div>

        @if ($categories->isEmpty())
            <div class="ad-empty"><i class="bi bi-tags"></i> No categories yet. Add one above.</div>
        @else
            <div class="cat-list">
                @foreach ($categories as $category)
                    <article class="cat-row">
                        <div class="cat-row-head">
                            <span class="cat-row-icon"><i class="bi {{ $category->icon }}"></i></span>
                            <div class="cat-row-meta">
                                <span class="cat-row-name">{{ $category->name }}</span>
                                <span class="cat-row-count">
                                    <i class="bi bi-box-seam"></i> {{ $category->products_count }} product{{ $category->products_count === 1 ? '' : 's' }}
                                </span>
                            </div>
                            <form action="{{ route('admin.categories.destroy', $category) }}" method="POST"
                                  onsubmit="return confirm('Delete this category? Products stay, but lose the category.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="ad-btn ad-btn-danger ad-btn-sm" title="Delete"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                        <form action="{{ route('admin.categories.update', $category) }}" method="POST" class="cat-row-edit">
                            @csrf
                            @method('PUT')
                            <div class="cat-edit-field">
                                <label class="ad-label">Name</label>
                                <input type="text" name="name" value="{{ $category->name }}" class="ad-input" required>
                            </div>
                            <div class="cat-edit-field">
                                <label class="ad-label">Icon</label>
                                <div class="icon-field">
                                    <span class="icon-preview"><i class="bi {{ $category->icon }}"></i></span>
                                    <input type="text" name="icon" value="{{ $category->icon }}" class="ad-input" data-preview>
                                </div>
                            </div>
                            <div class="cat-edit-submit">
                                <button type="submit" class="ad-btn ad-btn-sm ad-btn-primary"><i class="bi bi-check2"></i> Save</button>
                            </div>
                        </form>
                    </article>
                @endforeach
            </div>
        @endif
    </div>

</div>
@endsection

@section('scripts')
<script>
(function () {
    document.querySelectorAll('input[name="icon"]').forEach(function (inp) {
        var preview = inp.parentElement.querySelector('.icon-preview i');
        if (!preview) return;
        function upd() {
            var v = (inp.value || '').trim();
            preview.className = 'bi ' + (v || 'bi-book');
        }
        inp.addEventListener('input', upd);
        upd();
    });
})();
</script>
@endsection

<style>
/* ========== Categories admin ========== */
.cat-page { max-width: 1100px; margin: 0 auto; }

/* ---------- Hero ---------- */
.cat-hero {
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
.cat-hero-grid {
    position: absolute; inset: 0;
    background-image:
        linear-gradient(rgba(255,255,255,0.05) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,0.05) 1px, transparent 1px);
    background-size: 44px 44px;
    mask-image: radial-gradient(circle at 75% 20%, #000, transparent 72%);
    -webkit-mask-image: radial-gradient(circle at 75% 20%, #000, transparent 72%);
    pointer-events: none;
}
.cat-hero-glow {
    position: absolute;
    width: 240px; height: 240px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(94,234,212,0.4), rgba(94,234,212,0) 70%);
    bottom: -140px; left: 30%;
    pointer-events: none;
}
.cat-hero-inner {
    position: relative;
    display: flex; align-items: center; justify-content: space-between;
    gap: 1.25rem; flex-wrap: wrap;
}
.cat-hero-copy { min-width: 0; flex: 1 1 300px; }
.cat-hero-kicker {
    display: inline-flex; align-items: center; gap: 0.45rem;
    font-size: 0.68rem; font-weight: 800; letter-spacing: 0.12em; text-transform: uppercase;
    color: #FDE68A;
    background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.16);
    padding: 0.25rem 0.65rem; border-radius: 999px; margin-bottom: 0.65rem;
}
.cat-dot {
    width: 6px; height: 6px; border-radius: 50%;
    background: #4ADE80; box-shadow: 0 0 0 3px rgba(74,222,128,0.25);
}
.cat-hero-title {
    font-size: 1.6rem; font-weight: 800; letter-spacing: -0.02em;
    color: #fff; margin: 0 0 0.3rem; line-height: 1.2;
}
.cat-hero-title span { color: #5EEAD4; }
.cat-hero-sub { font-size: 0.9rem; color: rgba(255,255,255,0.78); margin: 0 0 0.85rem; }
.cat-hero-stats {
    display: flex; flex-wrap: wrap; gap: 0.4rem 1rem;
    font-size: 0.78rem; color: rgba(255,255,255,0.85);
}
.cat-hero-stats span { display: inline-flex; align-items: center; gap: 0.35rem; }
.cat-hero-stats i { color: #FCD34D; }
.cat-hero-actions { display: flex; flex-wrap: wrap; gap: 0.6rem; }
.cat-hero-btn {
    display: inline-flex; align-items: center; gap: 0.45rem;
    padding: 0.62rem 1.05rem; border-radius: 11px; font-size: 0.83rem; font-weight: 700;
    color: #fff; text-decoration: none;
    border: 1px solid rgba(255,255,255,0.24); background: rgba(255,255,255,0.08);
    transition: all 0.2s ease; white-space: nowrap;
}
.cat-hero-btn:hover { background: rgba(255,255,255,0.16); color: #fff; transform: translateY(-1px); }
.cat-hero-btn-primary {
    background: linear-gradient(135deg, #FBBF24 0%, #D97706 100%);
    border-color: rgba(255,255,255,0.25); color: #0F172A;
    box-shadow: 0 6px 16px rgba(245,158,11,0.35);
}
.cat-hero-btn-primary:hover { color: #0F172A; filter: brightness(1.05); }

/* ---------- Add card ---------- */
.cat-add-card { margin-bottom: 1.25rem; }
.cat-add-form {
    display: grid;
    grid-template-columns: 1fr 1fr auto;
    gap: 0.75rem 1rem;
    align-items: end;
}
.cat-add-field { min-width: 0; }
.cat-add-submit { align-self: end; }
.cat-hint { font-size: 0.72rem; color: #64748b; margin-top: 0.3rem; }

/* ---------- Icon field with preview ---------- */
.icon-field {
    display: flex; align-items: center; gap: 0.5rem;
}
.icon-preview {
    width: 38px; height: 38px; flex-shrink: 0;
    display: grid; place-items: center;
    border-radius: 9px;
    background: #0f3d3a; color: #5eead4;
    border: 1px solid rgba(255,255,255,0.1);
    font-size: 1.05rem;
}
.icon-field .ad-input { flex: 1 1 auto; min-width: 0; }

/* ---------- Category rows ---------- */
.cat-list { display: grid; gap: 0.85rem; }
.cat-row {
    background: linear-gradient(160deg, rgba(22,33,60,0.6), rgba(17,26,46,0.6));
    border: 1px solid rgba(255,255,255,0.07);
    border-radius: 14px;
    padding: 1rem 1.1rem;
    transition: all 0.2s ease;
}
.cat-row:hover { border-color: rgba(45,212,191,0.25); }
.cat-row-head {
    display: flex; align-items: center; gap: 0.75rem;
    margin-bottom: 0.85rem;
    flex-wrap: wrap;
}
.cat-row-icon {
    width: 42px; height: 42px; flex-shrink: 0;
    display: grid; place-items: center;
    border-radius: 12px;
    background: #0f3d3a; color: #5eead4;
    font-size: 1.15rem;
    border: 1px solid rgba(94,234,212,0.18);
}
.cat-row-meta { flex: 1 1 auto; min-width: 0; display: flex; flex-direction: column; gap: 0.15rem; }
.cat-row-name { font-weight: 700; color: #f1f5f9; font-size: 0.95rem; }
.cat-row-count { font-size: 0.75rem; color: #94a3b8; display: inline-flex; align-items: center; gap: 0.3rem; }
.cat-row-count i { color: #FCD34D; }
.cat-row-head form { margin: 0; }

.cat-row-edit {
    display: grid;
    grid-template-columns: 1fr 1fr auto;
    gap: 0.6rem 0.75rem;
    align-items: end;
    padding-top: 0.85rem;
    border-top: 1px solid rgba(255,255,255,0.06);
}
.cat-edit-field { min-width: 0; }
.cat-edit-submit { align-self: end; }

/* ---------- Responsive ---------- */
@media (max-width: 900px) {
    .cat-add-form { grid-template-columns: 1fr 1fr; }
    .cat-add-submit { grid-column: 1 / -1; }
    .cat-row-edit { grid-template-columns: 1fr 1fr; }
    .cat-edit-submit { grid-column: 1 / -1; }
}
@media (max-width: 767.98px) {
    .cat-hero { padding: 1.35rem 1.25rem; border-radius: 16px; }
    .cat-hero-title { font-size: 1.3rem; }
    .cat-hero-actions { width: 100%; }
    .cat-hero-actions .cat-hero-btn { flex: 1 1 auto; justify-content: center; }
    .cat-add-form { grid-template-columns: 1fr; }
    .cat-add-submit { grid-column: auto; }
    .cat-row-edit { grid-template-columns: 1fr; }
    .cat-edit-submit { grid-column: auto; }
    .cat-row { padding: 0.85rem; }
    .cat-row-icon { width: 36px; height: 36px; font-size: 1rem; }
}
@media (max-width: 480px) {
    .cat-hero { padding: 1.1rem 1rem; }
    .cat-hero-title { font-size: 1.15rem; }
}
</style>
