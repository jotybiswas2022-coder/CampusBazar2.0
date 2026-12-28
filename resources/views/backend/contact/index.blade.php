@extends('backend.app')

@section('title', 'Contact messages — Campus Bazar Admin')

@section('content')
@php
    $totalContacts = \App\Models\Contact::count();
@endphp

<div class="ad-page cnt-page">

    {{-- Hero --}}
    <section class="cnt-hero">
        <span class="cnt-hero-grid"></span>
        <span class="cnt-hero-glow"></span>
        <div class="cnt-hero-inner">
            <div class="cnt-hero-copy">
                <span class="cnt-hero-kicker"><span class="cnt-dot"></span> Inbox</span>
                <h1 class="cnt-hero-title">
                    Contact messages <span>{{ $totalContacts }}</span>
                </h1>
                <p class="cnt-hero-sub">Messages from the public contact page.</p>
                <div class="cnt-hero-stats">
                    <span><i class="bi bi-inbox"></i> {{ $totalContacts }} total messages</span>
                </div>
            </div>
            <div class="cnt-hero-actions">
                <a href="{{ route('admin.contacts.index') }}" class="cnt-hero-btn">
                    <i class="bi bi-arrow-clockwise"></i>
                    Refresh
                </a>
            </div>
        </div>
    </section>

    @include('backend.partials.flash')

    {{-- Messages card --}}
    <div class="ad-card cnt-table-card">
        <div class="ad-card-head">
            <div>
                <h2 class="ad-card-title">All messages</h2>
                <p class="ad-card-sub">{{ $totalContacts }} total</p>
            </div>
        </div>

        @if ($contacts->isEmpty())
            <div class="ad-empty"><i class="bi bi-inbox"></i> No messages yet.</div>
        @else
            <div class="ad-table-wrap">
                <table class="ad-table cnt-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th class="cnt-hide-md">Email</th>
                            <th>Message</th>
                            <th class="cnt-hide-sm">Received</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($contacts as $contact)
                            <tr>
                                <td>
                                    <div class="cnt-name-cell">
                                        <span class="ad-avatar">{{ strtoupper(substr($contact->name, 0, 1)) }}</span>
                                        <span class="cnt-name-info">
                                            <span class="cnt-name">{{ $contact->name }}</span>
                                            <span class="cnt-email cnt-show-sm">{{ $contact->email }}</span>
                                        </span>
                                    </div>
                                </td>
                                <td class="cnt-hide-md">{{ $contact->email }}</td>
                                <td class="cnt-message">{{ $contact->message }}</td>
                                <td class="cnt-hide-sm">{{ $contact->created_at->format('d M Y, h:i A') }}</td>
                                <td>
                                    <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST"
                                          onsubmit="return confirm('Delete this message?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="ad-btn ad-btn-danger ad-btn-sm" title="Delete"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="cnt-pagination">{{ $contacts->links() }}</div>
        @endif
    </div>

</div>
@endsection

<style>
/* ========== Contact admin ========== */
.cnt-page { max-width: 1200px; margin: 0 auto; }

/* ---------- Hero ---------- */
.cnt-hero {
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
.cnt-hero-grid {
    position: absolute; inset: 0;
    background-image:
        linear-gradient(rgba(255,255,255,0.05) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,0.05) 1px, transparent 1px);
    background-size: 44px 44px;
    mask-image: radial-gradient(circle at 75% 20%, #000, transparent 72%);
    -webkit-mask-image: radial-gradient(circle at 75% 20%, #000, transparent 72%);
    pointer-events: none;
}
.cnt-hero-glow {
    position: absolute;
    width: 240px; height: 240px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(94,234,212,0.4), rgba(94,234,212,0) 70%);
    bottom: -140px; left: 30%;
    pointer-events: none;
}
.cnt-hero-inner {
    position: relative;
    display: flex; align-items: center; justify-content: space-between;
    gap: 1.25rem; flex-wrap: wrap;
}
.cnt-hero-copy { min-width: 0; flex: 1 1 300px; }
.cnt-hero-kicker {
    display: inline-flex; align-items: center; gap: 0.45rem;
    font-size: 0.68rem; font-weight: 800; letter-spacing: 0.12em; text-transform: uppercase;
    color: #FDE68A;
    background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.16);
    padding: 0.25rem 0.65rem; border-radius: 999px; margin-bottom: 0.65rem;
}
.cnt-dot {
    width: 6px; height: 6px; border-radius: 50%;
    background: #4ADE80; box-shadow: 0 0 0 3px rgba(74,222,128,0.25);
}
.cnt-hero-title {
    font-size: 1.6rem; font-weight: 800; letter-spacing: -0.02em;
    color: #fff; margin: 0 0 0.3rem; line-height: 1.2;
}
.cnt-hero-title span { color: #5EEAD4; }
.cnt-hero-sub { font-size: 0.9rem; color: rgba(255,255,255,0.78); margin: 0 0 0.85rem; }
.cnt-hero-stats {
    display: flex; flex-wrap: wrap; gap: 0.4rem 1rem;
    font-size: 0.78rem; color: rgba(255,255,255,0.85);
}
.cnt-hero-stats span { display: inline-flex; align-items: center; gap: 0.35rem; }
.cnt-hero-stats i { color: #FCD34D; }
.cnt-hero-actions { display: flex; flex-wrap: wrap; gap: 0.6rem; }
.cnt-hero-btn {
    display: inline-flex; align-items: center; gap: 0.45rem;
    padding: 0.62rem 1.05rem; border-radius: 11px; font-size: 0.83rem; font-weight: 700;
    color: #fff; text-decoration: none;
    border: 1px solid rgba(255,255,255,0.24); background: rgba(255,255,255,0.08);
    transition: all 0.2s ease; white-space: nowrap;
}
.cnt-hero-btn:hover { background: rgba(255,255,255,0.16); color: #fff; transform: translateY(-1px); }

/* ---------- Table ---------- */
.cnt-table-card { padding: 0; overflow: hidden; }
.cnt-table-card .ad-table-wrap { border-radius: 0; }
.cnt-table th, .cnt-table td { white-space: nowrap; }
.cnt-name-cell { display: flex; align-items: center; gap: 10px; min-width: 0; }
.cnt-name-info { display: flex; flex-direction: column; min-width: 0; }
.cnt-name { font-weight: 600; color: #f1f5f9; }
.cnt-email { font-size: 0.72rem; color: #64748b; }
.cnt-message { max-width: 420px; white-space: normal; word-break: break-word; }
.cnt-show-sm { display: none; }
.cnt-pagination { padding: 0.9rem 1.25rem; }

/* ---------- Responsive ---------- */
@media (max-width: 1024px) {
    .cnt-hide-md { display: none; }
}
@media (max-width: 767.98px) {
    .cnt-hero { padding: 1.35rem 1.25rem; border-radius: 16px; }
    .cnt-hero-title { font-size: 1.3rem; }
    .cnt-hero-actions { width: 100%; }
    .cnt-hero-actions .cnt-hero-btn { flex: 1 1 auto; justify-content: center; }
    .cnt-hide-sm { display: none; }
    .cnt-show-sm { display: inline; }
    .cnt-table { font-size: 0.78rem; }
    .cnt-table th, .cnt-table td { padding: 0.55rem 0.5rem; }
    .cnt-message { max-width: none; }
}
@media (max-width: 480px) {
    .cnt-hero { padding: 1.1rem 1rem; }
    .cnt-hero-title { font-size: 1.15rem; }
}
</style>
