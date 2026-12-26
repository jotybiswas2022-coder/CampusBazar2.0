@extends('frontend.app')

@section('title', 'Messages — Campus Bazar')

@section('content')
<div class="cb-page">
    <div class="container">

        <div class="cb-page-head">
            <div>
                <div class="cb-crumb">
                    <a href="{{ url('/') }}">Home</a> <i class="bi bi-chevron-right"></i> <span>Messages</span>
                </div>
                <h1 class="cb-page-title">Messages</h1>
                <p class="cb-page-sub">Chat with buyers and sellers about any item.</p>
            </div>
            <a href="{{ route('shop.index') }}" class="cb-btn cb-btn-line">Browse products</a>
        </div>

        @include('frontend.partials.flash')

        @if ($conversations->isEmpty())
            <div class="cb-empty">
                <i class="bi bi-chat-dots"></i>
                <h3>No messages yet</h3>
                <p>Open any product and tap "Chat with the seller" to start.</p>
                <a href="{{ route('shop.index') }}" class="cb-btn cb-btn-primary">Find a product</a>
            </div>
        @else
            <div class="cb-chat-wrap">
                <div class="cb-chat-list">
                    @foreach ($conversations as $conversation)
                        @php
                            $other = $conversation->otherUser(auth()->user());
                            $unread = $conversation->unreadFor(auth()->user());
                        @endphp
                        <a href="{{ route('chat.show', $conversation) }}" class="cb-chat-item {{ request()->route('conversation')?->id === $conversation->id ? 'is-active' : '' }}">
                            <span class="cb-avatar">{{ strtoupper(substr($other->name ?? 'U', 0, 1)) }}</span>
                            <span style="flex:1;min-width:0;">
                                <strong>{{ $other->name ?? 'User' }}</strong>
                                <small class="d-block text-truncate">
                                    {{ $conversation->product->title ?? 'General chat' }}
                                </small>
                            </span>
                            @if ($unread > 0)
                                <span class="cb-cart-count">{{ $unread }}</span>
                            @endif
                        </a>
                    @endforeach
                </div>

                <div class="cb-chat-thread">
                    <div class="cb-chat-body d-flex flex-column align-items-center justify-content-center" style="text-align:center;">
                        <i class="bi bi-chat-square-text" style="font-size:2rem;color:#94A3B8;"></i>
                        <h3 style="font-size:1rem;margin:0.6rem 0 0.3rem;">Pick a conversation</h3>
                        <p style="font-size:0.85rem;color:#64748B;margin:0;">Your messages will open on the right side.</p>
                    </div>
                </div>
            </div>
        @endif

    </div>
</div>
@endsection
