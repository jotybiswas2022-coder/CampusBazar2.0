@extends('backend.app')

@section('title', 'Users — Campus Bazar Admin')

@section('content')
@php
    $totalUsers = \App\Models\User::count();
    $adminUsers = \App\Models\User::where('is_admin', true)->count();
    $studentUsers = $totalUsers - $adminUsers;
@endphp

<div class="ad-page usr-page">

    {{-- Hero --}}
    <section class="usr-hero">
        <span class="usr-hero-grid"></span>
        <span class="usr-hero-glow"></span>
        <div class="usr-hero-inner">
            <div class="usr-hero-copy">
                <span class="usr-hero-kicker"><span class="usr-dot"></span> User management</span>
                <h1 class="usr-hero-title">
                    Users <span>{{ $totalUsers }}</span>
                </h1>
                <p class="usr-hero-sub">Give or remove admin access. Delete spam accounts.</p>
                <div class="usr-hero-stats">
                    <span><i class="bi bi-people"></i> {{ $totalUsers }} total</span>
                    <span><i class="bi bi-shield-check"></i> {{ $adminUsers }} admins</span>
                    <span><i class="bi bi-mortarboard"></i> {{ $studentUsers }} students</span>
                </div>
            </div>
            <div class="usr-hero-actions">
                <a href="{{ route('admin.users.index') }}" class="usr-hero-btn">
                    <i class="bi bi-arrow-clockwise"></i>
                    All users
                </a>
            </div>
        </div>
    </section>

    @include('backend.partials.flash')

    {{-- Search filter --}}
    <div class="ad-card usr-filter-card">
        <form method="GET" class="usr-filter-form">
            <div class="usr-filter-search">
                <i class="bi bi-search"></i>
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Search name or email..." class="ad-input usr-search-input">
            </div>
            <button type="submit" class="ad-btn ad-btn-primary"><i class="bi bi-search"></i> Search</button>
            <a href="{{ route('admin.users.index') }}" class="ad-btn"><i class="bi bi-x-lg"></i> Clear</a>
        </form>
    </div>

    {{-- Table card --}}
    <div class="ad-card usr-table-card">
        @if ($users->isEmpty())
            <div class="ad-empty"><i class="bi bi-people"></i> No users found.</div>
        @else
            <div class="ad-table-wrap">
                <table class="ad-table usr-table">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th class="usr-hide-md">Email</th>
                            <th>Role</th>
                            <th class="usr-hide-sm">Listings</th>
                            <th class="usr-hide-sm">Orders</th>
                            <th class="usr-hide-md">Joined</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            <tr>
                                <td>
                                    <div class="usr-user-cell">
                                        <span class="ad-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                                        <span class="usr-user-info">
                                            <span class="usr-user-name">{{ $user->name }}</span>
                                            <span class="usr-user-email usr-show-sm">{{ $user->email }}</span>
                                        </span>
                                    </div>
                                </td>
                                <td class="usr-hide-md">{{ $user->email }}</td>
                                <td>
                                    <span class="ad-pill {{ $user->is_admin ? 'ad-pill-active' : '' }}">
                                        {{ $user->is_admin ? 'Admin' : 'Student' }}
                                    </span>
                                </td>
                                <td class="usr-hide-sm">{{ $user->products_count }}</td>
                                <td class="usr-hide-sm">{{ $user->orders_count }}</td>
                                <td class="usr-hide-md">{{ $user->created_at->format('d M Y') }}</td>
                                <td>
                                    <div class="usr-actions">
                                        <form action="{{ route('admin.users.toggle', $user) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="ad-btn ad-btn-sm">
                                                {{ $user->is_admin ? 'Remove admin' : 'Make admin' }}
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                                              onsubmit="return confirm('Delete this user and all their data?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="ad-btn ad-btn-danger ad-btn-sm" title="Delete"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="usr-pagination">{{ $users->links() }}</div>
        @endif
    </div>

</div>
@endsection

<style>
/* ========== Users admin ========== */
.usr-page { max-width: 1200px; margin: 0 auto; }

/* ---------- Hero ---------- */
.usr-hero {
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
.usr-hero-grid {
    position: absolute; inset: 0;
    background-image:
        linear-gradient(rgba(255,255,255,0.05) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,0.05) 1px, transparent 1px);
    background-size: 44px 44px;
    mask-image: radial-gradient(circle at 75% 20%, #000, transparent 72%);
    -webkit-mask-image: radial-gradient(circle at 75% 20%, #000, transparent 72%);
    pointer-events: none;
}
.usr-hero-glow {
    position: absolute;
    width: 240px; height: 240px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(94,234,212,0.4), rgba(94,234,212,0) 70%);
    bottom: -140px; left: 30%;
    pointer-events: none;
}
.usr-hero-inner {
    position: relative;
    display: flex; align-items: center; justify-content: space-between;
    gap: 1.25rem; flex-wrap: wrap;
}
.usr-hero-copy { min-width: 0; flex: 1 1 300px; }
.usr-hero-kicker {
    display: inline-flex; align-items: center; gap: 0.45rem;
    font-size: 0.68rem; font-weight: 800; letter-spacing: 0.12em; text-transform: uppercase;
    color: #FDE68A;
    background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.16);
    padding: 0.25rem 0.65rem; border-radius: 999px; margin-bottom: 0.65rem;
}
.usr-dot {
    width: 6px; height: 6px; border-radius: 50%;
    background: #4ADE80; box-shadow: 0 0 0 3px rgba(74,222,128,0.25);
}
.usr-hero-title {
    font-size: 1.6rem; font-weight: 800; letter-spacing: -0.02em;
    color: #fff; margin: 0 0 0.3rem; line-height: 1.2;
}
.usr-hero-title span { color: #5EEAD4; }
.usr-hero-sub { font-size: 0.9rem; color: rgba(255,255,255,0.78); margin: 0 0 0.85rem; }
.usr-hero-stats {
    display: flex; flex-wrap: wrap; gap: 0.4rem 1rem;
    font-size: 0.78rem; color: rgba(255,255,255,0.85);
}
.usr-hero-stats span { display: inline-flex; align-items: center; gap: 0.35rem; }
.usr-hero-stats i { color: #FCD34D; }
.usr-hero-actions { display: flex; flex-wrap: wrap; gap: 0.6rem; }
.usr-hero-btn {
    display: inline-flex; align-items: center; gap: 0.45rem;
    padding: 0.62rem 1.05rem; border-radius: 11px; font-size: 0.83rem; font-weight: 700;
    color: #fff; text-decoration: none;
    border: 1px solid rgba(255,255,255,0.24); background: rgba(255,255,255,0.08);
    transition: all 0.2s ease; white-space: nowrap;
}
.usr-hero-btn:hover { background: rgba(255,255,255,0.16); color: #fff; transform: translateY(-1px); }

/* ---------- Filter ---------- */
.usr-filter-card { margin-bottom: 1.25rem; }
.usr-filter-form {
    display: flex; flex-wrap: wrap; gap: 0.6rem; align-items: center;
}
.usr-filter-search {
    position: relative; flex: 1 1 260px; min-width: 200px;
}
.usr-filter-search i {
    position: absolute; left: 0.7rem; top: 50%; transform: translateY(-50%);
    color: #64748b; font-size: 0.85rem;
}
.usr-search-input { padding-left: 2rem; }

/* ---------- Table ---------- */
.usr-table-card { padding: 0; overflow: hidden; }
.usr-table-card .ad-table-wrap { border-radius: 0; }
.usr-table th, .usr-table td { white-space: nowrap; }
.usr-user-cell { display: flex; align-items: center; gap: 10px; min-width: 0; }
.usr-user-info { display: flex; flex-direction: column; min-width: 0; }
.usr-user-name { font-weight: 600; color: #f1f5f9; }
.usr-user-email { font-size: 0.72rem; color: #64748b; }
.usr-show-sm { display: none; }
.usr-actions { display: flex; gap: 0.4rem; align-items: center; flex-wrap: wrap; }
.usr-pagination { padding: 0.9rem 1.25rem; }

/* ---------- Responsive ---------- */
@media (max-width: 1024px) {
    .usr-hide-md { display: none; }
}
@media (max-width: 767.98px) {
    .usr-hero { padding: 1.35rem 1.25rem; border-radius: 16px; }
    .usr-hero-title { font-size: 1.3rem; }
    .usr-hero-actions { width: 100%; }
    .usr-hero-actions .usr-hero-btn { flex: 1 1 auto; justify-content: center; }
    .usr-filter-form { flex-direction: column; align-items: stretch; }
    .usr-filter-search { min-width: 0; }
    .usr-hide-sm { display: none; }
    .usr-show-sm { display: inline; }
    .usr-table { font-size: 0.78rem; }
    .usr-table th, .usr-table td { padding: 0.55rem 0.5rem; }
    .usr-actions { flex-direction: column; align-items: stretch; }
    .usr-actions .ad-btn { width: 100%; justify-content: center; }
}
@media (max-width: 480px) {
    .usr-hero { padding: 1.1rem 1rem; }
    .usr-hero-title { font-size: 1.15rem; }
}
</style>
