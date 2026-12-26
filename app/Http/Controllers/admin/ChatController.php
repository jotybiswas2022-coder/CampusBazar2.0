<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Conversation;

class ChatController extends Controller
{
    public function index()
    {
        $conversations = Conversation::with(['buyer', 'seller', 'product'])
            ->withCount('messages')
            ->latest('last_message_at')
            ->paginate(20);

        return view('backend.chats.index', compact('conversations'));
    }

    public function show(Conversation $conversation)
    {
        $conversation->load('buyer', 'seller', 'product');
        $messages = $conversation->messages()->with('sender')->get();

        return view('backend.chats.show', compact('conversation', 'messages'));
    }
}
