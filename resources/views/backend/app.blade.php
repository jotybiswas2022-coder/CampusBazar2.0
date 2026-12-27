<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Campus Bazar Admin')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-4.0.0.js" integrity="sha256-9fsHeVnKBvqh3FB2HYu7g2xseAZ5MlN6Kz/qnkASV8U=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

    @include('backend.partials.admin-styles')
</head>
<body>

    @include('backend.partials.sidebar')

    <main class="content-area">
        @yield('content')
    </main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

@yield('scripts')
</body>

<style>
/* ─── Base Reset ─── */
* { margin: 0; padding: 0; box-sizing: border-box; }

html, body {
    overflow-x: hidden;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
}

body {
    display: grid;
    grid-template-columns: 260px 1fr;
    grid-template-rows: 64px 1fr;
    grid-template-areas:
        "navbar navbar"
        "sidebar content";
    min-height: 100vh;
    background: #0F172A;
    color: #f1f5f9;
    -webkit-font-smoothing: antialiased;
}

/* Grid area assignments */
nav.top-navbar {
    grid-area: navbar;
    position: sticky;
    top: 0;
    z-index: 100;
}

aside.sidebar {
    grid-area: sidebar;
    height: calc(100vh - 64px);
    position: sticky;
    top: 64px;
    overflow-y: auto;
    background: linear-gradient(180deg, #0a0f1e 0%, #0F172A 100%);
    border-right: 1px solid rgba(255,255,255,0.05);
    display: flex;
    flex-direction: column;
}

main.content-area {
    grid-area: content;
    overflow-y: auto;
    background: #0F172A;
    min-width: 0;
}

/* ─── Sidebar overlay (mobile) ─── */
.sidebar-overlay {
    display: none;
}

/* ─── Scrollbar ─── */
::-webkit-scrollbar { width: 6px; height: 6px; }
::-webkit-scrollbar-track { background: transparent; }
::-webkit-scrollbar-thumb { background: rgba(148,163,184,0.2); border-radius: 10px; }
::-webkit-scrollbar-thumb:hover { background: rgba(148,163,184,0.35); }

/* ─── Pagination (global style for all backend pages) ─── */
.pagination {
    display: flex;
    gap: 4px;
    list-style: none;
    margin: 0;
    padding: 0;
}
.pagination .page-item .page-link {
    display: grid;
    place-items: center;
    min-width: 34px;
    height: 34px;
    padding: 0 10px;
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 8px;
    font-size: 0.78rem;
    font-weight: 500;
    color: #94a3b8;
    text-decoration: none;
    background: rgba(255,255,255,0.03);
    transition: all 0.2s;
    font-family: inherit;
}
.pagination .page-item .page-link:hover {
    background: rgba(15,118,110,0.1);
    border-color: rgba(15,118,110,0.2);
    color: #2DD4BF;
}
.pagination .page-item.active .page-link {
    background: linear-gradient(135deg, #0F766E, #0D5F5A);
    border-color: #0F766E;
    color: #fff;
    box-shadow: 0 2px 8px rgba(15,118,110,0.3);
}
.pagination .page-item.disabled .page-link {
    opacity: 0.3;
    pointer-events: none;
}

/* ─── Swal2 Dark Override ─── */
.swal2-popup {
    background: #1e293b !important;
    color: #f1f5f9 !important;
    border: 1px solid rgba(255,255,255,0.06) !important;
    border-radius: 16px !important;
}
.swal2-title { color: #f1f5f9 !important; }
.swal2-html-container { color: #94a3b8 !important; }
.swal2-confirm.swal2-styled {
    background: linear-gradient(135deg, #0F766E, #0D5F5A) !important;
    box-shadow: none !important;
}
.swal2-cancel.swal2-styled {
    background: rgba(255,255,255,0.06) !important;
    color: #94a3b8 !important;
    border: 1px solid rgba(255,255,255,0.08) !important;
}
.swal2-toast {
    background: #1e293b !important;
    box-shadow: 0 8px 32px rgba(0,0,0,0.3) !important;
    border: 1px solid rgba(255,255,255,0.06) !important;
}

/* ─── Responsive ─── */
@media (max-width: 991.98px) {
    body {
        grid-template-columns: 1fr;
        grid-template-rows: 64px 1fr;
        grid-template-areas:
            "navbar"
            "content";
    }

    aside.sidebar {
        position: fixed;
        top: 0;
        left: 0;
        bottom: 0;
        width: 270px;
        max-width: 85vw;
        height: 100vh;
        z-index: 200;
        transform: translateX(-100%);
        transition: transform 0.25s ease;
        padding-top: 64px;
    }
    aside.sidebar.open {
        transform: translateX(0);
    }

    .sidebar-overlay {
        display: block;
        position: fixed;
        inset: 0;
        background: rgba(2,6,23,0.6);
        backdrop-filter: blur(2px);
        z-index: 199;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.25s ease;
    }
    .sidebar-overlay.show {
        opacity: 1;
        pointer-events: auto;
    }

    main.content-area {
        max-height: none;
        overflow: visible;
    }
}
</style>

</html>
