@extends('frontend.app')

@section('title', 'Messages — Campus Bazar')

@section('content')
@php $me = auth()->user(); @endphp

<div class="cb-page cb-messages">
    <div class="container">

        {{-- Hero --}}
        <section class="cb-ch-hero">
            <span class="cb-ch-hero-grid"></span>
            <span class="cb-ch-hero-glow"></span>
            <div class="cb-ch-hero-inner">
                <div class="cb-ch-hero-copy">
                    <div class="cb-ch-crumb">
                        <a href="{{ url('/') }}">Home</a>
                        <i class="bi bi-chevron-right"></i>
                        <span>Messages</span>
                    </div>
                    <span class="cb-ch-kicker"><i class="bi bi-chat-dots"></i> Inbox</span>
                    <h1 class="cb-ch-h1">My <span>messages</span></h1>
                    <p class="cb-ch-sub">Chat with buyers and sellers about any item.</p>
                    <div class="cb-ch-stats">
                        <span><i class="bi bi-chat-square-text"></i> <b>{{ $stats['total'] }}</b> conversation(s)</span>
                        <span><i class="bi bi-envelope-open"></i> <b>{{ $stats['unread'] }}</b> unread</span>
                        <span><i class="bi bi-shield-check"></i> Safe campus chat</span>
                    </div>
                </div>

                <div class="cb-ch-hero-actions">
                    <a href="{{ route('orders.index') }}" class="cb-ch-btn cb-ch-btn--glass">
                        <span class="cb-ch-btn-ico"><i class="bi bi-receipt"></i></span>
                        <span>My orders</span>
                    </a>
                    <a href="{{ route('shop.index') }}" class="cb-ch-btn cb-ch-btn--amber">
                        <span class="cb-ch-btn-ico"><i class="bi bi-bag"></i></span>
                        <span>Browse products</span>
                        <i class="bi bi-arrow-right cb-ch-btn-arrow"></i>
                    </a>
                </div>
            </div>
        </section>

        @include('frontend.partials.flash')

        @if ($conversations->isEmpty())
            <div class="cb-ch-empty-card">
                <span class="cb-ch-empty-icon"><i class="bi bi-chat-dots"></i></span>
                <h3>No messages yet</h3>
                <p>Open any product and tap "Chat with the seller" to start.</p>
                <a href="{{ route('shop.index') }}" class="cb-btn cb-btn-amber">
                    <i class="bi bi-bag"></i> Find a product
                </a>
            </div>
        @else
            <div class="cb-ch-inbox">
                <div class="cb-ch-inbox-head">
                    <div>
                        <span class="cb-ch-head-kicker">Inbox</span>
                        <h2>Conversations</h2>
                    </div>
                    <span class="cb-ch-count">
                        {{ $stats['total'] }} {{ \Illuminate\Support\Str::plural('chat', $stats['total']) }}
                        @if ($stats['unread'] > 0)
                            &middot; <b>{{ $stats['unread'] }} unread</b>
                        @endif
                    </span>
                </div>

                <div class="cb-ch-list">
                    @foreach ($conversations as $conversation)
                        @php
                            $other = $conversation->otherUser($me);
                            $unread = $conversation->unreadFor($me);
                            $last = $conversation->latestMessage;
                            $when = $conversation->last_message_at ?? $conversation->created_at;
                        @endphp
                        <a href="{{ route('chat.show', $conversation) }}" class="cb-ch-item">
                            <span class="cb-ch-avatar">{{ mb_strtoupper(mb_substr($other->name ?? 'U', 0, 1)) }}</span>
                            <span class="cb-ch-item-main">
                                <span class="cb-ch-item-top">
                                    <strong>{{ $other->name ?? 'User' }}</strong>
                                    <span class="cb-ch-time">{{ $when->diffForHumans() }}</span>
                                </span>
                                <span class="cb-ch-item-sub">
                                    <i class="bi bi-tag"></i> {{ $conversation->product->title ?? 'General chat' }}
                                </span>
                                <span class="cb-ch-preview">
                                    @if ($last)
                                        {{ $last->sender_id === $me->id ? 'You: ' : '' }}{{ $last->body }}
                                    @else
                                        No messages yet. Say hello.
                                    @endif
                                </span>
                            </span>
                            @if ($unread > 0)
                                <span class="cb-ch-unread">{{ $unread }}</span>
                            @endif
                            <i class="bi bi-chevron-right cb-ch-chev"></i>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

    </div>
</div>

<style>
    .cb-page.cb-messages {
        padding: 1.35rem 0 3.25rem;
        background:
            radial-gradient(900px 320px at 12% 0%, rgba(204, 251, 241, 0.55), transparent 65%),
            #F8FAFC;
    }

    /* ---------- Hero ---------- */
    .cb-ch-hero {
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
    .cb-ch-hero-grid {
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
    .cb-ch-hero-glow {
        position: absolute;
        width: 260px;
        height: 260px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(94, 234, 212, 0.45), rgba(94, 234, 212, 0) 70%);
        bottom: -150px;
        left: 32%;
        pointer-events: none;
    }
    .cb-ch-hero-inner {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1.5rem;
        flex-wrap: wrap;
    }
    .cb-ch-hero-copy { min-width: 0; flex: 1 1 320px; }
    .cb-ch-crumb {
        display: flex;
        align-items: center;
        gap: 0.4rem;
        font-size: 0.76rem;
        color: rgba(255, 255, 255, 0.65);
        margin-bottom: 0.75rem;
    }
    .cb-ch-crumb a { color: #A7F3D0; text-decoration: none; }
    .cb-ch-crumb a:hover { color: #fff; }
    .cb-ch-crumb i { font-size: 0.6rem; opacity: 0.7; }
    .cb-ch-kicker {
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
    .cb-ch-kicker i { color: #F59E0B; font-size: 0.7rem; }
    .cb-page .cb-ch-h1 {
        font-size: clamp(1.7rem, 3.4vw, 2.45rem);
        font-weight: 800;
        line-height: 1.1;
        letter-spacing: -0.03em;
        margin: 0.75rem 0 0.55rem;
        color: #fff;
    }
    .cb-ch-h1 span { color: #FBBF24; }
    .cb-ch-sub {
        font-size: 0.9rem;
        line-height: 1.65;
        color: rgba(255, 255, 255, 0.78);
        margin: 0 0 1.05rem;
        max-width: 48ch;
    }
    .cb-ch-stats { display: flex; flex-wrap: wrap; gap: 0.4rem; }
    .cb-ch-stats span {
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
    .cb-ch-stats i { font-size: 0.68rem; color: #5EEAD4; }
    .cb-ch-stats b { color: #fff; font-weight: 800; }

    .cb-ch-hero-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.55rem;
        align-items: center;
    }
    .cb-ch-btn {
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
    .cb-ch-btn:hover { transform: translateY(-2px); }
    .cb-ch-btn-ico {
        width: 34px;
        height: 34px;
        display: grid;
        place-items: center;
        border-radius: 11px;
        font-size: 0.95rem;
        flex-shrink: 0;
        transition: transform 0.22s ease;
    }
    .cb-ch-btn:hover .cb-ch-btn-ico { transform: scale(1.06) rotate(-4deg); }
    .cb-ch-btn-arrow { font-size: 0.8rem; transition: transform 0.22s ease; }
    .cb-ch-btn:hover .cb-ch-btn-arrow { transform: translateX(3px); }
    .cb-page .cb-ch-btn--amber {
        background: linear-gradient(135deg, #FDE68A 0%, #FBBF24 45%, #F59E0B 100%);
        color: #0F172A;
        border: 1px solid rgba(255, 255, 255, 0.5);
        box-shadow: 0 12px 26px rgba(245, 158, 11, 0.42), inset 0 1px 0 rgba(255, 255, 255, 0.55);
    }
    .cb-ch-btn--amber::before {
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
    .cb-ch-btn--amber:hover::before { left: 130%; }
    .cb-ch-btn--amber .cb-ch-btn-ico { background: rgba(15, 23, 42, 0.12); color: #0F172A; }
    .cb-page .cb-ch-btn--amber:hover {
        color: #0F172A;
        filter: brightness(1.04);
        box-shadow: 0 16px 30px rgba(245, 158, 11, 0.5), inset 0 1px 0 rgba(255, 255, 255, 0.6);
    }
    .cb-page .cb-ch-btn--glass {
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.26);
        color: #fff;
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.18);
    }
    .cb-ch-btn--glass .cb-ch-btn-ico { background: rgba(255, 255, 255, 0.16); color: #FDE68A; }
    .cb-page .cb-ch-btn--glass:hover {
        background: rgba(255, 255, 255, 0.22);
        color: #fff;
        box-shadow: 0 10px 24px rgba(0, 0, 0, 0.22), inset 0 1px 0 rgba(255, 255, 255, 0.25);
    }

    /* ---------- Inbox card ---------- */
    .cb-ch-inbox {
        margin-top: 1.25rem;
        background: #fff;
        border: 1px solid #E2E8F0;
        border-radius: 22px;
        overflow: hidden;
        box-shadow: 0 16px 38px rgba(15, 23, 42, 0.06);
    }
    .cb-ch-inbox-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem 1rem;
        flex-wrap: wrap;
        padding: 1.05rem 1.2rem;
        border-bottom: 1px solid #F1F5F9;
    }
    .cb-ch-head-kicker {
        display: inline-flex;
        font-size: 0.62rem;
        font-weight: 800;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: #0F766E;
        background: #F0FDFA;
        border: 1px solid #CCFBF1;
        border-radius: 999px;
        padding: 0.2rem 0.55rem;
        margin-bottom: 0.3rem;
    }
    .cb-ch-inbox-head h2 {
        font-size: 1.12rem;
        font-weight: 800;
        margin: 0;
        color: #0B1220;
    }
    .cb-ch-count { font-size: 0.78rem; color: #64748B; }
    .cb-ch-count b { color: #B45309; font-weight: 800; }

    .cb-ch-list { display: flex; flex-direction: column; }
    .cb-page .cb-ch-item {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.85rem 1.2rem;
        border-bottom: 1px solid #F1F5F9;
        text-decoration: none;
        color: inherit;
        transition: background 0.18s ease;
    }
    .cb-ch-item:last-child { border-bottom: 0; }
    .cb-page .cb-ch-item:hover { background: #F0FDFA; }
    .cb-ch-avatar {
        width: 46px;
        height: 46px;
        border-radius: 14px;
        background: linear-gradient(135deg, #14B8A6, #0D5F5A);
        color: #fff;
        display: grid;
        place-items: center;
        font-weight: 800;
        font-size: 0.95rem;
        flex-shrink: 0;
        box-shadow: 0 6px 14px rgba(15, 118, 110, 0.22);
    }
    .cb-ch-item-main {
        flex: 1;
        min-width: 0;
        display: flex;
        flex-direction: column;
        gap: 0.16rem;
    }
    .cb-ch-item-top {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        gap: 0.5rem;
    }
    .cb-ch-item-top strong {
        font-size: 0.9rem;
        font-weight: 700;
        color: #0B1220;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .cb-ch-time {
        font-size: 0.66rem;
        color: #94A3B8;
        white-space: nowrap;
        flex-shrink: 0;
    }
    .cb-ch-item-sub {
        display: inline-flex;
        align-items: center;
        gap: 0.28rem;
        font-size: 0.7rem;
        font-weight: 600;
        color: #0F766E;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .cb-ch-item-sub i { font-size: 0.66rem; flex-shrink: 0; }
    .cb-ch-preview {
        font-size: 0.78rem;
        color: #64748B;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .cb-ch-unread {
        min-width: 22px;
        height: 22px;
        padding: 0 6px;
        border-radius: 999px;
        background: #EF4444;
        color: #fff;
        font-size: 0.68rem;
        font-weight: 800;
        display: inline-grid;
        place-items: center;
        flex-shrink: 0;
        box-shadow: 0 4px 10px rgba(239, 68, 68, 0.3);
    }
    .cb-ch-chev { color: #CBD5E1; font-size: 0.75rem; flex-shrink: 0; }

    /* ---------- Empty ---------- */
    .cb-ch-empty-card {
        margin-top: 1.5rem;
        text-align: center;
        background: #fff;
        border: 1px dashed #CBD5E1;
        border-radius: 22px;
        padding: 3rem 1.25rem;
        box-shadow: 0 14px 34px rgba(15, 23, 42, 0.05);
    }
    .cb-ch-empty-icon {
        width: 64px;
        height: 64px;
        margin: 0 auto 0.9rem;
        display: grid;
        place-items: center;
        border-radius: 18px;
        background: linear-gradient(135deg, #F0FDFA, #CCFBF1);
        color: #0F766E;
        font-size: 1.6rem;
        border: 1px solid #99F6E4;
    }
    .cb-ch-empty-card h3 { font-size: 1.08rem; margin: 0 0 0.35rem; }
    .cb-ch-empty-card p { font-size: 0.88rem; color: #64748B; margin: 0 0 1.05rem; }

    /* ---------- Responsive ---------- */
    @media (max-width: 991.98px) {
        .cb-ch-hero { padding: 1.6rem 1.5rem; border-radius: 20px; }
        .cb-ch-hero-actions { flex: 1 1 100%; }
    }
    @media (max-width: 767.98px) {
        .cb-page.cb-messages { padding: 0.9rem 0 2.5rem; }
        .cb-messages .container { padding-left: 1rem; padding-right: 1rem; }
        .cb-ch-hero { padding: 1.3rem 1.15rem; border-radius: 18px; }
        .cb-ch-h1 { font-size: 1.55rem; }
        .cb-ch-sub { font-size: 0.82rem; margin-bottom: 0.8rem; }
        .cb-ch-stats span { font-size: 0.66rem; padding: 0.26rem 0.55rem; }
        .cb-ch-inbox { border-radius: 18px; margin-top: 1rem; }
        .cb-ch-inbox-head { padding: 0.9rem 0.95rem; }
        .cb-page .cb-ch-item { padding: 0.75rem 0.9rem; gap: 0.6rem; }
    }
    @media (max-width: 575.98px) {
        .cb-messages .container { padding-left: 1.1rem; padding-right: 1.1rem; }
        .cb-ch-stats span:nth-child(3) { display: none; }
        .cb-ch-btn { height: 42px; font-size: 0.78rem; padding: 0 0.7rem 0 0.4rem; border-radius: 13px; gap: 0.35rem; }
        .cb-ch-btn-ico { width: 30px; height: 30px; font-size: 0.84rem; border-radius: 9px; }
        .cb-ch-btn-arrow { display: none; }
        .cb-ch-hero-actions { gap: 0.45rem; }
        .cb-ch-hero-actions .cb-ch-btn { flex: 1 1 calc(50% - 0.25rem); }
        .cb-ch-avatar { width: 40px; height: 40px; border-radius: 12px; font-size: 0.84rem; }
        .cb-ch-item-top strong { font-size: 0.84rem; }
        .cb-ch-item-sub { font-size: 0.64rem; }
        .cb-ch-preview { font-size: 0.72rem; }
        .cb-ch-unread { min-width: 20px; height: 20px; font-size: 0.62rem; }
        .cb-ch-empty-card { padding: 2rem 1rem; border-radius: 18px; margin-top: 1rem; }
        .cb-ch-empty-icon { width: 52px; height: 52px; font-size: 1.3rem; border-radius: 15px; }
    }
</style>
@endsection
