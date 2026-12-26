@extends('frontend.app')

@section('title', 'Chat with ' . ($other->name ?? 'User') . ' — Campus Bazar')

@section('content')
<div class="cb-page">
    <div class="container">

        <div class="cb-crumb">
            <a href="{{ url('/') }}">Home</a> <i class="bi bi-chevron-right"></i>
            <a href="{{ route('chat.index') }}">Messages</a> <i class="bi bi-chevron-right"></i>
            <span>{{ $other->name ?? 'User' }}</span>
        </div>

        <div class="cb-chat-wrap">
            <div class="cb-chat-list">
                @php
                    $all = \App\Models\Conversation::where('buyer_id', auth()->id())
                        ->orWhere('seller_id', auth()->id())
                        ->with(['buyer', 'seller', 'product'])
                        ->latest('last_message_at')
                        ->get();
                @endphp
                @foreach ($all as $c)
                    @php
                        $peer = $c->otherUser(auth()->user());
                        $unread = $c->unreadFor(auth()->user());
                    @endphp
                    <a href="{{ route('chat.show', $c) }}" class="cb-chat-item {{ $c->id === $conversation->id ? 'is-active' : '' }}">
                        <span class="cb-avatar">{{ strtoupper(substr($peer->name ?? 'U', 0, 1)) }}</span>
                        <span style="flex:1;min-width:0;">
                            <strong>{{ $peer->name ?? 'User' }}</strong>
                            <small class="d-block text-truncate">{{ $c->product->title ?? 'General chat' }}</small>
                        </span>
                        @if ($unread > 0)
                            <span class="cb-cart-count">{{ $unread }}</span>
                        @endif
                    </a>
                @endforeach
            </div>

            <div class="cb-chat-thread">
                <div class="cb-chat-head">
                    <div class="d-flex align-items-center gap-2">
                        <span class="cb-avatar">{{ strtoupper(substr($other->name ?? 'U', 0, 1)) }}</span>
                        <div>
                            <strong style="font-size:0.9rem;color:#0B1220;">{{ $other->name ?? 'User' }}</strong>
                            <div style="font-size:0.75rem;color:#64748B;">
                                @if ($conversation->product)
                                    About:
                                    <a href="{{ route('shop.show', $conversation->product) }}" style="text-decoration:none;">
                                        {{ $conversation->product->title }}
                                    </a>
                                @else
                                    General chat
                                @endif
                            </div>
                        </div>
                    </div>
                    @if ($conversation->product)
                        <a href="{{ route('shop.show', $conversation->product) }}" class="cb-btn cb-btn-line cb-btn-sm">View item</a>
                    @endif
                </div>

                <div class="cb-chat-body" id="chatBody">
                    @forelse ($messages as $message)
                        <div class="cb-msg {{ $message->sender_id === auth()->id() ? 'cb-msg-mine' : '' }}">
                            {{ $message->body }}
                            <span class="cb-msg-time">{{ $message->created_at->format('d M, h:i A') }}</span>
                        </div>
                    @empty
                        <div style="text-align:center;color:#94A3B8;font-size:0.85rem;margin:auto;">
                            No messages yet. Say hello.
                        </div>
                    @endforelse
                </div>

                <form action="{{ route('chat.store', $conversation) }}" method="POST" class="cb-chat-form">
                    @csrf
                    <input type="text" name="body" placeholder="Write a message..." autocomplete="off" required>
                    <button type="submit" class="cb-btn cb-btn-primary"><i class="bi bi-send"></i></button>
                </form>
            </div>
        </div>

    </div>
</div>

<script>
    var body = document.getElementById('chatBody');
    if (body) { body.scrollTop = body.scrollHeight; }
</script>
@endsection
