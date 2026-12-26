@extends('frontend.app')

@section('title', 'Campus Bazar — Books, Notes & Study Gear for Students')

@section('content')

@php
    $tiles = [
        ['bg' => '#CCFBF1', 'fg' => '#0F766E'],
        ['bg' => '#FEF3C7', 'fg' => '#B45309'],
        ['bg' => '#DCFCE7', 'fg' => '#15803D'],
        ['bg' => '#EDE9FE', 'fg' => '#6D28D9'],
        ['bg' => '#FFE4E6', 'fg' => '#BE123C'],
        ['bg' => '#CFFAFE', 'fg' => '#0E7490'],
    ];

    $reviews = [
        ['name' => 'Nusrat Jahan', 'dept' => 'BUET, CSE 2nd year', 'text' => 'The engineering math book arrived at my hostel desk the next morning. Cheaper than the shop near campus gate.', 'initial' => 'N'],
        ['name' => 'Rafiul Hasan', 'dept' => 'Dhaka College, HSC', 'text' => 'I ordered the full HSC guide set. All books were original prints and the bundle price saved me 400 taka.', 'initial' => 'R'],
        ['name' => 'Tasnim Akter', 'dept' => 'DU, Pharmacy', 'text' => 'Lab supplies are hard to find. Campus Bazar had everything in one order and delivered to the department gate.', 'initial' => 'T'],
    ];
@endphp

<div class="cb-home">

    <!-- ================= HERO ================= -->
    <section class="cb-hero">
        <div class="cb-hero-bg" aria-hidden="true">
            <span class="cb-orb cb-orb--1"></span>
            <span class="cb-orb cb-orb--2"></span>
            <span class="cb-orb cb-orb--3"></span>
            <div class="cb-hero-grid"></div>
        </div>
        <div class="container position-relative">
            <div class="row align-items-center g-4 g-lg-5">

                <div class="col-lg-6">
                    <span class="cb-eyebrow">
                        <i class="bi bi-stars"></i>
                        <span>Bangladesh's student marketplace</span>
                    </span>

                    <h1 class="cb-hero-title">
                        Your whole semester,
                        <span class="cb-mark">one campus shop.</span>
                    </h1>

                    <p class="cb-hero-sub">
                        Textbooks, notes, stationery, calculators and lab gear.
                        Ordered online, delivered to your hostel or department gate.
                    </p>

                    <form class="cb-search" action="{{ route('shop.index') }}" method="GET" role="search">
                        <div class="cb-search-box">
                            <i class="bi bi-search cb-search-icon"></i>
                            <input type="search" name="q" placeholder="Search books, notes, calculators..." aria-label="Search products">
                            <select name="category" aria-label="Category">
                                <option value="">All categories</option>
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->slug }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                            <button type="submit"><i class="bi bi-arrow-right"></i><span>Search</span></button>
                        </div>
                        <div class="cb-search-tags">
                            <span>Popular:</span>
                            <a href="{{ route('shop.index', ['q' => 'Chemistry']) }}">Organic Chemistry</a>
                            <a href="{{ route('shop.index', ['q' => 'HSC']) }}">HSC Notes</a>
                            <a href="{{ route('shop.index', ['q' => 'Calculator']) }}">Calculator</a>
                        </div>
                    </form>

                    <div class="cb-hero-cta">
                        <a href="{{ route('shop.index') }}" class="cb-btn cb-btn--amber">
                            <i class="bi bi-bag-check"></i> Shop now
                        </a>
                        <a href="{{ auth()->check() ? route('seller.create') : route('register') }}" class="cb-btn cb-btn--glass">
                            <i class="bi bi-tag"></i> Sell an item
                        </a>
                    </div>

                    <div class="cb-stats">
                        <div class="cb-stat">
                            <strong>{{ \App\Models\User::count() }}+</strong>
                            <span>Students joined</span>
                        </div>
                        <div class="cb-stat">
                            <strong>{{ \App\Models\Product::active()->count() }}</strong>
                            <span>Items for sale</span>
                        </div>
                        <div class="cb-stat">
                            <strong>COD</strong>
                            <span>Pay on delivery</span>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 cb-hero-side">
                    <div class="cb-hero-visual">
                        <div class="cb-hero-ring"></div>
                        <div class="cb-hero-ring cb-hero-ring--2"></div>

                        @php $hero = $products->first(); @endphp
                        <div class="cb-showcase">
                            <div class="cb-showcase-top">
                                <span class="cb-showcase-chip"><i class="bi bi-patch-check-fill"></i> Student seller</span>
                                <span class="cb-showcase-dots"><i class="bi bi-three-dots"></i></span>
                            </div>
                            <a href="{{ $hero ? route('shop.show', $hero) : route('shop.index') }}" class="cb-showcase-cover" aria-label="{{ $hero->title ?? 'Browse products' }}">
                                @if($hero && $hero->image_url)
                                    <img src="{{ $hero->image_url }}" alt="{{ $hero->title }}">
                                @else
                                    <i class="bi {{ $hero->icon ?? 'bi-book-half' }}"></i>
                                @endif
                            </a>
                            <h3 class="cb-showcase-title">{{ $hero->title ?? 'Your first listing' }}</h3>
                            <p class="cb-showcase-meta">{{ $hero->category->name ?? 'Sell your old books' }} &middot; {{ $hero->location ?? 'Bangladesh' }}</p>
                            <div class="cb-showcase-foot">
                                <span class="cb-showcase-price">৳ {{ number_format($hero->price ?? 0) }}</span>
                                @if($hero && $hero->old_price)
                                    <span class="cb-showcase-old">৳ {{ number_format($hero->old_price) }}</span>
                                    <span class="cb-showcase-save">-{{ round(100 - ($hero->price / $hero->old_price * 100)) }}%</span>
                                @endif
                            </div>
                        </div>

                        <div class="cb-float cb-float--rating">
                            <div class="cb-float-icon cb-float-icon--amber"><i class="bi bi-star-fill"></i></div>
                            <div>
                                <strong>4.9 / 5</strong>
                                <small>2.4k student reviews</small>
                            </div>
                        </div>

                        <div class="cb-float cb-float--delivery">
                            <div class="cb-float-icon cb-float-icon--teal"><i class="bi bi-truck"></i></div>
                            <div>
                                <strong>Free delivery</strong>
                                <small>Inside campus</small>
                            </div>
                        </div>

                        <div class="cb-float cb-float--students">
                            <div class="cb-avatars">
                                <span>N</span><span>R</span><span>T</span><span>+</span>
                            </div>
                            <small>Join 12,000 students</small>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ================= TRUST STRIP ================= -->
    <section class="cb-trust">
        <div class="container">
            <div class="row g-3">
                <div class="col-6 col-lg-3">
                    <div class="cb-trust-item">
                        <i class="bi bi-truck"></i>
                        <div><strong>Free campus delivery</strong><small>On orders over ৳ 500</small></div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="cb-trust-item">
                        <i class="bi bi-patch-check"></i>
                        <div><strong>100% original books</strong><small>Checked before shipping</small></div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="cb-trust-item">
                        <i class="bi bi-arrow-repeat"></i>
                        <div><strong>7-day easy return</strong><small>Wrong item? We fix it</small></div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="cb-trust-item">
                        <i class="bi bi-shield-lock"></i>
                        <div><strong>Safe payment</strong><small>bKash, Nagad, card</small></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= CATEGORIES ================= -->
    <section class="cb-section cb-section--cats" id="categories">
        <div class="container">
            <div class="cb-section-head">
                <div>
                    <span class="cb-kicker">Shop by need</span>
                    <h2 class="cb-h2">Everything the semester asks for</h2>
                </div>
                <a href="{{ route('shop.index') }}" class="cb-link">View all categories <i class="bi bi-arrow-right"></i></a>
            </div>

            @if($categories->count())
            <div class="cb-cat-grid">
                @foreach ($categories as $i => $cat)
                @php $tile = $tiles[$i % count($tiles)]; @endphp
                @if($i === 0)
                <a href="{{ route('shop.index', ['category' => $cat->slug]) }}" class="cb-cat-feature">
                    <span class="cb-cat-feature-glow"></span>
                    <span class="cb-cat-feature-badge"><i class="bi bi-fire"></i> Most popular</span>
                    <span class="cb-cat-feature-icon"><i class="bi {{ $cat->icon }}"></i></span>
                    <span class="cb-cat-feature-name">{{ $cat->name }}</span>
                    <span class="cb-cat-feature-count">{{ $cat->products_count }} items available</span>
                    <span class="cb-cat-feature-cta">Browse category <i class="bi bi-arrow-right"></i></span>
                </a>
                @else
                <a href="{{ route('shop.index', ['category' => $cat->slug]) }}" class="cb-cat-card">
                    <span class="cb-cat-icon" style="background: {{ $tile['bg'] }}; color: {{ $tile['fg'] }};">
                        <i class="bi {{ $cat->icon }}"></i>
                    </span>
                    <span class="cb-cat-info">
                        <span class="cb-cat-name">{{ $cat->name }}</span>
                        <span class="cb-cat-count">{{ $cat->products_count }} items</span>
                    </span>
                    <span class="cb-cat-arrow"><i class="bi bi-arrow-up-right"></i></span>
                </a>
                @endif
                @endforeach
            </div>
            @endif
        </div>
    </section>

    <!-- ================= PRODUCTS ================= -->
    <section class="cb-section cb-section--soft cb-products-section" id="products">
        <div class="container">
            <div class="cb-section-head cb-products-head">
                <div>
                    <span class="cb-kicker">Student favourites</span>
                    <h2 class="cb-h2">Best sellers this week</h2>
                    <p class="cb-sub">Hand-picked study gear that students keep coming back for.</p>
                </div>
                <div class="cb-tabs" aria-label="Shop by category">
                    <a href="{{ route('shop.index') }}" class="cb-tab is-active">All</a>
                    @foreach ($categories->sortByDesc('products_count')->take(4) as $tc)
                        <a href="{{ route('shop.index', ['category' => $tc->slug]) }}" class="cb-tab">{{ $tc->name }}</a>
                    @endforeach
                </div>
            </div>

            <div class="row g-3 g-lg-4">
                @forelse ($products as $i => $p)
                @php
                    $tile = $tiles[$i % count($tiles)];
                    $sellerInitial = strtoupper(mb_substr($p->seller->name ?? 'C', 0, 1));
                @endphp
                <div class="col-6 col-lg-3">
                    <article class="cb-product">
                        <a href="{{ route('shop.show', $p) }}" class="cb-product-media d-block" style="background: {{ $tile['bg'] }};">
                            <span class="cb-product-badge">{{ $p->condition === 'used' ? 'Used' : 'New' }}</span>
                            @if($p->old_price && $p->old_price > $p->price)
                                <span class="cb-product-off">-{{ round(100 - ($p->price / $p->old_price * 100)) }}%</span>
                            @endif
                            @if($p->image_url)
                                <img src="{{ $p->image_url }}" alt="{{ $p->title }}" class="cb-product-img">
                            @else
                                <i class="bi {{ $p->icon }} cb-product-icon" style="color: {{ $tile['fg'] }};"></i>
                            @endif
                        </a>
                        <div class="cb-product-body">
                            <div class="cb-product-tags">
                                <span class="cb-product-cat">{{ $p->category->name ?? 'General' }}</span>
                                <span class="cb-product-loc"><i class="bi bi-geo-alt-fill"></i> {{ $p->location ?? 'Bangladesh' }}</span>
                            </div>
                            <h3 class="cb-product-title">
                                <a href="{{ route('shop.show', $p) }}">{{ $p->title }}</a>
                            </h3>
                            <div class="cb-product-seller">
                                <span class="cb-product-avatar">{{ $sellerInitial }}</span>
                                <span class="cb-product-seller-name">{{ $p->seller->name ?? 'Campus Bazar' }}</span>
                            </div>
                            <div class="cb-product-foot">
                                <div class="cb-price">
                                    <strong>৳ {{ number_format($p->price) }}</strong>
                                    @if($p->old_price)<s>৳ {{ number_format($p->old_price) }}</s>@endif
                                </div>
                                <form action="{{ route('cart.add', $p) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="cb-add" aria-label="Add {{ $p->title }} to cart">
                                        <i class="bi bi-bag-plus"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </article>
                </div>
                @empty
                <div class="col-12">
                    <div class="cb-empty">
                        <i class="bi bi-box"></i>
                        <h3>No products yet</h3>
                        <p>Be the first student to list something for sale.</p>
                        <a href="{{ auth()->check() ? route('seller.create') : route('register') }}" class="cb-btn cb-btn-primary">Start selling</a>
                    </div>
                </div>
                @endforelse
            </div>

            <div class="cb-products-more">
                <a href="{{ route('shop.index') }}" class="cb-btn cb-btn--outline">Browse all products <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </section>

    <!-- ================= WHY US ================= -->
    <section class="cb-section cb-why-section" id="why-us">
        <div class="container">
            <div class="cb-why-panel">
                <span class="cb-why-glow cb-why-glow--1"></span>
                <span class="cb-why-glow cb-why-glow--2"></span>
                <div class="cb-why-grid"></div>
                <div class="row g-4 align-items-center position-relative">
                    <div class="col-lg-5">
                        <span class="cb-kicker cb-kicker--light">Built for campus life</span>
                        <h2 class="cb-why-title">Why students pick Campus Bazar</h2>
                        <p class="cb-why-sub">A shop that understands tight budgets and tight deadlines.</p>
                        <div class="cb-why-cta">
                            <a href="{{ route('shop.index') }}" class="cb-btn cb-btn--amber">
                                <i class="bi bi-bag-check"></i> Shop now
                            </a>
                            <a href="{{ auth()->check() ? route('seller.create') : route('register') }}" class="cb-btn cb-btn--glass">
                                <i class="bi bi-tag"></i> Sell an item
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="cb-why-list">
                            <div class="cb-why-card">
                                <span class="cb-why-num">01</span>
                                <div class="cb-why-icon"><i class="bi bi-wallet2"></i></div>
                                <div class="cb-why-body">
                                    <h3>Student prices</h3>
                                    <p>Bundle discounts on full course sets. Show your student ID and get 5% back on every order.</p>
                                </div>
                            </div>
                            <div class="cb-why-card">
                                <span class="cb-why-num">02</span>
                                <div class="cb-why-icon"><i class="bi bi-geo-alt"></i></div>
                                <div class="cb-why-body">
                                    <h3>Delivered to campus</h3>
                                    <p>Choose your hall, department or campus gate at checkout. Most orders reach in 24 hours.</p>
                                </div>
                            </div>
                            <div class="cb-why-card">
                                <span class="cb-why-num">03</span>
                                <div class="cb-why-icon"><i class="bi bi-people"></i></div>
                                <div class="cb-why-body">
                                    <h3>Made by students</h3>
                                    <p>Our catalogue follows real syllabuses. Ask our team for the right edition before you buy.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= REVIEWS ================= -->
    <section class="cb-section cb-section--soft cb-reviews-section" id="reviews">
        <div class="container">
            <div class="cb-section-head">
                <div>
                    <span class="cb-kicker">Student voices</span>
                    <h2 class="cb-h2">Reviews from the campus</h2>
                    <p class="cb-sub">Real words from students who shop here every semester.</p>
                </div>
            </div>

            <div class="row g-4 align-items-stretch">
                <div class="col-lg-4">
                    <div class="cb-rating-panel">
                        <span class="cb-rating-glow"></span>
                        <span class="cb-rating-label"><i class="bi bi-star-fill"></i> Average rating</span>
                        <div class="cb-rating-big">4.9<span>/5</span></div>
                        <div class="cb-rating-stars">
                            <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                        </div>
                        <p class="cb-rating-note">From 2,400+ verified student reviews</p>

                        <div class="cb-rating-bars">
                            <div class="cb-rating-row"><span>5 <i class="bi bi-star-fill"></i></span><div class="cb-rating-bar"><i style="width:92%"></i></div><b>92%</b></div>
                            <div class="cb-rating-row"><span>4 <i class="bi bi-star-fill"></i></span><div class="cb-rating-bar"><i style="width:6%"></i></div><b>6%</b></div>
                            <div class="cb-rating-row"><span>3 <i class="bi bi-star-fill"></i></span><div class="cb-rating-bar"><i style="width:2%"></i></div><b>2%</b></div>
                        </div>

                        <div class="cb-rating-badge">
                            <i class="bi bi-patch-check-fill"></i> Verified student buyers
                        </div>
                    </div>
                </div>

                <div class="col-lg-8">
                    <div class="cb-review-grid">
                        @foreach ($reviews as $r)
                        <div class="cb-review-card">
                            <span class="cb-review-mark"><i class="bi bi-quote"></i></span>
                            <div class="cb-review-stars">
                                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                            </div>
                            <p class="cb-review-text">{{ $r['text'] }}</p>
                            <div class="cb-review-user">
                                <span class="cb-review-avatar">{{ $r['initial'] }}</span>
                                <div class="cb-review-who">
                                    <strong>{{ $r['name'] }}</strong>
                                    <small>{{ $r['dept'] }}</small>
                                </div>
                                <span class="cb-review-verified"><i class="bi bi-patch-check-fill"></i> Verified</span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>

<style>
    /* ======================= CAMPUS BAZAR HOME ======================= */
    .cb-home {
        --cb-ink: #0B1220;
        --cb-text: #1E293B;
        --cb-muted: #64748B;
        --cb-line: #E2E8F0;
        --cb-paper: #F6F8FC;
        --cb-primary: #0F766E;
        --cb-primary-dark: #0D5F5A;
        --cb-amber: #F59E0B;
        --cb-green: #16A34A;
        font-family: 'Inter', sans-serif;
        color: var(--cb-text);
        background: #fff;
    }

    .cb-home h1,
    .cb-home h2,
    .cb-home h3,
    .cb-home h6 {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        letter-spacing: -0.02em;
    }

    /* ---------- Buttons & shared bits ---------- */
    .cb-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.8rem 1.5rem;
        border-radius: 12px;
        font-weight: 700;
        font-size: 0.92rem;
        text-decoration: none;
        border: 0;
        transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
    }
    .cb-btn:hover { transform: translateY(-2px); }

    .cb-btn--outline {
        border: 1.5px solid var(--cb-line);
        color: var(--cb-ink);
        background: #fff;
    }
    .cb-btn--outline:hover {
        border-color: var(--cb-primary);
        color: var(--cb-primary);
        box-shadow: 0 8px 20px rgba(15, 118, 110, 0.12);
    }
    .cb-btn--amber {
        background: var(--cb-amber);
        color: #1E293B;
        box-shadow: 0 10px 24px rgba(251, 191, 36, 0.35);
    }
    .cb-btn--ghost {
        background: rgba(255, 255, 255, 0.08);
        color: #fff;
        border: 1.5px solid rgba(255, 255, 255, 0.25);
    }
    .cb-btn--ghost:hover { background: rgba(255, 255, 255, 0.16); }

    .cb-kicker {
        display: inline-block;
        font-size: 0.76rem;
        font-weight: 700;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        color: var(--cb-primary);
        margin-bottom: 0.55rem;
    }
    .cb-h2 {
        font-size: clamp(1.55rem, 2.6vw, 2.15rem);
        font-weight: 800;
        color: var(--cb-ink);
        margin: 0;
    }
    .cb-sub {
        color: var(--cb-muted);
        font-size: 0.95rem;
        margin: 0.6rem 0 0;
    }
    .cb-link {
        font-size: 0.88rem;
        font-weight: 600;
        color: var(--cb-primary);
        text-decoration: none;
        white-space: nowrap;
    }
    .cb-link:hover { color: var(--cb-primary-dark); }

    .cb-section { padding: 4.5rem 0; }
    .cb-section--soft { background: var(--cb-paper); }
    .cb-section-head {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 1.25rem;
        flex-wrap: wrap;
        margin-bottom: 2rem;
    }
    .cb-section-head--center {
        justify-content: center;
        text-align: center;
    }
    .cb-section-head--center > div { max-width: 620px; }

    /* ---------- Hero ---------- */
    .cb-hero {
        position: relative;
        overflow: hidden;
        padding: clamp(3rem, 6vw, 5.5rem) 0 clamp(3rem, 5vw, 4.5rem);
        background:
            radial-gradient(900px 420px at 88% -10%, rgba(45, 212, 191, 0.3), transparent 60%),
            radial-gradient(720px 380px at 6% 110%, rgba(245, 158, 11, 0.16), transparent 60%),
            linear-gradient(150deg, #072A27 0%, #0B1220 55%, #0A2F2B 100%);
        color: #fff;
    }
    .cb-hero-bg {
        position: absolute;
        inset: 0;
        pointer-events: none;
        overflow: hidden;
    }
    .cb-orb {
        position: absolute;
        border-radius: 50%;
        filter: blur(80px);
        opacity: 0.5;
    }
    .cb-orb--1 { width: 420px; height: 420px; background: #14B8A6; top: -180px; right: -80px; }
    .cb-orb--2 { width: 360px; height: 360px; background: #F59E0B; bottom: -200px; left: -100px; opacity: 0.26; }
    .cb-orb--3 { width: 260px; height: 260px; background: #0F766E; top: 30%; left: 42%; opacity: 0.22; }
    .cb-hero-grid {
        position: absolute;
        inset: 0;
        background-image:
            linear-gradient(rgba(255, 255, 255, 0.045) 1px, transparent 1px),
            linear-gradient(90deg, rgba(255, 255, 255, 0.045) 1px, transparent 1px);
        background-size: 56px 56px;
        -webkit-mask-image: radial-gradient(ellipse 80% 70% at 50% 40%, #000 30%, transparent 75%);
        mask-image: radial-gradient(ellipse 80% 70% at 50% 40%, #000 30%, transparent 75%);
    }

    .cb-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.4rem 0.95rem 0.4rem 0.45rem;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.16);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
        font-size: 0.78rem;
        font-weight: 600;
        color: #E2F5F2;
    }
    .cb-eyebrow i {
        width: 24px;
        height: 24px;
        display: grid;
        place-items: center;
        border-radius: 50%;
        background: linear-gradient(135deg, #F59E0B, #D97706);
        color: #0B1220;
        font-size: 0.7rem;
    }

    .cb-hero-title {
        font-size: clamp(2.15rem, 4.8vw, 3.7rem);
        font-weight: 800;
        line-height: 1.06;
        color: #fff;
        margin: 1.25rem 0 1rem;
        letter-spacing: -0.03em;
    }
    .cb-mark {
        position: relative;
        z-index: 0;
        display: inline-block;
        background: linear-gradient(120deg, #FDE68A 0%, #F59E0B 100%);
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
        color: #FBBF24;
        white-space: nowrap;
    }
    .cb-mark::after {
        content: '';
        position: absolute;
        left: 0;
        right: 0;
        bottom: 0.02em;
        height: 0.22em;
        border-radius: 4px;
        background: linear-gradient(90deg, rgba(245, 158, 11, 0.55), rgba(45, 212, 191, 0.35));
        z-index: -1;
        filter: blur(5px);
    }

    .cb-hero-sub {
        font-size: clamp(0.95rem, 1.4vw, 1.05rem);
        line-height: 1.75;
        color: #C7D8D5;
        max-width: 48ch;
        margin-bottom: 1.9rem;
    }

    .cb-search-box {
        display: flex;
        align-items: center;
        gap: 0.4rem;
        background: rgba(255, 255, 255, 0.97);
        border-radius: 18px;
        padding: 0.5rem 0.5rem 0.5rem 1.05rem;
        box-shadow: 0 22px 50px rgba(0, 0, 0, 0.35), 0 0 0 1px rgba(255, 255, 255, 0.2);
        max-width: 580px;
    }
    .cb-search-icon { color: #64748B; font-size: 1.05rem; }
    .cb-search-box input {
        flex: 1;
        min-width: 0;
        border: 0;
        outline: none;
        font-size: 0.92rem;
        padding: 0.58rem 0.45rem;
        color: #1E293B;
        background: transparent;
    }
    .cb-search-box input::placeholder { color: #94A3B8; }
    .cb-search-box select {
        border: 0;
        border-left: 1px solid #E2E8F0;
        background: transparent;
        padding: 0.42rem 0.5rem 0.42rem 0.8rem;
        font-size: 0.84rem;
        color: #334155;
        outline: none;
        max-width: 150px;
    }
    .cb-search-box button {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        border: 0;
        border-radius: 13px;
        padding: 0.74rem 1.25rem;
        background: linear-gradient(135deg, #F59E0B, #D97706);
        color: #0B1220;
        font-weight: 700;
        font-size: 0.88rem;
        box-shadow: 0 8px 20px rgba(245, 158, 11, 0.35);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .cb-search-box button:hover {
        transform: translateY(-1px);
        box-shadow: 0 12px 26px rgba(245, 158, 11, 0.45);
    }

    .cb-search-tags {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.5rem;
        margin-top: 0.85rem;
        font-size: 0.78rem;
        color: #9FB8B3;
    }
    .cb-search-tags a {
        text-decoration: none;
        color: #E2F5F2;
        background: rgba(255, 255, 255, 0.07);
        border: 1px solid rgba(255, 255, 255, 0.14);
        border-radius: 999px;
        padding: 0.24rem 0.72rem;
        transition: all 0.2s ease;
    }
    .cb-search-tags a:hover {
        border-color: #F59E0B;
        color: #FBBF24;
        background: rgba(245, 158, 11, 0.1);
    }

    .cb-hero-cta {
        display: flex;
        flex-wrap: wrap;
        gap: 0.7rem;
        margin-top: 1.5rem;
    }
    .cb-hero .cb-btn--amber { color: #0B1220; }
    .cb-btn--glass {
        background: rgba(255, 255, 255, 0.08);
        color: #fff;
        border: 1px solid rgba(255, 255, 255, 0.22);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
    }
    .cb-btn--glass:hover { background: rgba(255, 255, 255, 0.16); }

    .cb-stats {
        display: flex;
        gap: clamp(1.1rem, 3vw, 2.2rem);
        margin-top: 2.2rem;
        padding-top: 1.5rem;
        border-top: 1px solid rgba(255, 255, 255, 0.12);
        max-width: 520px;
    }
    .cb-stat strong {
        display: block;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: clamp(1.2rem, 2.2vw, 1.5rem);
        color: #fff;
        line-height: 1.2;
    }
    .cb-stat span { font-size: 0.76rem; color: #9FB8B3; }

    /* Hero visual */
    .cb-hero-visual {
        position: relative;
        min-height: 480px;
        display: grid;
        place-items: center;
    }
    .cb-hero-ring {
        position: absolute;
        width: min(430px, 86%);
        aspect-ratio: 1;
        border-radius: 50%;
        background: linear-gradient(145deg, rgba(45, 212, 191, 0.28), rgba(15, 118, 110, 0.18) 55%, rgba(245, 158, 11, 0.22));
        box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.14), 0 0 80px rgba(20, 184, 166, 0.25);
        animation: cb-pulse 7s ease-in-out infinite;
    }
    .cb-hero-ring--2 {
        width: min(330px, 66%);
        background: transparent;
        border: 1px dashed rgba(255, 255, 255, 0.2);
        box-shadow: none;
        animation: cb-spin 40s linear infinite;
    }
    @keyframes cb-spin { to { transform: rotate(360deg); } }
    @keyframes cb-pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.03); }
    }

    .cb-showcase {
        position: relative;
        width: min(290px, 74%);
        background: #fff;
        border-radius: 24px;
        padding: 1.1rem 1.2rem 1.3rem;
        box-shadow: 0 30px 70px rgba(0, 0, 0, 0.45), 0 0 0 1px rgba(255, 255, 255, 0.1);
        transform: rotate(-3deg);
        animation: cb-float-card 6s ease-in-out infinite;
        color: #1E293B;
    }
    @keyframes cb-float-card {
        0%, 100% { transform: rotate(-3deg) translateY(0); }
        50% { transform: rotate(-2deg) translateY(-10px); }
    }
    .cb-showcase-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 0.9rem;
    }
    .cb-showcase-chip {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        font-size: 0.7rem;
        font-weight: 700;
        color: #15803D;
        background: #DCFCE7;
        border-radius: 999px;
        padding: 0.28rem 0.6rem;
    }
    .cb-showcase-dots { color: #CBD5E1; }
    .cb-showcase-cover {
        height: 148px;
        border-radius: 14px;
        overflow: hidden;
        display: grid;
        place-items: center;
        background: linear-gradient(135deg, #0F766E, #0B1220);
        color: #5EEAD4;
        font-size: 3.4rem;
        margin-bottom: 0.9rem;
        text-decoration: none;
        box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.08);
    }
    .cb-showcase-title {
        font-size: 1.05rem;
        font-weight: 700;
        color: var(--cb-ink);
        margin: 0 0 0.15rem;
    }
    .cb-showcase-meta {
        font-size: 0.78rem;
        color: var(--cb-muted);
        margin: 0 0 0.8rem;
    }
    .cb-showcase-foot {
        display: flex;
        align-items: baseline;
        gap: 0.5rem;
    }
    .cb-showcase-price {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-weight: 800;
        font-size: 1.15rem;
        color: var(--cb-ink);
    }
    .cb-showcase-old {
        font-size: 0.82rem;
        color: #94A3B8;
        text-decoration: line-through;
    }
    .cb-showcase-save {
        margin-left: auto;
        font-size: 0.72rem;
        font-weight: 700;
        color: #B91C1C;
        background: #FEE2E2;
        border-radius: 6px;
        padding: 0.15rem 0.4rem;
    }

    .cb-float {
        position: absolute;
        display: flex;
        align-items: center;
        gap: 0.6rem;
        background: rgba(255, 255, 255, 0.96);
        border-radius: 14px;
        padding: 0.6rem 0.85rem;
        box-shadow: 0 16px 40px rgba(0, 0, 0, 0.35);
        font-size: 0.78rem;
        z-index: 2;
    }
    .cb-float strong { display: block; color: var(--cb-ink); font-size: 0.85rem; line-height: 1.2; }
    .cb-float small { color: var(--cb-muted); font-size: 0.7rem; }
    .cb-float-icon {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        display: grid;
        place-items: center;
        font-size: 0.95rem;
    }
    .cb-float-icon--amber { background: #FEF3C7; color: #B45309; }
    .cb-float-icon--teal { background: #CCFBF1; color: #0F766E; }
    .cb-float-icon--green { background: #DCFCE7; color: #15803D; }
    .cb-float--rating {
        top: 2%;
        left: -4%;
        animation: cb-bob 5s ease-in-out infinite;
    }
    .cb-float--delivery {
        bottom: 18%;
        right: -2%;
        animation: cb-bob 6s ease-in-out 0.8s infinite;
    }
    .cb-float--students {
        bottom: 4%;
        left: 4%;
        flex-direction: column;
        align-items: flex-start;
        gap: 0.4rem;
        animation: cb-bob 7s ease-in-out 0.4s infinite;
    }
    @keyframes cb-bob {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-8px); }
    }
    .cb-avatars { display: flex; }
    .cb-avatars span {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        display: grid;
        place-items: center;
        font-size: 0.68rem;
        font-weight: 700;
        color: #fff;
        background: linear-gradient(135deg, #14B8A6, #0D5F5A);
        border: 2px solid #fff;
        margin-left: -8px;
    }
    .cb-avatars span:first-child { margin-left: 0; }
    .cb-avatars span:nth-child(2) { background: linear-gradient(135deg, #F59E0B, #B45309); }
    .cb-avatars span:nth-child(3) { background: linear-gradient(135deg, #22C55E, #15803D); }
    .cb-avatars span:nth-child(4) { background: #0B1220; }

    /* ---------- Trust strip ---------- */
    .cb-trust {
        background: #fff;
        border-top: 1px solid var(--cb-line);
        border-bottom: 1px solid var(--cb-line);
        padding: 1.25rem 0;
    }
    .cb-trust-item {
        display: flex;
        align-items: center;
        gap: 0.7rem;
    }
    .cb-trust-item i {
        width: 40px;
        height: 40px;
        border-radius: 11px;
        display: grid;
        place-items: center;
        background: #F0FDFA;
        color: var(--cb-primary);
        font-size: 1.05rem;
        flex-shrink: 0;
    }
    .cb-trust-item strong {
        display: block;
        font-size: 0.83rem;
        color: var(--cb-ink);
        line-height: 1.3;
    }
    .cb-trust-item small { font-size: 0.73rem; color: var(--cb-muted); }

    /* ---------- Categories (bento) ---------- */
    .cb-section--cats { padding: 3rem 0; }
    .cb-section--cats .cb-section-head { margin-bottom: 1.35rem; }
    .cb-cat-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 0.85rem;
    }

    /* feature card */
    .cb-cat-feature {
        grid-column: span 2;
        grid-row: span 2;
        position: relative;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        min-height: 170px;
        padding: 1.35rem 1.5rem;
        border-radius: 22px;
        text-decoration: none;
        background: linear-gradient(135deg, #0B1220 0%, #0F3D3A 55%, #0F766E 100%);
        color: #fff;
        box-shadow: 0 18px 40px rgba(7, 42, 39, 0.25);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .cb-cat-feature:hover {
        transform: translateY(-4px);
        color: #fff;
        box-shadow: 0 26px 54px rgba(7, 42, 39, 0.35);
    }
    .cb-cat-feature-glow {
        position: absolute;
        width: 300px;
        height: 300px;
        border-radius: 50%;
        top: -140px;
        right: -80px;
        background: radial-gradient(circle, rgba(245, 158, 11, 0.5), rgba(245, 158, 11, 0) 70%);
        pointer-events: none;
    }
    .cb-cat-feature-badge {
        position: relative;
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        font-size: 0.68rem;
        font-weight: 800;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: #0F172A;
        background: linear-gradient(135deg, #F59E0B, #D97706);
        padding: 0.26rem 0.6rem;
        border-radius: 999px;
        box-shadow: 0 6px 14px rgba(245, 158, 11, 0.35);
    }
    .cb-cat-feature-icon {
        position: relative;
        width: 46px;
        height: 46px;
        border-radius: 13px;
        display: grid;
        place-items: center;
        font-size: 1.3rem;
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.22);
        backdrop-filter: blur(8px);
        color: #FCD34D;
        margin: 0.7rem 0 0.5rem;
        transition: transform 0.3s ease;
    }
    .cb-cat-feature:hover .cb-cat-feature-icon { transform: scale(1.08) rotate(-5deg); }
    .cb-cat-feature-name {
        position: relative;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: clamp(1.2rem, 1.9vw, 1.5rem);
        font-weight: 800;
        letter-spacing: -0.02em;
        color: #fff;
        line-height: 1.15;
        margin-bottom: 0.25rem;
    }
    .cb-cat-feature-count {
        position: relative;
        font-size: 0.8rem;
        color: #A7F3D0;
        margin-bottom: 0.7rem;
    }
    .cb-cat-feature-cta {
        position: relative;
        margin-top: auto;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        font-size: 0.8rem;
        font-weight: 700;
        color: #0F172A;
        background: #F59E0B;
        padding: 0.42rem 0.9rem;
        border-radius: 999px;
        box-shadow: 0 8px 18px rgba(245, 158, 11, 0.35);
        transition: gap 0.25s ease, box-shadow 0.25s ease;
    }
    .cb-cat-feature:hover .cb-cat-feature-cta {
        gap: 0.7rem;
        box-shadow: 0 12px 24px rgba(245, 158, 11, 0.45);
    }

    /* small category cards */
    .cb-cat-card {
        display: flex;
        align-items: center;
        gap: 0.7rem;
        min-height: 76px;
        padding: 0.75rem 0.85rem;
        border-radius: 16px;
        background: #fff;
        border: 1px solid var(--cb-line);
        text-decoration: none;
        position: relative;
        overflow: hidden;
        transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
    }
    .cb-cat-card::before {
        content: '';
        position: absolute;
        left: 0; top: 0; bottom: 0;
        width: 3px;
        background: linear-gradient(180deg, #F59E0B, #0F766E);
        transform: scaleY(0);
        transform-origin: top;
        transition: transform 0.3s ease;
    }
    .cb-cat-card:hover {
        transform: translateY(-4px);
        border-color: #99F6E4;
        box-shadow: 0 18px 38px rgba(15, 118, 110, 0.13);
    }
    .cb-cat-card:hover::before { transform: scaleY(1); }
    .cb-cat-icon {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        display: grid;
        place-items: center;
        font-size: 1.1rem;
        flex-shrink: 0;
        transition: transform 0.25s ease;
    }
    .cb-cat-card:hover .cb-cat-icon { transform: scale(1.08) rotate(-4deg); }
    .cb-cat-info {
        display: flex;
        flex-direction: column;
        gap: 0.15rem;
        min-width: 0;
    }
    .cb-cat-name {
        font-size: 0.92rem;
        font-weight: 700;
        color: var(--cb-ink);
        line-height: 1.25;
    }
    .cb-cat-count {
        font-size: 0.74rem;
        color: var(--cb-muted);
    }
    .cb-cat-arrow {
        margin-left: auto;
        width: 28px;
        height: 28px;
        border-radius: 50%;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        background: #F8FAFC;
        border: 1px solid var(--cb-line);
        color: var(--cb-muted);
        font-size: 0.78rem;
        transition: all 0.25s ease;
    }
    .cb-cat-card:hover .cb-cat-arrow {
        background: var(--cb-primary);
        border-color: var(--cb-primary);
        color: #fff;
        transform: rotate(45deg);
    }

    @media (max-width: 991.98px) {
        .cb-cat-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .cb-cat-feature { grid-column: span 2; grid-row: span 2; min-height: 156px; }
    }
    @media (max-width: 575.98px) {
        .cb-section--cats { padding: 2.25rem 0; }
        .cb-section--cats .cb-section-head { margin-bottom: 1rem; }
        .cb-cat-grid { grid-template-columns: 1fr; gap: 0.55rem; }
        .cb-cat-feature { grid-column: auto; grid-row: auto; min-height: 0; padding: 1.05rem 1.1rem; }
        .cb-cat-feature-icon { width: 40px; height: 40px; font-size: 1.15rem; border-radius: 11px; margin: 0.55rem 0 0.4rem; }
        .cb-cat-feature-cta { margin-top: 0.3rem; padding: 0.38rem 0.8rem; font-size: 0.76rem; }
        .cb-cat-card { min-height: 0; padding: 0.62rem 0.72rem; }
        .cb-cat-icon { width: 36px; height: 36px; font-size: 1rem; border-radius: 10px; }
        .cb-cat-name { font-size: 0.86rem; }
        .cb-cat-arrow { width: 26px; height: 26px; font-size: 0.74rem; }
    }

    .cb-products-section { padding: 3.25rem 0; }
    .cb-products-head { align-items: flex-end; }
    .cb-products-head .cb-sub { max-width: 46ch; }

    /* ---------- Tabs (category chips) ---------- */
    .cb-tabs {
        display: flex;
        gap: 0.3rem;
        flex-wrap: wrap;
        padding: 0.3rem;
        background: #fff;
        border: 1px solid var(--cb-line);
        border-radius: 999px;
        box-shadow: 0 6px 18px rgba(15, 23, 42, 0.05);
    }
    .cb-tab {
        border: 0;
        background: transparent;
        color: var(--cb-muted);
        font-size: 0.8rem;
        font-weight: 600;
        border-radius: 999px;
        padding: 0.45rem 0.95rem;
        text-decoration: none;
        white-space: nowrap;
        transition: all 0.2s ease;
    }
    .cb-tab:hover { color: var(--cb-primary); background: #F0FDFA; }
    .cb-tab.is-active {
        background: linear-gradient(135deg, #0F766E, #0D5F5A);
        color: #fff;
        box-shadow: 0 6px 14px rgba(15, 118, 110, 0.28);
    }

    /* ---------- Product card ---------- */
    .cb-product {
        position: relative;
        background: #fff;
        border: 1px solid var(--cb-line);
        border-radius: 20px;
        overflow: hidden;
        height: 100%;
        display: flex;
        flex-direction: column;
        transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.3s ease, border-color 0.3s ease;
    }
    .cb-product:hover {
        transform: translateY(-6px);
        border-color: #99F6E4;
        box-shadow: 0 24px 48px rgba(15, 118, 110, 0.14);
    }
    .cb-showcase-cover img { width: 100%; height: 100%; object-fit: cover; }
    .cb-product-media {
        position: relative;
        aspect-ratio: 4 / 3;
        display: grid;
        place-items: center;
        overflow: hidden;
    }
    .cb-product-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .cb-product:hover .cb-product-img { transform: scale(1.07); }
    .cb-product-media::after {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(11, 18, 32, 0) 55%, rgba(11, 18, 32, 0.3) 100%);
        opacity: 0;
        transition: opacity 0.3s ease;
        pointer-events: none;
    }
    .cb-product:hover .cb-product-media::after { opacity: 1; }
    .cb-product-icon {
        font-size: 3.2rem;
        transition: transform 0.35s ease;
    }
    .cb-product:hover .cb-product-icon { transform: scale(1.12) rotate(-6deg); }
    .cb-product-badge {
        position: absolute;
        top: 0.7rem;
        left: 0.7rem;
        z-index: 2;
        background: linear-gradient(135deg, #F59E0B, #D97706);
        color: #0F172A;
        font-size: 0.64rem;
        font-weight: 800;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        padding: 0.3rem 0.6rem;
        border-radius: 999px;
        box-shadow: 0 4px 10px rgba(245, 158, 11, 0.35);
    }
    .cb-product-off {
        position: absolute;
        top: 0.7rem;
        right: 0.7rem;
        z-index: 2;
        background: #0B1220;
        color: #FDE68A;
        font-size: 0.64rem;
        font-weight: 800;
        padding: 0.3rem 0.55rem;
        border-radius: 999px;
        box-shadow: 0 4px 10px rgba(11, 18, 32, 0.25);
    }

    .cb-product-body {
        padding: 0.95rem 1rem 1.05rem;
        display: flex;
        flex-direction: column;
        flex: 1;
        gap: 0.45rem;
    }
    .cb-product-tags {
        display: flex;
        align-items: center;
        gap: 0.35rem;
        flex-wrap: wrap;
    }
    .cb-product-cat {
        font-size: 0.62rem;
        font-weight: 800;
        letter-spacing: 0.07em;
        text-transform: uppercase;
        color: var(--cb-primary);
        background: #F0FDFA;
        border: 1px solid #CCFBF1;
        padding: 0.18rem 0.5rem;
        border-radius: 999px;
    }
    .cb-product-loc {
        display: inline-flex;
        align-items: center;
        gap: 0.2rem;
        font-size: 0.68rem;
        color: var(--cb-muted);
    }
    .cb-product-loc i { color: #F59E0B; font-size: 0.66rem; }
    .cb-product-title {
        font-size: 0.93rem;
        font-weight: 700;
        color: var(--cb-ink);
        line-height: 1.35;
        margin: 0;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        min-height: 2.5em;
    }
    .cb-product-title a { color: inherit; text-decoration: none; }
    .cb-product-title a:hover { color: var(--cb-primary); }
    .cb-product-seller {
        display: flex;
        align-items: center;
        gap: 0.4rem;
        font-size: 0.72rem;
        color: var(--cb-muted);
        min-width: 0;
    }
    .cb-product-avatar {
        width: 20px;
        height: 20px;
        border-radius: 50%;
        display: grid;
        place-items: center;
        font-size: 0.62rem;
        font-weight: 800;
        color: #fff;
        background: linear-gradient(135deg, #14B8A6, #0D5F5A);
        flex-shrink: 0;
    }
    .cb-product-seller-name {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .cb-product-foot {
        margin-top: auto;
        padding-top: 0.65rem;
        border-top: 1px solid #F1F5F9;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
    }
    .cb-price strong {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 1.08rem;
        color: var(--cb-ink);
        display: block;
        line-height: 1.15;
    }
    .cb-price s { font-size: 0.74rem; color: #94A3B8; }
    .cb-add {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        border: 0;
        background: linear-gradient(135deg, #0F766E, #0D5F5A);
        color: #fff;
        display: grid;
        place-items: center;
        font-size: 1rem;
        box-shadow: 0 6px 14px rgba(15, 118, 110, 0.28);
        transition: all 0.2s ease;
        flex-shrink: 0;
    }
    .cb-add:hover {
        transform: translateY(-2px) scale(1.04);
        background: linear-gradient(135deg, #F59E0B, #D97706);
        color: #0F172A;
        box-shadow: 0 8px 18px rgba(245, 158, 11, 0.35);
    }
    .cb-products-more { margin-top: 2.25rem; text-align: center; }

    @media (max-width: 991.98px) {
        .cb-products-head { flex-direction: column; align-items: flex-start; }
        .cb-tabs {
            max-width: 100%;
            flex-wrap: nowrap;
            overflow-x: auto;
            scrollbar-width: none;
            -webkit-overflow-scrolling: touch;
        }
        .cb-tabs::-webkit-scrollbar { display: none; }
    }
    @media (max-width: 575.98px) {
        .cb-products-section { padding: 2.25rem 0; }
        .cb-product { border-radius: 16px; }
        .cb-product-body { padding: 0.7rem 0.7rem 0.8rem; gap: 0.35rem; }
        .cb-product-title { font-size: 0.82rem; min-height: 2.6em; }
        .cb-product-cat { font-size: 0.56rem; padding: 0.14rem 0.4rem; }
        .cb-product-loc { font-size: 0.62rem; }
        .cb-product-seller { font-size: 0.66rem; }
        .cb-product-avatar { width: 18px; height: 18px; font-size: 0.56rem; }
        .cb-price strong { font-size: 0.95rem; }
        .cb-price s { font-size: 0.68rem; }
        .cb-add { width: 34px; height: 34px; font-size: 0.88rem; border-radius: 10px; }
        .cb-product-badge, .cb-product-off { font-size: 0.56rem; padding: 0.22rem 0.45rem; top: 0.5rem; }
        .cb-product-badge { left: 0.5rem; }
        .cb-product-off { right: 0.5rem; }
        .cb-products-more { margin-top: 1.5rem; }
    }

    /* ---------- Why ---------- */
    .cb-why-section { padding: 3.25rem 0; }
    .cb-why-panel {
        position: relative;
        overflow: hidden;
        border-radius: 28px;
        padding: 2.75rem;
        background: linear-gradient(135deg, #072A27 0%, #0B1220 55%, #0A2F2B 100%);
        color: #fff;
        box-shadow: 0 24px 60px rgba(7, 42, 39, 0.28);
    }
    .cb-why-glow {
        position: absolute;
        border-radius: 50%;
        filter: blur(70px);
        pointer-events: none;
    }
    .cb-why-glow--1 { width: 340px; height: 340px; background: #14B8A6; opacity: 0.35; top: -140px; right: -80px; }
    .cb-why-glow--2 { width: 300px; height: 300px; background: #F59E0B; opacity: 0.22; bottom: -160px; left: -90px; }
    .cb-why-grid {
        position: absolute;
        inset: 0;
        background-image:
            linear-gradient(rgba(255, 255, 255, 0.04) 1px, transparent 1px),
            linear-gradient(90deg, rgba(255, 255, 255, 0.04) 1px, transparent 1px);
        background-size: 48px 48px;
        -webkit-mask-image: radial-gradient(ellipse 70% 80% at 30% 40%, #000 20%, transparent 75%);
        mask-image: radial-gradient(ellipse 70% 80% at 30% 40%, #000 20%, transparent 75%);
        pointer-events: none;
    }
    .cb-kicker--light { color: #FBBF24; }
    .cb-why-title {
        font-size: clamp(1.6rem, 2.8vw, 2.3rem);
        font-weight: 800;
        color: #fff;
        margin: 0 0 0.75rem;
        line-height: 1.15;
        letter-spacing: -0.02em;
    }
    .cb-why-sub {
        color: #C7D8D5;
        font-size: 0.95rem;
        line-height: 1.7;
        margin: 0 0 1.5rem;
        max-width: 42ch;
    }
    .cb-why-cta { display: flex; flex-wrap: wrap; gap: 0.6rem; }
    .cb-why-cta .cb-btn--amber { color: #0B1220; }

    .cb-why-list { display: flex; flex-direction: column; gap: 0.75rem; }
    .cb-why-card {
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        padding: 1.05rem 1.15rem;
        border-radius: 18px;
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        transition: transform 0.25s ease, background 0.25s ease, border-color 0.25s ease;
    }
    .cb-why-card:hover {
        transform: translateX(6px);
        background: rgba(255, 255, 255, 0.1);
        border-color: rgba(245, 158, 11, 0.45);
    }
    .cb-why-num {
        position: absolute;
        top: 0.5rem;
        right: 0.9rem;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 1.5rem;
        font-weight: 800;
        color: rgba(255, 255, 255, 0.08);
        letter-spacing: -0.03em;
        pointer-events: none;
    }
    .cb-why-icon {
        width: 46px;
        height: 46px;
        border-radius: 13px;
        display: grid;
        place-items: center;
        font-size: 1.25rem;
        flex-shrink: 0;
        background: linear-gradient(135deg, #F59E0B, #D97706);
        color: #0B1220;
        box-shadow: 0 8px 18px rgba(245, 158, 11, 0.3);
    }
    .cb-why-card:nth-child(2) .cb-why-icon {
        background: linear-gradient(135deg, #2DD4BF, #0F766E);
        color: #fff;
        box-shadow: 0 8px 18px rgba(20, 184, 166, 0.3);
    }
    .cb-why-card:nth-child(3) .cb-why-icon {
        background: linear-gradient(135deg, #FDE68A, #F59E0B);
        color: #0F172A;
    }
    .cb-why-body h3 {
        font-size: 1rem;
        font-weight: 700;
        color: #fff;
        margin: 0 0 0.3rem;
    }
    .cb-why-body p {
        font-size: 0.84rem;
        line-height: 1.65;
        color: #A7C4BF;
        margin: 0;
    }

    @media (max-width: 991.98px) {
        .cb-why-section { padding: 2.5rem 0; }
        .cb-why-panel { padding: 2rem 1.6rem; border-radius: 22px; }
    }
    @media (max-width: 575.98px) {
        .cb-why-section { padding: 2rem 0; }
        .cb-why-panel { padding: 1.5rem 1.15rem; border-radius: 20px; }
        .cb-why-cta .cb-btn { flex: 1 1 calc(50% - 0.3rem); justify-content: center; padding: 0.7rem 0.8rem; font-size: 0.84rem; }
        .cb-why-card { padding: 0.85rem; gap: 0.75rem; border-radius: 14px; }
        .cb-why-icon { width: 38px; height: 38px; font-size: 1.05rem; border-radius: 10px; }
        .cb-why-body h3 { font-size: 0.9rem; }
        .cb-why-body p { font-size: 0.78rem; }
        .cb-why-num { font-size: 1.15rem; }
    }

    /* ---------- Reviews ---------- */
    .cb-reviews-section { padding: 3.25rem 0; }

    .cb-rating-panel {
        position: relative;
        overflow: hidden;
        height: 100%;
        display: flex;
        flex-direction: column;
        padding: 1.75rem 1.65rem;
        border-radius: 22px;
        background: linear-gradient(160deg, #F0FDFA 0%, #CCFBF1 60%, #FEF3C7 140%);
        border: 1px solid #99F6E4;
        box-shadow: 0 18px 40px rgba(15, 118, 110, 0.12);
    }
    .cb-rating-glow {
        position: absolute;
        width: 220px;
        height: 220px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(245, 158, 11, 0.35), rgba(245, 158, 11, 0) 70%);
        top: -110px;
        right: -80px;
        pointer-events: none;
    }
    .cb-rating-label {
        position: relative;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        font-size: 0.7rem;
        font-weight: 800;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        color: #0F766E;
    }
    .cb-rating-label i { color: #F59E0B; font-size: 0.72rem; }
    .cb-rating-big {
        position: relative;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 3.6rem;
        font-weight: 800;
        color: #0F172A;
        line-height: 1;
        letter-spacing: -0.04em;
        margin: 0.65rem 0 0.35rem;
    }
    .cb-rating-big span { font-size: 1.2rem; color: #0F766E; font-weight: 700; margin-left: 2px; }
    .cb-rating-stars { position: relative; color: #F59E0B; font-size: 1rem; letter-spacing: 2px; }
    .cb-rating-note {
        position: relative;
        font-size: 0.8rem;
        color: #475569;
        margin: 0.45rem 0 1.1rem;
    }
    .cb-rating-bars {
        position: relative;
        display: flex;
        flex-direction: column;
        gap: 0.45rem;
        margin-bottom: 1.15rem;
    }
    .cb-rating-row {
        display: flex;
        align-items: center;
        gap: 0.55rem;
        font-size: 0.72rem;
        color: #475569;
    }
    .cb-rating-row span { display: inline-flex; align-items: center; gap: 0.2rem; width: 28px; flex-shrink: 0; font-weight: 700; }
    .cb-rating-row span i { color: #F59E0B; font-size: 0.58rem; }
    .cb-rating-bar {
        flex: 1;
        height: 7px;
        border-radius: 999px;
        background: rgba(15, 118, 110, 0.14);
        overflow: hidden;
    }
    .cb-rating-bar i {
        display: block;
        height: 100%;
        border-radius: 999px;
        background: linear-gradient(90deg, #F59E0B, #FBBF24);
    }
    .cb-rating-row b { width: 34px; text-align: right; font-weight: 700; color: #0F172A; }
    .cb-rating-badge {
        position: relative;
        margin-top: auto;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        align-self: flex-start;
        font-size: 0.74rem;
        font-weight: 700;
        color: #0F172A;
        background: #fff;
        border: 1px solid rgba(15, 118, 110, 0.18);
        border-radius: 999px;
        padding: 0.45rem 0.85rem;
        box-shadow: 0 6px 16px rgba(15, 118, 110, 0.1);
    }
    .cb-rating-badge i { color: #0F766E; }

    .cb-review-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1rem;
        height: 100%;
    }
    .cb-review-card {
        position: relative;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        background: #fff;
        border: 1px solid var(--cb-line);
        border-radius: 20px;
        padding: 1.35rem 1.4rem 1.25rem;
        transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
    }
    .cb-review-card:first-child { grid-column: span 2; }
    .cb-review-card:hover {
        transform: translateY(-4px);
        border-color: #99F6E4;
        box-shadow: 0 20px 42px rgba(15, 118, 110, 0.12);
    }
    .cb-review-mark {
        position: absolute;
        top: 0.5rem;
        right: 0.9rem;
        font-size: 3.2rem;
        line-height: 1;
        color: #CCFBF1;
        pointer-events: none;
    }
    .cb-review-stars { color: #F59E0B; font-size: 0.78rem; letter-spacing: 1px; margin-bottom: 0.65rem; }
    .cb-review-text {
        position: relative;
        font-size: 0.9rem;
        line-height: 1.75;
        color: #334155;
        margin: 0 0 1.15rem;
    }
    .cb-review-card:first-child .cb-review-text { font-size: 1rem; max-width: 60ch; }
    .cb-review-user {
        margin-top: auto;
        display: flex;
        align-items: center;
        gap: 0.65rem;
        padding-top: 0.9rem;
        border-top: 1px solid #F1F5F9;
    }
    .cb-review-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: grid;
        place-items: center;
        font-weight: 800;
        font-size: 0.9rem;
        color: #fff;
        background: linear-gradient(135deg, #14B8A6, #0D5F5A);
        flex-shrink: 0;
        box-shadow: 0 4px 10px rgba(15, 118, 110, 0.25);
    }
    .cb-review-card:nth-child(2) .cb-review-avatar { background: linear-gradient(135deg, #F59E0B, #B45309); box-shadow: 0 4px 10px rgba(245, 158, 11, 0.25); }
    .cb-review-card:nth-child(3) .cb-review-avatar { background: linear-gradient(135deg, #22C55E, #15803D); box-shadow: 0 4px 10px rgba(34, 197, 94, 0.25); }
    .cb-review-who { min-width: 0; }
    .cb-review-who strong { display: block; font-size: 0.86rem; color: var(--cb-ink); line-height: 1.3; }
    .cb-review-who small { font-size: 0.74rem; color: var(--cb-muted); }
    .cb-review-verified {
        margin-left: auto;
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        font-size: 0.66rem;
        font-weight: 700;
        color: #B45309;
        background: #FEF3C7;
        border-radius: 999px;
        padding: 0.25rem 0.55rem;
        white-space: nowrap;
        flex-shrink: 0;
    }

    @media (max-width: 991.98px) {
        .cb-reviews-section { padding: 2.5rem 0; }
        .cb-rating-panel { height: auto; }
        .cb-rating-big { font-size: 3rem; }
    }
    @media (max-width: 575.98px) {
        .cb-reviews-section { padding: 2rem 0; }
        .cb-rating-panel { padding: 1.35rem 1.2rem; border-radius: 18px; }
        .cb-rating-big { font-size: 2.6rem; }
        .cb-review-grid { grid-template-columns: 1fr; gap: 0.65rem; }
        .cb-review-card:first-child { grid-column: auto; }
        .cb-review-card { padding: 1rem 1rem 0.9rem; border-radius: 16px; }
        .cb-review-card:first-child .cb-review-text { font-size: 0.9rem; }
        .cb-review-text { font-size: 0.84rem; margin-bottom: 0.85rem; }
        .cb-review-mark { font-size: 2.4rem; }
        .cb-review-avatar { width: 34px; height: 34px; font-size: 0.8rem; }
        .cb-review-who strong { font-size: 0.8rem; }
        .cb-review-who small { font-size: 0.68rem; }
        .cb-review-verified { font-size: 0.6rem; padding: 0.2rem 0.45rem; }
    }

    /* ---------- Responsive ---------- */
    @media (max-width: 991.98px) {
        .cb-hero { padding: 2.75rem 0 3.25rem; }
        .cb-hero-visual { min-height: 440px; margin-top: 0.5rem; max-width: 560px; margin-left: auto; margin-right: auto; }
        .cb-float--rating { top: 2%; left: 2%; }
        .cb-float--delivery { right: 2%; bottom: 16%; }
        .cb-float--students { left: 2%; bottom: 2%; }
        .cb-section { padding: 3.25rem 0; }
    }

    @media (max-width: 767.98px) {
        .cb-hero-side { display: none; }
        .cb-hero { padding-bottom: 2.75rem; }
    }

    @media (max-width: 575.98px) {
        .cb-hero { padding: 2.25rem 0 2.75rem; }
        .cb-hero-title { font-size: 2rem; }
        .cb-mark { white-space: normal; }
        .cb-hero-sub { margin-bottom: 1.4rem; }
        .cb-search-box { flex-wrap: wrap; padding: 0.65rem; gap: 0.45rem; border-radius: 16px; }
        .cb-search-box input { width: 100%; flex: 1 0 100%; padding: 0.55rem 0.45rem; }
        .cb-search-box select { flex: 1; max-width: none; border-left: 0; padding: 0.5rem 0.4rem; }
        .cb-search-box button { flex: 1; justify-content: center; padding: 0.7rem 1rem; }
        .cb-search-icon { display: none; }
        .cb-hero-cta { gap: 0.5rem; margin-top: 1.25rem; }
        .cb-hero-cta .cb-btn { flex: 1 1 calc(50% - 0.5rem); justify-content: center; padding: 0.7rem 0.9rem; font-size: 0.84rem; }
        .cb-stats { gap: 1rem; justify-content: space-between; margin-top: 1.6rem; padding-top: 1.2rem; }
        .cb-stat strong { font-size: 1.1rem; }
        .cb-hero-visual { min-height: 360px; margin-top: 0.25rem; }
        .cb-showcase { width: min(230px, 70%); padding: 0.9rem 1rem 1.05rem; border-radius: 20px; }
        .cb-showcase-cover { height: 120px; font-size: 2.8rem; }
        .cb-showcase-title { font-size: 0.95rem; }
        .cb-float { padding: 0.45rem 0.6rem; font-size: 0.72rem; }
        .cb-float strong { font-size: 0.78rem; }
        .cb-float small { font-size: 0.64rem; }
        .cb-float-icon { width: 28px; height: 28px; font-size: 0.8rem; }
        .cb-float--students { display: none; }
        .cb-float--rating { top: 0; left: 0; }
        .cb-float--delivery { bottom: 2%; right: 0; }
        .cb-section-head { margin-bottom: 1.25rem; }

        /* mobile breathing room: more side padding, calmer type scale */
        .cb-home .container { padding-left: 1.2rem; padding-right: 1.2rem; }
        .cb-home .row.g-3 { --bs-gutter-x: 0.75rem; }
        .cb-hero { padding: 1.85rem 0 2.25rem; }
        .cb-eyebrow { font-size: 0.7rem; padding: 0.34rem 0.75rem 0.34rem 0.35rem; }
        .cb-hero-title { font-size: 1.7rem; margin: 0.9rem 0 0.75rem; }
        .cb-hero-sub { font-size: 0.88rem; line-height: 1.65; margin-bottom: 1.15rem; }
        .cb-search-box { padding: 0.55rem; }
        .cb-search-box input { font-size: 0.85rem; padding: 0.45rem 0.35rem; }
        .cb-search-box select { font-size: 0.78rem; }
        .cb-search-box button { padding: 0.62rem 0.8rem; font-size: 0.8rem; }
        .cb-search-tags { font-size: 0.7rem; gap: 0.35rem; margin-top: 0.65rem; }
        .cb-search-tags a { padding: 0.2rem 0.6rem; }
        .cb-hero-cta { margin-top: 1.05rem; gap: 0.45rem; }
        .cb-hero-cta .cb-btn { padding: 0.6rem 0.7rem; font-size: 0.78rem; gap: 0.35rem; }
        .cb-stats { margin-top: 1.35rem; padding-top: 1rem; gap: 0.6rem; }
        .cb-stat strong { font-size: 1rem; }
        .cb-stat span { font-size: 0.68rem; }
        .cb-h2 { font-size: 1.35rem; line-height: 1.2; }
        .cb-kicker { font-size: 0.68rem; margin-bottom: 0.4rem; }
        .cb-sub { font-size: 0.84rem; }
        .cb-section--cats, .cb-products-section, .cb-reviews-section { padding-top: 1.9rem; padding-bottom: 1.9rem; }
        .cb-trust { padding: 0.9rem 0; }
        .cb-trust-item { gap: 0.5rem; }
        .cb-trust-item i { width: 32px; height: 32px; font-size: 0.88rem; border-radius: 9px; }
        .cb-trust-item strong { font-size: 0.74rem; }
        .cb-trust-item small { font-size: 0.65rem; }
        .cb-why-section { padding: 1.9rem 0; }
        .cb-why-panel { padding: 1.3rem 1rem; }
        .cb-why-title { font-size: 1.4rem; }
        .cb-why-sub { font-size: 0.84rem; }
        .cb-rating-panel { padding: 1.2rem 1rem; }
    }
    @media (max-width: 400px) {
        .cb-hero-title { font-size: 1.55rem; }
        .cb-hero-cta .cb-btn { font-size: 0.74rem; padding: 0.55rem 0.5rem; }
        .cb-product-body { padding: 0.6rem 0.6rem 0.7rem; }
        .cb-product-title { font-size: 0.78rem; }
    }
</style>

<script>
    document.querySelectorAll('.cb-product-wish').forEach(function (btn) {
        btn.addEventListener('click', function () {
            btn.classList.toggle('is-on');
        });
    });

    document.querySelectorAll('.cb-tab').forEach(function (tab) {
        tab.addEventListener('click', function () {
            document.querySelectorAll('.cb-tab').forEach(function (t) {
                t.classList.remove('is-active');
            });
            tab.classList.add('is-active');
        });
    });
</script>

@endsection
