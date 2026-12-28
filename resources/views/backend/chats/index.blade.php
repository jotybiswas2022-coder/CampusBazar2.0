@extends('backend.app')

@section('title', 'Chats — Campus Bazar Admin')

@section('content')
@php
    $totalConversations = \App\Models\Conversation::count();
    $totalMessages = \App\Models\Message::count();
@endphp

<div class="ad-page chat-page">

    {{-- Hero --}}
    <section class="chat-hero">
        <span class="chat-hero-grid"></span>
        <span class="chat-hero-glow"></span>
        <div class="chat-hero-inner">
            <div class="chat-hero-copy">
                <span class="chat-hero-kicker"><span class="chat-dot"></span> Conversation monitor</span>
                <h1 class="chat-hero-title">
                    Chats <span>{{ $totalConversations }}</span>
                </h1>
                <p class="chat-hero-sub">Read every buyer and seller conversation.</p>
                <div class="chat-hero-stats">
                    <span><i class="bi bi-chat-dots"></i> {{ $totalConversations }} conversations</span>
                    <span><i class="bi bi-envelope"></i> {{ $totalMessages }} messages</span>
                </div>
            </div>
            <div class="chat-hero-actions">
                <a href="{{ route('admin.chats.index') }}" class="chat-hero-btn">
                    <i class="bi bi-arrow-clockwise"></i>
                    Refresh
                </a>
            </div>
        </div>
    </section>

    @include('backend.partials.flash')

    {{-- Conversations card --}}
    <div class="ad-card chat-list-card">
        <div class="ad-card-head">
            <div>
                <h2 class="ad-card-title">All conversations</h2>
                <p class="ad-card-sub">{{ $totalConversations }} total · {{ $totalMessages }} messages</p>
            </div>
        </div>

        @if ($conversations->isEmpty())
            <div class="ad-empty"><i class="bi bi-chat-dots"></i> No conversations yet.</div>
        @else
            <div class="ad-chat-list">
                @foreach ($conversations as $conversation)
                    <a href="{{ route('admin.chats.show', $conversation) }}" class="ad-chat-row chat-row">
                        <span class="ad-avatar">{{ strtoupper(substr($conversation->buyer->name ?? 'U', 0, 1)) }}</span>
                        <div class="chat-row-body">
                            <div class="chat-row-title">
                                {{ $conversation->buyer->name ?? '-' }} <span class="chat-arrow">&rarr;</span> {{ $conversation->seller->name ?? '-' }}
                            </div>
                            <div class="chat-row-sub">
                                {{ $conversation->product->title ?? 'General chat' }}
                                &middot; {{ $conversation->messages_count }} message(s)
                            </div>
                        </div>
                        <span class="chat-row-time">
                            {{ $conversation->last_message_at?->diffForHumans() ?? '' }}
                        </span>
                        <i class="bi bi-chevron-right chat-row-chevron"></i>
                    </a>
                @endforeach
            </div>

            <div class="chat-pagination">{{ $conversations->links() }}</div>
        @endif
    </div>

</div>
@endsection

<style>
/* ========== Chats index admin ========== */
.chat-page { max-width: 1100px; margin: 0 auto; }

/* ---------- Hero ---------- */
.chat-hero {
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
.chat-hero-grid {
    position: absolute; inset: 0;
    background-image:
        linear-gradient(rgba(255,255,255,0.05) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,0.05) 1px, transparent 1px);
    background-size: 44px 44px;
    mask-image: radial-gradient(circle at 75% 20%, #000, transparent 72%);
    -webkit-mask-image: radial-gradient(circle at 75% 20%, #000, transparent 72%);
    pointer-events: none;
}
.chat-hero-glow {
    position: absolute;
    width: 240px; height: 240px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(94,234,212,0.4), rgba(94,234,212,0) 70%);
    bottom: -140px; left: 30%;
    pointer-events: none;
}
.chat-hero-inner {
    position: relative;
    display: flex; align-items: center; justify-content: space-between;
    gap: 1.25rem; flex-wrap: wrap;
}
.chat-hero-copy { min-width: 0; flex: 1 1 300px; }
.chat-hero-kicker {
    display: inline-flex; align-items: center; gap: 0.45rem;
    font-size: 0.68rem; font-weight: 800; letter-spacing: 0.12em; text-transform: uppercase;
    color: #FDE68A;
    background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.16);
    padding: 0.25rem 0.65rem; border-radius: 999px; margin-bottom: 0.65rem;
}
.chat-dot {
    width: 6px; height: 6px; border-radius: 50%;
    background: #4ADE80; box-shadow: 0 0 0 3px rgba(74,222,128,0.25);
}
.chat-hero-title {
    font-size: 1.6rem; font-weight: 800; letter-spacing: -0.02em;
    color: #fff; margin: 0 0 0.3rem; line-height: 1.2;
}
.chat-hero-title span { color: #5EEAD4; }
.chat-hero-sub { font-size: 0.9rem; color: rgba(255,255,255,0.78); margin: 0 0 0.85rem; }
.chat-hero-stats {
    display: flex; flex-wrap: wrap; gap: 0.4rem 1rem;
    font-size: 0.78rem; color: rgba(255,255,255,0.85);
}
.chat-hero-stats span { display: inline-flex; align-items: center; gap: 0.35rem; }
.chat-hero-stats i { color: #FCD34D; }
.chat-hero-actions { display: flex; flex-wrap: wrap; gap: 0.6rem; }
.chat-hero-btn {
    display: inline-flex; align-items: center; gap: 0.45rem;
    padding: 0.62rem 1.05rem; border-radius: 11px; font-size: 0.83rem; font-weight: 700;
    color: #fff; text-decoration: none;
    border: 1px solid rgba(255,255,255,0.24); background: rgba(255,255,255,0.08);
    transition: all 0.2s ease; white-space: nowrap;
}
.chat-hero-btn:hover { background: rgba(255,255,255,0.16); color: #fff; transform: translateY(-1px); }

/* ---------- Conversation list ---------- */
.chat-list-card { padding: 1.25rem; }
.chat-row { transition: all 0.15s ease; }
.chat-row-body { flex: 1 1 auto; min-width: 0; display: flex; flex-direction: column; gap: 0.15rem; }
.chat-row-title { font-size: 0.86rem; font-weight: 600; color: #f1f5f9; display: flex; align-items: center; gap: 0.35rem; flex-wrap: wrap; }
.chat-arrow { color: #5EEAD4; }
.chat-row-sub { font-size: 0.76rem; color: #94a3b8; }
.chat-row-time { font-size: 0.74rem; color: #64748b; white-space: nowrap; }
.chat-row-chevron { color: #475569; font-size: 0.85rem; }
.chat-pagination { margin-top: 0.85rem; }

/* ---------- Responsive ---------- */
@media (max-width: 767.98px) {
    .chat-hero { padding: 1.35rem 1.25rem; border-radius: 16px; }
    .chat-hero-title { font-size: 1.3rem; }
    .chat-hero-actions { width: 100%; }
    .chat-hero-actions .chat-hero-btn { flex: 1 1 auto; justify-content: center; }
    .chat-row-time { display: none; }
    .ad-chat-row { padding: 0.65rem 0.7rem; }
}
@media (max-width: 480px) {
    .chat-hero { padding: 1.1rem 1rem; }
    .chat-hero-title { font-size: 1.15rem; }
}
</style>
