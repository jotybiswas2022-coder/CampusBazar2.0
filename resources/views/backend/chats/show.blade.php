@extends('backend.app')

@section('title', 'Chat — Campus Bazar Admin')

@section('content')
<div class="ad-page">

    <div class="ad-head">
        <div>
            <h1 class="ad-title">Conversation</h1>
            <p class="ad-sub">
                {{ $conversation->buyer->name ?? '-' }} (buyer) and {{ $conversation->seller->name ?? '-' }} (seller)
                @if ($conversation->product)
                    &middot; {{ $conversation->product->title }}
                @endif
            </p>
        </div>
        <a href="{{ route('admin.chats.index') }}" class="ad-btn">All chats</a>
    </div>

    <div class="ad-card" style="max-width:820px;">
        <div style="display:flex;flex-direction:column;gap:0.6rem;max-height:68vh;overflow-y:auto;padding-right:4px;">
            @foreach ($messages as $message)
                <div style="max-width:78%;padding:0.6rem 0.85rem;border-radius:12px;font-size:0.85rem;
                            {{ $message->sender_id === $conversation->buyer_id
                                ? 'background:rgba(15,118,110,0.16);border:1px solid rgba(96,165,250,0.3);color:#CCFBF1;'
                                : 'background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.08);color:#e2e8f0;align-self:flex-end;' }}">
                    <div style="font-size:0.72rem;color:#94a3b8;margin-bottom:0.25rem;">
                        {{ $message->sender->name ?? 'User' }}
                        &middot; {{ $message->created_at->format('d M, h:i A') }}
                    </div>
                    {{ $message->body }}
                </div>
            @endforeach
        </div>
    </div>

</div>
@endsection
