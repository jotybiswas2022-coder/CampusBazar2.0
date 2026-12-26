@extends('backend.app')

@section('title', 'Chats — Campus Bazar Admin')

@section('content')
<div class="ad-page">

    <div class="ad-head">
        <div>
            <h1 class="ad-title">Chats</h1>
            <p class="ad-sub">Read every buyer and seller conversation.</p>
        </div>
    </div>

    @include('backend.partials.flash')

    <div class="ad-card">
        @if ($conversations->isEmpty())
            <div class="ad-empty"><i class="bi bi-chat-dots"></i> No conversations yet.</div>
        @else
            <div class="ad-chat-list">
                @foreach ($conversations as $conversation)
                    <a href="{{ route('admin.chats.show', $conversation) }}" class="ad-chat-row">
                        <span class="ad-avatar">{{ strtoupper(substr($conversation->buyer->name ?? 'U', 0, 1)) }}</span>
                        <div style="flex:1;min-width:0;">
                            <div style="font-size:0.86rem;font-weight:600;color:#f1f5f9;">
                                {{ $conversation->buyer->name ?? '-' }} &rarr; {{ $conversation->seller->name ?? '-' }}
                            </div>
                            <div style="font-size:0.76rem;color:#94a3b8;">
                                {{ $conversation->product->title ?? 'General chat' }}
                                &middot; {{ $conversation->messages_count }} message(s)
                            </div>
                        </div>
                        <span style="font-size:0.74rem;color:#64748b;">
                            {{ $conversation->last_message_at?->diffForHumans() ?? '' }}
                        </span>
                    </a>
                @endforeach
            </div>

            <div class="mt-3">{{ $conversations->links() }}</div>
        @endif
    </div>

</div>
@endsection
