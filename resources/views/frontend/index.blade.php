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
        <div class="cb-hero-glow cb-hero-glow--1"></div>
        <div class="cb-hero-glow cb-hero-glow--2"></div>
        <div class="container position-relative">
            <div class="row align-items-center g-5">

                <div class="col-lg-6">
                    <span class="cb-eyebrow">
                        <i class="bi bi-stars"></i> Trusted by 12,000+ students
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
                            <button type="submit">Search</button>
                        </div>
                        <div class="cb-search-tags">
                            <span>Popular:</span>
                            <a href="{{ route('shop.index', ['q' => 'Chemistry']) }}">Organic Chemistry</a>
                            <a href="{{ route('shop.index', ['q' => 'HSC']) }}">HSC Notes</a>
                            <a href="{{ route('shop.index', ['q' => 'Calculator']) }}">Calculator</a>
                        </div>
                    </form>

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

                <div class="col-lg-6">
                    <div class="cb-hero-visual">
                        <div class="cb-hero-ring"></div>

                        @php $hero = $products->first(); @endphp
                        <div class="cb-showcase">
                            <div class="cb-showcase-top">
                                <span class="cb-showcase-chip"><i class="bi bi-patch-check-fill"></i> Student seller</span>
                                <span class="cb-showcase-dots"><i class="bi bi-three-dots"></i></span>
                            </div>
                            <div class="cb-showcase-cover">
                                <i class="bi {{ $hero->icon ?? 'bi-book-half' }}"></i>
                            </div>
                            <h3 class="cb-showcase-title">{{ $hero->title ?? 'Your first listing' }}</h3>
                            <p class="cb-showcase-meta">{{ $hero->category->name ?? 'Sell your old books' }} &middot; {{ $hero->seller->name ?? 'Campus Bazar' }}</p>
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
                            <div class="cb-float-icon cb-float-icon--green"><i class="bi bi-truck"></i></div>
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
    <section class="cb-section" id="categories">
        <div class="container">
            <div class="cb-section-head">
                <div>
                    <span class="cb-kicker">Shop by need</span>
                    <h2 class="cb-h2">Everything the semester asks for</h2>
                </div>
                <a href="{{ route('shop.index') }}" class="cb-link">View all categories <i class="bi bi-arrow-right"></i></a>
            </div>

            <div class="row g-3 g-lg-4">
                @foreach ($categories as $i => $cat)
                @php $tile = $tiles[$i % count($tiles)]; @endphp
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="{{ route('shop.index', ['category' => $cat->slug]) }}" class="cb-cat">
                        <span class="cb-cat-icon" style="background: {{ $tile['bg'] }}; color: {{ $tile['fg'] }};">
                            <i class="bi {{ $cat->icon }} "></i>
                        </span>
                        <span class="cb-cat-name">{{ $cat->name }}</span>
                        <span class="cb-cat-count">{{ $cat->products_count }} items</span>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ================= PRODUCTS ================= -->
    <section class="cb-section cb-section--soft" id="products">
        <div class="container">
            <div class="cb-section-head">
                <div>
                    <span class="cb-kicker">Student favourites</span>
                    <h2 class="cb-h2">Best sellers this week</h2>
                </div>
                <div class="cb-tabs">
                    <button type="button" class="cb-tab is-active">All</button>
                    <button type="button" class="cb-tab">Books</button>
                    <button type="button" class="cb-tab">Stationery</button>
                    <button type="button" class="cb-tab">Tech</button>
                </div>
            </div>

            <div class="row g-3 g-lg-4">
                @forelse ($products as $i => $p)
                @php $tile = $tiles[$i % count($tiles)]; @endphp
                <div class="col-6 col-lg-3">
                    <article class="cb-product">
                        <a href="{{ route('shop.show', $p) }}" class="cb-product-media d-block" style="background: {{ $tile['bg'] }};">
                            <span class="cb-product-badge">{{ $p->condition === 'used' ? 'Used' : 'New' }}</span>
                            <i class="bi {{ $p->icon }} cb-product-icon" style="color: {{ $tile['fg'] }};"></i>
                        </a>
                        <div class="cb-product-body">
                            <span class="cb-product-cat">{{ $p->category->name ?? 'General' }} &middot; {{ $p->location ?? 'Bangladesh' }}</span>
                            <h3 class="cb-product-title">
                                <a href="{{ route('shop.show', $p) }}" style="color: inherit; text-decoration: none;">{{ $p->title }}</a>
                            </h3>
                            <div class="cb-product-rating">
                                <i class="bi bi-person-fill"></i> {{ $p->seller->name ?? 'Campus Bazar' }}
                            </div>
                            <div class="cb-product-foot">
                                <div class="cb-price">
                                    <strong>৳ {{ number_format($p->price) }}</strong>
                                    @if($p->old_price)<s>৳ {{ number_format($p->old_price) }}</s>@endif
                                </div>
                                <form action="{{ route('cart.add', $p) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="cb-add" aria-label="Add to cart">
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

            <div class="text-center mt-5">
                <a href="{{ route('shop.index') }}" class="cb-btn cb-btn--outline">Browse all products <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </section>

    <!-- ================= DEAL BANNER ================= -->
    <section class="cb-section">
        <div class="container">
            <div class="cb-deal">
                <div class="cb-deal-glow"></div>
                <div class="row align-items-center g-4 position-relative">
                    <div class="col-lg-7">
                        <span class="cb-deal-tag"><i class="bi bi-lightning-charge-fill"></i> Semester kickoff deal</span>
                        <h2 class="cb-deal-title">Starter kit for a new semester</h2>
                        <p class="cb-deal-text">
                            Any 3 textbooks + notebook set + a calculator pouch.
                            Save up to 30% and get free delivery to your campus.
                        </p>
                        <div class="cb-deal-actions">
                            <a href="#" class="cb-btn cb-btn--amber">Grab the deal</a>
                            <a href="#" class="cb-btn cb-btn--ghost">See what's inside</a>
                        </div>
                        <div class="cb-deal-timer">
                            <span>Ends in</span>
                            <strong id="cbTimer">02d : 14h : 36m</strong>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="cb-deal-art">
                            <div class="cb-deal-card"><i class="bi bi-book"></i><span>Textbooks</span></div>
                            <div class="cb-deal-card"><i class="bi bi-journal-text"></i><span>Notebooks</span></div>
                            <div class="cb-deal-card"><i class="bi bi-calculator"></i><span>Calculator</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= WHY US ================= -->
    <section class="cb-section cb-section--soft">
        <div class="container">
            <div class="cb-section-head cb-section-head--center">
                <div>
                    <span class="cb-kicker">Built for campus life</span>
                    <h2 class="cb-h2">Why students pick Campus Bazar</h2>
                    <p class="cb-sub">A shop that understands tight budgets and tight deadlines.</p>
                </div>
            </div>

            <div class="row g-3 g-lg-4">
                <div class="col-md-4">
                    <div class="cb-why">
                        <div class="cb-why-icon"><i class="bi bi-wallet2"></i></div>
                        <h3>Student prices</h3>
                        <p>Bundle discounts on full course sets. Show your student ID and get 5% back on every order.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="cb-why">
                        <div class="cb-why-icon"><i class="bi bi-geo-alt"></i></div>
                        <h3>Delivered to campus</h3>
                        <p>Choose your hall, department or campus gate at checkout. Most orders reach in 24 hours.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="cb-why">
                        <div class="cb-why-icon"><i class="bi bi-people"></i></div>
                        <h3>Made by students</h3>
                        <p>Our catalogue follows real syllabuses. Ask our team for the right edition before you buy.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= REVIEWS ================= -->
    <section class="cb-section">
        <div class="container">
            <div class="cb-section-head">
                <div>
                    <span class="cb-kicker">Student voices</span>
                    <h2 class="cb-h2">Reviews from the campus</h2>
                </div>
                <div class="cb-score">
                    <strong>4.9</strong>
                    <div>
                        <span class="cb-stars"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></span>
                        <small>From 2,400+ reviews</small>
                    </div>
                </div>
            </div>

            <div class="row g-3 g-lg-4">
                @foreach ($reviews as $r)
                <div class="col-md-4">
                    <div class="cb-review">
                        <div class="cb-review-quote">&ldquo;</div>
                        <p class="cb-review-text">{{ $r['text'] }}</p>
                        <div class="cb-review-user">
                            <span class="cb-review-avatar">{{ $r['initial'] }}</span>
                            <div>
                                <strong>{{ $r['name'] }}</strong>
                                <small>{{ $r['dept'] }}</small>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ================= NEWSLETTER ================= -->
    <section class="cb-section">
        <div class="container">
            <div class="cb-news">
                <div class="row align-items-center g-4">
                    <div class="col-lg-7">
                        <h2 class="cb-news-title">New stock, straight to your inbox</h2>
                        <p class="cb-news-text">Get an alert when your course books arrive, plus student-only discount codes.</p>
                    </div>
                    <div class="col-lg-5">
                        <form class="cb-news-form" onsubmit="return false;">
                            <input type="email" placeholder="you@student.edu" aria-label="Email address">
                            <button type="submit">Subscribe</button>
                        </form>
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
        padding: 4.5rem 0 4rem;
        background:
            radial-gradient(1200px 500px at 85% -10%, #CCFBF1 0%, rgba(204, 251, 241, 0) 60%),
            linear-gradient(180deg, #F8FAFC 0%, #FFFFFF 100%);
    }
    .cb-hero-glow {
        position: absolute;
        border-radius: 50%;
        filter: blur(70px);
        opacity: 0.55;
        pointer-events: none;
    }
    .cb-hero-glow--1 {
        width: 380px; height: 380px;
        background: #99F6E4;
        top: -120px; right: 8%;
    }
    .cb-hero-glow--2 {
        width: 300px; height: 300px;
        background: #FDE9B5;
        bottom: -140px; left: -60px;
    }

    .cb-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.42rem 0.85rem;
        border-radius: 999px;
        background: #fff;
        border: 1px solid var(--cb-line);
        box-shadow: 0 6px 16px rgba(15, 23, 42, 0.05);
        font-size: 0.8rem;
        font-weight: 600;
        color: var(--cb-text);
    }
    .cb-eyebrow i { color: var(--cb-amber); }

    .cb-hero-title {
        font-size: clamp(2.1rem, 4.6vw, 3.5rem);
        font-weight: 800;
        line-height: 1.08;
        color: var(--cb-ink);
        margin: 1.1rem 0 1rem;
    }
    .cb-mark {
        position: relative;
        z-index: 0;
        display: inline-block;
        color: var(--cb-primary);
        white-space: nowrap;
    }
    .cb-mark::after {
        content: '';
        position: absolute;
        left: 0;
        right: 0;
        bottom: 0.06em;
        height: 0.28em;
        border-radius: 4px;
        background: rgba(251, 191, 36, 0.55);
        z-index: -1;
    }

    .cb-hero-sub {
        font-size: 1.02rem;
        line-height: 1.7;
        color: var(--cb-muted);
        max-width: 46ch;
        margin-bottom: 1.75rem;
    }

    .cb-search-box {
        display: flex;
        align-items: center;
        gap: 0.4rem;
        background: #fff;
        border: 1px solid var(--cb-line);
        border-radius: 16px;
        padding: 0.45rem 0.45rem 0.45rem 1rem;
        box-shadow: 0 12px 30px rgba(15, 23, 42, 0.07);
        max-width: 560px;
    }
    .cb-search-icon { color: var(--cb-muted); font-size: 1.05rem; }
    .cb-search-box input {
        flex: 1;
        min-width: 0;
        border: 0;
        outline: none;
        font-size: 0.92rem;
        padding: 0.55rem 0.4rem;
        color: var(--cb-text);
        background: transparent;
    }
    .cb-search-box select {
        border: 0;
        border-left: 1px solid var(--cb-line);
        background: transparent;
        padding: 0.4rem 0.5rem 0.4rem 0.75rem;
        font-size: 0.85rem;
        color: var(--cb-text);
        outline: none;
        max-width: 150px;
    }
    .cb-search-box button {
        border: 0;
        border-radius: 12px;
        padding: 0.7rem 1.2rem;
        background: linear-gradient(135deg, var(--cb-primary), var(--cb-primary-dark));
        color: #fff;
        font-weight: 600;
        font-size: 0.88rem;
        transition: filter 0.2s ease;
    }
    .cb-search-box button:hover { filter: brightness(1.08); }

    .cb-search-tags {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.5rem;
        margin-top: 0.75rem;
        font-size: 0.8rem;
        color: var(--cb-muted);
    }
    .cb-search-tags a {
        text-decoration: none;
        color: var(--cb-text);
        background: #fff;
        border: 1px solid var(--cb-line);
        border-radius: 999px;
        padding: 0.22rem 0.7rem;
        transition: all 0.2s ease;
    }
    .cb-search-tags a:hover {
        border-color: var(--cb-primary);
        color: var(--cb-primary);
    }

    .cb-stats {
        display: flex;
        gap: 2rem;
        margin-top: 2.25rem;
        padding-top: 1.5rem;
        border-top: 1px solid var(--cb-line);
        max-width: 520px;
    }
    .cb-stat strong {
        display: block;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 1.3rem;
        color: var(--cb-ink);
        line-height: 1.2;
    }
    .cb-stat span {
        font-size: 0.78rem;
        color: var(--cb-muted);
    }

    /* Hero visual */
    .cb-hero-visual {
        position: relative;
        min-height: 430px;
        display: grid;
        place-items: center;
    }
    .cb-hero-ring {
        position: absolute;
        width: min(430px, 88%);
        aspect-ratio: 1;
        border-radius: 50%;
        background: linear-gradient(145deg, #CCFBF1, #CCFBF1 55%, #FEF3C7);
        box-shadow: inset 0 0 0 18px rgba(255, 255, 255, 0.65);
        animation: cb-pulse 7s ease-in-out infinite;
    }
    @keyframes cb-pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.03); }
    }

    .cb-showcase {
        position: relative;
        width: min(300px, 78%);
        background: #fff;
        border-radius: 22px;
        padding: 1.1rem 1.2rem 1.25rem;
        box-shadow: 0 24px 60px rgba(15, 23, 42, 0.16);
        transform: rotate(-3deg);
        animation: cb-float-card 6s ease-in-out infinite;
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
        color: var(--cb-green);
        background: #DCFCE7;
        border-radius: 999px;
        padding: 0.28rem 0.6rem;
    }
    .cb-showcase-dots { color: #CBD5E1; }
    .cb-showcase-cover {
        height: 148px;
        border-radius: 14px;
        display: grid;
        place-items: center;
        background: linear-gradient(135deg, #0F766E, #0B1220);
        color: #5EEAD4;
        font-size: 3.4rem;
        margin-bottom: 0.9rem;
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
        background: #fff;
        border-radius: 14px;
        padding: 0.6rem 0.85rem;
        box-shadow: 0 16px 40px rgba(15, 23, 42, 0.14);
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
    .cb-float-icon--green { background: #DCFCE7; color: #15803D; }
    .cb-float--rating {
        top: -1%;
        left: -8%;
        animation: cb-bob 5s ease-in-out infinite;
    }
    .cb-float--delivery {
        bottom: 16%;
        right: 0;
        animation: cb-bob 6s ease-in-out 0.8s infinite;
    }
    .cb-float--students {
        bottom: 0;
        left: 6%;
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

    /* ---------- Categories ---------- */
    .cb-cat {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        gap: 0.35rem;
        height: 100%;
        padding: 1.4rem 0.75rem 1.2rem;
        border-radius: 16px;
        background: #fff;
        border: 1px solid var(--cb-line);
        text-decoration: none;
        transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
    }
    .cb-cat:hover {
        transform: translateY(-4px);
        border-color: #99F6E4;
        box-shadow: 0 16px 34px rgba(15, 118, 110, 0.12);
    }
    .cb-cat-icon {
        width: 52px;
        height: 52px;
        border-radius: 15px;
        display: grid;
        place-items: center;
        font-size: 1.35rem;
        margin-bottom: 0.4rem;
        transition: transform 0.25s ease;
    }
    .cb-cat:hover .cb-cat-icon { transform: scale(1.08) rotate(-4deg); }
    .cb-cat-name {
        font-size: 0.9rem;
        font-weight: 700;
        color: var(--cb-ink);
        line-height: 1.3;
    }
    .cb-cat-count { font-size: 0.74rem; color: var(--cb-muted); }

    /* ---------- Tabs ---------- */
    .cb-tabs { display: flex; gap: 0.4rem; flex-wrap: wrap; }
    .cb-tab {
        border: 1px solid var(--cb-line);
        background: #fff;
        color: var(--cb-muted);
        font-size: 0.82rem;
        font-weight: 600;
        border-radius: 999px;
        padding: 0.42rem 1rem;
        transition: all 0.2s ease;
    }
    .cb-tab:hover { color: var(--cb-primary); border-color: #99F6E4; }
    .cb-tab.is-active {
        background: var(--cb-primary);
        border-color: var(--cb-primary);
        color: #fff;
        box-shadow: 0 8px 18px rgba(15, 118, 110, 0.25);
    }

    /* ---------- Product card ---------- */
    .cb-product {
        background: #fff;
        border: 1px solid var(--cb-line);
        border-radius: 18px;
        overflow: hidden;
        height: 100%;
        display: flex;
        flex-direction: column;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }
    .cb-product:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(15, 23, 42, 0.1);
    }
    .cb-product-media {
        position: relative;
        aspect-ratio: 4 / 3;
        display: grid;
        place-items: center;
        overflow: hidden;
    }
    .cb-product-icon {
        font-size: 3rem;
        transition: transform 0.3s ease;
    }
    .cb-product:hover .cb-product-icon { transform: scale(1.1) rotate(-5deg); }
            .cb-product-badge {
        position: absolute;
        top: 0.65rem;
        left: 0.65rem;
        background: #F59E0B;
        color: #0F172A;
        font-size: 0.66rem;
        font-weight: 700;
        letter-spacing: 0.02em;
        padding: 0.25rem 0.55rem;
        border-radius: 6px;
    }
    .cb-product-wish {
        position: absolute;
        top: 0.6rem;
        right: 0.6rem;
        width: 30px;
        height: 30px;
        border-radius: 50%;
        border: 0;
        background: rgba(255, 255, 255, 0.9);
        color: #64748B;
        display: grid;
        place-items: center;
        font-size: 0.85rem;
        transition: all 0.2s ease;
    }
    .cb-product-wish:hover,
    .cb-product-wish.is-on { color: #E11D48; }

    .cb-product-body {
        padding: 0.9rem 1rem 1rem;
        display: flex;
        flex-direction: column;
        flex: 1;
    }
    .cb-product-cat {
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: var(--cb-primary);
        margin-bottom: 0.25rem;
    }
    .cb-product-title {
        font-size: 0.92rem;
        font-weight: 700;
        color: var(--cb-ink);
        line-height: 1.4;
        margin: 0 0 0.4rem;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .cb-product-rating {
        font-size: 0.76rem;
        color: var(--cb-ink);
        font-weight: 600;
        margin-bottom: 0.7rem;
    }
    .cb-product-rating i { color: #F59E0B; font-size: 0.72rem; }
    .cb-product-rating span { color: #94A3B8; font-weight: 400; }
    .cb-product-foot {
        margin-top: auto;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
    }
    .cb-price strong {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 1rem;
        color: var(--cb-ink);
        display: block;
        line-height: 1.2;
    }
    .cb-price s { font-size: 0.75rem; color: #94A3B8; }
    .cb-add {
        width: 38px;
        height: 38px;
        border-radius: 11px;
        border: 1px solid var(--cb-line);
        background: #fff;
        color: var(--cb-ink);
        display: grid;
        place-items: center;
        font-size: 0.95rem;
        transition: all 0.2s ease;
        flex-shrink: 0;
    }
    .cb-add:hover {
        background: var(--cb-primary);
        border-color: var(--cb-primary);
        color: #fff;
    }

    /* ---------- Deal ---------- */
    .cb-deal {
        position: relative;
        overflow: hidden;
        border-radius: 26px;
        padding: 3rem;
        background: linear-gradient(120deg, #0B1220 0%, #0F3D3A 58%, #0D5F5A 100%);
        color: #fff;
    }
    .cb-deal-glow {
        position: absolute;
        width: 420px;
        height: 420px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(45, 212, 191, 0.45), rgba(45, 212, 191, 0) 70%);
        top: -160px;
        right: -40px;
    }
    .cb-deal-tag {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        font-size: 0.74rem;
        font-weight: 700;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        color: #1E293B;
        background: var(--cb-amber);
        border-radius: 999px;
        padding: 0.35rem 0.85rem;
    }
    .cb-deal-title {
        font-size: clamp(1.6rem, 3vw, 2.4rem);
        font-weight: 800;
        margin: 1rem 0 0.75rem;
        color: #fff;
    }
    .cb-deal-text {
        color: #C7D2FE;
        font-size: 0.95rem;
        line-height: 1.7;
        max-width: 48ch;
        margin-bottom: 1.5rem;
    }
    .cb-deal-actions { display: flex; flex-wrap: wrap; gap: 0.65rem; }
    .cb-deal-timer {
        display: inline-flex;
        align-items: center;
        gap: 0.6rem;
        margin-top: 1.5rem;
        font-size: 0.8rem;
        color: #5EEAD4;
    }
    .cb-deal-timer strong {
        color: #fff;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 0.95rem;
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.16);
        border-radius: 8px;
        padding: 0.35rem 0.7rem;
    }
    .cb-deal-art {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
        align-items: center;
    }
    .cb-deal-card {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        width: 100%;
        max-width: 270px;
        padding: 0.9rem 1.1rem;
        border-radius: 14px;
        background: rgba(255, 255, 255, 0.09);
        border: 1px solid rgba(255, 255, 255, 0.16);
        backdrop-filter: blur(6px);
        font-weight: 600;
        font-size: 0.9rem;
    }
    .cb-deal-card:nth-child(2) { transform: translateX(18px); }
    .cb-deal-card i {
        width: 34px;
        height: 34px;
        border-radius: 9px;
        display: grid;
        place-items: center;
        background: rgba(251, 191, 36, 0.2);
        color: var(--cb-amber);
    }

    /* ---------- Why ---------- */
    .cb-why {
        height: 100%;
        background: #fff;
        border: 1px solid var(--cb-line);
        border-radius: 18px;
        padding: 1.9rem 1.6rem;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }
    .cb-why:hover {
        transform: translateY(-4px);
        box-shadow: 0 18px 38px rgba(15, 23, 42, 0.08);
    }
    .cb-why-icon {
        width: 52px;
        height: 52px;
        border-radius: 15px;
        display: grid;
        place-items: center;
        font-size: 1.35rem;
        background: linear-gradient(135deg, #F0FDFA, #CCFBF1);
        color: var(--cb-primary);
        margin-bottom: 1rem;
    }
    .cb-why h3 {
        font-size: 1.05rem;
        font-weight: 700;
        color: var(--cb-ink);
        margin-bottom: 0.5rem;
    }
    .cb-why p {
        font-size: 0.88rem;
        line-height: 1.7;
        color: var(--cb-muted);
        margin: 0;
    }

    /* ---------- Reviews ---------- */
    .cb-score {
        display: flex;
        align-items: center;
        gap: 0.7rem;
    }
    .cb-score strong {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 2rem;
        color: var(--cb-ink);
        line-height: 1;
    }
    .cb-stars { color: #F59E0B; font-size: 0.8rem; display: block; }
    .cb-score small { color: var(--cb-muted); font-size: 0.74rem; }

    .cb-review {
        position: relative;
        height: 100%;
        background: #fff;
        border: 1px solid var(--cb-line);
        border-radius: 18px;
        padding: 1.75rem 1.5rem 1.5rem;
    }
    .cb-review-quote {
        font-family: Georgia, serif;
        font-size: 3rem;
        line-height: 1;
        color: #CCFBF1;
        margin-bottom: 0.25rem;
    }
    .cb-review-text {
        font-size: 0.9rem;
        line-height: 1.75;
        color: var(--cb-text);
        margin-bottom: 1.25rem;
    }
    .cb-review-user {
        display: flex;
        align-items: center;
        gap: 0.65rem;
        padding-top: 1rem;
        border-top: 1px solid var(--cb-line);
    }
    .cb-review-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: grid;
        place-items: center;
        font-weight: 700;
        color: #fff;
        background: linear-gradient(135deg, #14B8A6, #0D5F5A);
        flex-shrink: 0;
    }
    .cb-review-user strong {
        display: block;
        font-size: 0.86rem;
        color: var(--cb-ink);
        line-height: 1.3;
    }
    .cb-review-user small { font-size: 0.75rem; color: var(--cb-muted); }

    /* ---------- Newsletter ---------- */
    .cb-news {
        border-radius: 24px;
        border: 1px solid var(--cb-line);
        background: linear-gradient(135deg, #F0FDFA, #F8FAFC 55%, #FEF9E7);
        padding: 2.5rem;
    }
    .cb-news-title {
        font-size: clamp(1.3rem, 2.4vw, 1.8rem);
        font-weight: 800;
        color: var(--cb-ink);
        margin: 0 0 0.5rem;
    }
    .cb-news-text {
        color: var(--cb-muted);
        font-size: 0.92rem;
        margin: 0;
    }
    .cb-news-form {
        display: flex;
        gap: 0.5rem;
        background: #fff;
        border: 1px solid var(--cb-line);
        border-radius: 14px;
        padding: 0.4rem;
        box-shadow: 0 10px 26px rgba(15, 23, 42, 0.06);
    }
    .cb-news-form input {
        flex: 1;
        min-width: 0;
        border: 0;
        outline: none;
        background: transparent;
        padding: 0.6rem 0.8rem;
        font-size: 0.9rem;
    }
    .cb-news-form button {
        border: 0;
        border-radius: 10px;
        padding: 0.75rem 1.35rem;
        background: linear-gradient(135deg, var(--cb-primary), var(--cb-primary-dark));
        color: #fff;
        font-weight: 700;
        font-size: 0.88rem;
    }

    /* ---------- Responsive ---------- */
    @media (max-width: 991.98px) {
        .cb-hero { padding: 2.75rem 0 3rem; }
        .cb-hero-visual { min-height: 400px; margin-top: 1rem; }
        .cb-float--rating { top: -2%; left: -2%; }
        .cb-float--delivery { right: 2%; }
        .cb-section { padding: 3.25rem 0; }
        .cb-deal { padding: 2rem 1.5rem; }
        .cb-deal-card:nth-child(2) { transform: none; }
        .cb-deal-art { flex-direction: row; flex-wrap: wrap; justify-content: center; }
        .cb-deal-card { max-width: 200px; }
    }

    @media (max-width: 575.98px) {
        .cb-hero-title { font-size: 2rem; }
        .cb-search-box { flex-wrap: wrap; padding: 0.75rem; gap: 0.5rem; }
        .cb-search-box input { width: 100%; flex: 1 0 100%; padding-left: 0.25rem; }
        .cb-search-box select { flex: 1; max-width: none; border-left: 0; }
        .cb-search-box button { flex: 1; }
        .cb-search-icon { display: none; }
        .cb-stats { gap: 1.25rem; justify-content: space-between; }
        .cb-stat strong { font-size: 1.1rem; }
        .cb-hero-visual { min-height: 380px; }
        .cb-showcase { width: 82%; }
        .cb-float--students { display: none; }
        .cb-float--rating { top: -2%; left: 0; }
        .cb-float--delivery { bottom: 6%; }
        .cb-news { padding: 1.5rem; }
        .cb-news-form { flex-direction: column; }
        .cb-section-head { margin-bottom: 1.5rem; }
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
