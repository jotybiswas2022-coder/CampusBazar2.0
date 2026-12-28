@extends('backend.app')

@section('title', 'Chat — Campus Bazar Admin')

@section('content')
<div class="ad-page chat-show-page">

    {{-- Hero header --}}
    <section class="chat-show-hero">
        <span class="chat-show-hero-grid"></span>
        <div class="chat-show-hero-inner">
            <div class="chat-show-hero-copy">
                <a href="{{ route('admin.chats.index') }}" class="chat-back-link"><i class="bi bi-arrow-left"></i> All chats</a>
                <span class="chat-show-kicker"><span class="chat-dot"></span> Conversation</span>
                <h1 class="chat-show-title">Conversation</h1>
                <p class="chat-show-sub">
                    {{ $conversation->buyer->name ?? '-' }} (buyer) and {{ $conversation->seller->name ?? '-' }} (seller)
                    @if ($conversation->product)
                        &middot; {{ $conversation->product->title }}
                    @endif
                </p>
                <div class="chat-show-stats">
                    <span><i class="bi bi-envelope"></i> {{ $messages->count() }} messages</span>
                    @if ($conversation->product)
                        <span><i class="bi bi-box-seam"></i> {{ $conversation->product->title }}</span>
                    @endif
                </div>
            </div>
            <div class="chat-show-actions">
                <a href="{{ route('admin.chats.index') }}" class="chat-hero-btn"><i class="bi bi-arrow-left"></i> Back</a>
            </div>
        </div>
    </section>

    @include('backend.partials.flash')

    {{-- Messages card --}}
    <div class="ad-card chat-messages-card">
        <div class="ad-card-head">
            <div>
                <h2 class="ad-card-title">Messages</h2>
                <p class="ad-card-sub">Full conversation thread.</p>
            </div>
        </div>

        @if ($messages->isEmpty())
            <div class="ad-empty"><i class="bi bi-chat"></i> No messages yet.</div>
        @else
            <div class="chat-thread">
                @foreach ($messages as $message)
                    <div class="chat-bubble {{ $message->sender_id === $conversation->buyer_id ? 'chat-bubble-buyer' : 'chat-bubble-seller' }}">
                        <div class="chat-bubble-meta">
                            {{ $message->sender->name ?? 'User' }} &middot; {{ $message->created_at->format('d M, h:i A') }}
                        </div>
                        <div class="chat-bubble-body">{{ $message->body }}</div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

</div>
@endsection

<style>
/* ========== Chat detail admin ========== */
.chat-show-page { max-width: 900px; margin: 0 auto; }

.chat-show-hero {
    position: relative;
    overflow: hidden;
    border-radius: 20px;
    padding: 1.6rem 2rem;
    margin-bottom: 1.25rem;
    color: #fff;
    background:
        radial-gradient(520px 220px at 88% -30%, rgba(245, 158, 11, 0.3), transparent 65%),
        linear-gradient(135deg, #0F766E 0%, #0B504B 55%, #072A27 100%);
    border: 1px solid rgba(255, 255, 255, 0.12);
    box-shadow: 0 18px 40px rgba(7, 42, 39, 0.25);
}
.chat-show-hero-grid {
    position: absolute; inset: 0;
    background-image:
        linear-gradient(rgba(255,255,255,0.05) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,0.05) 1px, transparent 1px);
    background-size: 44px 44px;
    mask-image: radial-gradient(circle at 75% 20%, #000, transparent 72%);
    -webkit-mask-image: radial-gradient(circle at 75% 20%, #000, transparent 72%);
    pointer-events: none;
}
.chat-show-hero-inner {
    position: relative;
    display: flex; align-items: center; justify-content: space-between;
    gap: 1.25rem; flex-wrap: wrap;
}
.chat-back-link {
    display: inline-flex; align-items: center; gap: 0.35rem;
    font-size: 0.78rem; color: rgba(255,255,255,0.75);
    text-decoration: none; margin-bottom: 0.5rem;
}
.chat-back-link:hover { color: #fff; }
.chat-show-kicker {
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
.chat-show-title {
    font-size: 1.6rem; font-weight: 800; letter-spacing: -0.02em;
    color: #fff; margin: 0 0 0.3rem; line-height: 1.2;
}
.chat-show-sub { font-size: 0.9rem; color: rgba(255,255,255,0.78); margin: 0 0 0.85rem; }
.chat-show-stats {
    display: flex; flex-wrap: wrap; gap: 0.4rem 1rem;
    font-size: 0.78rem; color: rgba(255,255,255,0.85);
}
.chat-show-stats span { display: inline-flex; align-items: center; gap: 0.35rem; }
.chat-show-stats i { color: #FCD34D; }
.chat-show-actions { display: flex; flex-wrap: wrap; gap: 0.6rem; }
.chat-hero-btn {
    display: inline-flex; align-items: center; gap: 0.45rem;
    padding: 0.62rem 1.05rem; border-radius: 11px; font-size: 0.83rem; font-weight: 700;
    color: #fff; text-decoration: none;
    border: 1px solid rgba(255,255,255,0.24); background: rgba(255,255,255,0.08);
    transition: all 0.2s ease; white-space: nowrap;
}
.chat-hero-btn:hover { background: rgba(255,255,255,0.16); color: #fff; transform: translateY(-1px); }

/* ---------- Thread ---------- */
.chat-messages-card { padding: 1.25rem; }
.chat-thread {
    display: flex; flex-direction: column; gap: 0.6rem;
    max-height: 68vh; overflow-y: auto; padding-right: 4px;
}
.chat-bubble {
    max-width: 78%; padding: 0.6rem 0.85rem; border-radius: 12px; font-size: 0.85rem;
}
.chat-bubble-buyer {
    background: rgba(15,118,110,0.16); border: 1px solid rgba(96,165,250,0.3); color: #CCFBF1;
}
.chat-bubble-seller {
    background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); color: #e2e8f0;
    align-self: flex-end;
}
.chat-bubble-meta { font-size: 0.72rem; color: #94a3b8; margin-bottom: 0.25rem; }
.chat-bubble-body { white-space: pre-wrap; word-break: break-word; }

/* ---------- Responsive ---------- */
@media (max-width: 767.98px) {
    .chat-show-hero { padding: 1.35rem 1.25rem; border-radius: 16px; }
    .chat-show-title { font-size: 1.3rem; }
    .chat-show-actions { width: 100%; }
    .chat-show-actions .chat-hero-btn { flex: 1 1 auto; justify-content: center; }
    .chat-bubble { max-width: 92%; }
    .chat-thread { max-height: none; }
}
@media (max-width: 480px) {
    .chat-show-hero { padding: 1.1rem 1rem; }
    .chat-show-title { font-size: 1.15rem; }
}
</style>
