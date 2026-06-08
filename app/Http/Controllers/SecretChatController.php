<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\SecretChat;
use Illuminate\Http\Request;

class SecretChatController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'participant_id' => 'required|exists:users,id',
            'self_destruct_timer' => 'nullable|integer|min:0',
        ]);

        $conversation = Conversation::create([
            'type' => 'private',
            'chat_type' => 'secret',
            'is_secret' => true,
            'name' => null,
        ]);

        $conversation->users()->attach([
            request()->user()->id,
            $data['participant_id'],
        ]);

        $secretChat = SecretChat::create([
            'conversation_id' => $conversation->id,
            'initiator_id' => request()->user()->id,
            'participant_id' => $data['participant_id'],
            'self_destruct_timer' => $data['self_destruct_timer'] ?? 0,
            'anti_screenshot' => true,
            'anti_forward' => true,
        ]);

        return response()->json($secretChat, 201);
    }

    public function update(Request $request, SecretChat $secretChat)
    {
        if ($secretChat->initiator_id !== request()->user()->id
            && $secretChat->participant_id !== request()->user()->id) {
            abort(403);
        }

        $secretChat->update($request->validate([
            'self_destruct_timer' => 'nullable|integer|min:0',
            'anti_screenshot' => 'boolean',
            'anti_forward' => 'boolean',
        ]));

        return response()->json($secretChat);
    }
}
