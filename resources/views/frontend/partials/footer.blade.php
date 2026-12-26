@php
    $footerCategories = \App\Models\Category::withCount('products')
        ->orderByDesc('products_count')
        ->take(4)
        ->get();
@endphp

<footer class="cb-footer">
    <div class="cb-footer-glow cb-footer-glow--1"></div>
    <div class="cb-footer-glow cb-footer-glow--2"></div>

    <div class="container position-relative">
        <div class="row g-4 cb-footer-top">
            <div class="col-lg-4 col-12">
                <a href="/" class="cb-footer-brand">
                    <span class="cb-footer-icon"><i class="bi bi-mortarboard-fill"></i></span>
                    <span class="cb-footer-brand-text">
                        Campus Bazar
                        <small>Student Marketplace</small>
                    </span>
                </a>
                <p class="cb-footer-text">
                    A student-first shop for textbooks, notes, stationery and exam gear.
                    We deliver to hostels and department gates on every campus.
                </p>
                <div class="cb-footer-social">
                    <a href="#" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                    <a href="#" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                    <a href="#" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
                    <a href="#" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                </div>
            </div>

            <div class="col-6 col-lg-2">
                <h6 class="cb-footer-heading">Shop by need</h6>
                <ul class="cb-footer-links">
                    @forelse ($footerCategories as $cat)
                        <li><a href="{{ route('shop.index', ['category' => $cat->slug]) }}">{{ $cat->name }}</a></li>
                    @empty
                        <li><a href="{{ route('shop.index') }}">All products</a></li>
                    @endforelse
                </ul>
            </div>

            <div class="col-6 col-lg-2">
                <h6 class="cb-footer-heading">Support</h6>
                <ul class="cb-footer-links">
                    <li><a href="{{ route('contact.page') }}">Contact Us</a></li>
                    <li><a href="#">Delivery Info</a></li>
                    <li><a href="#">Returns</a></li>
                    <li><a href="#">FAQs</a></li>
                </ul>
            </div>

            <div class="col-12 col-lg-4">
                <div class="cb-footer-cta">
                    <span class="cb-footer-cta-badge"><i class="bi bi-tag-fill"></i> Sell with us</span>
                    <h6 class="cb-footer-cta-title">Got books lying around?</h6>
                    <p class="cb-footer-cta-text">List them in minutes. Buyers pay cash on delivery.</p>
                    <a href="{{ auth()->check() ? route('seller.create') : route('register') }}" class="cb-footer-cta-btn">
                        Sell an item <i class="bi bi-arrow-right"></i>
                    </a>
                    <p class="cb-footer-note"><i class="bi bi-shield-check"></i> Free to list · Admin review before it goes live</p>
                </div>
            </div>
        </div>
    </div>

    <div class="cb-footer-bottom">
        <div class="container d-flex flex-wrap align-items-center justify-content-between gap-2">
            <span class="cb-footer-copy">&copy; {{ date('Y') }} Campus Bazar. Built for students.</span>
            <span class="cb-footer-cod"><i class="bi bi-cash-coin"></i> Cash on Delivery only</span>
            <span class="cb-footer-legal d-flex gap-3">
                <a href="#">Privacy</a>
                <a href="#">Terms</a>
            </span>
        </div>
    </div>
</footer>

<style>
    .cb-footer {
        position: relative;
        overflow: hidden;
        background: linear-gradient(180deg, #072A27 0%, #0B1220 55%, #081018 100%);
        color: #94A3B8;
        margin-top: 0;
        font-family: 'Inter', sans-serif;
    }
    .cb-footer::before {
        content: '';
        position: absolute;
        left: 0;
        right: 0;
        top: 0;
        height: 3px;
        background: linear-gradient(90deg, transparent, #F59E0B 20%, #FDE68A 50%, #F59E0B 80%, transparent);
        z-index: 2;
    }
    .cb-footer-glow {
        position: absolute;
        border-radius: 50%;
        filter: blur(90px);
        pointer-events: none;
    }
    .cb-footer-glow--1 { width: 360px; height: 360px; background: #14B8A6; opacity: 0.22; top: -180px; right: -80px; }
    .cb-footer-glow--2 { width: 320px; height: 320px; background: #F59E0B; opacity: 0.12; bottom: -180px; left: -100px; }

    .cb-footer-top { padding: 3.15rem 0 2.4rem; }

    .cb-footer-brand {
        display: inline-flex;
        align-items: center;
        gap: 0.7rem;
        text-decoration: none;
        margin-bottom: 0.95rem;
    }
    .cb-footer-icon {
        width: 42px;
        height: 42px;
        border-radius: 13px;
        display: grid;
        place-items: center;
        background: linear-gradient(135deg, #FBBF24 0%, #F59E0B 55%, #D97706 100%);
        color: #0F172A;
        font-size: 1.25rem;
        box-shadow: 0 8px 18px rgba(245, 158, 11, 0.35);
        flex-shrink: 0;
    }
    .cb-footer-brand-text {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-weight: 800;
        font-size: 1.35rem;
        letter-spacing: -0.02em;
        color: #fff;
        line-height: 1.05;
    }
    .cb-footer-brand-text small {
        display: block;
        font-family: 'Inter', sans-serif;
        font-size: 0.56rem;
        font-weight: 700;
        letter-spacing: 1.6px;
        text-transform: uppercase;
        color: #FCD34D;
        margin-top: 3px;
    }
    .cb-footer-text {
        font-size: 0.88rem;
        line-height: 1.75;
        color: #A7C4BF;
        max-width: 38ch;
        margin: 0;
    }
    .cb-footer-social {
        display: flex;
        gap: 0.5rem;
        margin-top: 1.15rem;
    }
    .cb-footer-social a {
        width: 38px;
        height: 38px;
        border-radius: 11px;
        display: grid;
        place-items: center;
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid rgba(255, 255, 255, 0.1);
        color: #CBD5E1;
        text-decoration: none;
        font-size: 0.95rem;
        transition: all 0.2s ease;
    }
    .cb-footer-social a:hover {
        background: linear-gradient(135deg, #0F766E, #0D5F5A);
        border-color: rgba(245, 158, 11, 0.5);
        color: #fff;
        transform: translateY(-2px);
    }

    .cb-footer-heading {
        color: #FBBF24;
        font-weight: 800;
        font-size: 0.72rem;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        margin-bottom: 1rem;
        font-family: 'Inter', sans-serif;
    }
    .cb-footer-links {
        list-style: none;
        padding: 0;
        margin: 0;
        display: grid;
        gap: 0.62rem;
    }
    .cb-footer-links a {
        position: relative;
        display: inline-block;
        color: #B6CCC8;
        text-decoration: none;
        font-size: 0.88rem;
        transition: color 0.2s ease, transform 0.2s ease;
    }
    .cb-footer-links a:hover {
        color: #fff;
        transform: translateX(3px);
    }

    .cb-footer-cta {
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        padding: 1.15rem 1.2rem 1.1rem;
        border-radius: 18px;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.11);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
    }
    .cb-footer-cta-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        font-size: 0.64rem;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #0F172A;
        background: linear-gradient(135deg, #F59E0B, #D97706);
        padding: 0.24rem 0.55rem;
        border-radius: 999px;
    }
    .cb-footer-cta-title {
        color: #fff;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-weight: 800;
        font-size: 1.08rem;
        margin: 0.7rem 0 0.3rem;
    }
    .cb-footer-cta-text {
        font-size: 0.82rem;
        line-height: 1.6;
        color: #A7C4BF;
        margin: 0 0 0.9rem;
    }
    .cb-footer-cta-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.58rem 1.05rem;
        border-radius: 999px;
        background: linear-gradient(135deg, #F59E0B, #D97706);
        color: #0F172A;
        font-weight: 800;
        font-size: 0.82rem;
        text-decoration: none;
        box-shadow: 0 8px 18px rgba(245, 158, 11, 0.32);
        transition: transform 0.2s ease, box-shadow 0.2s ease, gap 0.2s ease;
    }
    .cb-footer-cta-btn:hover {
        color: #0F172A;
        transform: translateY(-2px);
        gap: 0.65rem;
        box-shadow: 0 12px 24px rgba(245, 158, 11, 0.42);
    }
    .cb-footer-note {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        font-size: 0.72rem;
        color: #7F9A96;
        margin: 0.75rem 0 0;
    }
    .cb-footer-note i { color: #2DD4BF; }

    .cb-footer-bottom {
        position: relative;
        border-top: 1px solid rgba(255, 255, 255, 0.08);
        padding: 1.05rem 0;
        font-size: 0.8rem;
        color: #7F9A96;
    }
    .cb-footer-bottom a {
        color: #7F9A96;
        text-decoration: none;
        transition: color 0.2s ease;
    }
    .cb-footer-bottom a:hover { color: #fff; }
    .cb-footer-cod {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        font-size: 0.72rem;
        font-weight: 700;
        color: #FDE68A;
        background: rgba(245, 158, 11, 0.12);
        border: 1px solid rgba(245, 158, 11, 0.28);
        border-radius: 999px;
        padding: 0.24rem 0.65rem;
    }
    .cb-footer-cod i { color: #F59E0B; }

    @media (max-width: 991.98px) {
        .cb-footer-top { padding: 2.4rem 0 1.9rem; }
        .cb-footer-cta { margin-top: 0.25rem; }
    }
    @media (max-width: 575.98px) {
        .cb-footer-top { padding: 1.9rem 0 1.5rem; }
        .cb-footer-brand { margin-bottom: 0.75rem; }
        .cb-footer-text { font-size: 0.84rem; max-width: none; }
        .cb-footer-heading { font-size: 0.66rem; margin-bottom: 0.75rem; }
        .cb-footer-links { gap: 0.5rem; }
        .cb-footer-links a { font-size: 0.82rem; }
        .cb-footer-bottom { padding: 0.85rem 0; font-size: 0.74rem; }
        .cb-footer-cod { font-size: 0.66rem; }
        .cb-footer-cta { padding: 1rem; }
    }
</style>
