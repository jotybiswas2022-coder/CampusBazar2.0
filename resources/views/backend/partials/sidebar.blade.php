@php
use Illuminate\Support\Str;
@endphp

<!-- Top Navbar -->
<nav class="top-navbar">
    <div class="top-nav-inner">
        <button class="sidebar-toggle" type="button" id="sidebarToggle" aria-label="Toggle navigation menu">
            <i class="bi bi-list"></i>
        </button>

        <a class="top-nav-brand" href="/admin">
            <i class="bi bi-speedometer2"></i>
            <span>Admin Dashboard</span>
        </a>

        <div class="top-nav-links" id="topNavLinks">
            <a class="nav-link-custom {{ request()->is('/') ? 'active' : '' }}" href="/">
                <i class="bi bi-house-door"></i> Home
            </a>

            @auth
                @if(auth()->user()->is_admin == 1)
                    <a class="nav-link-custom {{ Str::startsWith(request()->path(), 'admin') ? 'active' : '' }}" href="/admin">
                        <i class="bi bi-speedometer2"></i> Admin Panel
                    </a>
                @endif
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="nav-link-btn logout-btn">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
            @else
                <a class="nav-link-custom {{ request()->is('login') ? 'active' : '' }}" href="/login">
                    <i class="bi bi-person-circle"></i> Login
                </a>
                <a class="nav-link-custom signup-link" href="/register">
                    <i class="bi bi-person-plus"></i> Signup
                </a>
            @endauth
        </div>
    </div>
</nav>

<!-- Sidebar -->
<aside class="sidebar" id="adminSidebar">
    <div class="sidebar-brand">
        <i class="bi bi-layout-sidebar"></i>
        <span>Navigation</span>
    </div>

    <ul class="sidebar-menu">
        <li>
            <a href="{{ route('admin.dashboard') }}"
               class="{{ request()->is('admin') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard</span>
            </a>
        </li>
        <li>
            <a href="{{ route('admin.products.index') }}"
               class="{{ request()->is('admin/products*') ? 'active' : '' }}">
                <i class="bi bi-box-seam"></i>
                <span>Products</span>
            </a>
        </li>
        <li>
            <a href="{{ route('admin.categories.index') }}"
               class="{{ request()->is('admin/categories*') ? 'active' : '' }}">
                <i class="bi bi-tags"></i>
                <span>Categories</span>
            </a>
        </li>
        <li>
            <a href="{{ route('admin.orders.index') }}"
               class="{{ request()->is('admin/orders*') ? 'active' : '' }}">
                <i class="bi bi-receipt"></i>
                <span>Orders</span>
            </a>
        </li>
        <li>
            <a href="{{ route('admin.users.index') }}"
               class="{{ request()->is('admin/users*') ? 'active' : '' }}">
                <i class="bi bi-people"></i>
                <span>Users</span>
            </a>
        </li>
        <li>
            <a href="{{ route('admin.chats.index') }}"
               class="{{ request()->is('admin/chats*') ? 'active' : '' }}">
                <i class="bi bi-chat-dots"></i>
                <span>Chats</span>
            </a>
        </li>
        <li>
            <a href="{{ route('admin.contacts.index') }}"
               class="{{ request()->is('admin/contacts*') ? 'active' : '' }}">
                <i class="bi bi-envelope-fill"></i>
                <span>Contact</span>
            </a>
        </li>
    </ul>

    <div class="sidebar-account">
        <a href="/" class="sidebar-account-link">
            <i class="bi bi-house-door"></i> Home
        </a>
        @auth
            @if(auth()->user()->is_admin == 1)
                <a href="/admin" class="sidebar-account-link">
                    <i class="bi bi-speedometer2"></i> Admin Panel
                </a>
            @endif
            <form action="{{ route('logout') }}" method="POST" class="sidebar-logout-form">
                @csrf
                <button type="submit" class="sidebar-account-link sidebar-logout-btn">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </form>
        @else
            <a href="/login" class="sidebar-account-link">
                <i class="bi bi-person-circle"></i> Login
            </a>
            <a href="/register" class="sidebar-account-link">
                <i class="bi bi-person-plus"></i> Signup
            </a>
        @endauth
    </div>

    <div class="sidebar-footer">
        <span class="sidebar-version">Campus Bazar v1.0</span>
    </div>
</aside>

<!-- Overlay for mobile drawer -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<script>
(function () {
    var sidebar = document.getElementById('adminSidebar');
    var overlay = document.getElementById('sidebarOverlay');
    var toggle = document.getElementById('sidebarToggle');
    if (!sidebar) return;
    function open() {
        sidebar.classList.add('open');
        if (overlay) overlay.classList.add('show');
        document.body.classList.add('sidebar-open');
    }
    function close() {
        sidebar.classList.remove('open');
        if (overlay) overlay.classList.remove('show');
        document.body.classList.remove('sidebar-open');
    }
    if (toggle) toggle.addEventListener('click', open);
    if (overlay) overlay.addEventListener('click', close);
    sidebar.querySelectorAll('a').forEach(function (a) {
        a.addEventListener('click', function () {
            if (window.innerWidth < 992) close();
        });
    });
})();
</script>

<style>
/* ─── Top Navbar (Dark Theme) ─── */
.top-navbar {
    background: linear-gradient(135deg, #0F172A 0%, #0F3D3A 100%);
    border-bottom: 1px solid rgba(255,255,255,0.06);
    padding: 10px 20px;
    z-index: 100;
}
.top-nav-inner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    max-width: 100%;
    gap: 12px;
    height: 44px;
}
.top-nav-brand {
    display: flex;
    align-items: center;
    gap: 10px;
    color: #f1f5f9;
    font-weight: 700;
    font-size: 1rem;
    text-decoration: none;
    letter-spacing: -0.3px;
    flex: 1;
    min-width: 0;
}
.top-nav-brand i {
    font-size: 1.3rem;
    color: #2DD4BF;
}
.top-nav-brand span { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

.sidebar-toggle {
    display: none;
    background: transparent;
    border: 1px solid rgba(255,255,255,0.15);
    color: #94a3b8;
    font-size: 1.2rem;
    padding: 6px 10px;
    border-radius: 8px;
    cursor: pointer;
    line-height: 1;
    flex-shrink: 0;
}
.sidebar-toggle:hover { color: #2DD4BF; border-color: rgba(45,212,191,0.4); }
.sidebar-toggle:focus { outline: none; }

.top-nav-links {
    display: flex;
    align-items: center;
    gap: 4px;
}
.nav-link-custom {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 14px;
    color: #94a3b8;
    font-weight: 500;
    font-size: 0.85rem;
    text-decoration: none;
    border-radius: 8px;
    transition: all 0.2s ease;
    white-space: nowrap;
}
.nav-link-custom:hover {
    color: #2DD4BF;
    background: rgba(15,118,110,0.08);
}
.nav-link-custom.active {
    color: #2DD4BF;
    background: rgba(15,118,110,0.12);
}
.nav-link-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 14px;
    color: #f87171;
    font-weight: 600;
    font-size: 0.85rem;
    background: transparent;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.2s ease;
    font-family: inherit;
    white-space: nowrap;
}
.nav-link-btn:hover {
    background: rgba(248,113,113,0.1);
    color: #ef4444;
}
.signup-link {
    background: linear-gradient(135deg, #0F766E, #0D5F5A);
    color: #fff !important;
    padding: 7px 18px;
}
.signup-link:hover {
    background: linear-gradient(135deg, #0D5F5A, #0D5F5A);
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(15,118,110,0.3);
}

/* ─── Sidebar (Dark Theme) ─── */
.sidebar {
    width: 260px;
    min-width: 260px;
    display: flex;
    flex-direction: column;
    overflow-y: auto;
    max-height: calc(100vh - 64px);
}
.sidebar-brand {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 20px 20px 16px;
    color: #64748b;
    font-size: 0.75rem;
    font-weight: 700;
    letter-spacing: 0.8px;
    text-transform: uppercase;
    border-bottom: 1px solid rgba(255,255,255,0.04);
    flex-shrink: 0;
}
.sidebar-brand i {
    font-size: 0.9rem;
    color: #475569;
}
.sidebar-menu {
    list-style: none;
    padding: 12px 10px;
    margin: 0;
    flex: 1;
}
.sidebar-menu li { margin-bottom: 2px; }
.sidebar-menu a {
    display: flex;
    align-items: center;
    gap: 12px;
    color: #94a3b8;
    padding: 10px 14px;
    font-weight: 500;
    font-size: 0.88rem;
    border-radius: 10px;
    transition: all 0.2s ease;
    text-decoration: none;
}
.sidebar-menu a i {
    font-size: 1.05rem;
    width: 20px;
    text-align: center;
    flex-shrink: 0;
}
.sidebar-menu a:hover {
    background: rgba(15,118,110,0.1);
    color: #2DD4BF;
}
.sidebar-menu a.active {
    background: linear-gradient(135deg, rgba(15,118,110,0.15), rgba(15,118,110,0.05));
    color: #2DD4BF;
    border: 1px solid rgba(15,118,110,0.12);
    box-shadow: 0 2px 8px rgba(15,118,110,0.08);
}

/* Account links in sidebar (mobile only) */
.sidebar-account {
    display: none;
    flex-direction: column;
    gap: 2px;
    padding: 10px;
    border-top: 1px solid rgba(255,255,255,0.04);
}
.sidebar-account-link {
    display: flex;
    align-items: center;
    gap: 10px;
    color: #94a3b8;
    padding: 9px 14px;
    font-weight: 500;
    font-size: 0.85rem;
    border-radius: 8px;
    text-decoration: none;
    background: transparent;
    border: none;
    cursor: pointer;
    font-family: inherit;
    width: 100%;
    text-align: left;
    transition: all 0.2s ease;
}
.sidebar-account-link:hover {
    color: #2DD4BF;
    background: rgba(15,118,110,0.08);
}
.sidebar-logout-btn { color: #f87171; }
.sidebar-logout-btn:hover { color: #ef4444; background: rgba(248,113,113,0.1); }
.sidebar-logout-form { margin: 0; }

.sidebar-footer {
    padding: 14px 20px;
    border-top: 1px solid rgba(255,255,255,0.04);
    flex-shrink: 0;
}
.sidebar-version {
    font-size: 0.65rem;
    color: rgba(148,163,184,0.35);
    letter-spacing: 1px;
    text-transform: uppercase;
}

/* ─── Scrollbar ─── */
.sidebar::-webkit-scrollbar { width: 4px; }
.sidebar::-webkit-scrollbar-track { background: transparent; }
.sidebar::-webkit-scrollbar-thumb { background: rgba(148,163,184,0.12); border-radius: 10px; }

/* ─── Responsive ─── */
@media (max-width: 991.98px) {
    .sidebar-toggle { display: inline-flex; align-items: center; }

    /* hide inline top links on mobile; show in sidebar footer */
    .top-nav-links { display: none; }
    .sidebar-account { display: flex; }

    .top-nav-brand { flex: 0 1 auto; }
    .top-nav-brand span { font-size: 0.95rem; }
}

@media (min-width: 992px) {
    .sidebar-account { display: none; }
}
</style>