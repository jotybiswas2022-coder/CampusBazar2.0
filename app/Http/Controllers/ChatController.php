<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Product;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $conversations = Conversation::where('buyer_id', $user->id)
            ->orWhere('seller_id', $user->id)
            ->with(['buyer', 'seller', 'product', 'latestMessage'])
            ->latest('last_message_at')
            ->get();

        $stats = [
            'total' => $conversations->count(),
            'unread' => $conversations->sum(fn ($c) => $c->unreadFor($user)),
        ];

        return view('frontend.chat.index', compact('conversations', 'stats'));
    }

    public function start(Product $product)
    {
        abort_if($product->seller_id === auth()->id(), 403, 'This is your own product.');

        $conversation = Conversation::firstOrCreate([
            'buyer_id' => auth()->id(),
            'seller_id' => $product->seller_id,
            'product_id' => $product->id,
        ]);

        return redirect()->route('chat.show', $conversation);
    }

    public function show(Conversation $conversation)
    {
        $this->authorizeConversation($conversation);

        $me = auth()->user();

        $conversation->messages()
            ->where('sender_id', '!=', $me->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        $messages = $conversation->messages()->with('sender')->get();

        $conversations = Conversation::where('buyer_id', $me->id)
            ->orWhere('seller_id', $me->id)
            ->with(['buyer', 'seller', 'product', 'latestMessage'])
            ->latest('last_message_at')
            ->get();

        return view('frontend.chat.show', [
            'conversation' => $conversation,
            'messages' => $messages,
            'other' => $conversation->otherUser($me),
            'conversations' => $conversations,
        ]);
    }

    public function store(Request $request, Conversation $conversation)
    {
        $this->authorizeConversation($conversation);

        $data = $request->validate([
            'body' => ['required', 'string', 'max:1000'],
        ]);

        $conversation->messages()->create([
            'sender_id' => auth()->id(),
            'body' => $data['body'],
        ]);

        $conversation->last_message_at = now();
        $conversation->save();

        return redirect()->route('chat.show', $conversation);
    }

    protected function authorizeConversation(Conversation $conversation): void
    {
        $id = auth()->id();

        abort_unless(
            $conversation->buyer_id === $id || $conversation->seller_id === $id,
            403
        );
    }
}
