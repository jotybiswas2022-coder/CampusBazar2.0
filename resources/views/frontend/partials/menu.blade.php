@php
use Illuminate\Support\Str;
@endphp

<!-- Top announcement bar -->
<div class="cb-topbar">
    <div class="container-fluid">
        <div class="cb-topbar-inner">
            <span class="cb-topbar-left"><i class="bi bi-truck"></i> Free campus delivery on orders over ৳ 1,000</span>
            <span class="cb-topbar-right"><i class="bi bi-cash-coin"></i> Cash on Delivery available &nbsp;&middot;&nbsp; <a href="{{ route('contact.page') }}">Need help?</a></span>
        </div>
    </div>
</div>

<!-- Top Bar -->
<nav class="navbar navbar-expand-lg chatbox-top-navbar cb-nav-shell py-2">
    <div class="container-fluid">
        <a class="navbar-brand chatbox-brand-link d-flex align-items-center gap-2 fw-bold fs-5" href="/">
            <div class="chatbox-brand-icon-wrap">
                <i class="bi bi-mortarboard-fill chatbox-brand-icon"></i>
            </div>
            <span class="chatbox-brand-text d-flex flex-column lh-1">Campus Bazar<span class="chatbox-brand-sub">Student Marketplace</span></span>
        </a>

        <div class="d-flex align-items-center gap-2 order-lg-3 cb-nav-mobile-actions">
            <a href="{{ route('cart.index') }}" class="cb-cart-btn" aria-label="Cart">
                <i class="bi bi-bag"></i>
                <span class="cb-cart-count">{{ \App\Http\Controllers\CartController::count() }}</span>
            </a>
            <button class="navbar-toggler chatbox-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0 cb-nav-links">
                <li class="nav-item">
                    <a class="nav-link chatbox-navlink-top {{ request()->is('/') ? 'active-navlink-chatbox' : '' }}" href="{{ url('/') }}">
                        <i class="bi bi-house-door"></i>
                        <span>Home</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link chatbox-navlink-top {{ request()->is('shop*') || request()->is('products*') ? 'active-navlink-chatbox' : '' }}" href="{{ route('shop.index') }}">
                        <i class="bi bi-shop"></i>
                        <span>Shop</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link chatbox-navlink-top cb-nav-sell {{ request()->is('sell*') ? 'active-navlink-chatbox' : '' }}" href="{{ route('seller.products') }}">
                        <i class="bi bi-tag-fill"></i>
                        <span>Sell Item</span>
                    </a>
                </li>
                @auth
                <li class="nav-item">
                    <a class="nav-link chatbox-navlink-top {{ request()->is('orders*') ? 'active-navlink-chatbox' : '' }}" href="{{ route('orders.index') }}">
                        <i class="bi bi-receipt"></i>
                        <span>Orders</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link chatbox-navlink-top {{ request()->is('sales*') ? 'active-navlink-chatbox' : '' }}" href="{{ route('orders.sales') }}">
                        <i class="bi bi-bag-check"></i>
                        <span>Sales</span>
                        @php $awaitingSales = auth()->user()->awaitingSalesCount(); @endphp
                        @if($awaitingSales > 0)
                            <span class="cb-cart-count cb-unread-count">{{ $awaitingSales }}</span>
                        @endif
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link chatbox-navlink-top {{ request()->is('messages*') ? 'active-navlink-chatbox' : '' }}" href="{{ route('chat.index') }}">
                        <i class="bi bi-chat-dots"></i>
                        <span>Chat</span>
                        @php $unread = auth()->user()->unreadMessages(); @endphp
                        @if($unread > 0)
                            <span class="cb-cart-count cb-unread-count">{{ $unread }}</span>
                        @endif
                    </a>
                </li>
                @if(auth()->user()->is_admin == 1)
                <li class="nav-item">
                    <a class="nav-link chatbox-navlink-top {{ Str::startsWith(request()->path(), 'admin') ? 'active-navlink-chatbox' : '' }}" href="{{ route('admin.dashboard') }}">
                        <i class="bi bi-speedometer2"></i>
                        <span>Admin</span>
                    </a>
                </li>
                @endif
                @endauth
                <li class="nav-item">
                    <a class="nav-link chatbox-navlink-top {{ request()->is('contact') ? 'active-navlink-chatbox' : '' }}" href="{{ route('contact.page') }}">
                        <i class="bi bi-envelope"></i>
                        <span>Contact</span>
                    </a>
                </li>
                <li class="nav-item d-none d-lg-block">
                    <a class="nav-link chatbox-navlink-top {{ request()->is('cart') || request()->is('checkout') ? 'active-navlink-chatbox' : '' }}" href="{{ route('cart.index') }}">
                        <i class="bi bi-bag"></i>
                        <span>Cart</span>
                        <span class="cb-cart-count">{{ \App\Http\Controllers\CartController::count() }}</span>
                    </a>
                </li>
            </ul>

            <!-- Right: auth actions (login/signup or logout) -->
            <ul class="navbar-nav align-items-center gap-2 flex-shrink-0 chatbox-auth-right mt-2 mt-lg-0">
                @auth
                <li class="nav-item">
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="nav-link chatbox-navlink-top chatbox-logout-btn border-0">
                            <i class="bi bi-box-arrow-right"></i>
                            <span>Logout</span>
                        </button>
                    </form>
                </li>
                @else
                <li class="nav-item">
                    <a class="nav-link chatbox-navlink-top chatbox-login-link {{ request()->is('login') ? 'active-navlink-chatbox' : '' }}" href="/login">
                        <i class="bi bi-person-circle"></i>
                        <span>Login</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link chatbox-signup-button" href="/register">
                        <i class="bi bi-person-plus"></i>
                        <span>Signup</span>
                    </a>
                </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>



<style>
    /* Connectly - Global Styles */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

:root {
    --clr-primary: #0F766E;
    --clr-light: #2DD4BF;
    --clr-dark: #0D5F5A;
    --clr-gradient: linear-gradient(135deg, #0F766E 0%, #0D5F5A 100%);
    --clr-gradient-light: linear-gradient(135deg, #2DD4BF 0%, #0F766E 100%);
    --clr-bg: #F8FAFC;
    --clr-surface: #FFFFFF;
    --clr-text: #0F172A;
    --clr-muted: #64748B;
    --clr-border: rgba(15, 118, 110, 0.08);
    --chatbox-navbar-height: 68px;
    --shadow-sm: 0 1px 3px rgba(15, 23, 42, 0.04);
    --shadow-md: 0 4px 16px rgba(15, 118, 110, 0.08);
    --shadow-lg: 0 8px 32px rgba(15, 118, 110, 0.12);
    --radius-sm: 8px;
    --radius-md: 12px;
    --radius-lg: 16px;
    --radius-full: 999px;
}

body {
    font-family: 'Inter', 'Segoe UI', system-ui, -apple-system, sans-serif;
    background: var(--clr-bg);
    color: var(--clr-text);
    overflow-x: hidden;
    margin: 0;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}

/* ===== TOP NAVBAR ===== */
.chatbox-top-navbar {
    background: rgba(255, 255, 255, 0.85);
    backdrop-filter: blur(20px) saturate(180%);
    -webkit-backdrop-filter: blur(20px) saturate(180%);
    border-bottom: 1px solid var(--clr-border);
    position: sticky;
    top: 0;
    z-index: 1050;
    flex-shrink: 0;
    min-height: var(--chatbox-navbar-height);
    animation: chatbox-navbar-slide-down 0.5s ease-out forwards;
    box-shadow: 0 1px 4px rgba(15, 118, 110, 0.04);
}

.chatbox-top-navbar .container-fluid {
    padding-left: 1.25rem;
    padding-right: 1.25rem;
}

@keyframes chatbox-navbar-slide-down {
    from {
        transform: translateY(-100%);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}

/* ===== BRAND / LOGO ===== */
.chatbox-brand-link {
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 6px 0;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.chatbox-brand-link:hover {
    transform: translateY(-1px);
}

.chatbox-brand-icon-wrap {
    width: 38px;
    height: 38px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--clr-gradient);
    border-radius: var(--radius-sm);
    box-shadow: 0 4px 12px rgba(15, 118, 110, 0.25);
    transition: all 0.3s ease;
    animation: chatbox-brand-float 3s ease-in-out infinite;
}

.chatbox-brand-link:hover .chatbox-brand-icon-wrap {
    box-shadow: 0 6px 20px rgba(15, 118, 110, 0.35);
    transform: rotate(-8deg) scale(1.05);
}

@keyframes chatbox-brand-float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-3px); }
}

.chatbox-brand-icon {
    color: #fff;
    font-size: 1.25rem;
    line-height: 1;
}

.chatbox-brand-text {
    font-size: 1.35rem;
    font-weight: 800;
    background: var(--clr-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    letter-spacing: -0.5px;
    position: relative;
}

.chatbox-brand-text::after {
    content: '';
    position: absolute;
    bottom: -2px;
    left: 0;
    width: 100%;
    height: 2px;
    background: var(--clr-gradient);
    border-radius: 2px;
    transform: scaleX(0);
    transform-origin: right;
    transition: transform 0.3s ease;
}

.chatbox-brand-link:hover .chatbox-brand-text::after {
    transform: scaleX(1);
    transform-origin: left;
}

/* ===== TOGGLER ===== */
.chatbox-toggler {
    border: none;
    padding: 8px;
    border-radius: var(--radius-sm);
    background: transparent;
    transition: all 0.3s ease;
}

.chatbox-toggler:hover {
    background: var(--clr-border);
}

.chatbox-toggler:focus {
    box-shadow: none;
}

.chatbox-toggler .navbar-toggler-icon {
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba(15,118,110,0.7)' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
}

/* ===== NAV LINKS ===== */
.navbar .chatbox-navlink-top {
    text-decoration: none;
    color: var(--clr-muted);
    font-weight: 500;
    font-size: 0.875rem;
    padding: 8px 14px;
    border-radius: var(--radius-sm);
    transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    display: inline-flex;
    align-items: center;
    gap: 6px;
    position: relative;
    background: transparent;
}

.navbar .chatbox-navlink-top i {
    font-size: 1rem;
    transition: transform 0.25s ease;
}

.navbar .chatbox-navlink-top span {
    transition: color 0.25s ease;
}

.navbar .chatbox-navlink-top::before {
    content: '';
    position: absolute;
    inset: 0;
    border-radius: var(--radius-sm);
    background: var(--clr-gradient);
    opacity: 0;
    transition: opacity 0.25s ease;
    z-index: 0;
}

.navbar .chatbox-navlink-top:hover {
    color: var(--clr-primary);
}

.navbar .chatbox-navlink-top:hover::before {
    opacity: 0.08;
}

.navbar .chatbox-navlink-top:hover i {
    transform: translateY(-1px);
}

/* Active link styling */
.navbar .active-navlink-chatbox {
    color: #fff !important;
    background: var(--clr-gradient);
    box-shadow: 0 4px 14px rgba(15, 118, 110, 0.3);
}

.navbar .active-navlink-chatbox::before {
    display: none;
}

.navbar .active-navlink-chatbox:hover::before {
    opacity: 0;
}

.navbar .active-navlink-chatbox:hover i {
    transform: none;
}

.navbar .active-navlink-chatbox i {
    color: #fff !important;
}

.navbar .active-navlink-chatbox span {
    color: #fff !important;
}

/* ===== AUTH BUTTONS ===== */

/* Login link */
.chatbox-login-link {
    background: transparent !important;
}

.chatbox-login-link:hover {
    color: var(--clr-primary) !important;
    background: rgba(15, 118, 110, 0.06) !important;
}

/* Signup button */
.chatbox-signup-button {
    display: inline-flex !important;
    align-items: center;
    gap: 6px;
    padding: 8px 20px !important;
    background: var(--clr-gradient) !important;
    color: #fff !important;
    font-weight: 600;
    font-size: 0.875rem;
    border-radius: var(--radius-full) !important;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
    box-shadow: 0 4px 12px rgba(15, 118, 110, 0.25) !important;
    text-decoration: none;
    position: relative;
    overflow: hidden;
}

.chatbox-signup-button::before {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, #0D5F5A 0%, #0D5F5A 100%);
    opacity: 0;
    transition: opacity 0.3s ease;
    border-radius: inherit;
}

.chatbox-signup-button:hover {
    transform: translateY(-2px) scale(1.02);
    box-shadow: 0 8px 24px rgba(15, 118, 110, 0.35) !important;
    color: #fff !important;
}

.chatbox-signup-button:hover::before {
    opacity: 1;
}

.chatbox-signup-button i,
.chatbox-signup-button span {
    position: relative;
    z-index: 1;
}

/* Logout button */
.chatbox-logout-btn {
    display: inline-flex !important;
    align-items: center;
    gap: 6px;
    color: #DC2626 !important;
    font-weight: 500;
    font-size: 0.875rem;
    padding: 8px 14px !important;
    border-radius: var(--radius-sm) !important;
    transition: all 0.25s ease !important;
    cursor: pointer;
    background: transparent !important;
}

.chatbox-logout-btn:hover {
    background: rgba(220, 38, 38, 0.06) !important;
    color: #B91C1C !important;
    transform: translateY(-1px);
}

/* Main Layout */
.chatbox-main-layout-row {
    flex: 1;
    min-height: 0;
    height: calc(100vh - var(--chatbox-navbar-height));
    display: flex;
    flex-direction: row;
    margin: 0;
    width: 100%;
}

.chatbox-layout-landing {
    height: auto;
    min-height: calc(100vh - var(--chatbox-navbar-height));
}

.chatbox-layout-landing .chatbox-content-area {
    height: auto;
    min-height: calc(100vh - var(--chatbox-navbar-height));
    overflow: visible;
}

.chatbox-layout-message {
    display: flex;
    flex-direction: row;
    height: 100%;
}

/* Sidebar Styles */
.chatbox-sidebar-container {
    background: #f9fafb;
    height: 100%;
    border-right: none;
    overflow-y: auto;
    animation: chatbox-sidebar-slide-in 0.6s ease-out;
}

.chatbox-layout-message .col-md-3 .chatbox-sidebar-container {
    border-right: 1px solid #e5e7eb;
}

@keyframes chatbox-sidebar-slide-in {
    from {
        transform: translateX(-100%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

.chatbox-sidebar-container::-webkit-scrollbar {
    width: 6px;
}

.chatbox-sidebar-container::-webkit-scrollbar-track {
    background: #f9fafb;
}

.chatbox-sidebar-container::-webkit-scrollbar-thumb {
    background: #d1d5db;
    border-radius: 3px;
}

.chatbox-sidebar-container::-webkit-scrollbar-thumb:hover {
    background: #9ca3af;
}

/* Search Box */
.chatbox-search-wrapper {
    padding-top: 20px;
    animation: chatbox-search-fade-in 0.8s ease-out;
}

@keyframes chatbox-search-fade-in {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.chatbox-search-input-box {
    position: relative;
}

.chatbox-search-icon {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: #9ca3af;
    z-index: 1;
    font-size: 16px;
}

.chatbox-search-field {
    padding-left: 40px;
    border: 2px solid #e5e7eb;
    border-radius: 12px;
    background: #FFFFFF;
    transition: all 0.3s ease;
    font-size: 14px;
}

.chatbox-search-field:focus {
    border-color: #0F766E;
    box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.1);
    outline: none;
}

.chatbox-search-results-dropdown {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: #FFFFFF;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    margin-top: 8px;
    max-height: 300px;
    overflow-y: auto;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    display: none;
    z-index: 10;
}

/* Sidebar User List */
.chatbox-sidebar-user-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.chatbox-section-label {
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 10px;
    margin-top: 10px;
}

.chatbox-user-list-item {
    animation: chatbox-user-item-fade-in 0.5s ease-out backwards;
}

.chatbox-user-list-item:nth-child(2) {
    animation-delay: 0.1s;
}

.chatbox-user-list-item:nth-child(3) {
    animation-delay: 0.2s;
}

.chatbox-user-list-item:nth-child(4) {
    animation-delay: 0.3s;
}

.chatbox-user-list-item:nth-child(5) {
    animation-delay: 0.4s;
}

.chatbox-user-list-item:nth-child(6) {
    animation-delay: 0.5s;
}

@keyframes chatbox-user-item-fade-in {
    from {
        opacity: 0;
        transform: translateX(-20px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

.chatbox-user-link {
    display: flex;
    align-items: center;
    padding: 12px 16px;
    text-decoration: none;
    color: #1f2937;
    transition: all 0.3s ease;
    position: relative;
    border-left: 3px solid transparent;
}

.chatbox-user-link::before {
    content: '';
    position: absolute;
    left: 0;
    top: 0;
    bottom: 0;
    width: 0;
    background: linear-gradient(90deg, rgba(15, 118, 110, 0.1) 0%, transparent 100%);
    transition: width 0.3s ease;
}

.chatbox-user-link:hover {
    background: #FFFFFF;
}

.chatbox-user-link:hover::before {
    width: 100%;
}

.active-user-chatbox {
    background: #F0FDFA;
    border-left-color: #0F766E;
}

.active-user-chatbox::before {
    width: 100%;
}

.chatbox-user-avatar-wrapper {
    position: relative;
    margin-right: 12px;
}

.chatbox-user-avatar-icon {
    font-size: 36px;
    color: #6b7280;
}

.active-user-chatbox .chatbox-user-avatar-icon {
    color: #0F766E;
}

.chatbox-online-indicator {
    position: absolute;
    bottom: 2px;
    right: 2px;
    width: 10px;
    height: 10px;
    background: #10b981;
    border: 2px solid #FFFFFF;
    border-radius: 50%;
    animation: chatbox-online-pulse 2s infinite;
}

@keyframes chatbox-online-pulse {
    0%, 100% {
        box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
    }
    50% {
        box-shadow: 0 0 0 4px rgba(16, 185, 129, 0);
    }
}

.chatbox-user-info {
    flex: 1;
    display: flex;
    flex-direction: column;
}

.chatbox-user-name {
    font-weight: 600;
    font-size: 14px;
    color: #1f2937;
}

.chatbox-user-status {
    font-size: 12px;
    color: #9ca3af;
    margin-top: 2px;
}

.chatbox-unread-badge {
    background: #0F766E;
    color: #FFFFFF;
    font-size: 11px;
    font-weight: 700;
    padding: 2px 8px;
    border-radius: 12px;
    min-width: 20px;
    text-align: center;
    animation: chatbox-badge-bounce 0.5s ease;
}

@keyframes chatbox-badge-bounce {
    0%, 100% {
        transform: scale(1);
    }
    50% {
        transform: scale(1.2);
    }
}

/* Content Area */
.chatbox-content-area {
    background: #FFFFFF;
    height: 100%;
    overflow-y: auto;
}

.chatbox-chat-page-column {
    height: 100%;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    min-height: 0;
    flex: 1;
}

/* Message thread: lock page scroll; only the inbox list scrolls */
html.chatbox-message-active,
body.chatbox-message-active {
    height: 100%;
    overflow: hidden;
}

body.chatbox-message-active {
    min-height: 0;
}

.chatbox-layout-message > .col-md-3 {
    width: 25%;
    min-width: 0;
    height: 100%;
    padding: 0;
    border-right: 1px solid #e5e7eb;
}

.chatbox-layout-message > .col-md-9 {
    width: 75%;
    min-width: 0;
    height: 100%;
    padding: 0;
}

.chatbox-layout-message {
    flex: 1;
    min-height: 0;
    height: calc(100vh - var(--chatbox-navbar-height));
    height: calc(100dvh - var(--chatbox-navbar-height));
    max-height: calc(100vh - var(--chatbox-navbar-height));
    max-height: calc(100dvh - var(--chatbox-navbar-height));
    overflow: hidden;
}

.chatbox-layout-message > [class*="col-"] {
    min-height: 0;
    height: 100%;
    display: flex;
    flex-direction: column;
}

.chatbox-layout-message .chatbox-sidebar-container {
    flex: 1;
    min-height: 0;
}

.chatbox-main-content-wrapper {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    height: 100%;
    padding: 40px;
    animation: chatbox-content-fade-in 0.8s ease-out;
}

@keyframes chatbox-content-fade-in {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.chatbox-welcome-title {
    font-size: 36px;
    font-weight: 700;
    color: #1f2937;
    margin-bottom: 12px;
    background: linear-gradient(135deg, #0F766E 0%, #7c3aed 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    animation: chatbox-title-slide-up 0.8s ease-out;
}

@keyframes chatbox-title-slide-up {
    from {
        opacity: 0;
        transform: translateY(40px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.chatbox-welcome-subtitle {
    font-size: 16px;
    color: #6b7280;
    margin-bottom: 40px;
    animation: chatbox-subtitle-fade-in 1s ease-out;
}

@keyframes chatbox-subtitle-fade-in {
    from {
        opacity: 0;
    }
    to {
        opacity: 1;
    }
}

.chatbox-features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 24px;
    max-width: 800px;
    width: 100%;
}

.chatbox-feature-card {
    background: #f9fafb;
    border: 1px solid #e5e7eb;
    border-radius: 16px;
    padding: 32px 24px;
    text-align: center;
    transition: all 0.4s ease;
    animation: chatbox-card-float-in 0.8s ease-out backwards;
}

.chatbox-feature-card:nth-child(1) {
    animation-delay: 0.2s;
}

.chatbox-feature-card:nth-child(2) {
    animation-delay: 0.4s;
}

.chatbox-feature-card:nth-child(3) {
    animation-delay: 0.6s;
}

@keyframes chatbox-card-float-in {
    from {
        opacity: 0;
        transform: translateY(40px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.chatbox-feature-card:hover {
    background: #FFFFFF;
    border-color: #0F766E;
    transform: translateY(-8px);
    box-shadow: 0 12px 24px rgba(15, 118, 110, 0.15);
}

.chatbox-feature-icon {
    font-size: 48px;
    color: #0F766E;
    margin-bottom: 16px;
    animation: chatbox-icon-rotate 3s linear infinite;
}

@keyframes chatbox-icon-rotate {
    0% {
        transform: rotate(0deg);
    }
    100% {
        transform: rotate(360deg);
    }
}

.chatbox-feature-card:hover .chatbox-feature-icon {
    animation: chatbox-icon-bounce 0.6s ease;
}

@keyframes chatbox-icon-bounce {
    0%, 100% {
        transform: translateY(0);
    }
    50% {
        transform: translateY(-10px);
    }
}

.chatbox-feature-card h5 {
    font-size: 18px;
    font-weight: 700;
    color: #1f2937;
    margin-bottom: 8px;
}

.chatbox-feature-card p {
    font-size: 14px;
    color: #6b7280;
    margin: 0;
}

/* Responsive Design */
@media (max-width: 991.98px) {
    .chatbox-top-navbar .navbar-nav {
        text-align: center;
        padding-top: 0.5rem;
        padding-bottom: 0.5rem;
    }
}

@media (max-width: 768px) {
    .chatbox-main-layout-row:not(.chatbox-layout-message) {
        flex-direction: column;
    }

    .chatbox-main-layout-row:not(.chatbox-layout-message) .chatbox-sidebar-container {
        height: auto;
        min-height: 300px;
    }

    .chatbox-main-layout-row:not(.chatbox-layout-message) .chatbox-content-area {
        height: auto;
        min-height: 400px;
    }

    .chatbox-layout-message {
        flex-direction: column;
    }

    .chatbox-layout-message > .col-md-3 {
        flex: 0 0 auto;
        max-height: 32vh;
        height: auto;
    }

    .chatbox-layout-message > .col-md-3 .chatbox-sidebar-container {
        max-height: 32vh;
        height: 100%;
    }

    .chatbox-layout-message > .chatbox-chat-page-column {
        flex: 1 1 auto;
        min-height: 0;
        height: auto;
    }

    .chatbox-welcome-title {
        font-size: 28px;
    }

    .chatbox-features-grid {
        grid-template-columns: 1fr;
    }
}

/* Loading Animation */
@keyframes chatbox-shimmer {
    0% {
        background-position: -1000px 0;
    }
    100% {
        background-position: 1000px 0;
    }
}

.chatbox-loading-shimmer {
    animation: chatbox-shimmer 2s infinite linear;
    background: linear-gradient(to right, #f9fafb 0%, #e5e7eb 50%, #f9fafb 100%);
    background-size: 1000px 100%;
}

/* Smooth Transitions */
.chatbox-transition-smooth {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

/* Hover Effects */
.chatbox-hover-lift:hover {
    transform: translateY(-4px);
}

.chatbox-hover-scale:hover {
    transform: scale(1.05);
}

/* Glass Morphism Effect */
.chatbox-glass-effect {
    background: rgba(255, 255, 255, 0.7);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
}

/* Gradient Text */
.chatbox-gradient-text {
    background: linear-gradient(135deg, #0F766E 0%, #7c3aed 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

/* Box Shadow Utilities */
.chatbox-shadow-sm {
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
}

.chatbox-shadow-md {
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07);
}

.chatbox-shadow-lg {
    box-shadow: 0 10px 15px rgba(0, 0, 0, 0.1);
}

.chatbox-shadow-xl {
    box-shadow: 0 20px 25px rgba(0, 0, 0, 0.15);
}

/* ===== NOTIFICATION DROPDOWN ===== */
.chatbox-notif-bell {
    position: relative;
}

.chatbox-notif-badge {
    position: absolute;
    top: 2px;
    right: 4px;
    background: #ef4444;
    color: #fff;
    font-size: 10px;
    font-weight: 700;
    min-width: 18px;
    height: 18px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 999px;
    padding: 0 5px;
    border: 2px solid #fff;
    box-shadow: 0 2px 6px rgba(239, 68, 68, 0.4);
    animation: chatbox-notif-pulse 2s infinite;
    pointer-events: none;
    line-height: 1;
}

@keyframes chatbox-notif-pulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.1); }
}

.chatbox-notif-dropdown {
    width: 360px;
    max-width: 90vw;
    padding: 0;
    border: 1px solid #e5e7eb;
    border-radius: 14px;
    box-shadow: 0 20px 40px rgba(15, 23, 42, 0.12);
    margin-top: 10px !important;
    overflow: hidden;
}

.chatbox-notif-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0.85rem 1rem;
    border-bottom: 1px solid #eef2f8;
    background: #f8fafc;
    font-size: 0.9rem;
}

.chatbox-notif-mark-all {
    font-size: 0.78rem;
    color: #0F766E;
    text-decoration: none;
    font-weight: 500;
    padding: 0;
}

.chatbox-notif-mark-all:hover {
    color: #0F766E;
    text-decoration: underline;
}

.chatbox-notif-list {
    max-height: 320px;
    overflow-y: auto;
}

.chatbox-notif-list::-webkit-scrollbar {
    width: 4px;
}

.chatbox-notif-list::-webkit-scrollbar-thumb {
    background: #d1d5db;
    border-radius: 2px;
}

.chatbox-notif-item {
    border-bottom: 1px solid #f1f5f9;
    transition: background 0.2s ease;
}

.chatbox-notif-item:last-child {
    border-bottom: none;
}

.chatbox-notif-item:hover {
    background: #f8fafc;
}

.chatbox-notif-unread {
    background: #F0FDFA;
}

.chatbox-notif-unread:hover {
    background: #CCFBF1;
}

.chatbox-notif-link {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 0.75rem 1rem;
    text-decoration: none;
    color: #1f2937;
    position: relative;
}

.chatbox-notif-avatar {
    flex-shrink: 0;
    width: 36px;
    height: 36px;
}

.chatbox-notif-avatar-img {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #eef2f8;
}

.chatbox-notif-avatar-fallback {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #0F766E, #0F766E);
    color: #fff;
    font-size: 0.85rem;
    font-weight: 700;
}

.chatbox-notif-content {
    flex: 1;
    min-width: 0;
}

.chatbox-notif-text {
    font-size: 0.82rem;
    line-height: 1.4;
    color: #374151;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.chatbox-notif-time {
    font-size: 0.7rem;
    color: #94a3b8;
    margin-top: 2px;
    display: block;
}

.chatbox-notif-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #0F766E;
    flex-shrink: 0;
    margin-top: 6px;
    box-shadow: 0 0 0 2px rgba(15, 118, 110, 0.2);
}

.chatbox-notif-empty {
    text-align: center;
    padding: 2.5rem 1rem;
    color: #9ca3af;
}

.chatbox-notif-empty i {
    font-size: 2rem;
    display: block;
    margin-bottom: 0.5rem;
}

.chatbox-notif-loading {
    padding: 2rem;
}

.chatbox-notif-footer {
    display: block;
    text-align: center;
    padding: 0.65rem 1rem;
    border-top: 1px solid #eef2f8;
    font-size: 0.82rem;
    font-weight: 600;
    color: #0F766E;
    text-decoration: none;
    background: #f8fafc;
    transition: background 0.2s ease;
}

.chatbox-notif-footer:hover {
    background: #F0FDFA;
    color: #0F766E;
}

@media (max-width: 576px) {
    .chatbox-notif-dropdown {
        width: 100vw;
        max-width: 100vw;
        position: fixed !important;
        left: 0 !important;
        right: 0 !important;
        top: var(--chatbox-navbar-height) !important;
        border-radius: 0;
        border: none;
        border-bottom: 1px solid #e5e7eb;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
}

/* Responsive Auth Right (perfect centering on desktop) */
@media (min-width: 992px) {
  .chatbox-auth-right {
    position: static !important;
    margin-left: auto !important;
    margin-top: 0 !important;
    transform: none !important;
  }
}
@media (max-width: 991.98px) {
  .chatbox-auth-right {
    margin-top: 0.5rem !important;
  }
}

/* Utility Classes */
.chatbox-text-primary {
    color: #0F766E;
}

.chatbox-bg-primary {
    background-color: #0F766E;
}

.chatbox-border-primary {
    border-color: #0F766E;
}

.cb-unread-count {
    background: #EF4444 !important;
    color: #fff !important;
}

/* Cart link */
.cb-cart-link {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
}
.cb-cart-count {
    min-width: 20px;
    height: 20px;
    padding: 0 6px;
    border-radius: 999px;
    background: #F59E0B;
    color: #0F172A;
    font-size: 0.7rem;
    font-weight: 800;
    line-height: 20px;
    text-align: center;
}

/* ===== FLOATING PREMIUM HEADER ===== */
/* announcement bar */
.cb-topbar {
    background: linear-gradient(90deg, #0B1220 0%, #0F3D3A 50%, #0B1220 100%);
    border-bottom: 1px solid rgba(255, 255, 255, 0.06);
    color: #CBD5E1;
    font-size: 0.76rem;
    letter-spacing: 0.01em;
}
.cb-topbar .container-fluid { padding: 0.42rem 1.25rem; }
.cb-topbar-inner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
}
.cb-topbar i { color: #F59E0B; margin-right: 0.3rem; }
.cb-topbar a { color: #FDE68A; text-decoration: none; font-weight: 600; }
.cb-topbar a:hover { color: #fff; }

/* full-width glass navbar shell */
.chatbox-top-navbar.cb-nav-shell {
    --chatbox-navbar-height: 72px;
    position: sticky;
    top: 0;
    z-index: 1050;
    margin: 0;
    min-height: 72px;
    border-radius: 0;
    border-left: 0;
    border-right: 0;
    background:
        radial-gradient(700px 90px at 50% -30%, rgba(94, 234, 212, 0.3), transparent 70%),
        linear-gradient(135deg, rgba(13, 95, 90, 0.96) 0%, rgba(8, 58, 54, 0.97) 100%);
    border-top: 1px solid rgba(255, 255, 255, 0.14);
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    box-shadow:
        0 18px 40px rgba(7, 42, 39, 0.35),
        inset 0 1px 0 rgba(255, 255, 255, 0.22);
    backdrop-filter: blur(16px) saturate(160%);
    -webkit-backdrop-filter: blur(16px) saturate(160%);
    animation: none;
}
.chatbox-top-navbar.cb-nav-shell::before {
    content: '';
    position: absolute;
    left: 0; right: 0; bottom: 0;
    height: 2px;
    border-radius: 2px;
    background: linear-gradient(90deg, transparent, #F59E0B 20%, #FDE68A 50%, #F59E0B 80%, transparent);
    opacity: 0.95;
}
.chatbox-top-navbar.cb-nav-shell .container-fluid {
    padding-left: 1rem;
    padding-right: 1rem;
}

/* brand */
.chatbox-brand-link { gap: 12px; text-decoration: none; }
.chatbox-brand-icon-wrap {
    width: 42px; height: 42px;
    display: flex; align-items: center; justify-content: center;
    background: linear-gradient(135deg, #FBBF24 0%, #F59E0B 55%, #D97706 100%);
    border: 1px solid rgba(255, 255, 255, 0.35);
    border-radius: 13px;
    box-shadow: 0 8px 20px rgba(245, 158, 11, 0.4), inset 0 1px 0 rgba(255, 255, 255, 0.5);
    flex-shrink: 0;
}
.chatbox-brand-icon { color: #0F172A; font-size: 1.35rem; line-height: 1; }
.chatbox-brand-text {
    background: none;
    -webkit-background-clip: unset;
    -webkit-text-fill-color: #fff;
    background-clip: unset;
    color: #fff;
    font-size: 1.35rem;
    font-weight: 800;
    letter-spacing: -0.6px;
    text-shadow: 0 2px 10px rgba(0, 0, 0, 0.25);
    white-space: nowrap;
}
.chatbox-brand-sub {
    display: block;
    font-size: 0.56rem;
    font-weight: 700;
    letter-spacing: 1.7px;
    text-transform: uppercase;
    color: #FCD34D;
    margin-top: 2px;
}
.chatbox-brand-link:hover { transform: translateY(-1px); }
.chatbox-brand-link:hover .chatbox-brand-icon-wrap { transform: rotate(-6deg) scale(1.06); }

/* mobile quick actions */
.cb-nav-mobile-actions { display: flex; align-items: center; gap: 0.5rem; }
.cb-cart-btn {
    position: relative;
    width: 40px; height: 40px;
    display: grid; place-items: center;
    border-radius: 12px;
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
    color: #fff;
    text-decoration: none;
    font-size: 1.05rem;
}
.cb-cart-btn:hover { background: rgba(255, 255, 255, 0.2); color: #fff; }
.cb-cart-btn .cb-cart-count {
    position: absolute;
    top: -6px; right: -6px;
    min-width: 19px; height: 19px; line-height: 19px;
    padding: 0 5px;
    font-size: 0.64rem;
}
@media (min-width: 992px) {
    .cb-nav-mobile-actions { display: none !important; }
}
.chatbox-toggler {
    border: 1px solid rgba(255, 255, 255, 0.22);
    border-radius: 11px;
    padding: 8px 10px;
    background: rgba(255, 255, 255, 0.08);
}
.chatbox-toggler:hover { background: rgba(255, 255, 255, 0.18); }
.chatbox-toggler:focus { box-shadow: none; }
.chatbox-toggler .navbar-toggler-icon {
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba(255,255,255,0.95)' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2.2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
}

/* nav links */
.navbar .chatbox-navlink-top {
    color: rgba(255, 255, 255, 0.88);
    font-weight: 500;
    font-size: 0.865rem;
    padding: 9px 12px;
    border-radius: 11px;
    transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
}

/* even spacing + tidy alignment */
.cb-nav-links { align-items: center; gap: 0.3rem; }
.cb-nav-links > .nav-item { display: flex; }
.cb-nav-links .chatbox-navlink-top { justify-content: center; white-space: nowrap; }
.chatbox-auth-right { margin-left: 0.35rem; }
.navbar .chatbox-navlink-top::before {
    content: '';
    position: absolute;
    inset: 0;
    border-radius: 11px;
    background: rgba(255, 255, 255, 0.14);
    opacity: 0;
    transition: opacity 0.25s ease;
    z-index: 0;
}
.navbar .chatbox-navlink-top i,
.navbar .chatbox-navlink-top span { position: relative; z-index: 1; }
.navbar .chatbox-navlink-top:hover { color: #fff; }
.navbar .chatbox-navlink-top:hover::before { opacity: 1; }
.navbar .chatbox-navlink-top:hover i { transform: translateY(-1px); }

/* active link = white pill, teal text */
.navbar .active-navlink-chatbox {
    color: #0F766E !important;
    background: #fff !important;
    box-shadow: 0 6px 16px rgba(0, 0, 0, 0.25);
}
.navbar .active-navlink-chatbox::before { display: none; }
.navbar .active-navlink-chatbox i,
.navbar .active-navlink-chatbox span { color: #0F766E !important; }
.navbar .active-navlink-chatbox:hover i { transform: none; }

/* Sell Item = amber accent button */
.navbar .chatbox-navlink-top.cb-nav-sell {
    background: linear-gradient(135deg, #F59E0B 0%, #D97706 100%) !important;
    color: #0F172A !important;
    font-weight: 800;
    box-shadow: 0 6px 16px rgba(245, 158, 11, 0.4);
}
.navbar .chatbox-navlink-top.cb-nav-sell i { color: #0F172A !important; }
.navbar .chatbox-navlink-top.cb-nav-sell:hover { filter: brightness(1.06); color: #0F172A !important; }
.navbar .chatbox-navlink-top.cb-nav-sell:hover::before { opacity: 0; }
.navbar .chatbox-navlink-top.cb-nav-sell.active-navlink-chatbox {
    background: linear-gradient(135deg, #F59E0B 0%, #D97706 100%) !important;
    color: #0F172A !important;
    box-shadow: 0 0 0 2px rgba(255, 255, 255, 0.55), 0 6px 16px rgba(245, 158, 11, 0.45);
}

/* badges */
.cb-cart-count {
    background: #F59E0B;
    color: #0F172A;
    font-weight: 800;
    box-shadow: 0 2px 6px rgba(245, 158, 11, 0.4);
}
.cb-unread-count { background: #EF4444 !important; color: #fff !important; box-shadow: 0 2px 6px rgba(239, 68, 68, 0.4); }

/* auth */
.chatbox-login-link {
    color: #fff !important;
    border: 1px solid rgba(255, 255, 255, 0.24);
    background: rgba(255, 255, 255, 0.06) !important;
}
.chatbox-login-link:hover { color: #fff !important; background: rgba(255, 255, 255, 0.15) !important; }
.chatbox-signup-button {
    background: linear-gradient(135deg, #F59E0B 0%, #D97706 100%) !important;
    color: #0F172A !important;
    font-weight: 800;
    border: 1px solid rgba(255, 255, 255, 0.22);
    box-shadow: 0 6px 18px rgba(245, 158, 11, 0.4) !important;
}
.chatbox-signup-button:hover {
    color: #0F172A !important;
    transform: translateY(-2px);
    box-shadow: 0 10px 24px rgba(245, 158, 11, 0.5) !important;
}
.chatbox-signup-button::before { background: linear-gradient(135deg, #D97706, #B45309); }
.chatbox-signup-button i, .chatbox-signup-button span { color: #0F172A !important; }
.chatbox-logout-btn { color: rgba(255, 255, 255, 0.92) !important; }
.chatbox-logout-btn:hover { background: rgba(239, 68, 68, 0.2) !important; color: #FCA5A5 !important; }

/* responsive */
@media (max-width: 991.98px) {
    .chatbox-top-navbar.cb-nav-shell {
        top: 0;
        margin: 0;
        border-radius: 0;
        min-height: 64px;
    }
    .chatbox-top-navbar.cb-nav-shell .container-fluid {
        padding-left: 0.75rem;
        padding-right: 0.75rem;
    }
    .chatbox-top-navbar .navbar-collapse {
        background: linear-gradient(180deg, rgba(11, 74, 68, 0.99), rgba(8, 52, 48, 0.99));
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 14px;
        padding: 0.85rem;
        margin-top: 0.65rem;
        box-shadow: 0 18px 40px rgba(0, 0, 0, 0.35);
    }
    .chatbox-top-navbar .navbar-nav { text-align: left; gap: 5px; }
    .cb-nav-links { align-items: stretch; gap: 5px; padding-top: 0; }
    .cb-nav-links > .nav-item { width: 100%; }
    .navbar .chatbox-navlink-top {
        color: rgba(255, 255, 255, 0.92);
        width: 100%;
        padding: 11px 14px;
        justify-content: flex-start;
        gap: 0.5rem;
    }
    .navbar .chatbox-navlink-top:hover { background: rgba(255, 255, 255, 0.12); color: #fff; }
    .navbar .chatbox-navlink-top.cb-nav-sell { margin: 0; justify-content: center; }
    .navbar .active-navlink-chatbox { background: #fff !important; color: #0F766E !important; }
    .chatbox-auth-right {
        flex-direction: column;
        align-items: stretch;
        gap: 8px;
        margin-top: 0.6rem;
        padding-top: 0.7rem;
        border-top: 1px solid rgba(255, 255, 255, 0.12);
    }
    .chatbox-auth-right .nav-item { width: 100%; }
    .chatbox-auth-right .chatbox-navlink-top,
    .chatbox-auth-right .chatbox-signup-button { width: 100%; justify-content: center; }
}
@media (min-width: 992px) and (max-width: 1199.98px) {
    .navbar .chatbox-navlink-top { padding: 7px 6px; font-size: 0.78rem; gap: 4px; }
    .cb-nav-links .chatbox-navlink-top i { font-size: 0.9rem; }
    .cb-nav-links { gap: 0.05rem; }
    .chatbox-auth-right { margin-left: 0.1rem; }
    .chatbox-brand-text { font-size: 1.1rem; }
    .chatbox-brand-icon-wrap { width: 36px; height: 36px; }
    .chatbox-brand-link { gap: 8px; }
}
@media (min-width: 992px) and (max-width: 1040px) {
    .navbar .chatbox-navlink-top { padding: 7px 4px; font-size: 0.74rem; gap: 3px; }
    .cb-nav-links .chatbox-navlink-top i { font-size: 0.85rem; }
    .chatbox-brand-text { font-size: 1rem; }
    .chatbox-brand-icon-wrap { width: 32px; height: 32px; }
    .chatbox-brand-link { gap: 7px; }
}
@media (max-width: 576px) {
    .chatbox-brand-text { font-size: 1.12rem; }
    .chatbox-brand-sub { display: none; }
    .chatbox-brand-icon-wrap { width: 36px; height: 36px; border-radius: 11px; }
    .chatbox-brand-icon { font-size: 1.15rem; }
    .cb-cart-btn { width: 36px; height: 36px; border-radius: 10px; }
    .chatbox-toggler { padding: 6px 8px; }
}
@media (max-width: 767.98px) {
    .cb-topbar .container-fluid { padding: 0.4rem 0.75rem; }
    .cb-topbar-inner { justify-content: center; text-align: center; }
    .cb-topbar-right { display: none; }
}
</style>
