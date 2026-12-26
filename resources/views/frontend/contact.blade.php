@extends('frontend.app')

@section('title', 'Contact — Campus Bazar')

@section('content')
@php
    $supportEmail = $account->email ?? 'support@campusbazar.com';
@endphp

<div class="cb-page cb-contact">
    <div class="container">

        {{-- Hero --}}
        <section class="cb-ct-hero">
            <span class="cb-ct-hero-grid"></span>
            <span class="cb-ct-hero-glow"></span>
            <div class="cb-ct-hero-inner">
                <div class="cb-ct-hero-copy">
                    <div class="cb-ct-crumb">
                        <a href="{{ url('/') }}">Home</a>
                        <i class="bi bi-chevron-right"></i>
                        <span>Contact</span>
                    </div>
                    <span class="cb-ct-kicker"><i class="bi bi-envelope-fill"></i> Contact us</span>
                    <h1 class="cb-ct-h1">We are here <span>to help</span></h1>
                    <p class="cb-ct-sub">
                        Questions about an order, a listing or delivery? Send us a message.
                    </p>
                    <div class="cb-ct-stats">
                        <span><i class="bi bi-clock-history"></i> Reply within 24 hours</span>
                        <span><i class="bi bi-box-seam"></i> Order &amp; delivery help</span>
                        <span><i class="bi bi-shield-check"></i> Safe campus support</span>
                    </div>
                </div>

                <div class="cb-ct-hero-actions">
                    <a href="{{ route('orders.index') }}" class="cb-ct-btn cb-ct-btn--glass">
                        <span class="cb-ct-btn-ico"><i class="bi bi-receipt"></i></span>
                        <span>My orders</span>
                    </a>
                    <a href="{{ auth()->check() ? route('chat.index') : route('login') }}" class="cb-ct-btn cb-ct-btn--amber">
                        <span class="cb-ct-btn-ico"><i class="bi bi-chat-dots"></i></span>
                        <span>Chat now</span>
                        <i class="bi bi-arrow-right cb-ct-btn-arrow"></i>
                    </a>
                </div>
            </div>
        </section>

        @include('frontend.partials.flash')

        <div class="row g-4 cb-ct-row">
            <div class="col-lg-7">
                <div class="cb-ct-form-card">
                    <div class="cb-ct-card-head">
                        <span class="cb-ct-step"><i class="bi bi-send"></i></span>
                        <div>
                            <h2>Send a message</h2>
                            <p>Fill in the form. We reply to your email.</p>
                        </div>
                    </div>

                    <form id="contactForm" action="{{ route('contact.store') }}" method="POST">
                        @csrf

                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="cb-field">
                                    <label for="name">Your name</label>
                                    <input type="text" id="name" name="name"
                                           value="{{ old('name', auth()->user()->name ?? '') }}"
                                           placeholder="Enter your full name" maxlength="255" required>
                                    @error('name') <span class="cb-error">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="cb-field">
                                    <label for="email">Email address</label>
                                    <input type="email" id="email" name="email"
                                           value="{{ old('email', auth()->user()->email ?? '') }}"
                                           placeholder="example@email.com" maxlength="255" required>
                                    @error('email') <span class="cb-error">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="cb-field">
                                    <label for="message">Message</label>
                                    <textarea id="message" name="message" rows="6" maxlength="2000"
                                              placeholder="Write your message here..." required>{{ old('message') }}</textarea>
                                    <div class="cb-ct-counter"><span id="ctChar">{{ mb_strlen(old('message', '')) }}</span> / 2000</div>
                                    @error('message') <span class="cb-error">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        <div class="cb-ct-form-foot">
                            <button type="submit" class="cb-ct-submit" id="contactSubmitBtn">
                                <i class="bi bi-send-fill"></i>
                                <span>Send message</span>
                            </button>
                            <span class="cb-ct-privacy">
                                <i class="bi bi-lock"></i> Your details are only used to reply.
                            </span>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-lg-5">
                <aside class="cb-ct-side">
                    <div class="cb-ct-info-card">
                        <span class="cb-ct-info-ico"><i class="bi bi-envelope-fill"></i></span>
                        <div class="cb-ct-info-body">
                            <small>Email</small>
                            <h3>{{ $supportEmail }}</h3>
                            <span class="cb-ct-info-chip"><i class="bi bi-clock"></i> Reply within 24 hours</span>
                        </div>
                    </div>

                    <div class="cb-ct-help">
                        <h2><i class="bi bi-life-preserver"></i> Quick help</h2>
                        <div class="cb-ct-help-links">
                            <a href="{{ route('orders.index') }}" class="cb-ct-help-link">
                                <span class="cb-ct-help-ico"><i class="bi bi-receipt"></i></span>
                                <span class="cb-ct-help-text">
                                    <strong>Orders &amp; delivery</strong>
                                    <small>Track or cancel an order</small>
                                </span>
                                <i class="bi bi-chevron-right"></i>
                            </a>
                            <a href="{{ route('seller.products') }}" class="cb-ct-help-link">
                                <span class="cb-ct-help-ico"><i class="bi bi-tags"></i></span>
                                <span class="cb-ct-help-text">
                                    <strong>Selling &amp; listings</strong>
                                    <small>Manage items you put on sale</small>
                                </span>
                                <i class="bi bi-chevron-right"></i>
                            </a>
                            <a href="{{ auth()->check() ? route('chat.index') : route('login') }}" class="cb-ct-help-link">
                                <span class="cb-ct-help-ico"><i class="bi bi-chat-dots"></i></span>
                                <span class="cb-ct-help-text">
                                    <strong>Buyer &amp; seller chat</strong>
                                    <small>Talk about an item directly</small>
                                </span>
                                <i class="bi bi-chevron-right"></i>
                            </a>
                            <a href="{{ route('shop.index') }}" class="cb-ct-help-link">
                                <span class="cb-ct-help-ico"><i class="bi bi-bag"></i></span>
                                <span class="cb-ct-help-text">
                                    <strong>Browse the shop</strong>
                                    <small>Books, notes and campus gear</small>
                                </span>
                                <i class="bi bi-chevron-right"></i>
                            </a>
                        </div>
                    </div>

                    <div class="cb-ct-note">
                        <i class="bi bi-cash-coin"></i>
                        <span>All orders use <strong>Cash on Delivery</strong>. Pay when the item reaches your campus.</span>
                    </div>
                </aside>
            </div>
        </div>

    </div>
</div>

<style>
    .cb-page.cb-contact {
        padding: 1.35rem 0 3.25rem;
        background:
            radial-gradient(900px 320px at 12% 0%, rgba(204, 251, 241, 0.55), transparent 65%),
            #F8FAFC;
    }

    /* ---------- Hero ---------- */
    .cb-ct-hero {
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
    .cb-ct-hero-grid {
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
    .cb-ct-hero-glow {
        position: absolute;
        width: 260px;
        height: 260px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(94, 234, 212, 0.45), rgba(94, 234, 212, 0) 70%);
        bottom: -150px;
        left: 32%;
        pointer-events: none;
    }
    .cb-ct-hero-inner {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1.5rem;
        flex-wrap: wrap;
    }
    .cb-ct-hero-copy { min-width: 0; flex: 1 1 320px; }
    .cb-ct-crumb {
        display: flex;
        align-items: center;
        gap: 0.4rem;
        font-size: 0.76rem;
        color: rgba(255, 255, 255, 0.65);
        margin-bottom: 0.75rem;
    }
    .cb-ct-crumb a { color: #A7F3D0; text-decoration: none; }
    .cb-ct-crumb a:hover { color: #fff; }
    .cb-ct-crumb i { font-size: 0.6rem; opacity: 0.7; }
    .cb-ct-kicker {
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
    .cb-ct-kicker i { color: #F59E0B; font-size: 0.7rem; }
    .cb-page .cb-ct-h1 {
        font-size: clamp(1.7rem, 3.4vw, 2.45rem);
        font-weight: 800;
        line-height: 1.1;
        letter-spacing: -0.03em;
        margin: 0.75rem 0 0.55rem;
        color: #fff;
    }
    .cb-ct-h1 span { color: #FBBF24; }
    .cb-ct-sub {
        font-size: 0.9rem;
        line-height: 1.65;
        color: rgba(255, 255, 255, 0.78);
        margin: 0 0 1.05rem;
        max-width: 48ch;
    }
    .cb-ct-stats { display: flex; flex-wrap: wrap; gap: 0.4rem; }
    .cb-ct-stats span {
        display: inline-flex;
        align-items: center;
        gap: 0.32rem;
        font-size: 0.72rem;
        font-weight: 600;
        color: #D1FAE5;
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.16);
        border-radius: 999px;
        padding: 0.3rem 0.68rem;
        white-space: nowrap;
    }
    .cb-ct-stats i { font-size: 0.68rem; color: #5EEAD4; }

    .cb-ct-hero-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.55rem;
        align-items: center;
    }
    .cb-ct-btn {
        position: relative;
        overflow: hidden;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.45rem;
        height: 48px;
        padding: 0 0.9rem 0 0.55rem;
        border-radius: 15px;
        font-size: 0.86rem;
        font-weight: 800;
        letter-spacing: -0.01em;
        text-decoration: none;
        white-space: nowrap;
        transition: transform 0.22s ease, box-shadow 0.22s ease, filter 0.22s ease, background 0.22s ease;
    }
    .cb-ct-btn:hover { transform: translateY(-2px); }
    .cb-ct-btn-ico {
        width: 34px;
        height: 34px;
        display: grid;
        place-items: center;
        border-radius: 11px;
        font-size: 0.95rem;
        flex-shrink: 0;
        transition: transform 0.22s ease;
    }
    .cb-ct-btn:hover .cb-ct-btn-ico { transform: scale(1.06) rotate(-4deg); }
    .cb-ct-btn-arrow { font-size: 0.8rem; transition: transform 0.22s ease; }
    .cb-ct-btn:hover .cb-ct-btn-arrow { transform: translateX(3px); }
    .cb-page .cb-ct-btn--amber {
        background: linear-gradient(135deg, #FDE68A 0%, #FBBF24 45%, #F59E0B 100%);
        color: #0F172A;
        border: 1px solid rgba(255, 255, 255, 0.5);
        box-shadow: 0 12px 26px rgba(245, 158, 11, 0.42), inset 0 1px 0 rgba(255, 255, 255, 0.55);
    }
    .cb-ct-btn--amber::before {
        content: '';
        position: absolute;
        top: 0;
        left: -70%;
        width: 45%;
        height: 100%;
        background: linear-gradient(100deg, transparent, rgba(255, 255, 255, 0.6), transparent);
        transform: skewX(-18deg);
        transition: left 0.55s ease;
        pointer-events: none;
    }
    .cb-ct-btn--amber:hover::before { left: 130%; }
    .cb-ct-btn--amber .cb-ct-btn-ico { background: rgba(15, 23, 42, 0.12); color: #0F172A; }
    .cb-page .cb-ct-btn--amber:hover {
        color: #0F172A;
        filter: brightness(1.04);
        box-shadow: 0 16px 30px rgba(245, 158, 11, 0.5), inset 0 1px 0 rgba(255, 255, 255, 0.6);
    }
    .cb-page .cb-ct-btn--glass {
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.26);
        color: #fff;
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.18);
    }
    .cb-ct-btn--glass .cb-ct-btn-ico { background: rgba(255, 255, 255, 0.16); color: #FDE68A; }
    .cb-page .cb-ct-btn--glass:hover {
        background: rgba(255, 255, 255, 0.22);
        color: #fff;
        box-shadow: 0 10px 24px rgba(0, 0, 0, 0.22), inset 0 1px 0 rgba(255, 255, 255, 0.25);
    }

    /* ---------- Main grid ---------- */
    .cb-ct-row { margin-top: 1.25rem; }

    .cb-ct-form-card {
        background: #fff;
        border: 1px solid #E2E8F0;
        border-radius: 24px;
        padding: 1.4rem 1.5rem 1.5rem;
        box-shadow: 0 18px 40px rgba(15, 23, 42, 0.07);
        height: 100%;
    }
    .cb-ct-card-head {
        display: flex;
        align-items: flex-start;
        gap: 0.65rem;
        margin-bottom: 1rem;
    }
    .cb-ct-step {
        width: 34px;
        height: 34px;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        border-radius: 11px;
        background: linear-gradient(135deg, #0F766E, #0D5F5A);
        color: #fff;
        font-size: 0.9rem;
        box-shadow: 0 6px 14px rgba(15, 118, 110, 0.25);
    }
    .cb-ct-card-head h2 {
        font-size: 1.05rem;
        font-weight: 800;
        margin: 0;
        color: #0B1220;
        line-height: 1.3;
    }
    .cb-ct-card-head p {
        margin: 0.15rem 0 0;
        font-size: 0.78rem;
        color: #64748B;
    }
    .cb-ct-form-card .row.g-3 { --bs-gutter-y: 0; }
    .cb-ct-form-card .cb-field { margin-bottom: 0.85rem; }
    .cb-ct-form-card .cb-field label {
        font-size: 0.74rem;
        font-weight: 700;
        letter-spacing: 0.02em;
        color: #334155;
        margin-bottom: 0.4rem;
    }
    .cb-page.cb-contact .cb-ct-form-card .cb-field input,
    .cb-page.cb-contact .cb-ct-form-card .cb-field textarea {
        border: 1px solid #E2E8F0;
        border-radius: 12px;
        padding: 0.68rem 0.85rem;
        font-size: 0.9rem;
        background: #F8FAFC;
        transition: border-color 0.15s ease, box-shadow 0.15s ease, background 0.15s ease;
    }
    .cb-page.cb-contact .cb-ct-form-card .cb-field input:focus,
    .cb-page.cb-contact .cb-ct-form-card .cb-field textarea:focus {
        outline: none;
        background: #fff;
        border-color: #14B8A6;
        box-shadow: 0 0 0 4px rgba(20, 184, 166, 0.12);
    }
    .cb-page.cb-contact .cb-ct-form-card .cb-field textarea {
        min-height: 140px;
        line-height: 1.65;
        resize: vertical;
    }
    .cb-ct-counter {
        text-align: right;
        font-size: 0.7rem;
        color: #94A3B8;
        margin-top: 0.35rem;
    }
    .cb-ct-form-foot {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        flex-wrap: wrap;
        margin-top: 0.35rem;
    }
    .cb-ct-submit {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.45rem;
        min-width: 170px;
        height: 46px;
        padding: 0 1.25rem;
        border: 0;
        border-radius: 13px;
        background: linear-gradient(135deg, #0F766E, #0D5F5A);
        color: #fff;
        font-size: 0.88rem;
        font-weight: 800;
        cursor: pointer;
        box-shadow: 0 10px 22px rgba(15, 118, 110, 0.28);
        transition: all 0.2s ease;
    }
    .cb-ct-submit:hover:not(:disabled) {
        filter: brightness(1.07);
        transform: translateY(-1px);
        box-shadow: 0 14px 26px rgba(15, 118, 110, 0.34);
    }
    .cb-ct-submit:disabled { opacity: 0.65; cursor: not-allowed; }
    .cb-ct-privacy {
        display: inline-flex;
        align-items: center;
        gap: 0.32rem;
        font-size: 0.72rem;
        color: #64748B;
    }
    .cb-ct-privacy i { color: #0F766E; }

    /* ---------- Sidebar ---------- */
    .cb-ct-side {
        display: flex;
        flex-direction: column;
        gap: 0.85rem;
        height: 100%;
    }
    .cb-ct-info-card {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        background: linear-gradient(135deg, #0F766E 0%, #0B504B 60%, #072A27 100%);
        color: #fff;
        border-radius: 20px;
        padding: 1.05rem 1.1rem;
        box-shadow: 0 16px 36px rgba(7, 42, 39, 0.22);
        position: relative;
        overflow: hidden;
    }
    .cb-ct-info-card::after {
        content: '';
        position: absolute;
        width: 160px;
        height: 160px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(94, 234, 212, 0.35), rgba(94, 234, 212, 0) 70%);
        right: -60px;
        bottom: -80px;
        pointer-events: none;
    }
    .cb-ct-info-ico {
        width: 46px;
        height: 46px;
        border-radius: 14px;
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.2);
        display: grid;
        place-items: center;
        font-size: 1.1rem;
        color: #FDE68A;
        flex-shrink: 0;
        position: relative;
        z-index: 1;
    }
    .cb-ct-info-body { min-width: 0; position: relative; z-index: 1; display: flex; flex-direction: column; gap: 0.15rem; }
    .cb-ct-info-body small {
        font-size: 0.62rem;
        font-weight: 800;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        color: #A7F3D0;
    }
    .cb-ct-info-body h3 {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        font-size: 1rem;
        font-weight: 800;
        margin: 0;
        color: #fff;
        overflow-wrap: anywhere;
    }
    .cb-ct-info-chip {
        display: inline-flex;
        align-items: center;
        gap: 0.28rem;
        font-size: 0.68rem;
        color: #D1FAE5;
        margin-top: 0.15rem;
    }
    .cb-ct-info-chip i { color: #5EEAD4; font-size: 0.66rem; }

    .cb-ct-help {
        background: #fff;
        border: 1px solid #E2E8F0;
        border-radius: 20px;
        padding: 1rem 1.05rem;
        box-shadow: 0 14px 34px rgba(15, 23, 42, 0.06);
    }
    .cb-ct-help h2 {
        display: flex;
        align-items: center;
        gap: 0.4rem;
        font-size: 0.92rem;
        font-weight: 800;
        margin: 0 0 0.6rem;
        color: #0B1220;
    }
    .cb-ct-help h2 i { color: #0F766E; font-size: 0.9rem; }
    .cb-ct-help-links { display: flex; flex-direction: column; gap: 0.35rem; }
    .cb-page .cb-ct-help-link {
        display: flex;
        align-items: center;
        gap: 0.55rem;
        padding: 0.55rem 0.6rem;
        border-radius: 13px;
        border: 1px solid #F1F5F9;
        background: #F8FAFC;
        text-decoration: none;
        color: inherit;
        transition: all 0.18s ease;
    }
    .cb-page .cb-ct-help-link:hover {
        background: #F0FDFA;
        border-color: #99F6E4;
        transform: translateX(2px);
    }
    .cb-ct-help-ico {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        display: grid;
        place-items: center;
        background: #F0FDFA;
        border: 1px solid #CCFBF1;
        color: #0F766E;
        font-size: 0.88rem;
        flex-shrink: 0;
    }
    .cb-ct-help-text {
        flex: 1;
        min-width: 0;
        display: flex;
        flex-direction: column;
    }
    .cb-ct-help-text strong {
        font-size: 0.8rem;
        font-weight: 700;
        color: #0B1220;
        line-height: 1.3;
    }
    .cb-ct-help-text small {
        font-size: 0.68rem;
        color: #64748B;
        line-height: 1.35;
    }
    .cb-ct-help-link > i {
        color: #CBD5E1;
        font-size: 0.7rem;
        flex-shrink: 0;
    }
    .cb-ct-note {
        display: flex;
        align-items: flex-start;
        gap: 0.5rem;
        padding: 0.7rem 0.85rem;
        background: #ECFDF5;
        border: 1px solid #BBF7D0;
        border-radius: 13px;
        font-size: 0.76rem;
        line-height: 1.5;
        color: #15803D;
    }
    .cb-ct-note i { margin-top: 2px; flex-shrink: 0; }
    .cb-ct-note strong { font-weight: 700; }

    /* ---------- SweetAlert theme ---------- */
    .swal2-popup.cb-ct-swal {
        border-radius: 22px;
        padding: 1.5rem 1.4rem 1.3rem;
        font-family: 'Inter', sans-serif;
        box-shadow: 0 30px 60px rgba(15, 23, 42, 0.22);
    }
    .cb-ct-swal .swal2-title {
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        font-size: 1.2rem;
        font-weight: 800;
        color: #0B1220;
    }
    .cb-ct-swal .swal2-html-container { font-size: 0.86rem; color: #475569; }
    .swal2-styled.cb-ct-swal-confirm {
        border-radius: 11px;
        font-family: 'Inter', sans-serif;
        font-size: 0.82rem;
        font-weight: 700;
        padding: 0.62rem 1.15rem;
        box-shadow: none;
    }

    /* ---------- Responsive ---------- */
    @media (max-width: 991.98px) {
        .cb-ct-hero { padding: 1.6rem 1.5rem; border-radius: 20px; }
        .cb-ct-hero-actions { flex: 1 1 100%; }
        .cb-ct-form-card { height: auto; }
        .cb-ct-side { height: auto; }
    }
    @media (max-width: 767.98px) {
        .cb-page.cb-contact { padding: 0.9rem 0 2.5rem; }
        .cb-contact .container { padding-left: 1rem; padding-right: 1rem; }
        .cb-ct-hero { padding: 1.3rem 1.15rem; border-radius: 18px; }
        .cb-ct-h1 { font-size: 1.55rem; }
        .cb-ct-sub { font-size: 0.82rem; margin-bottom: 0.8rem; }
        .cb-ct-stats span { font-size: 0.66rem; padding: 0.26rem 0.55rem; }
        .cb-ct-row { margin-top: 1rem; }
        .cb-ct-form-card { padding: 1.05rem 1rem 1.15rem; border-radius: 18px; }
        .cb-ct-form-card .row.g-3 { --bs-gutter-y: 0; }
    }
    @media (max-width: 575.98px) {
        .cb-contact .container { padding-left: 1.1rem; padding-right: 1.1rem; }
        .cb-ct-stats span:nth-child(3) { display: none; }
        .cb-ct-btn { height: 42px; font-size: 0.78rem; padding: 0 0.7rem 0 0.4rem; border-radius: 13px; gap: 0.35rem; }
        .cb-ct-btn-ico { width: 30px; height: 30px; font-size: 0.84rem; border-radius: 9px; }
        .cb-ct-btn-arrow { display: none; }
        .cb-ct-hero-actions { gap: 0.45rem; }
        .cb-ct-hero-actions .cb-ct-btn { flex: 1 1 calc(50% - 0.25rem); }
        .cb-ct-card-head { gap: 0.5rem; margin-bottom: 0.8rem; }
        .cb-ct-step { width: 30px; height: 30px; font-size: 0.8rem; border-radius: 9px; }
        .cb-ct-card-head h2 { font-size: 0.96rem; }
        .cb-page.cb-contact .cb-ct-form-card .cb-field input,
        .cb-page.cb-contact .cb-ct-form-card .cb-field textarea { font-size: 16px; padding: 0.62rem 0.75rem; }
        .cb-page.cb-contact .cb-ct-form-card .cb-field textarea { min-height: 120px; }
        .cb-ct-form-foot { gap: 0.5rem; }
        .cb-ct-submit { width: 100%; min-height: 44px; font-size: 0.84rem; }
        .cb-ct-privacy { justify-content: center; width: 100%; font-size: 0.68rem; }
        .cb-ct-info-card { padding: 0.9rem 0.95rem; border-radius: 18px; }
        .cb-ct-info-ico { width: 40px; height: 40px; font-size: 1rem; border-radius: 12px; }
        .cb-ct-info-body h3 { font-size: 0.9rem; }
        .cb-ct-help { padding: 0.85rem 0.9rem; border-radius: 18px; }
        .cb-ct-help-link { padding: 0.5rem 0.5rem; gap: 0.5rem; }
        .cb-ct-help-ico { width: 30px; height: 30px; font-size: 0.8rem; border-radius: 9px; }
        .cb-ct-help-text strong { font-size: 0.76rem; }
        .cb-ct-help-text small { font-size: 0.64rem; }
        .cb-ct-note { font-size: 0.72rem; }
    }
</style>

<script>
    (function () {
        var form = document.getElementById('contactForm');
        var message = document.getElementById('message');
        var counter = document.getElementById('ctChar');
        var submitBtn = document.getElementById('contactSubmitBtn');

        if (message && counter) {
            message.addEventListener('input', function () {
                counter.textContent = message.value.length;
            });
        }

        if (!form || !submitBtn) return;

        var swalClass = {
            popup: 'cb-ct-swal',
            confirmButton: 'cb-ct-swal-confirm'
        };

        form.addEventListener('submit', function (e) {
            e.preventDefault();

            if (!form.reportValidity()) return;

            var originalHtml = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="bi bi-send-fill"></i><span>Sending...</span>';

            fetch(form.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: new FormData(form)
            })
            .then(function (response) {
                return response.json().catch(function () { return {}; }).then(function (data) {
                    return { ok: response.ok, status: response.status, data: data };
                });
            })
            .then(function (result) {
                if (!result.ok) {
                    var errors = result.data.errors || {};
                    var firstKey = Object.keys(errors)[0];
                    var message = firstKey ? errors[firstKey][0] : (result.data.message || 'Please check the form and try again.');
                    Swal.fire({
                        icon: 'error',
                        title: 'Message not sent',
                        text: message,
                        confirmButtonText: 'OK',
                        confirmButtonColor: '#0F766E',
                        customClass: swalClass
                    });
                    return;
                }

                Swal.fire({
                    icon: 'success',
                    title: 'Message sent!',
                    text: result.data.message || 'We will reply to your email soon.',
                    confirmButtonText: 'Great',
                    confirmButtonColor: '#0F766E',
                    customClass: swalClass
                });

                form.reset();
                if (counter) counter.textContent = '0';
            })
            .catch(function () {
                Swal.fire({
                    icon: 'error',
                    title: 'Failed to send',
                    text: 'Please try again in a moment.',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#0F766E',
                    customClass: swalClass
                });
            })
            .finally(function () {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalHtml;
            });
        });
    })();
</script>
@endsection
