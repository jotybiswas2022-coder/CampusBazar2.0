@extends('frontend.app')

@section('title', 'Chat with ' . ($other->name ?? 'User') . ' — Campus Bazar')

@section('content')
@php
    $me = auth()->user();
    $otherName = $other->name ?? 'User';
    $otherInitial = mb_strtoupper(mb_substr($otherName, 0, 1));
@endphp

<div class="cb-page cb-messages cb-chat-page">
    <div class="container">

        <div class="cb-chat-crumb">
            <a href="{{ url('/') }}">Home</a>
            <i class="bi bi-chevron-right"></i>
            <a href="{{ route('chat.index') }}">Messages</a>
            <i class="bi bi-chevron-right"></i>
            <span>{{ $otherName }}</span>
        </div>

        <div class="cb-chat-shell">
            {{-- Conversation list (hidden on mobile while chatting) --}}
            <aside class="cb-chat-side">
                <div class="cb-chat-side-head">
                    <a href="{{ route('chat.index') }}" class="cb-chat-side-title">
                        <i class="bi bi-chat-dots-fill"></i> Messages
                    </a>
                    <span class="cb-chat-side-count">{{ $conversations->count() }}</span>
                </div>
                <div class="cb-chat-side-list">
                    @foreach ($conversations as $c)
                        @php
                            $peer = $c->otherUser($me);
                            $unread = $c->unreadFor($me);
                            $last = $c->latestMessage;
                        @endphp
                        <a href="{{ route('chat.show', $c) }}" class="cb-chat-peek {{ $c->id === $conversation->id ? 'is-active' : '' }}">
                            <span class="cb-chat-avatar">{{ mb_strtoupper(mb_substr($peer->name ?? 'U', 0, 1)) }}</span>
                            <span class="cb-chat-peek-main">
                                <strong>{{ $peer->name ?? 'User' }}</strong>
                                <small>
                                    @if ($last)
                                        {{ $last->sender_id === $me->id ? 'You: ' : '' }}{{ $last->body }}
                                    @else
                                        {{ $c->product->title ?? 'General chat' }}
                                    @endif
                                </small>
                            </span>
                            @if ($unread > 0)
                                <span class="cb-chat-unread">{{ $unread }}</span>
                            @endif
                        </a>
                    @endforeach
                </div>
            </aside>

            {{-- Thread --}}
            <section class="cb-chat-thread">
                <header class="cb-chat-head">
                    <div class="cb-chat-head-left">
                        <a href="{{ route('chat.index') }}" class="cb-chat-back" aria-label="Back to messages">
                            <i class="bi bi-arrow-left"></i>
                        </a>
                        <span class="cb-chat-avatar">{{ $otherInitial }}</span>
                        <div class="cb-chat-head-info">
                            <strong>{{ $otherName }}</strong>
                            @if ($conversation->product)
                                <a href="{{ route('shop.show', $conversation->product) }}" class="cb-chat-about">
                                    <i class="bi bi-tag-fill"></i> {{ $conversation->product->title }}
                                </a>
                            @else
                                <span class="cb-chat-about"><i class="bi bi-chat-dots"></i> General chat</span>
                            @endif
                        </div>
                    </div>
                    @if ($conversation->product)
                        <a href="{{ route('shop.show', $conversation->product) }}" class="cb-chat-item-link">
                            <i class="bi bi-box-arrow-up-right"></i> <span>View item</span>
                        </a>
                    @endif
                </header>

                <div class="cb-chat-body" id="chatBody">
                    @forelse ($messages as $message)
                        @php $mine = $message->sender_id === $me->id; @endphp
                        <div class="cb-chat-row {{ $mine ? 'is-mine' : '' }}">
                            @if (! $mine)
                                <span class="cb-chat-mini-avatar">{{ $otherInitial }}</span>
                            @endif
                            <div class="cb-chat-bubble {{ $mine ? 'is-mine' : '' }}">
                                <span class="cb-chat-text">{{ $message->body }}</span>
                                <span class="cb-chat-stamp">{{ $message->created_at->format('d M, h:i A') }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="cb-chat-empty">
                            <span class="cb-chat-empty-icon"><i class="bi bi-chat-square-text"></i></span>
                            <strong>No messages yet</strong>
                            <span>Say hello to {{ $otherName }}.</span>
                        </div>
                    @endforelse
                </div>

                <form action="{{ route('chat.store', $conversation) }}" method="POST" class="cb-chat-form">
                    @csrf
                    <input type="text" name="body" placeholder="Write a message..." autocomplete="off" maxlength="1000" required aria-label="Message">
                    <button type="submit" aria-label="Send message">
                        <i class="bi bi-send-fill"></i>
                        <span>Send</span>
                    </button>
                </form>
            </section>
        </div>

    </div>
</div>

<style>
    .cb-page.cb-chat-page {
        padding: 1.1rem 0 2.25rem;
        background:
            radial-gradient(900px 320px at 12% 0%, rgba(204, 251, 241, 0.5), transparent 65%),
            #F8FAFC;
    }
    .cb-chat-crumb {
        display: flex;
        align-items: center;
        gap: 0.4rem;
        flex-wrap: wrap;
        font-size: 0.76rem;
        color: #64748B;
        margin-bottom: 0.75rem;
    }
    .cb-chat-crumb a { color: #64748B; text-decoration: none; }
    .cb-chat-crumb a:hover { color: #0F766E; }
    .cb-chat-crumb i { font-size: 0.6rem; opacity: 0.65; }
    .cb-chat-crumb span { color: #0F172A; font-weight: 600; max-width: 220px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }

    /* ---------- Shell ---------- */
    .cb-chat-shell {
        display: grid;
        grid-template-columns: 300px minmax(0, 1fr);
        height: calc(100vh - 200px);
        min-height: 540px;
        max-height: 760px;
        background: #fff;
        border: 1px solid #E2E8F0;
        border-radius: 22px;
        overflow: hidden;
        box-shadow: 0 20px 46px rgba(15, 23, 42, 0.09);
    }

    /* ---------- Sidebar ---------- */
    .cb-chat-side {
        display: flex;
        flex-direction: column;
        min-height: 0;
        border-right: 1px solid #E2E8F0;
        background: #fff;
    }
    .cb-chat-side-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        padding: 0.85rem 0.95rem;
        border-bottom: 1px solid #F1F5F9;
        flex-shrink: 0;
    }
    .cb-page .cb-chat-side-title {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        font-size: 0.95rem;
        font-weight: 800;
        color: #0B1220;
        text-decoration: none;
    }
    .cb-chat-side-title i { color: #0F766E; font-size: 0.9rem; }
    .cb-chat-side-count {
        font-size: 0.66rem;
        font-weight: 800;
        color: #0F766E;
        background: #F0FDFA;
        border: 1px solid #CCFBF1;
        border-radius: 999px;
        padding: 0.16rem 0.5rem;
    }
    .cb-chat-side-list {
        flex: 1;
        min-height: 0;
        overflow-y: auto;
    }
    .cb-page .cb-chat-peek {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        padding: 0.72rem 0.85rem;
        border-bottom: 1px solid #F8FAFC;
        border-left: 3px solid transparent;
        text-decoration: none;
        color: inherit;
        transition: background 0.16s ease, border-color 0.16s ease;
    }
    .cb-page .cb-chat-peek:hover { background: #F8FAFC; }
    .cb-page .cb-chat-peek.is-active {
        background: #F0FDFA;
        border-left-color: #0F766E;
    }
    .cb-chat-avatar {
        width: 38px;
        height: 38px;
        border-radius: 12px;
        background: linear-gradient(135deg, #14B8A6, #0D5F5A);
        color: #fff;
        display: grid;
        place-items: center;
        font-weight: 800;
        font-size: 0.82rem;
        flex-shrink: 0;
        box-shadow: 0 5px 12px rgba(15, 118, 110, 0.2);
    }
    .cb-chat-peek-main {
        flex: 1;
        min-width: 0;
        display: flex;
        flex-direction: column;
        gap: 0.1rem;
    }
    .cb-chat-peek-main strong {
        font-size: 0.84rem;
        font-weight: 700;
        color: #0B1220;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .cb-chat-peek-main small {
        font-size: 0.7rem;
        color: #64748B;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .cb-chat-unread {
        min-width: 20px;
        height: 20px;
        padding: 0 5px;
        border-radius: 999px;
        background: #EF4444;
        color: #fff;
        font-size: 0.62rem;
        font-weight: 800;
        display: inline-grid;
        place-items: center;
        flex-shrink: 0;
        box-shadow: 0 4px 10px rgba(239, 68, 68, 0.28);
    }

    /* ---------- Thread ---------- */
    .cb-chat-thread {
        display: flex;
        flex-direction: column;
        min-width: 0;
        min-height: 0;
        background: #fff;
        border: 0;
        border-radius: 0;
    }
    .cb-chat-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.6rem;
        padding: 0.72rem 0.95rem;
        border-bottom: 1px solid #E2E8F0;
        background: #fff;
        flex-shrink: 0;
    }
    .cb-chat-head-left {
        display: flex;
        align-items: center;
        gap: 0.55rem;
        min-width: 0;
        flex: 1;
    }
    .cb-page .cb-chat-back {
        display: none;
        width: 36px;
        height: 36px;
        place-items: center;
        border-radius: 11px;
        border: 1px solid #E2E8F0;
        background: #F8FAFC;
        color: #0F766E;
        font-size: 0.95rem;
        text-decoration: none;
        flex-shrink: 0;
        transition: all 0.18s ease;
    }
    .cb-page .cb-chat-back:hover {
        background: #F0FDFA;
        border-color: #99F6E4;
        color: #0D5F5A;
    }
    .cb-chat-head-info {
        min-width: 0;
        display: flex;
        flex-direction: column;
        gap: 0.08rem;
    }
    .cb-chat-head-info strong {
        font-size: 0.9rem;
        font-weight: 700;
        color: #0B1220;
        line-height: 1.3;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .cb-page .cb-chat-about {
        display: inline-flex;
        align-items: center;
        gap: 0.28rem;
        font-size: 0.72rem;
        color: #0F766E;
        font-weight: 600;
        text-decoration: none;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .cb-chat-about i { font-size: 0.64rem; flex-shrink: 0; }
    .cb-page .cb-chat-item-link {
        display: inline-flex;
        align-items: center;
        gap: 0.32rem;
        padding: 0.42rem 0.72rem;
        border-radius: 10px;
        border: 1px solid #99F6E4;
        background: #F0FDFA;
        color: #0F766E;
        font-size: 0.72rem;
        font-weight: 700;
        text-decoration: none;
        white-space: nowrap;
        flex-shrink: 0;
        transition: all 0.18s ease;
    }
    .cb-page .cb-chat-item-link:hover {
        background: #0F766E;
        border-color: #0F766E;
        color: #fff;
    }

    .cb-chat-body {
        flex: 1;
        min-height: 0;
        max-height: none;
        overflow-y: auto;
        padding: 1rem 0.95rem;
        background:
            radial-gradient(600px 240px at 12% 0%, rgba(204, 251, 241, 0.45), transparent 70%),
            #F8FAFC;
        display: flex;
        flex-direction: column;
        gap: 0.55rem;
        scrollbar-width: thin;
    }
    .cb-chat-body::-webkit-scrollbar { width: 5px; }
    .cb-chat-body::-webkit-scrollbar-thumb { background: #CBD5E1; border-radius: 999px; }

    .cb-chat-row {
        display: flex;
        align-items: flex-end;
        gap: 0.4rem;
        max-width: 100%;
    }
    .cb-chat-row.is-mine { justify-content: flex-end; }
    .cb-chat-mini-avatar {
        width: 24px;
        height: 24px;
        border-radius: 8px;
        background: linear-gradient(135deg, #14B8A6, #0D5F5A);
        color: #fff;
        font-size: 0.58rem;
        font-weight: 800;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        margin-bottom: 2px;
    }
    .cb-chat-bubble {
        max-width: min(78%, 460px);
        padding: 0.55rem 0.8rem 0.45rem;
        border-radius: 16px 16px 16px 5px;
        background: #fff;
        border: 1px solid #E2E8F0;
        color: #1E293B;
        font-size: 0.86rem;
        line-height: 1.5;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.05);
        min-width: 0;
    }
    .cb-chat-bubble.is-mine {
        border-radius: 16px 16px 5px 16px;
        background: linear-gradient(135deg, #0F766E, #0D5F5A);
        border-color: transparent;
        color: #fff;
        box-shadow: 0 8px 18px rgba(15, 118, 110, 0.24);
    }
    .cb-chat-text {
        display: block;
        white-space: pre-wrap;
        overflow-wrap: anywhere;
    }
    .cb-chat-stamp {
        display: block;
        text-align: right;
        font-size: 0.6rem;
        opacity: 0.65;
        margin-top: 0.22rem;
        white-space: nowrap;
    }
    .cb-chat-empty {
        margin: auto;
        text-align: center;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.22rem;
        color: #94A3B8;
        font-size: 0.8rem;
        padding: 1rem;
    }
    .cb-chat-empty-icon {
        width: 52px;
        height: 52px;
        display: grid;
        place-items: center;
        border-radius: 16px;
        background: #fff;
        border: 1px solid #E2E8F0;
        color: #0F766E;
        font-size: 1.3rem;
        margin-bottom: 0.35rem;
    }
    .cb-chat-empty strong { color: #475569; font-size: 0.88rem; }

    /* ---------- Composer ---------- */
    .cb-chat-form {
        display: flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.65rem 0.75rem;
        border-top: 1px solid #E2E8F0;
        background: #fff;
        flex-shrink: 0;
    }
    .cb-page .cb-chat-form input {
        flex: 1;
        min-width: 0;
        height: 44px;
        border: 1px solid #E2E8F0;
        border-radius: 13px;
        padding: 0 0.9rem;
        font-size: 0.88rem;
        color: #0F172A;
        background: #F8FAFC;
        outline: none;
        transition: border-color 0.15s ease, box-shadow 0.15s ease, background 0.15s ease;
    }
    .cb-page .cb-chat-form input:focus {
        background: #fff;
        border-color: #14B8A6;
        box-shadow: 0 0 0 4px rgba(20, 184, 166, 0.12);
    }
    .cb-page .cb-chat-form button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.35rem;
        height: 44px;
        padding: 0 1rem;
        border: 0;
        border-radius: 13px;
        background: linear-gradient(135deg, #0F766E, #0D5F5A);
        color: #fff;
        font-size: 0.84rem;
        font-weight: 800;
        cursor: pointer;
        flex-shrink: 0;
        box-shadow: 0 8px 18px rgba(15, 118, 110, 0.28);
        transition: all 0.2s ease;
    }
    .cb-page .cb-chat-form button:hover {
        filter: brightness(1.07);
        transform: translateY(-1px);
    }

    /* ---------- Responsive ---------- */
    @media (max-width: 991.98px) {
        .cb-page.cb-chat-page { padding: 0.75rem 0 1.5rem; }

        /* hide the name list while chatting; chat takes the full height */
        .cb-chat-crumb { display: none; }
        .cb-chat-shell {
            display: block;
            height: calc(100vh - 135px);
            height: calc(100dvh - 135px);
            min-height: 420px;
            max-height: none;
            border-radius: 18px;
        }
        .cb-chat-side { display: none; }
        .cb-chat-thread { height: 100%; }
        .cb-page .cb-chat-back { display: inline-grid; }
    }
    @media (max-width: 767.98px) {
        .cb-page.cb-chat-page { padding: 0.5rem 0 1rem; }
        .cb-chat-page .container { padding-left: 0.75rem; padding-right: 0.75rem; }
        .cb-chat-shell {
            height: calc(100vh - 120px);
            height: calc(100dvh - 120px);
        }
        .cb-chat-head { padding: 0.6rem 0.7rem; }
        .cb-chat-head .cb-chat-avatar { width: 34px; height: 34px; border-radius: 10px; font-size: 0.76rem; }
        .cb-chat-head-info strong { font-size: 0.85rem; }
        .cb-chat-about { font-size: 0.66rem !important; }
        .cb-page .cb-chat-item-link { padding: 0.38rem 0.55rem; font-size: 0.68rem; }
        .cb-page .cb-chat-item-link span { display: none; }
        .cb-chat-body { padding: 0.75rem 0.7rem; gap: 0.45rem; }
        .cb-chat-bubble { max-width: 82%; font-size: 0.84rem; padding: 0.5rem 0.7rem 0.42rem; }
        .cb-chat-mini-avatar { width: 20px; height: 20px; font-size: 0.5rem; border-radius: 6px; }
        .cb-chat-form { padding: 0.5rem 0.55rem; gap: 0.4rem; }
        .cb-page .cb-chat-form input { height: 42px; font-size: 16px; padding: 0 0.75rem; border-radius: 12px; }
        .cb-page .cb-chat-form button { height: 42px; width: 42px; padding: 0; border-radius: 12px; }
        .cb-page .cb-chat-form button span { display: none; }
    }
    @media (max-width: 575.98px) {
        .cb-chat-page .container { padding-left: 0.6rem; padding-right: 0.6rem; }
        .cb-chat-shell { border-radius: 16px; height: calc(100vh - 112px); height: calc(100dvh - 112px); }
        .cb-chat-bubble { max-width: 85%; }
    }
</style>

<script>
    (function () {
        var body = document.getElementById('chatBody');
        if (body) { body.scrollTop = body.scrollHeight; }
    })();
</script>
@endsection
